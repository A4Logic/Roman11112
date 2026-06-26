<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use App\Models\Order;
use App\Models\Code;
use App\Models\Coupon;
use Carbon\Carbon;
use App\Models\Package;
use App\Support\CartPricing;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = CartPricing::subtotal($cart);
        $discount = (float) session('discount_amount', 0);
        $total = max(0, $subtotal - $discount);

        return view('checkout.index', compact('cart', 'subtotal', 'discount', 'total'));
    }

    public function stripeCheckout(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        session(['checkout_email' => $request->email]);

        $cart = session('cart', []);
        if (empty($cart)) return response()->json(['error' => 'Cart is empty'], 400);

        $subtotal = CartPricing::subtotal($cart);
        $discount = (float) session('discount_amount', 0);
        $total = max(0, $subtotal - $discount);

        Stripe::setApiKey(env('STRIPE_SECRET'));
        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'customer_email' => $request->email,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Cart Checkout'],
                    'unit_amount' => (int) round($total * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => url('/order/success?session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => url('/cart'),
        ]);

        return response()->json(['sessionUrl' => $session->url]);
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        $paid = false;
        $sessionObj = null;

        if ($sessionId) {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $sessionObj = \Stripe\Checkout\Session::retrieve($sessionId);
            $paid = ($sessionObj->payment_status === 'paid');
        } else {
            $paid = $request->boolean('paid', true);
        }

        if (!$paid) return redirect('/cart')->with('error', 'Payment not completed');

        $cart = session('cart', []);
        if (empty($cart)) return redirect('/cart')->with('error', 'Cart is empty');

        $buyerEmail = session('checkout_email')
            ?: ($sessionObj->customer_details->email ?? null)
            ?: ($sessionObj->customer_email ?? null);

        $subtotal = CartPricing::subtotal($cart);
        $discount = (float) session('discount_amount', 0);
        $total = max(0, $subtotal - $discount);

        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'user_id' => auth()->id() ?? null,
            'total' => $total,
            'payment_status' => 'paid',
            'meta' => json_encode([
                'cart' => $cart,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'applied_coupon' => session('applied_coupon'),
                'buyer_email' => $buyerEmail,
            ]),
        ]);

        $packageItem = collect($cart)->first(fn($it) => strtolower($it['type'] ?? '') === 'package');
        $templateItem = collect($cart)->first(fn($it) => strtolower($it['type'] ?? '') === 'template');
        $templatePurchased = !empty($templateItem);
        $templateId = $templatePurchased ? (string)$templateItem['id'] : null;

        $code = null;
        if ($packageItem) {
            $package = Package::find($packageItem['id']);
            $expiresAt = $package ? Carbon::now()->addMonths($package->duration_months) : null;

            $code = Code::create([
                'code' => strtoupper(uniqid('PKG')),
                'package_id' => $package?->id,
                'generated_by_user_id' => auth()->id() ?? null,
                'generated_at' => Carbon::now(),
                'expires_at' => $expiresAt,
                'remaining_downloads' => (int) ($package?->download_limit ?? 0),
                'active' => 1,
            ]);
        }

        if ($templatePurchased) {
            session([
                'single_template_id' => $templateId,
                'single_template_remaining' => 1,
            ]);
            session()->forget('single_template_access');
        }

        $couponCode = session('applied_coupon');
        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid()) $coupon->increment('used_count');
        }

        if ($buyerEmail) {
            try {
                $txt = "Thank you for your purchase.\n\nOrder: {$order->order_number}\nAmount: $".number_format($total,2)."\n";
                if ($code) {
                    $txt .= "Package: {$packageItem['name']}\nCode: {$code->code}\nValid till: ".optional($code->expires_at)->toDateTimeString()."\nRemaining downloads: {$code->remaining_downloads}\n";
                }
                if ($templatePurchased) {
                    $txt .= "Single Template Purchase: {$templateId}\nAllowed downloads: 1\nOpen this link to download now: ".url('/customize?template=' . urlencode($templateId))."\n";
                }

                Mail::raw($txt, function ($m) use ($buyerEmail, $templatePurchased, $templateId, $order, $total) {
                    $m->to($buyerEmail)->subject('Your purchase confirmation');
                    if ($templatePurchased) {
                        $attachment = "Order: {$order->order_number}\nSingle Template: {$templateId}\nAmount: $".number_format($total,2)."\nAccess Link: ".url('/customize?template=' . urlencode($templateId))."\nNote: one download only for this template.\n";
                        $m->attachData($attachment, 'single-template-access.txt', ['mime' => 'text/plain']);
                    }
                });
            } catch (\Throwable $e) {
                \Log::error('Buyer email failed: '.$e->getMessage());
            }
        }

        try {
            $cartLines = CartPricing::lines($cart);
            $items = collect($cart)->map(function ($i, $index) use ($cartLines) {
                $line = $cartLines[$index] ?? ['subtotal' => CartPricing::itemSubtotal($i)];

                return ($i['name'] ?? $i['type'])." x".($i['qty'] ?? 1)." = $".number_format($line['subtotal'], 2);
            })->implode("\n");
            $adminText = "New purchase received\n\nOrder: {$order->order_number}\nBuyer Email: ".($buyerEmail ?: 'N/A')."\nTotal: $".number_format($total,2)."\nDiscount: $".number_format($discount,2)."\nCoupon: ".(session('applied_coupon') ?: 'N/A')."\n\nItems:\n{$items}\n";
            if ($code) {
                $adminText .= "\nGenerated Package Code: {$code->code}\nExpires: ".optional($code->expires_at)->toDateTimeString()."\nRemaining downloads: {$code->remaining_downloads}\n";
            }
            Mail::raw($adminText, function ($m) {
                $m->to('a4logic@gmail.com')->subject('New LaravelCart purchase');
            });
        } catch (\Throwable $e) {
            \Log::error('Admin email failed: '.$e->getMessage());
        }

        session()->forget(['cart', 'applied_code', 'applied_coupon', 'discount_amount', 'checkout_email']);

        return view('checkout.success', compact('code', 'templatePurchased', 'templateId'));
    }

    public function paypalCreate(Request $request)
    {
        if ($request->filled('email')) session(['checkout_email' => $request->email]);
        return response()->json(['orderID' => 'TEMP-' . uniqid()]);
    }

    public function paypalCapture(Request $request)
    {
        return response()->json(['status' => 'success']);
    }
}

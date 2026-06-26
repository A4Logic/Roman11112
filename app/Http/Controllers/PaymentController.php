<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Code;
use App\Models\PackagePurchase;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class PaymentController extends Controller
{

    public function index($orderId)
{
    $order = \App\Models\Order::findOrFail($orderId);

    // Show payment selection page (Stripe/PayPal)
    return view('payment.index', compact('order'));
}

    // -----------------------------
    // STRIPE CHECKOUT
    // -----------------------------
    public function payWithStripe($id, Request $request)
    {
        $package = Package::findOrFail($id);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => $package->name],
                    'unit_amount' => $package->price * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => url('/payment-success?session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => url('/packages'),
        ]);

        // save record
        PackagePurchase::create([
            'package_id' => $package->id,
            'email' => $request->email ?? 'no-email',
            'payment_method' => 'stripe',
            'payment_id' => $session->id,
            'status' => 'pending'
        ]);

        return redirect($session->url);
    }


    // -----------------------------
    // STRIPE WEBHOOK
    // -----------------------------
    public function stripeWebhook(Request $request)
    {
        $event = $request->all();

        if ($event['type'] === 'checkout.session.completed') {
            $session = $event['data']['object'];
            $paymentId = $session['id'];

            $purchase = PackagePurchase::where('payment_id', $paymentId)->first();
            if ($purchase) {
                $purchase->update(['status' => 'paid']);

                // create a code for the user
                Code::create([
                    'code' => strtoupper(uniqid()),
                    'valid_till' => now()->addDays(30),
                    'is_used' => false,
                    'email' => $purchase->email
                ]);
            }
        }

        return response()->json(['status' => 'ok']);
    }


public function paypal()
{
    $package = session('package_checkout');

    $paypalUrl = "https://www.sandbox.paypal.com/cgi-bin/webscr?cmd=_xclick" .
        "&business=" . urlencode(env('PAYPAL_EMAIL')) .
        "&item_name=" . urlencode($package['name']) .
        "&amount=" . urlencode($package['price']) .
        "&currency_code=USD" .
        "&return=" . urlencode(route('payment.success')) .
        "&cancel_return=" . urlencode(route('payment.cancel'));

    return redirect($paypalUrl);
}


    public function payWithPaypal($id)
    {
        $package = Package::findOrFail($id);

        $paypalUrl = "https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business="
            . env('PAYPAL_EMAIL')
            . "&item_name=" . urlencode($package->name)
            . "&amount=" . $package->price
            . "&currency_code=USD"
            . "&return=" . route('paypal.success')
            . "&notify_url=" . url('/paypal/ipn');

        return redirect($paypalUrl);
    }

    public function paypalSuccess(Request $request)
    {
        // After PayPal success page
        // Create code manually here
        Code::create([
            'code' => strtoupper(uniqid()),
            'valid_till' => now()->addDays(30),
            'is_used' => false
        ]);

        return view('payment.success');
    }
}

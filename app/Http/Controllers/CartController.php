<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Code;
use App\Models\Coupon;
use App\Models\AppSetting;
use App\Support\CartPricing;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $appliedCode = session('applied_code') ?: session('redeem_code');
        $appliedCoupon = session('applied_coupon', null);

        $subtotal = CartPricing::subtotal($cart);
        $discount = (float) (session('discount_amount', 0));
        $total = max(0, $subtotal - $discount);

        return view('cart.index', compact('cart','appliedCode','appliedCoupon','subtotal','discount','total'));
    }

    public function add(Request $r)
    {
        $r->validate(['type' => 'required|string', 'id' => 'required']);

        $type = strtolower((string) $r->type);
        $id = (string) $r->id;
        $cart = session('cart', []);
        $addedItem = null;

        if ($type === 'template') {
            AppSetting::firstOrCreate(['key' => 'single_template_price'], ['value' => '4.99']);
            $price = (float) AppSetting::getValue('single_template_price', '4.99');

            $existingIndex = collect($cart)->search(fn($item) => strtolower((string) ($item['type'] ?? '')) === 'template' && (string) ($item['id'] ?? '') === $id);

            if ($existingIndex !== false) {
                $cart[$existingIndex]['qty'] = (int) ($cart[$existingIndex]['qty'] ?? 1) + 1;
                $addedItem = $cart[$existingIndex];
            } else {
                $meta = $r->input('meta', []);
                $addedItem = [
                    'type' => 'template',
                    'id' => $id,
                    'name' => $r->input('name', 'Single Template Access'),
                    'qty' => 1,
                    'price' => $price,
                    'image' => $r->input('image', $meta['image'] ?? null),
                    'meta' => $meta,
                ];
                $cart[] = $addedItem;
            }
        } elseif ($type === 'package') {
            $package = Package::findOrFail($id);
            $cart = array_values(array_filter($cart, fn($item) => strtolower($item['type'] ?? '') !== 'package'));
            $addedItem = [
                'type' => 'package',
                'id' => (string) $package->id,
                'name' => $package->name,
                'qty' => 1,
                'price' => (float) $package->price,
                'meta' => ['duration_months' => $package->duration_months, 'download_limit' => $package->download_limit],
            ];
            $cart[] = $addedItem;
        } else {
            if ($r->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Invalid cart item type'], 422);
            }
            return back()->with('error', 'Invalid cart item type');
        }

        session(['cart' => $cart]);
        $this->recalculateDiscount();

        if ($r->expectsJson() || $r->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Added to cart',
                'cartCount' => $this->cartCount(),
                'subtotal' => $this->cartSubtotal(),
                'discount' => $this->cartDiscount(),
                'total' => $this->cartTotal(),
                'item' => $addedItem,
                'cartHtml' => $this->headerCartHtml(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Added to cart');
    }

    public function remove(Request $r)
    {
        $r->validate(['index' => 'required|integer']);
        $cart = session('cart', []);
        if (isset($cart[$r->index])) {
            array_splice($cart, $r->index, 1);
            session(['cart' => array_values($cart)]);
            $this->recalculateDiscount();
        }
        if ($r->expectsJson() || $r->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Removed from cart',
                'cartCount' => $this->cartCount(),
                'subtotal' => $this->cartSubtotal(),
                'discount' => $this->cartDiscount(),
                'total' => $this->cartTotal(),
                'cartEmpty' => count(session('cart', [])) === 0,
                'cartHtml' => $this->headerCartHtml(),
            ]);
        }
        return back();
    }

    public function update(Request $r)
    {
        $r->validate([
            'index' => 'required|integer',
            'qty' => 'required|integer|min:0',
        ]);

        $cart = session('cart', []);
        $index = (int) $r->index;
        $qty = (int) $r->qty;

        if (!isset($cart[$index])) {
            return back()->with('error', 'Cart item not found.');
        }

        if ($qty <= 0) {
            array_splice($cart, $index, 1);
        } else {
            $cart[$index]['qty'] = $qty;
        }

        session(['cart' => array_values($cart)]);
        $this->recalculateDiscount();

        if ($r->expectsJson() || $r->ajax()) {
            $updatedCart = array_values(session('cart', []));
            $updatedItem = $updatedCart[$index] ?? null;
            $updatedLine = CartPricing::line($updatedCart, $index);
            return response()->json([
                'ok' => true,
                'message' => 'Cart updated successfully.',
                'cartCount' => $this->cartCount(),
                'subtotal' => $this->cartSubtotal(),
                'discount' => $this->cartDiscount(),
                'total' => $this->cartTotal(),
                'itemSubtotal' => $updatedItem ? $updatedLine['subtotal'] : 0,
                'originalItemSubtotal' => $updatedItem ? $updatedLine['original_subtotal'] : 0,
                'coveredQty' => $updatedItem ? $updatedLine['covered_qty'] : 0,
                'chargedQty' => $updatedItem ? $updatedLine['charged_qty'] : 0,
                'coveredByPackageCode' => $updatedItem ? $updatedLine['covered_by_package_code'] : false,
                'qty' => $updatedItem['qty'] ?? 0,
                'removed' => $updatedItem === null,
                'cartEmpty' => count($updatedCart) === 0,
                'cartHtml' => $this->headerCartHtml(),
            ]);
        }

        return back()->with('success', 'Cart updated successfully.');
    }

    public function applyCode(Request $r)
    {
        $r->validate(['code' => 'required|string']);
        $codeVal = strtoupper(trim($r->code));
        $code = Code::where('code', $codeVal)->first();

        if (!$code || !$code->isValid()) {
            return back()->withErrors(['code' => 'Package code invalid/expired/limit reached']);
        }

        session(['applied_code' => $codeVal, 'redeem_code_valid'=>true, 'redeem_code'=>$code->code, 'redeem_code_id'=>$code->id]);
        $this->recalculateDiscount();
        return back()->with('success', 'Package code applied');
    }

    public function applyCoupon(Request $r)
    {
        $r->validate(['coupon' => 'required|string']);
        $couponCode = strtoupper(trim($r->coupon));
        $coupon = Coupon::where('code', $couponCode)->first();

        if (!$coupon || !$coupon->isValid()) {
            session()->forget(['applied_coupon','discount_amount']);
            return back()->withErrors(['coupon' => 'Coupon invalid or expired']);
        }

        session(['applied_coupon' => $couponCode]);
        $this->recalculateDiscount();
        return back()->with('success', 'Coupon applied');
    }

    public function packages()
    {
        $packages = Package::orderBy('price')->get();
        return view('packages.index', compact('packages'));
    }

    private function recalculateDiscount(): void
    {
        $cart = session('cart', []);
        $subtotal = CartPricing::subtotal($cart);
        $couponCode = session('applied_coupon');

        if (!$couponCode) {
            session(['discount_amount'=>0]);
            return;
        }

        $coupon = Coupon::where('code', $couponCode)->first();
        if (!$coupon || !$coupon->isValid()) {
            session()->forget(['applied_coupon']);
            session(['discount_amount'=>0]);
            return;
        }

        session(['discount_amount' => $coupon->discountAmount((float)$subtotal)]);
    }

    private function cartCount(): int
    {
        return (int) collect(session('cart', []))->sum(fn($item) => (int) ($item['qty'] ?? 1));
    }

    private function cartSubtotal(): float
    {
        return CartPricing::subtotal(session('cart', []));
    }

    private function cartDiscount(): float
    {
        return (float) session('discount_amount', 0);
    }

    private function cartTotal(): float
    {
        return max(0, $this->cartSubtotal() - $this->cartDiscount());
    }

    private function headerCartHtml(): string
    {
        return view('components.header-cart')->render();
    }
}

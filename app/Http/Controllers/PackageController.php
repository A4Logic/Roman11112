<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Code;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return view('packages.index', compact('packages'));
    }

    public function show($id)
    {
        $package = Package::findOrFail($id);
        return view('packages.show', compact('package'));
    }

    public function buy(Request $request, $id = null)
    {
        $packageId = $request->input('package_id', $id);
        $package = Package::findOrFail($packageId);

        $cart = session('cart', []);
        $cart = array_values(array_filter($cart, fn($item) => strtolower($item['type'] ?? '') !== 'package'));

        $cart[] = [
            'type' => 'package',
            'id' => (string) $package->id,
            'name' => $package->name,
            'price' => (float) $package->price,
            'qty' => 1,
            'meta' => [
                'duration_months' => $package->duration_months,
                'download_limit' => $package->download_limit,
            ],
        ];

        session(['cart' => $cart]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Package added to cart!',
                'cartCount' => (int) collect(session('cart', []))->sum(fn($item) => (int) ($item['qty'] ?? 1)),
                'cartHtml' => view('components.header-cart')->render(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Package added to cart!');
    }

    public function validateRedeemCode(Request $request)
    {
        $codeInput = strtoupper(trim((string) $request->code));
        $code = Code::where('code', $codeInput)->first();

        if (!$code || !$code->isValid()) {
            return response()->json(['valid' => false]);
        }

        session(['redeem_code_valid' => true, 'redeem_code' => $code->code, 'redeem_code_id' => $code->id]);

        return response()->json([
            'valid' => true,
            'ok' => true,
            'expires_at' => optional($code->expires_at)->toDateTimeString(),
            'remaining_downloads' => $code->remaining_downloads,
        ]);
    }
}

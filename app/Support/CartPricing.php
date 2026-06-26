<?php

namespace App\Support;

use App\Models\Code;

class CartPricing
{
    public static function appliedPackageCode(): ?Code
    {
        $codeValue = session('applied_code') ?: session('redeem_code');
        $codeId = session('redeem_code_id');

        $code = null;
        if ($codeId) {
            $code = Code::find($codeId);
        }
        if (!$code && $codeValue) {
            $code = Code::where('code', strtoupper((string) $codeValue))->first();
        }

        if (!$code || !$code->isValid()) {
            return null;
        }

        return $code;
    }

    public static function templateCoveredByPackageCode(array $item): bool
    {
        return strtolower((string) ($item['type'] ?? '')) === 'template'
            && self::appliedPackageCode() !== null;
    }

    public static function lines(array $cart): array
    {
        $code = self::appliedPackageCode();
        $remainingCoveredQty = $code ? $code->remaining_downloads : 0;
        $unlimitedCoverage = $code && is_null($code->remaining_downloads);

        return array_map(function ($item) use (&$remainingCoveredQty, $unlimitedCoverage, $code) {
            $qty = max(0, (int) ($item['qty'] ?? 1));
            $unitPrice = (float) ($item['price'] ?? 0);
            $originalSubtotal = $unitPrice * $qty;
            $coveredQty = 0;

            if ($code && strtolower((string) ($item['type'] ?? '')) === 'template') {
                if ($unlimitedCoverage) {
                    $coveredQty = $qty;
                } else {
                    $coveredQty = min($qty, max(0, (int) $remainingCoveredQty));
                    $remainingCoveredQty -= $coveredQty;
                }
            }

            $chargedQty = max(0, $qty - $coveredQty);
            $subtotal = $unitPrice * $chargedQty;

            return [
                'item' => $item,
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'original_subtotal' => $originalSubtotal,
                'subtotal' => $subtotal,
                'covered_qty' => $coveredQty,
                'charged_qty' => $chargedQty,
                'covered_by_package_code' => $coveredQty > 0,
                'fully_covered_by_package_code' => $coveredQty > 0 && $chargedQty === 0,
            ];
        }, array_values($cart));
    }

    public static function line(array $cart, int $index): array
    {
        return self::lines($cart)[$index] ?? [
            'item' => [],
            'qty' => 0,
            'unit_price' => 0.0,
            'original_subtotal' => 0.0,
            'subtotal' => 0.0,
            'covered_qty' => 0,
            'charged_qty' => 0,
            'covered_by_package_code' => false,
            'fully_covered_by_package_code' => false,
        ];
    }

    public static function itemSubtotal(array $item): float
    {
        return self::line([$item], 0)['subtotal'];
    }

    public static function subtotal(array $cart): float
    {
        return (float) array_reduce(self::lines($cart), fn ($sum, $line) => $sum + $line['subtotal'], 0);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\AppSetting;
use App\Models\Code;

class PageManagementController extends Controller
{
    public function getIndexView(Request $request)
    {
        $packages = Package::orderBy('price')->get();
        return view('index', compact('packages'));
    }

    public function getTemplateView(Request $request)
    {
        return view('page.template');
    }

    public function generateNewPdf(Request $request)
    {
        $templateId = (string) ($request->input('template_id') ?: $request->query('template', 'default-template'));

        $hasSingle = $this->hasValidSingleTemplateAccess($templateId);
        $hasCode = $this->hasValidRedeemedCode();

        if (!$hasSingle && !$hasCode) {
            return response('Access denied: please buy package/template or redeem valid code.', 403);
        }

        try {
            $html = $request->input('html');
            if (!$html) return response('Missing HTML content', 422);

            // strict consume: single-template is one-time only
            if ($hasSingle) {
                session()->forget(['single_template_id','single_template_remaining']);
            } else {
                $this->consumePackageDownloadIfNeeded();
            }

            $pdf = \PDF::loadHTML($html)->setPaper('a4', 'portrait');
            return $pdf->download('my-cv.pdf');
        } catch (\Exception $e) {
            return response($e->getMessage(), 500);
        }
    }

    public function checkDownload(Request $request)
    {
        $templateId = (string) ($request->query('template', 'default-template'));

        if ((int) session('single_template_remaining', 0) <= 0) {
            session()->forget(['single_template_id','single_template_remaining']);
        }

        $ok = $this->hasValidSingleTemplateAccess($templateId) || $this->hasValidRedeemedCode();
        return response()->json(['ok' => $ok]);
    }

    public function getPreviewView(Request $request)
    {
        $packages = Package::all();
        return view('page.preview', compact('packages'));
    }

    public function getCustomizeViewNew(Request $request)
    {
        AppSetting::firstOrCreate(['key' => 'single_template_price'], ['value' => '4.99']);
        $singleTemplatePrice = (float) AppSetting::getValue('single_template_price', '4.99');
        return view('page.customize', compact('singleTemplatePrice'));
    }

    private function hasValidSingleTemplateAccess(string $templateId): bool
    {
        $sid = (string) session('single_template_id', '');
        $remaining = (int) session('single_template_remaining', 0);
        return $sid !== '' && $sid === $templateId && $remaining > 0;
    }

    private function hasValidRedeemedCode(): bool
    {
        $codeId = session('redeem_code_id');
        if (!$codeId) return false;

        $code = Code::find($codeId);
        if (!$code || !$code->isValid()) {
            session()->forget(['redeem_code_valid','redeem_code','redeem_code_id']);
            return false;
        }
        return true;
    }

    private function consumePackageDownloadIfNeeded(): void
    {
        $codeId = session('redeem_code_id');
        if (!$codeId) return;

        $code = Code::find($codeId);
        if (!$code) return;

        if ($code->consumeDownload(auth()->id() ?: null) === false) {
            session()->forget(['redeem_code_valid','redeem_code','redeem_code_id']);
            return;
        }

        if (!$code->isValid()) {
            session()->forget(['redeem_code_valid','redeem_code','redeem_code_id']);
        }
    }
}

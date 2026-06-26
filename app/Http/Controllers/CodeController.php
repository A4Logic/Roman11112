<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Code;

class CodeController extends Controller
{
    public function redeem(Request $r)
    {
        $r->validate(['code'=>'required|string']);
        $input = strtoupper(trim($r->code));

        $code = Code::where('code', $input)->first();
        if(!$code) return response()->json(['ok'=>false,'message'=>'Code not found'], 422);
        if(!$code->isValid()) return response()->json(['ok'=>false,'message'=>'Code expired or download limit reached.'], 422);

        session()->put('redeem_code_valid', true);
        session()->put('redeem_code', $code->code);
        session()->put('redeem_code_id', $code->id);

        return response()->json([
            'ok'=>true,
            'message'=>'Code applied',
            'code'=>$code->code,
            'expires_at'=>optional($code->expires_at)->toDateTimeString(),
            'remaining_downloads'=>$code->remaining_downloads,
        ]);
    }

    public function status($code)
    {
        $c = Code::where('code', strtoupper($code))->first();
        if(!$c) return response()->json(['ok'=>false,'message'=>'Not found'],404);
        return response()->json([
            'ok'=>true,
            'active'=>$c->active,
            'used_at'=>$c->used_at,
            'expires_at'=>$c->expires_at,
            'remaining_downloads'=>$c->remaining_downloads,
        ]);
    }
}

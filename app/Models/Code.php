<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Code extends Model
{
    protected $fillable = [
      'code','package_id','generated_by_user_id','used_by_user_id',
      'generated_at','expires_at','remaining_downloads','used_at','active'
    ];

    protected $casts = [
        'generated_at' => 'datetime',
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'active' => 'boolean',
        'remaining_downloads' => 'integer',
    ];

    public static function generateForPackage(Package $package, $generatorUserId = null)
    {
        do {
            $code = strtoupper(Str::random(10));
        } while (self::where('code', $code)->exists());

        return self::create([
            'code' => $code,
            'package_id' => $package->id,
            'generated_by_user_id' => $generatorUserId,
            'generated_at' => now(),
            'expires_at' => now()->addMonths($package->duration_months),
            'remaining_downloads' => (int) ($package->download_limit ?? 0),
            'active' => true,
        ]);
    }

    public function isValid()
    {
        if (!$this->active) return false;

        $exp = $this->expires_at ? Carbon::parse($this->expires_at) : null;
        if ($exp && $exp->isPast()) return false;

        if (!is_null($this->remaining_downloads) && (int)$this->remaining_downloads <= 0) return false;

        return true;
    }

    public function consumeDownload($userId=null)
    {
        if(!$this->isValid()) return false;

        $remaining = is_null($this->remaining_downloads) ? null : max(0, (int)$this->remaining_downloads - 1);
        $active = is_null($remaining) ? true : ($remaining > 0);

        $this->update([
            'used_by_user_id' => $userId,
            'used_at' => now(),
            'remaining_downloads' => $remaining,
            'active' => $active,
        ]);

        return true;
    }

    public static function expireOld()
    {
        return self::where('active', true)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update(['active' => false]);
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $casts = ['meta' => 'array'];
    protected $fillable = ['order_number','user_id','total','payment_status','meta'];

    public static function createWithNumber(array $attrs = [])
    {
        do {
            $num = 'ORD-' . strtoupper(Str::random(8));
        } while (self::where('order_number', $num)->exists());
        $attrs['order_number'] = $num;
        return self::create($attrs);
    }

    public function items(){ return $this->hasMany(OrderItem::class); }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $casts = ['meta' => 'array'];
    protected $fillable = ['order_id','purchasable_type','purchasable_id','quantity','price','meta'];

    public function order(){ return $this->belongsTo(Order::class); }
}

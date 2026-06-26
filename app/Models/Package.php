<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = ['name','price','duration_months','download_limit','description'];

    public function codes() { return $this->hasMany(Code::class); }
}

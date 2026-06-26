<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TemplateHtml extends Model
{
    protected $fillable = ['template_id','order_id','html'];
}

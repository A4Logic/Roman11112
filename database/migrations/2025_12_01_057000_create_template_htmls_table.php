<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemplateHtmlsTable extends Migration
{
    public function up()
    {
        Schema::create('template_htmls', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('template_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->longText('html');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('template_htmls');
    }
}

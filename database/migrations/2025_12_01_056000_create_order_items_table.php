<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderItemsTable extends Migration
{
    public function up()
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('purchasable_type'); // App\Models\Template or App\Models\Package
            $table->unsignedBigInteger('purchasable_id');
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10,2)->default(0);
            $table->json('meta')->nullable(); // format: word/pdf etc
            $table->timestamps();

            $table->unique(['order_id','purchasable_type','purchasable_id'], 'order_item_unique_per_order');
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_items');
    }
}

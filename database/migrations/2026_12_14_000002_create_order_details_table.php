<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $collection) {
            $collection->id();
            $collection->string('order_id')->index();
            $collection->string('product_id')->index();
            $collection->integer('qty');
            $collection->float('price');
            $collection->float('discount')->default(0);
            $collection->float('subtotal');
            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};

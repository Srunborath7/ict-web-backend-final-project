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
        Schema::create('products', function (Blueprint $collection) {
            $collection->id();
            $collection->string('code')->unique();
            $collection->string('barcode')->unique();
            $collection->string('name')->index();
            $collection->integer('qty')->default(0);
            $collection->float('price');
            $collection->float('discount')->default(0);
            $collection->string('description');
            $collection->string('category_id')->index();
            $collection->string('image');
            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

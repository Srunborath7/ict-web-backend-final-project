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
        Schema::create('profiles', function (Blueprint $collection) {
            $collection->id();
            $collection->string('user_id')->unique();
            $collection->string('phone')->nullable();
            $collection->string('address')->nullable();
            $collection->string('gender')->nullable();
            $collection->string('bio')->nullable();
            $collection->string('avatar')->nullable();
            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};

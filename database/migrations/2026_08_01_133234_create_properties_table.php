<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('city_id')->constrained('cities')->cascadeOnDelete();
            $table->string('title');
            $table->enum('type',['apartment','villa','office','land']);
            $table->integer('bathrooms');
            $table->integer('bedrooms');
            $table->integer('floor');
            $table->integer('area');
            $table->boolean('is_furnished');
            $table->text('description');
            $table->enum('status',['pending' , 'confirmed' , 'canceled' , 'rejected']);
            $table->decimal('price',10,2);
            $table->string('address');
            $table->enum('purpose' , ['rent' , 'ownership']);





            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};

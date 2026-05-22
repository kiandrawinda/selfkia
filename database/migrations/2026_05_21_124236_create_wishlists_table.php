<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('year');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->default('dream'); // dream, travel, skill, purchase, experience
            $table->string('image_url')->nullable();
            $table->enum('status', ['not_started', 'in_progress', 'achieved'])->default('not_started');
            $table->integer('progress')->default(0); // 0-100
            $table->date('target_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
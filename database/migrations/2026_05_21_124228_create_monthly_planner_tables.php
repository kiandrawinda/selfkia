<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monthly_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('year');
            $table->integer('month'); // 1-12
            $table->date('event_date');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('color')->default('#f472b6'); // for calendar dot color
            $table->string('type')->default('event'); // event, reminder, appointment
            $table->timestamps();
        });

        Schema::create('monthly_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('year');
            $table->integer('month');
            $table->string('goal');
            $table->boolean('is_achieved')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_goals');
        Schema::dropIfExists('monthly_plans');
    }
};
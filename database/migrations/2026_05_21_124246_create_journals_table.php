<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('journal_date');
            $table->integer('mood_score')->default(3);
            $table->string('mood_label')->nullable();
            $table->text('gratitude')->nullable();
            $table->text('lesson_learned')->nullable();
            $table->text('affirmation')->nullable();
            $table->text('free_write')->nullable();
            $table->string('highlight_of_day')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journals');
    }
};
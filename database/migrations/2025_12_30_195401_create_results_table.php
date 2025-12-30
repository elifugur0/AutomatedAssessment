<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id('resultID');
            $table->foreignId('studentID')->constrained('users')->onDelete('cascade');
            $table->foreignId('examID')->constrained('exams', 'examID')->onDelete('cascade');
            $table->double('score')->nullable();
            $table->boolean('isReleased')->default(false);
            $table->text('detailedFeedback')->nullable(); // AI Yorumu
            $table->dateTime('submittedAt')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
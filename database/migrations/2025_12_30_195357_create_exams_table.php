<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id('examID');
            $table->string('subject'); // Ders Adı
            $table->dateTime('date'); // Sınav Tarihi
            $table->foreignId('teacherID')->constrained('users')->onDelete('cascade'); // Öğretmen
            $table->integer('duration_minutes')->default(60); // Süre
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
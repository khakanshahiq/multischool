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
        Schema::create('classtimetables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->nullable();
            $table->foreignId('subject_id')->nullable();
            $table->foreignId('teacher_id')->nullable();


            $table->enum('day',['monday','tuesday','wedenesday','thursday','friday','sturday']);
            $table->dateTimeTz('start_time', $precision = 0);
            $table->dateTimeTz('end_time', $precision = 0);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classtimetables');
    }
};

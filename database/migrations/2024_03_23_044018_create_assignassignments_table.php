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
        Schema::create('assignassignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->nullable();
            $table->foreignId('subject_id')->nullable();
            $table->foreignId('teacher_id')->nullable();
            $table->foreignId('student_id')->nullable();

            $table->date('assign_date')->nullable();
            $table->date('submit_date')->nullable();
            $table->text('description');
            $table->string('document')->nullable();
            $table->string('status');



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignassignments');
    }
};

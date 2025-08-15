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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->foreignId('user_id')->nullable();
            $table->string('class');
            $table->string('phone');
            $table->string('student_image');
            $table->string('gender');
            $table->string('date_of_birth');
            $table->string('religion');
            $table->string('admissin_date');
            $table->string('admission_number');
            $table->string('blood_group');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

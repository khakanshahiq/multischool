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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string("profile_pic");
            $table->string('teacher_name');
            $table->string('email')->unique();
            $table->foreignId('user_id')->nullable();
            $table->string('gender');
            $table->date('date_of_birth');
            $table->date('date_of_joining');
            $table->string('phone_number');
            $table->enum('martial_status',['married','unmarried']);
            $table->text('address');
            $table->string('qualification');
            $table->string('work_experience');
            $table->string('status')->default('inactive');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};

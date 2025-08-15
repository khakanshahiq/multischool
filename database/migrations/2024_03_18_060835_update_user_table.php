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
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->default(0)->after('password');
            $table->string('work_experience')->default(0)->after('password');
            $table->string('qualification')->default(0)->after('password');
            $table->string('url')->default(0)->after('password');
            $table->string('public_id')->default(0)->after('password');
            $table->string('address')->default(0)->after('password');
            $table->string('gender')->default(0)->after('password');
            $table->string('date_of_birth')->default(0)->after('password');
            $table->string('date_of_joining')->default(0)->after('password');
            $table->string('phone_number')->default(0)->after('password');
            $table->string('martial_status')->default(0)->after('password');
            
            
            
          
          


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profile_pic');
            $table->dropColumn('gender');
            $table->dropColumn('date_of_birth');
            $table->dropColumn('date_of_joining');
            $table->dropColumn('phone_number');
            $table->dropColumn('martial_status');
            $table->dropColumn('address');
            $table->dropColumn('qualification');
            $table->dropColumn('work_experience');
            $table->dropColumn('status');
            

        });
    }
};

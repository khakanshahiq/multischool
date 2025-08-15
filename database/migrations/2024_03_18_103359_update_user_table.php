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
            
            $table->string('father_name')->default(0)->after('password');
            $table->string('class_id')->default(0)->after('password');
            $table->string('religion')->default(0)->after('password');
            $table->string('admissin_date')->default(0)->after('password');
            $table->string('admission_number')->default(0)->after('password');
            $table->string('blood_group')->default(0)->after('password');
            

          
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
        
            
            $table->dropColumn('father_name');
            $table->dropColumn('class_id');
            $table->dropColumn('religion');
            $table->dropColumn('admissin_date');
            $table->dropColumn('admission_number');
            $table->dropColumn('blood_group');

        });
    }
};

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
        Schema::table('appointments', function (Blueprint $table) {
        $table->string('blood_pressure')->nullable()->after('reason'); 
        $table->string('temperature')->nullable()->after('blood_pressure'); 
        $table->string('pulse')->nullable()->after('temperature'); 
        $table->string('weight')->nullable()->after('pulse'); 
    });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            //
        });
    }
};

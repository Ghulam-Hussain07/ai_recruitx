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
        Schema::table('company_jobs', function (Blueprint $table) {
            $table->date('last_date')->nullable()->after('education_field');
            $table->integer('min_age')->nullable()->after('last_date');
            $table->integer('max_age')->nullable()->after('min_age');
    });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_jobs', function (Blueprint $table) {
            $table->dropColumn(['last_date', 'min_age', 'max_age']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_jobs', function (Blueprint $table) {
            
            // Already added fields, keep them if they exist:
            $table->date('interview_start_date')->nullable()->after('max_age');
            $table->date('interview_end_date')->nullable()->after('interview_start_date');
            $table->json('interview_slots')->nullable()->after('interview_end_date');

            // NEW FIELDS (selection mode, top N, percentage)
            $table->string('interview_select_mode')
                ->default('all')     // all | top_n | highest | percentage
                ->after('interview_slots');

            $table->integer('interview_top_n')
                ->nullable()
                ->after('interview_select_mode');

            $table->integer('interview_percentage')
                ->nullable()
                ->after('interview_top_n');
        });
    }

    public function down(): void
    {
        Schema::table('company_jobs', function (Blueprint $table) {
            $table->dropColumn([
                'interview_start_date',
                'interview_end_date',
                'interview_slots',
                'interview_select_mode',
                'interview_top_n',
                'interview_percentage',
            ]);
        });
    }
};

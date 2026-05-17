<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spk', function (Blueprint $table) {
            // Field tambahan untuk template SPK 8 PASAL
            $table->string('job_type')->default('Jasa Pembuatan Website')->after('project_name');
            $table->integer('duration_days')->default(30)->after('job_type');
            $table->integer('revision_count')->default(2)->after('duration_days');
        });
    }

    public function down(): void
    {
        Schema::table('spk', function (Blueprint $table) {
            $table->dropColumn(['job_type', 'duration_days', 'revision_count']);
        });
    }
};

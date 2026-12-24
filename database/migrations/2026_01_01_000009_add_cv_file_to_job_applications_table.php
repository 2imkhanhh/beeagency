<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table): void {
            $table->string('portfolio_url', 500)->nullable()->change();
            $table->string('cv_path', 500)->nullable()->after('portfolio_url');
            $table->string('cv_original_name', 255)->nullable()->after('cv_path');
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table): void {
            $table->dropColumn(['cv_path', 'cv_original_name']);
            $table->string('portfolio_url', 500)->nullable(false)->change();
        });
    }
};


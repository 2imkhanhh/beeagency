<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_benefits', function (Blueprint $table): void {
            $table->id();
            $table->string('number_label', 16);
            $table->string('title', 191);
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 128);
            $table->string('slug', 128)->unique();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('job_postings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('title', 255);
            $table->string('meta_summary', 255);
            $table->longText('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('consultation_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 191);
            $table->string('company', 191);
            $table->string('email', 191);
            $table->string('service_interest', 191)->nullable();
            $table->text('brief');
            $table->string('source_page', 255)->nullable();
            $table->string('status', 32)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('job_applications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('job_posting_id')->nullable()->constrained('job_postings')->nullOnDelete();
            $table->string('role_title', 255);
            $table->string('name', 191);
            $table->string('email', 191);
            $table->string('phone', 64);
            $table->string('portfolio_url', 500);
            $table->text('message')->nullable();
            $table->string('status', 32)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('consultation_requests');
        Schema::dropIfExists('job_postings');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('career_benefits');
    }
};


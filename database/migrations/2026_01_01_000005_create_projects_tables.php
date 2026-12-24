<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 128);
            $table->string('slug', 128)->unique();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 191)->unique();
            $table->string('client', 191);
            $table->string('title', 255);
            $table->text('summary');
            $table->string('image', 500)->nullable();
            $table->text('background');
            $table->text('challenge');
            $table->text('solution');
            $table->json('kpis')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->integer('featured_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->string('seo_title', 255)->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
        });

        Schema::create('project_category_project', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('project_category_id')->constrained('project_categories')->cascadeOnDelete();
            $table->unique(['project_id', 'project_category_id'], 'project_cat_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_category_project');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('project_categories');
    }
};


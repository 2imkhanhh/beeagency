<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('group', 64)->index();
            $table->string('key', 128)->unique();
            $table->string('label', 191);
            $table->longText('value')->nullable();
            $table->string('type', 32)->default('text');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('page_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('page_key', 64)->unique();
            $table->string('page_name', 128);
            $table->string('seo_title', 255)->nullable();
            $table->text('seo_description')->nullable();
            $table->json('hero_lines')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_image', 500)->nullable();
            $table->string('hero_image_alt', 255)->nullable();
            $table->json('sections')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_contents');
        Schema::dropIfExists('site_settings');
    }
};


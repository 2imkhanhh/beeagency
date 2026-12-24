<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_metrics', function (Blueprint $table): void {
            $table->id();
            $table->string('target_value', 32);
            $table->string('prefix', 16)->nullable();
            $table->string('suffix', 16)->nullable();
            $table->string('label', 255);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ticker_keywords', function (Blueprint $table): void {
            $table->id();
            $table->string('word', 128);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('core_values', function (Blueprint $table): void {
            $table->id();
            $table->string('number_label', 16);
            $table->string('title', 191);
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 191);
            $table->string('role', 191);
            $table->text('bio');
            $table->string('photo', 500)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('partners', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 191);
            $table->string('logo', 500);
            $table->string('website_url', 500)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('core_values');
        Schema::dropIfExists('ticker_keywords');
        Schema::dropIfExists('home_metrics');
    }
};


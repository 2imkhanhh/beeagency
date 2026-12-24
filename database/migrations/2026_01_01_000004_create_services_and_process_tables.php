<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('number_label', 16);
            $table->string('slug', 191)->unique();
            $table->string('title', 255);
            $table->text('short_description')->nullable();
            $table->text('description');
            $table->string('image', 500)->nullable();
            $table->boolean('show_on_home')->default(true);
            $table->boolean('show_in_consult_modal')->default(true);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('process_steps', function (Blueprint $table): void {
            $table->id();
            $table->string('step_number', 16);
            $table->string('title', 191);
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('process_steps');
        Schema::dropIfExists('services');
    }
};


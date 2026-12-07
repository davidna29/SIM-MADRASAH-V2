<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('headmasters', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->unsignedSmallInteger('period_start');
            $table->unsignedSmallInteger('period_end')->nullable();
            $table->string('period_label', 30);
            $table->string('appointed_by', 30)->default('yayasan_maarif');
            $table->string('photo_path', 255)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_current')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['name', 'period_start']);
            $table->index(['period_start', 'sort_order']);
            $table->index('is_current');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('headmasters');
    }
};

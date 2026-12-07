<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_achievements', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->string('activity', 180);
            $table->string('participant_name', 180)->nullable();
            $table->string('participant_type', 20)->default('siswa');
            $table->string('class_name', 50)->nullable();
            $table->string('category', 20)->default('lainnya');
            $table->string('level', 20)->default('lainnya');
            $table->string('level_raw', 60)->nullable();
            $table->string('rank', 60)->nullable();
            $table->string('rank_group', 20)->nullable();
            $table->string('organizer', 180)->nullable();
            $table->string('notes', 255)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['year', 'sort_order']);
            $table->index(['category', 'level']);
            $table->index(['participant_type', 'is_published']);
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_achievements');
    }
};

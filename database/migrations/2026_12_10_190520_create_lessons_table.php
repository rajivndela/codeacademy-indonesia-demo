<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('lessons')) {
            Schema::create('lessons', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_module_id')->constrained('course_modules')->cascadeOnDelete();
                $table->string('title');
                $table->string('slug');
                $table->text('content')->nullable();
                $table->string('video_url')->nullable();
                $table->unsignedInteger('duration_minutes')->default(0);
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_free')->default(false);
                $table->timestamps();
            });
        } else {
            Schema::table('lessons', function (Blueprint $table) {
                $table->foreign('course_module_id')->references('id')->on('course_modules')->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};

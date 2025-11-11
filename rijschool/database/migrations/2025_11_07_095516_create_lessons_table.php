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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_package_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->text('content')->nullable();
            $table->integer('duration')->default(0); // in minutes
            $table->string('difficulty')->nullable(); // easy, medium, hard
            $table->integer('order')->default(0);
            $table->string('video_url')->nullable();
            $table->boolean('is_free')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};

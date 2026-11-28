<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['website', 'store', 'system'])->index();
            $table->string('industry');
            $table->text('description')->nullable();
            $table->json('tech_stack')->nullable();
            $table->string('desktop_image'); // relative path, e.g. images/projects/x-d.png
            $table->string('mobile_image')->nullable();
            $table->string('live_url')->nullable();
            $table->boolean('is_sample')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

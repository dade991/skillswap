<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category');
            $table->string('subcategory')->nullable();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('color')->default('#3B82F6');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('total_users')->default(0);
            $table->integer('total_swaps')->default(0);
            $table->timestamps();
        });

        Schema::create('user_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('skill_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['offer', 'want']);
            $table->enum('level', ['beginner', 'intermediate', 'expert'])->default('intermediate');
            $table->integer('years_experience')->nullable();
            $table->text('description')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->integer('total_sessions')->default(0);
            $table->float('rating')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'skill_id', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_skills');
        Schema::dropIfExists('skills');
    }
};
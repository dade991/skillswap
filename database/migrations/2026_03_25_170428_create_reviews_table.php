<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('swap_request_id')->constrained()->onDelete('cascade');
            $table->foreignId('skill_session_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('reviewer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('reviewee_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('skill_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('rating');
            $table->integer('communication_rating')->nullable();
            $table->integer('knowledge_rating')->nullable();
            $table->integer('punctuality_rating')->nullable();
            $table->integer('overall_rating')->nullable();
            $table->string('title')->nullable();
            $table->text('comment')->nullable();
            $table->json('tags')->nullable();
            $table->boolean('is_public')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_reported')->default(false);
            $table->text('report_reason')->nullable();
            $table->boolean('is_approved')->default(true);
            $table->integer('helpful_count')->default(0);
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->unique(['swap_request_id', 'reviewer_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};
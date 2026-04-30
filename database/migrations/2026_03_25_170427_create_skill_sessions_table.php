<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('skill_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('swap_request_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', [
                'scheduled',
                'ongoing',
                'completed',
                'cancelled',
                'no_show',
                'rescheduled'
            ])->default('scheduled');
            $table->enum('platform', [
                'zoom',
                'google_meet',
                'microsoft_teams',
                'skype',
                'in_person',
                'other'
            ])->default('zoom');
            $table->string('meeting_link')->nullable();
            $table->string('meeting_id')->nullable();
            $table->string('meeting_password')->nullable();
            $table->timestamp('start_time');
            $table->timestamp('end_time')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->integer('actual_duration_minutes')->nullable();
            $table->text('notes')->nullable();
            $table->text('teacher_notes')->nullable();
            $table->text('student_notes')->nullable();
            $table->json('resources')->nullable();
            $table->json('homework')->nullable();
            $table->boolean('is_paid')->default(false);
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('currency')->default('USD');
            $table->boolean('is_recorded')->default(false);
            $table->string('recording_url')->nullable();
            $table->boolean('teacher_attended')->default(false);
            $table->boolean('student_attended')->default(false);
            $table->integer('teacher_rating')->nullable();
            $table->integer('student_rating')->nullable();
            $table->timestamp('reminded_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('skill_sessions');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('swap_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('requester_skill_id')->constrained('user_skills')->onDelete('cascade');
            $table->foreignId('receiver_skill_id')->constrained('user_skills')->onDelete('cascade');
            $table->string('title');
            $table->text('message')->nullable();
            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
                'cancelled',
                'ongoing',
                'completed',
                'disputed'
            ])->default('pending');
            $table->enum('type', ['swap', 'paid'])->default('swap');
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('currency')->default('USD');
            $table->integer('duration_weeks')->nullable();
            $table->integer('sessions_per_week')->nullable();
            $table->integer('minutes_per_session')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->boolean('requester_completed')->default(false);
            $table->boolean('receiver_completed')->default(false);
            $table->boolean('is_disputed')->default(false);
            $table->text('dispute_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('swap_requests');
    }
};
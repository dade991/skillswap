<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_one')->constrained('users')->onDelete('cascade');
            $table->foreignId('user_two')->constrained('users')->onDelete('cascade');
            $table->foreignId('swap_request_id')->nullable()->constrained()->onDelete('set null');
            $table->string('subject')->nullable();
            $table->enum('status', ['active', 'archived', 'blocked'])->default('active');
            $table->timestamp('last_message_at')->nullable();
            $table->boolean('user_one_read')->default(true);
            $table->boolean('user_two_read')->default(true);
            $table->boolean('user_one_archived')->default(false);
            $table->boolean('user_two_archived')->default(false);
            $table->boolean('user_one_deleted')->default(false);
            $table->boolean('user_two_deleted')->default(false);
            $table->integer('total_messages')->default(0);
            $table->timestamps();

            $table->unique(['user_one', 'user_two']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('conversations');
    }
};
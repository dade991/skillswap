<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('bio')->nullable();
            $table->string('avatar')->nullable();
            $table->string('location')->nullable();
            $table->string('profession')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('twitter')->nullable();
            $table->string('github')->nullable();
            $table->integer('hourly_rate')->nullable();
            $table->string('currency')->default('USD');
            $table->boolean('is_available')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_banned')->default(false);
            $table->boolean('is_admin')->default(false);
            $table->integer('completed_swaps')->default(0);
            $table->integer('total_hours')->default(0);
            $table->float('average_rating')->default(0);
            $table->integer('total_reviews')->default(0);
            $table->string('timezone')->default('UTC');
            $table->string('language')->default('English');
            $table->enum('account_type', ['free', 'premium'])->default('free');
            $table->timestamp('last_active_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'bio', 'avatar', 'location', 'profession',
                'phone', 'website', 'linkedin', 'twitter', 'github',
                'hourly_rate', 'currency', 'is_available', 'is_verified',
                'is_banned', 'is_admin', 'completed_swaps', 'total_hours',
                'average_rating', 'total_reviews', 'timezone', 'language',
                'account_type', 'last_active_at', 'verified_at'
            ]);
            $table->dropSoftDeletes();
        });
    }
};
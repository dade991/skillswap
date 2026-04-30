# SKILLSWAP - COMPLETE CODEBASE
# All files combined for CSS enhancement
# Generated for Laravel 12 + Blade + TailwindCSS CDN + AlpineJS
# ================================================================

================================================================
FILE: database/migrations/xxxx_add_fields_to_users_table.php
================================================================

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


================================================================
FILE: database/migrations/xxxx_create_skills_table.php
================================================================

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


================================================================
FILE: database/migrations/xxxx_create_swap_requests_table.php
================================================================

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
            $table->enum('status', ['pending','accepted','rejected','cancelled','ongoing','completed','disputed'])->default('pending');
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


================================================================
FILE: database/migrations/xxxx_create_skill_sessions_table.php
================================================================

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
            $table->enum('status', ['scheduled','ongoing','completed','cancelled','no_show','rescheduled'])->default('scheduled');
            $table->enum('platform', ['zoom','google_meet','microsoft_teams','skype','in_person','other'])->default('zoom');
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


================================================================
FILE: database/migrations/xxxx_create_reviews_table.php
================================================================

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


================================================================
FILE: database/migrations/xxxx_create_conversations_table.php
================================================================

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


================================================================
FILE: database/migrations/xxxx_create_messages_table.php
================================================================

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('content')->nullable();
            $table->enum('type', ['text','image','file','audio','video','swap_request','session_invite','system'])->default('text');
            $table->string('file_url')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_size')->nullable();
            $table->string('file_type')->nullable();
            $table->boolean('is_read')->default(false);
            $table->boolean('is_edited')->default(false);
            $table->boolean('is_deleted')->default(false);
            $table->boolean('is_reported')->default(false);
            $table->text('report_reason')->nullable();
            $table->json('reactions')->nullable();
            $table->foreignId('reply_to_id')->nullable()->constrained('messages')->onDelete('set null');
            $table->timestamp('read_at')->nullable();
            $table->timestamp('edited_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('messages');
    }
};


================================================================
FILE: database/migrations/xxxx_create_notifications_table.php
================================================================

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('body');
            $table->string('type');
            $table->string('icon')->nullable();
            $table->string('color')->default('#3B82F6');
            $table->json('data')->nullable();
            $table->string('action_url')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};


================================================================
FILE: database/migrations/xxxx_create_reports_table.php
================================================================

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('reported_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['spam','harassment','fake_profile','inappropriate_content','scam','other']);
            $table->string('subject');
            $table->text('description');
            $table->json('evidence')->nullable();
            $table->enum('status', ['pending','investigating','resolved','dismissed'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};


================================================================
FILE: database/migrations/xxxx_create_transactions_table.php
================================================================

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('swap_request_id')->nullable()->constrained()->onDelete('set null');
            $table->string('transaction_id')->unique();
            $table->string('payment_method');
            $table->enum('type', ['payment','refund','withdrawal','commission']);
            $table->enum('status', ['pending','completed','failed','refunded'])->default('pending');
            $table->decimal('amount', 10, 2);
            $table->decimal('commission', 10, 2)->default(0);
            $table->decimal('net_amount', 10, 2);
            $table->string('currency')->default('USD');
            $table->json('metadata')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};


================================================================
FILE: database/migrations/xxxx_create_skill_categories_table.php
================================================================

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('skill_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('color')->default('#3B82F6');
            $table->string('image')->nullable();
            $table->string('banner_image')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('skill_categories')->onDelete('set null');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->integer('total_skills')->default(0);
            $table->integer('total_users')->default(0);
            $table->integer('total_swaps')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('skill_categories');
    }
};


================================================================
FILE: database/migrations/xxxx_create_saved_profiles_table.php
================================================================

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('saved_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('saved_user_id')->constrained('users')->onDelete('cascade');
            $table->string('note')->nullable();
            $table->string('label')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'saved_user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('saved_profiles');
    }
};


================================================================
FILE: database/migrations/xxxx_create_articles_table.php
================================================================

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('skill_category_id')->nullable()->constrained()->onDelete('set null');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('cover_image')->nullable();
            $table->json('tags')->nullable();
            $table->json('attachments')->nullable();
            $table->enum('status', ['draft','published','archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->boolean('allow_comments')->default(true);
            $table->integer('views')->default(0);
            $table->integer('likes')->default(0);
            $table->integer('shares')->default(0);
            $table->integer('comments_count')->default(0);
            $table->string('read_time')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('articles');
    }
};


================================================================
FILE: app/Models/User.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'bio', 'avatar',
        'location', 'profession', 'phone', 'website',
        'linkedin', 'twitter', 'github', 'hourly_rate',
        'currency', 'is_available', 'is_verified', 'is_banned',
        'is_admin', 'completed_swaps', 'total_hours', 'average_rating',
        'total_reviews', 'timezone', 'language', 'account_type',
        'last_active_at', 'verified_at'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_active_at' => 'datetime',
        'verified_at' => 'datetime',
        'is_available' => 'boolean',
        'is_verified' => 'boolean',
        'is_banned' => 'boolean',
        'is_admin' => 'boolean',
    ];

    public function skillsOffered()
    {
        return $this->belongsToMany(Skill::class, 'user_skills')
            ->withPivot('type', 'level', 'years_experience', 'description', 'portfolio_url', 'is_verified', 'total_sessions', 'rating')
            ->wherePivot('type', 'offer')->withTimestamps();
    }

    public function skillsWanted()
    {
        return $this->belongsToMany(Skill::class, 'user_skills')
            ->withPivot('type', 'level', 'description')
            ->wherePivot('type', 'want')->withTimestamps();
    }

    public function sentSwapRequests() { return $this->hasMany(SwapRequest::class, 'requester_id'); }
    public function receivedSwapRequests() { return $this->hasMany(SwapRequest::class, 'receiver_id'); }
    public function sessionsAsTeacher() { return $this->hasMany(SkillSession::class, 'teacher_id'); }
    public function sessionsAsStudent() { return $this->hasMany(SkillSession::class, 'student_id'); }
    public function reviewsReceived() { return $this->hasMany(Review::class, 'reviewee_id'); }
    public function reviewsGiven() { return $this->hasMany(Review::class, 'reviewer_id'); }
    public function notifications() { return $this->hasMany(Notification::class); }
    public function savedProfiles() { return $this->hasMany(SavedProfile::class); }
    public function articles() { return $this->hasMany(Article::class); }
    public function transactions() { return $this->hasMany(Transaction::class); }
    public function reportsMade() { return $this->hasMany(Report::class, 'reporter_id'); }
    public function reportsReceived() { return $this->hasMany(Report::class, 'reported_id'); }

    public function conversations()
    {
        return Conversation::where('user_one', $this->id)->orWhere('user_two', $this->id);
    }

    public function updateAverageRating()
    {
        $this->update([
            'average_rating' => round($this->reviewsReceived()->avg('rating') ?? 0, 1),
            'total_reviews' => $this->reviewsReceived()->count()
        ]);
    }

    public function isOnline()
    {
        return $this->last_active_at && $this->last_active_at->diffInMinutes(now()) < 5;
    }

    public function getAvatarUrlAttribute()
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=0d9488&color=fff';
    }
}


================================================================
FILE: app/Models/Skill.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'category', 'subcategory', 'description', 'icon', 'color', 'is_active', 'is_featured', 'total_users', 'total_swaps'];

    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean'];

    public function usersWhoOffer()
    {
        return $this->belongsToMany(User::class, 'user_skills')
            ->wherePivot('type', 'offer')
            ->withPivot('level', 'years_experience', 'description', 'portfolio_url', 'is_verified', 'rating')
            ->withTimestamps();
    }

    public function usersWhoWant()
    {
        return $this->belongsToMany(User::class, 'user_skills')
            ->wherePivot('type', 'want')
            ->withPivot('level', 'description')
            ->withTimestamps();
    }

    public function skillCategory() { return $this->belongsTo(SkillCategory::class); }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($skill) {
            $skill->slug = str()->slug($skill->name);
        });
    }
}


================================================================
FILE: app/Models/UserSkill.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSkill extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'skill_id', 'type', 'level', 'years_experience', 'description', 'portfolio_url', 'is_verified', 'total_sessions', 'rating'];
    protected $casts = ['is_verified' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
    public function skill() { return $this->belongsTo(Skill::class); }
}


================================================================
FILE: app/Models/SwapRequest.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SwapRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requester_id', 'receiver_id', 'requester_skill_id', 'receiver_skill_id',
        'title', 'message', 'status', 'type', 'amount', 'currency',
        'duration_weeks', 'sessions_per_week', 'minutes_per_session',
        'scheduled_at', 'accepted_at', 'completed_at', 'cancelled_at',
        'cancellation_reason', 'requester_completed', 'receiver_completed',
        'is_disputed', 'dispute_reason'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime', 'accepted_at' => 'datetime',
        'completed_at' => 'datetime', 'cancelled_at' => 'datetime',
        'requester_completed' => 'boolean', 'receiver_completed' => 'boolean',
        'is_disputed' => 'boolean',
    ];

    public function requester() { return $this->belongsTo(User::class, 'requester_id'); }
    public function receiver() { return $this->belongsTo(User::class, 'receiver_id'); }
    public function requesterSkill() { return $this->belongsTo(UserSkill::class, 'requester_skill_id'); }
    public function receiverSkill() { return $this->belongsTo(UserSkill::class, 'receiver_skill_id'); }
    public function sessions() { return $this->hasMany(SkillSession::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function conversation() { return $this->hasOne(Conversation::class); }
    public function transaction() { return $this->hasOne(Transaction::class); }

    public function accept()
    {
        $this->update(['status' => 'accepted', 'accepted_at' => now()]);
        Conversation::firstOrCreate([
            'user_one' => min($this->requester_id, $this->receiver_id),
            'user_two' => max($this->requester_id, $this->receiver_id),
        ], ['swap_request_id' => $this->id]);
    }

    public function complete()
    {
        $this->update(['status' => 'completed', 'completed_at' => now()]);
        $this->requester->increment('completed_swaps');
        $this->receiver->increment('completed_swaps');
    }

    public function cancel($reason = null)
    {
        $this->update(['status' => 'cancelled', 'cancelled_at' => now(), 'cancellation_reason' => $reason]);
    }
}


================================================================
FILE: app/Models/SkillSession.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'swap_request_id', 'teacher_id', 'student_id', 'title', 'description',
        'status', 'platform', 'meeting_link', 'meeting_id', 'meeting_password',
        'start_time', 'end_time', 'duration_minutes', 'actual_duration_minutes',
        'notes', 'teacher_notes', 'student_notes', 'resources', 'homework',
        'is_paid', 'amount', 'currency', 'is_recorded', 'recording_url',
        'teacher_attended', 'student_attended', 'teacher_rating', 'student_rating',
        'reminded_at', 'cancelled_at', 'cancellation_reason'
    ];

    protected $casts = [
        'start_time' => 'datetime', 'end_time' => 'datetime',
        'reminded_at' => 'datetime', 'cancelled_at' => 'datetime',
        'resources' => 'array', 'homework' => 'array',
        'is_paid' => 'boolean', 'is_recorded' => 'boolean',
        'teacher_attended' => 'boolean', 'student_attended' => 'boolean',
    ];

    public function swapRequest() { return $this->belongsTo(SwapRequest::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function student() { return $this->belongsTo(User::class, 'student_id'); }
    public function review() { return $this->hasOne(Review::class); }

    public function isUpcoming() { return $this->start_time->isFuture() && $this->status === 'scheduled'; }

    public function cancel($reason = null)
    {
        $this->update(['status' => 'cancelled', 'cancelled_at' => now(), 'cancellation_reason' => $reason]);
    }

    public function complete($actualDuration = null)
    {
        $this->update([
            'status' => 'completed', 'end_time' => now(),
            'actual_duration_minutes' => $actualDuration ?? $this->duration_minutes,
            'teacher_attended' => true, 'student_attended' => true,
        ]);
        $this->teacher->increment('total_hours', ($actualDuration ?? $this->duration_minutes) / 60);
    }
}


================================================================
FILE: app/Models/Review.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'swap_request_id', 'skill_session_id', 'reviewer_id', 'reviewee_id',
        'skill_id', 'rating', 'communication_rating', 'knowledge_rating',
        'punctuality_rating', 'overall_rating', 'title', 'comment', 'tags',
        'is_public', 'is_featured', 'is_reported', 'report_reason',
        'is_approved', 'helpful_count', 'approved_at'
    ];

    protected $casts = [
        'tags' => 'array', 'is_public' => 'boolean', 'is_featured' => 'boolean',
        'is_reported' => 'boolean', 'is_approved' => 'boolean', 'approved_at' => 'datetime',
    ];

    public function swapRequest() { return $this->belongsTo(SwapRequest::class); }
    public function skillSession() { return $this->belongsTo(SkillSession::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewer_id'); }
    public function reviewee() { return $this->belongsTo(User::class, 'reviewee_id'); }
    public function skill() { return $this->belongsTo(Skill::class); }

    public function getStarsAttribute()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}


================================================================
FILE: app/Models/Conversation.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_one', 'user_two', 'swap_request_id', 'subject', 'status',
        'last_message_at', 'user_one_read', 'user_two_read',
        'user_one_archived', 'user_two_archived', 'user_one_deleted',
        'user_two_deleted', 'total_messages'
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'user_one_read' => 'boolean', 'user_two_read' => 'boolean',
        'user_one_archived' => 'boolean', 'user_two_archived' => 'boolean',
        'user_one_deleted' => 'boolean', 'user_two_deleted' => 'boolean',
    ];

    public function userOne() { return $this->belongsTo(User::class, 'user_one'); }
    public function userTwo() { return $this->belongsTo(User::class, 'user_two'); }
    public function swapRequest() { return $this->belongsTo(SwapRequest::class); }
    public function messages() { return $this->hasMany(Message::class)->orderBy('created_at', 'asc'); }
    public function lastMessage() { return $this->hasOne(Message::class)->latestOfMany(); }

    public function getOtherUser($userId)
    {
        return $this->user_one === $userId ? $this->userTwo : $this->userOne;
    }

    public function hasUnreadMessages($userId)
    {
        return $this->user_one === $userId ? !$this->user_one_read : !$this->user_two_read;
    }

    public function markAsRead($userId)
    {
        if ($this->user_one === $userId) $this->update(['user_one_read' => true]);
        else $this->update(['user_two_read' => true]);
    }

    public function sendMessage($userId, $content, $type = 'text')
    {
        $message = $this->messages()->create(['user_id' => $userId, 'content' => $content, 'type' => $type]);
        $this->update([
            'last_message_at' => now(),
            'total_messages' => $this->total_messages + 1,
            'user_one_read' => $this->user_one === $userId,
            'user_two_read' => $this->user_two === $userId,
        ]);
        return $message;
    }
}


================================================================
FILE: app/Models/Message.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id', 'user_id', 'content', 'type',
        'file_url', 'file_name', 'file_size', 'file_type',
        'is_read', 'is_edited', 'is_deleted', 'is_reported',
        'report_reason', 'reactions', 'reply_to_id',
        'read_at', 'edited_at', 'deleted_at'
    ];

    protected $casts = [
        'is_read' => 'boolean', 'is_edited' => 'boolean',
        'is_deleted' => 'boolean', 'is_reported' => 'boolean',
        'reactions' => 'array', 'read_at' => 'datetime',
        'edited_at' => 'datetime', 'deleted_at' => 'datetime',
    ];

    public function conversation() { return $this->belongsTo(Conversation::class); }
    public function sender() { return $this->belongsTo(User::class, 'user_id'); }
    public function replyTo() { return $this->belongsTo(Message::class, 'reply_to_id'); }
    public function replies() { return $this->hasMany(Message::class, 'reply_to_id'); }

    public function markAsRead() { $this->update(['is_read' => true, 'read_at' => now()]); }
    public function editMessage($content) { $this->update(['content' => $content, 'is_edited' => true, 'edited_at' => now()]); }
    public function deleteMessage() { $this->update(['is_deleted' => true, 'content' => 'This message was deleted', 'deleted_at' => now()]); }

    public function addReaction($userId, $emoji)
    {
        $reactions = $this->reactions ?? [];
        $reactions[$userId] = $emoji;
        $this->update(['reactions' => $reactions]);
    }

    public function removeReaction($userId)
    {
        $reactions = $this->reactions ?? [];
        unset($reactions[$userId]);
        $this->update(['reactions' => $reactions]);
    }
}


================================================================
FILE: app/Models/Notification.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'body', 'type', 'icon', 'color', 'data', 'action_url', 'is_read', 'read_at'];
    protected $casts = ['data' => 'array', 'is_read' => 'boolean', 'read_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function markAsRead() { $this->update(['is_read' => true, 'read_at' => now()]); }

    public static function send($userId, $title, $body, $type, $data = [], $actionUrl = null)
    {
        return self::create([
            'user_id' => $userId, 'title' => $title, 'body' => $body, 'type' => $type,
            'data' => $data, 'action_url' => $actionUrl,
            'icon' => self::getIcon($type), 'color' => self::getColor($type),
        ]);
    }

    private static function getIcon($type)
    {
        return match($type) {
            'swap_request' => '🔄', 'swap_accepted' => '✅', 'swap_rejected' => '❌',
            'swap_completed' => '🎉', 'new_message' => '💬', 'new_review' => '⭐',
            'session_reminder' => '📅', 'payment' => '💰', default => '🔔'
        };
    }

    private static function getColor($type)
    {
        return match($type) {
            'swap_request' => '#3B82F6', 'swap_accepted' => '#10B981', 'swap_rejected' => '#EF4444',
            'swap_completed' => '#8B5CF6', 'new_message' => '#F59E0B', 'new_review' => '#F59E0B',
            'session_reminder' => '#3B82F6', 'payment' => '#10B981', default => '#6B7280'
        };
    }
}


================================================================
FILE: app/Models/Report.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = ['reporter_id', 'reported_id', 'type', 'subject', 'description', 'evidence', 'status', 'admin_notes', 'resolved_by', 'resolved_at'];
    protected $casts = ['evidence' => 'array', 'resolved_at' => 'datetime'];

    public function reporter() { return $this->belongsTo(User::class, 'reporter_id'); }
    public function reported() { return $this->belongsTo(User::class, 'reported_id'); }
    public function resolvedBy() { return $this->belongsTo(User::class, 'resolved_by'); }

    public function resolve($adminId, $notes = null) { $this->update(['status' => 'resolved', 'resolved_by' => $adminId, 'resolved_at' => now(), 'admin_notes' => $notes]); }
    public function dismiss($adminId, $notes = null) { $this->update(['status' => 'dismissed', 'resolved_by' => $adminId, 'resolved_at' => now(), 'admin_notes' => $notes]); }
}


================================================================
FILE: app/Models/Transaction.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'swap_request_id', 'transaction_id', 'payment_method', 'type', 'status', 'amount', 'commission', 'net_amount', 'currency', 'metadata', 'completed_at'];
    protected $casts = ['metadata' => 'array', 'completed_at' => 'datetime', 'amount' => 'decimal:2', 'commission' => 'decimal:2', 'net_amount' => 'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function swapRequest() { return $this->belongsTo(SwapRequest::class); }

    public static function boot()
    {
        parent::boot();
        static::creating(fn($t) => $t->transaction_id = 'TXN-' . strtoupper(Str::random(12)));
    }

    public function complete() { $this->update(['status' => 'completed', 'completed_at' => now()]); }
}


================================================================
FILE: app/Models/SkillCategory.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'icon', 'color', 'image', 'banner_image', 'parent_id', 'is_active', 'is_featured', 'sort_order', 'total_skills', 'total_users', 'total_swaps', 'meta_title', 'meta_description'];
    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean'];

    public function skills() { return $this->hasMany(Skill::class); }
    public function parent() { return $this->belongsTo(SkillCategory::class, 'parent_id'); }
    public function children() { return $this->hasMany(SkillCategory::class, 'parent_id'); }
    public function articles() { return $this->hasMany(Article::class); }

    public static function boot()
    {
        parent::boot();
        static::creating(fn($c) => $c->slug = str()->slug($c->name));
    }
}


================================================================
FILE: app/Models/SavedProfile.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedProfile extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'saved_user_id', 'note', 'label'];

    public function user() { return $this->belongsTo(User::class); }
    public function savedUser() { return $this->belongsTo(User::class, 'saved_user_id'); }
}


================================================================
FILE: app/Models/Article.php
================================================================

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'skill_category_id', 'title', 'slug', 'excerpt', 'content', 'cover_image', 'tags', 'attachments', 'status', 'is_featured', 'is_approved', 'allow_comments', 'views', 'likes', 'shares', 'comments_count', 'read_time', 'meta_title', 'meta_description', 'published_at'];
    protected $casts = ['tags' => 'array', 'attachments' => 'array', 'is_featured' => 'boolean', 'is_approved' => 'boolean', 'allow_comments' => 'boolean', 'published_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(SkillCategory::class, 'skill_category_id'); }
}


================================================================
FILE: app/Http/Middleware/AdminMiddleware.php
================================================================

<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admins only.');
        }
        return $next($request);
    }
}


================================================================
FILE: bootstrap/app.php - ADD THIS INSIDE withMiddleware
================================================================

$middleware->alias([
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
]);


================================================================
FILE: app/Http/Controllers/HomeController.php
================================================================

<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SwapRequest;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredUsers = User::where('is_available', true)->where('is_banned', false)
            ->with('skillsOffered')->orderBy('average_rating', 'desc')->limit(8)->get();
        $popularSkills = Skill::where('is_active', true)->withCount('usersWhoOffer')
            ->orderBy('users_who_offer_count', 'desc')->limit(12)->get();
        $featuredCategories = SkillCategory::where('is_active', true)->where('is_featured', true)
            ->orderBy('sort_order')->limit(8)->get();
        $totalUsers = User::where('is_banned', false)->count();
        $totalSwaps = SwapRequest::where('status', 'completed')->count();
        $totalSkills = Skill::where('is_active', true)->count();
        return view('home', compact('featuredUsers', 'popularSkills', 'featuredCategories', 'totalUsers', 'totalSwaps', 'totalSkills'));
    }

    public function search(Request $request)
    {
        $query = User::where('is_available', true)->where('is_banned', false);
        if ($request->filled('skill')) {
            $query->whereHas('skillsOffered', fn($q) => $q->where('skills.name', 'like', '%' . $request->skill . '%'));
        }
        if ($request->filled('category')) {
            $query->whereHas('skillsOffered', fn($q) => $q->where('skills.category', $request->category));
        }
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->filled('level')) {
            $query->whereHas('skillsOffered', fn($q) => $q->wherePivot('level', $request->level));
        }
        if ($request->filled('sort')) {
            match($request->sort) {
                'rating' => $query->orderBy('average_rating', 'desc'),
                'swaps'  => $query->orderBy('completed_swaps', 'desc'),
                'newest' => $query->orderBy('created_at', 'desc'),
                default  => $query->orderBy('average_rating', 'desc')
            };
        }
        $users = $query->with('skillsOffered')->paginate(12);
        $categories = SkillCategory::where('is_active', true)->get();
        return view('search', compact('users', 'categories'));
    }

    public function about()   { return view('about'); }
    public function contact() { return view('contact'); }
    public function privacy() { return view('privacy'); }
    public function terms()   { return view('terms'); }
}


================================================================
FILE: app/Http/Controllers/ProfileController.php
================================================================

<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show($id)
    {
        $user = User::with(['skillsOffered', 'skillsWanted', 'reviewsReceived.reviewer', 'sessionsAsTeacher'])
            ->where('is_banned', false)->findOrFail($id);
        $isSaved = Auth::check() ? Auth::user()->savedProfiles()->where('saved_user_id', $id)->exists() : false;
        $canSwap = Auth::check() && Auth::id() !== $user->id;
        return view('profile.show', compact('user', 'isSaved', 'canSwap'));
    }

    public function edit()
    {
        $user = Auth::user()->load(['skillsOffered', 'skillsWanted']);
        $allSkills = Skill::where('is_active', true)->orderBy('name')->get();
        return view('profile.edit', compact('user', 'allSkills'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'profession' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',
            'hourly_rate' => 'nullable|numeric|min:0',
            'timezone' => 'nullable|string',
            'language' => 'nullable|string',
            'is_available' => 'boolean',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        $validated['is_available'] = $request->boolean('is_available');
        $user->update($validated);
        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate(['current_password' => 'required', 'password' => 'required|min:8|confirmed']);
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        Auth::user()->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password updated successfully!');
    }

    public function updateSkills(Request $request)
    {
        $user = Auth::user();
        $offeredSkills = [];
        foreach ($request->skills_offered ?? [] as $skillData) {
            $skill = Skill::firstOrCreate(['name' => $skillData['name']], ['slug' => str()->slug($skillData['name']), 'category' => 'General']);
            $offeredSkills[$skill->id] = ['type' => 'offer', 'level' => $skillData['level'], 'years_experience' => $skillData['years_experience'] ?? null, 'description' => $skillData['description'] ?? null];
        }
        $user->skillsOffered()->sync($offeredSkills);

        $wantedSkills = [];
        foreach ($request->skills_wanted ?? [] as $skillData) {
            $skill = Skill::firstOrCreate(['name' => $skillData['name']], ['slug' => str()->slug($skillData['name']), 'category' => 'General']);
            $wantedSkills[$skill->id] = ['type' => 'want', 'level' => $skillData['level']];
        }
        $user->skillsWanted()->sync($wantedSkills);
        return redirect()->route('profile.edit')->with('success', 'Skills updated successfully!');
    }

    public function saveProfile($id)
    {
        $user = Auth::user();
        $existing = $user->savedProfiles()->where('saved_user_id', $id)->first();
        if ($existing) { $existing->delete(); return response()->json(['saved' => false]); }
        $user->savedProfiles()->create(['saved_user_id' => $id]);
        return response()->json(['saved' => true]);
    }

    public function savedProfiles()
    {
        $saved = Auth::user()->savedProfiles()->with('savedUser.skillsOffered')->paginate(12);
        return view('profile.saved', compact('saved'));
    }

    public function deleteAccount(Request $request)
    {
        $request->validate(['password' => 'required']);
        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors(['password' => 'Password is incorrect.']);
        }
        Auth::user()->delete();
        Auth::logout();
        return redirect()->route('home')->with('success', 'Your account has been deleted.');
    }
}


================================================================
FILE: app/Http/Controllers/SwapController.php
================================================================

<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SwapRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SwapController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $user = Auth::user();
        $sentRequests = $user->sentSwapRequests()->with(['receiver', 'requesterSkill.skill', 'receiverSkill.skill'])->latest()->paginate(10);
        $receivedRequests = $user->receivedSwapRequests()->with(['requester', 'requesterSkill.skill', 'receiverSkill.skill'])->latest()->paginate(10);
        $activeSwaps = SwapRequest::where(fn($q) => $q->where('requester_id', $user->id)->orWhere('receiver_id', $user->id))
            ->where('status', 'accepted')->with(['requester', 'receiver'])->get();
        return view('swaps.index', compact('sentRequests', 'receivedRequests', 'activeSwaps'));
    }

    public function create($userId)
    {
        $receiver = User::with(['skillsOffered', 'skillsWanted'])->findOrFail($userId);
        $currentUser = Auth::user()->load(['skillsOffered', 'skillsWanted']);
        if ($receiver->id === Auth::id()) return redirect()->back()->with('error', 'You cannot swap with yourself.');
        return view('swaps.create', compact('receiver', 'currentUser'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'requester_skill_id' => 'required|exists:user_skills,id',
            'receiver_skill_id' => 'required|exists:user_skills,id',
            'title' => 'required|string|max:255',
            'message' => 'nullable|string|max:1000',
            'type' => 'required|in:swap,paid',
            'amount' => 'nullable|required_if:type,paid|numeric|min:1',
            'duration_weeks' => 'nullable|integer|min:1|max:52',
            'sessions_per_week' => 'nullable|integer|min:1|max:7',
            'minutes_per_session' => 'nullable|integer|min:15|max:480',
            'scheduled_at' => 'nullable|date|after:now',
        ]);
        $validated['requester_id'] = Auth::id();
        $validated['status'] = 'pending';
        $swap = SwapRequest::create($validated);
        Notification::send($validated['receiver_id'], 'New Swap Request!', Auth::user()->name . ' wants to swap skills with you.', 'swap_request', ['swap_id' => $swap->id], route('swaps.show', $swap));
        return redirect()->route('swaps.show', $swap)->with('success', 'Swap request sent successfully!');
    }

    public function show(SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);
        $swapRequest->load(['requester', 'receiver', 'requesterSkill.skill', 'receiverSkill.skill', 'sessions', 'reviews']);
        return view('swaps.show', compact('swapRequest'));
    }

    public function respond(Request $request, SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);
        $request->validate(['status' => 'required|in:accepted,rejected']);
        if ($request->status === 'accepted') {
            $swapRequest->accept();
            Notification::send($swapRequest->requester_id, 'Swap Request Accepted!', $swapRequest->receiver->name . ' accepted your swap request.', 'swap_accepted', ['swap_id' => $swapRequest->id], route('swaps.show', $swapRequest));
            return redirect()->route('swaps.show', $swapRequest)->with('success', 'Swap accepted!');
        }
        $swapRequest->update(['status' => 'rejected']);
        return redirect()->route('swaps.index')->with('info', 'Swap request rejected.');
    }

    public function complete(SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);
        $userId = Auth::id();
        if ($swapRequest->requester_id === $userId) $swapRequest->update(['requester_completed' => true]);
        else $swapRequest->update(['receiver_completed' => true]);
        if ($swapRequest->fresh()->requester_completed && $swapRequest->fresh()->receiver_completed) {
            $swapRequest->complete();
            Notification::send($swapRequest->requester_id, 'Swap Completed! 🎉', 'Your swap is complete. Leave a review!', 'swap_completed', ['swap_id' => $swapRequest->id], route('reviews.create', $swapRequest));
            Notification::send($swapRequest->receiver_id, 'Swap Completed! 🎉', 'Your swap is complete. Leave a review!', 'swap_completed', ['swap_id' => $swapRequest->id], route('reviews.create', $swapRequest));
        }
        return redirect()->route('swaps.show', $swapRequest)->with('success', 'Marked as complete!');
    }

    public function cancel(Request $request, SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);
        $swapRequest->cancel($request->reason);
        return redirect()->route('swaps.index')->with('info', 'Swap cancelled.');
    }

    public function dispute(Request $request, SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);
        $request->validate(['dispute_reason' => 'required|string|max:1000']);
        $swapRequest->update(['is_disputed' => true, 'dispute_reason' => $request->dispute_reason]);
        return redirect()->route('swaps.show', $swapRequest)->with('warning', 'Dispute submitted. Admin will review within 24 hours.');
    }

    private function authorizeSwap(SwapRequest $swapRequest)
    {
        if (Auth::id() !== $swapRequest->requester_id && Auth::id() !== $swapRequest->receiver_id) abort(403);
    }
}


================================================================
FILE: app/Http/Controllers/SessionController.php
================================================================

<?php
namespace App\Http\Controllers;

use App\Models\SkillSession;
use App\Models\SwapRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $user = Auth::user();
        $upcomingSessions = SkillSession::where(fn($q) => $q->where('teacher_id', $user->id)->orWhere('student_id', $user->id))
            ->where('status', 'scheduled')->where('start_time', '>', now())
            ->with(['teacher', 'student', 'swapRequest'])->orderBy('start_time')->get();
        $pastSessions = SkillSession::where(fn($q) => $q->where('teacher_id', $user->id)->orWhere('student_id', $user->id))
            ->where('status', 'completed')->with(['teacher', 'student'])->orderBy('start_time', 'desc')->paginate(10);
        return view('sessions.index', compact('upcomingSessions', 'pastSessions'));
    }

    public function create(SwapRequest $swapRequest)
    {
        if ($swapRequest->status !== 'accepted') return redirect()->back()->with('error', 'Swap must be accepted first.');
        if (Auth::id() !== $swapRequest->requester_id && Auth::id() !== $swapRequest->receiver_id) abort(403);
        return view('sessions.create', compact('swapRequest'));
    }

    public function store(Request $request, SwapRequest $swapRequest)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'platform' => 'required|in:zoom,google_meet,microsoft_teams,skype,in_person,other',
            'meeting_link' => 'nullable|url',
            'meeting_id' => 'nullable|string|max:100',
            'meeting_password' => 'nullable|string|max:100',
            'start_time' => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15|max:480',
        ]);
        $session = SkillSession::create([
            'swap_request_id' => $swapRequest->id,
            'teacher_id' => $swapRequest->requester_id,
            'student_id' => $swapRequest->receiver_id,
            'status' => 'scheduled',
            ...$request->only(['title', 'description', 'platform', 'meeting_link', 'meeting_id', 'meeting_password', 'start_time', 'duration_minutes'])
        ]);
        Notification::send($swapRequest->receiver_id, 'Session Scheduled! 📅', 'A session has been scheduled for ' . $session->start_time->format('M d, Y h:i A'), 'session_reminder', ['session_id' => $session->id], route('sessions.show', $session));
        Notification::send($swapRequest->requester_id, 'Session Scheduled! 📅', 'A session has been scheduled for ' . $session->start_time->format('M d, Y h:i A'), 'session_reminder', ['session_id' => $session->id], route('sessions.show', $session));
        return redirect()->route('sessions.show', $session)->with('success', 'Session scheduled successfully!');
    }

    public function show(SkillSession $session)
    {
        if (Auth::id() !== $session->teacher_id && Auth::id() !== $session->student_id) abort(403);
        $session->load(['teacher', 'student', 'swapRequest', 'review']);
        return view('sessions.show', compact('session'));
    }

    public function complete(Request $request, SkillSession $session)
    {
        if (Auth::id() !== $session->teacher_id && Auth::id() !== $session->student_id) abort(403);
        $session->complete($request->actual_duration_minutes);
        if ($request->notes) {
            $field = Auth::id() === $session->teacher_id ? 'teacher_notes' : 'student_notes';
            $session->update([$field => $request->notes]);
        }
        return redirect()->route('sessions.show', $session)->with('success', 'Session marked as completed!');
    }

    public function cancel(Request $request, SkillSession $session)
    {
        if (Auth::id() !== $session->teacher_id && Auth::id() !== $session->student_id) abort(403);
        $session->cancel($request->reason);
        return redirect()->route('sessions.index')->with('info', 'Session cancelled.');
    }

    public function reschedule(Request $request, SkillSession $session)
    {
        if (Auth::id() !== $session->teacher_id && Auth::id() !== $session->student_id) abort(403);
        $request->validate(['start_time' => 'required|date|after:now', 'duration_minutes' => 'required|integer|min:15|max:480']);
        $session->update(['start_time' => $request->start_time, 'duration_minutes' => $request->duration_minutes, 'status' => 'rescheduled']);
        return redirect()->route('sessions.show', $session)->with('success', 'Session rescheduled!');
    }
}


================================================================
FILE: app/Http/Controllers/ReviewController.php
================================================================

<?php
namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\SwapRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function create(SwapRequest $swapRequest)
    {
        if ($swapRequest->status !== 'completed') return redirect()->route('swaps.show', $swapRequest)->with('error', 'You can only review completed swaps.');
        if (Auth::id() !== $swapRequest->requester_id && Auth::id() !== $swapRequest->receiver_id) abort(403);
        if (Review::where('swap_request_id', $swapRequest->id)->where('reviewer_id', Auth::id())->exists()) return redirect()->route('swaps.show', $swapRequest)->with('error', 'Already reviewed.');
        $reviewee = Auth::id() === $swapRequest->requester_id ? $swapRequest->receiver : $swapRequest->requester;
        return view('reviews.create', compact('swapRequest', 'reviewee'));
    }

    public function store(Request $request, SwapRequest $swapRequest)
    {
        $request->validate(['rating' => 'required|integer|min:1|max:5', 'communication_rating' => 'nullable|integer|min:1|max:5', 'knowledge_rating' => 'nullable|integer|min:1|max:5', 'punctuality_rating' => 'nullable|integer|min:1|max:5', 'title' => 'nullable|string|max:255', 'comment' => 'nullable|string|max:1000', 'tags' => 'nullable|array']);
        $revieweeId = Auth::id() === $swapRequest->requester_id ? $swapRequest->receiver_id : $swapRequest->requester_id;
        $review = Review::create(['swap_request_id' => $swapRequest->id, 'reviewer_id' => Auth::id(), 'reviewee_id' => $revieweeId, ...$request->only(['rating', 'communication_rating', 'knowledge_rating', 'punctuality_rating', 'title', 'comment', 'tags'])]);
        $review->reviewee->updateAverageRating();
        Notification::send($revieweeId, 'New Review! ⭐', Auth::user()->name . ' left you a ' . $request->rating . '-star review.', 'new_review', ['review_id' => $review->id], route('profile.show', $revieweeId));
        return redirect()->route('profile.show', $revieweeId)->with('success', 'Review submitted!');
    }

    public function index()
    {
        $reviews = Review::where('reviewee_id', Auth::id())->where('is_public', true)->with('reviewer')->latest()->paginate(10);
        return view('reviews.index', compact('reviews'));
    }

    public function report(Request $request, Review $review)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        $review->update(['is_reported' => true, 'report_reason' => $request->reason]);
        return response()->json(['success' => true]);
    }

    public function markHelpful(Review $review)
    {
        $review->increment('helpful_count');
        return response()->json(['success' => true, 'count' => $review->fresh()->helpful_count]);
    }
}


================================================================
FILE: app/Http/Controllers/MessageController.php
================================================================

<?php
namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $conversations = Conversation::where('user_one', Auth::id())->orWhere('user_two', Auth::id())
            ->where('status', 'active')->with(['userOne', 'userTwo', 'lastMessage'])
            ->orderBy('last_message_at', 'desc')->paginate(20);
        return view('messages.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);
        $conversation->markAsRead(Auth::id());
        $messages = $conversation->messages()->with(['sender', 'replyTo.sender'])->paginate(50);
        $otherUser = $conversation->getOtherUser(Auth::id());
        return view('messages.show', compact('conversation', 'messages', 'otherUser'));
    }

    public function store(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($conversation);
        $request->validate(['content' => 'required_without:file|nullable|string|max:5000', 'file' => 'nullable|file|max:10240', 'type' => 'nullable|in:text,image,file,audio', 'reply_to_id' => 'nullable|exists:messages,id']);
        $data = ['user_id' => Auth::id(), 'type' => $request->type ?? 'text', 'content' => $request->content, 'reply_to_id' => $request->reply_to_id];
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_url'] = $file->store('messages', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
            $data['file_type'] = $file->getMimeType();
            $data['type'] = str_contains($file->getMimeType(), 'image') ? 'image' : 'file';
        }
        $message = $conversation->sendMessage(Auth::id(), $request->content, $data['type']);
        $message->update($data);
        $otherUser = $conversation->getOtherUser(Auth::id());
        Notification::send($otherUser->id, 'New Message', Auth::user()->name . ': ' . substr($request->content ?? 'Sent a file', 0, 50), 'new_message', ['conversation_id' => $conversation->id], route('messages.show', $conversation));
        if ($request->expectsJson()) return response()->json(['message' => $message->load('sender'), 'success' => true]);
        return redirect()->route('messages.show', $conversation);
    }

    public function react(Request $request, Message $message)
    {
        $request->validate(['emoji' => 'required|string|max:10']);
        $message->addReaction(Auth::id(), $request->emoji);
        return response()->json(['success' => true, 'reactions' => $message->fresh()->reactions]);
    }

    public function edit(Request $request, Message $message)
    {
        if ($message->user_id !== Auth::id()) abort(403);
        $request->validate(['content' => 'required|string|max:5000']);
        $message->editMessage($request->content);
        return response()->json(['success' => true]);
    }

    public function destroy(Message $message)
    {
        if ($message->user_id !== Auth::id()) abort(403);
        $message->deleteMessage();
        return response()->json(['success' => true]);
    }

    public function archive(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);
        $userId = Auth::id();
        if ($conversation->user_one === $userId) $conversation->update(['user_one_archived' => true]);
        else $conversation->update(['user_two_archived' => true]);
        return redirect()->route('messages.index')->with('success', 'Conversation archived.');
    }

    private function authorizeConversation(Conversation $conversation)
    {
        if (Auth::id() !== $conversation->user_one && Auth::id() !== $conversation->user_two) abort(403);
    }
}


================================================================
FILE: app/Http/Controllers/NotificationController.php
================================================================

<?php
namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        Notification::where('user_id', Auth::id())->findOrFail($id)->markAsRead();
        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())->where('is_read', false)->update(['is_read' => true, 'read_at' => now()]);
        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function destroy($id)
    {
        Notification::where('user_id', Auth::id())->findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function destroyAll()
    {
        Notification::where('user_id', Auth::id())->delete();
        return redirect()->back()->with('success', 'All notifications cleared.');
    }

    public function unreadCount()
    {
        return response()->json(['count' => Notification::where('user_id', Auth::id())->where('is_read', false)->count()]);
    }

    public function latest()
    {
        return response()->json(['notifications' => Notification::where('user_id', Auth::id())->latest()->limit(5)->get()]);
    }
}


================================================================
FILE: app/Http/Controllers/Admin/AdminController.php
================================================================

<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SwapRequest;
use App\Models\SkillSession;
use App\Models\Review;
use App\Models\Report;
use App\Models\Transaction;
use App\Models\Skill;
use App\Models\Notification;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct() { $this->middleware(['auth', 'admin']); }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'total_swaps' => SwapRequest::count(),
            'completed_swaps' => SwapRequest::where('status', 'completed')->count(),
            'pending_swaps' => SwapRequest::where('status', 'pending')->count(),
            'total_sessions' => SkillSession::count(),
            'total_reviews' => Review::count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
            'total_revenue' => Transaction::where('type', 'commission')->where('status', 'completed')->sum('amount'),
            'revenue_today' => Transaction::where('type', 'commission')->where('status', 'completed')->whereDate('created_at', today())->sum('amount'),
        ];
        $recentUsers = User::latest()->limit(5)->get();
        $recentSwaps = SwapRequest::with(['requester', 'receiver'])->latest()->limit(5)->get();
        $pendingReports = Report::where('status', 'pending')->with(['reporter', 'reported'])->latest()->limit(5)->get();
        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentSwaps', 'pendingReports'));
    }

    public function users(Request $request)
    {
        $query = User::withTrashed();
        if ($request->filled('search')) $query->where('name', 'like', '%'.$request->search.'%')->orWhere('email', 'like', '%'.$request->search.'%');
        if ($request->filled('status')) {
            match($request->status) {
                'banned' => $query->where('is_banned', true),
                'verified' => $query->where('is_verified', true),
                'deleted' => $query->onlyTrashed(),
                'premium' => $query->where('account_type', 'premium'),
                default => null
            };
        }
        return view('admin.users.index', ['users' => $query->latest()->paginate(20)]);
    }

    public function banUser(Request $request, User $user)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        $user->update(['is_banned' => true]);
        Notification::send($user->id, 'Account Suspended', 'Reason: ' . $request->reason, 'system');
        return redirect()->back()->with('success', 'User banned.');
    }

    public function unbanUser(User $user)
    {
        $user->update(['is_banned' => false]);
        Notification::send($user->id, 'Account Reinstated', 'Your account has been reinstated.', 'system');
        return redirect()->back()->with('success', 'User unbanned.');
    }

    public function verifyUser(User $user)
    {
        $user->update(['is_verified' => true, 'verified_at' => now()]);
        Notification::send($user->id, 'Account Verified ✅', 'Your account has been verified!', 'system');
        return redirect()->back()->with('success', 'User verified.');
    }

    public function reports(Request $request)
    {
        $query = Report::with(['reporter', 'reported']);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('type')) $query->where('type', $request->type);
        return view('admin.reports.index', ['reports' => $query->latest()->paginate(20)]);
    }

    public function resolveReport(Request $request, Report $report)
    {
        $request->validate(['action' => 'required|in:resolve,dismiss', 'notes' => 'nullable|string|max:1000', 'ban_user' => 'nullable|boolean']);
        $request->action === 'resolve' ? $report->resolve(auth()->id(), $request->notes) : $report->dismiss(auth()->id(), $request->notes);
        if ($request->boolean('ban_user')) $report->reported->update(['is_banned' => true]);
        return redirect()->back()->with('success', 'Report handled.');
    }

    public function swaps(Request $request)
    {
        $query = SwapRequest::with(['requester', 'receiver']);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('disputed')) $query->where('is_disputed', true);
        return view('admin.swaps.index', ['swaps' => $query->latest()->paginate(20)]);
    }

    public function skills()
    {
        return view('admin.skills.index', ['skills' => Skill::withCount(['usersWhoOffer', 'usersWhoWant'])->latest()->paginate(20)]);
    }

    public function transactions(Request $request)
    {
        $query = Transaction::with('user');
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('type')) $query->where('type', $request->type);
        $totalRevenue = Transaction::where('type', 'commission')->where('status', 'completed')->sum('amount');
        return view('admin.transactions.index', ['transactions' => $query->latest()->paginate(20), 'totalRevenue' => $totalRevenue]);
    }

    public function sendSystemNotification(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255', 'body' => 'required|string|max:1000', 'target' => 'required|in:all,premium,free']);
        $query = User::where('is_banned', false);
        if ($request->target !== 'all') $query->where('account_type', $request->target);
        $users = $query->get();
        foreach ($users as $user) Notification::send($user->id, $request->title, $request->body, 'system');
        return redirect()->back()->with('success', 'Sent to ' . $users->count() . ' users.');
    }
}


================================================================
FILE: routes/web.php
================================================================

<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SwapController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/skills', [ProfileController::class, 'updateSkills'])->name('profile.skills');
    Route::post('/profile/save/{id}', [ProfileController::class, 'saveProfile'])->name('profile.save');
    Route::get('/profile/saved', [ProfileController::class, 'savedProfiles'])->name('profile.saved');
    Route::delete('/profile/delete', [ProfileController::class, 'deleteAccount'])->name('profile.delete');

    Route::get('/swaps', [SwapController::class, 'index'])->name('swaps.index');
    Route::get('/swaps/create/{user}', [SwapController::class, 'create'])->name('swaps.create');
    Route::post('/swaps/store', [SwapController::class, 'store'])->name('swaps.store');
    Route::get('/swaps/{swapRequest}', [SwapController::class, 'show'])->name('swaps.show');
    Route::post('/swaps/{swapRequest}/respond', [SwapController::class, 'respond'])->name('swaps.respond');
    Route::post('/swaps/{swapRequest}/complete', [SwapController::class, 'complete'])->name('swaps.complete');
    Route::post('/swaps/{swapRequest}/cancel', [SwapController::class, 'cancel'])->name('swaps.cancel');
    Route::post('/swaps/{swapRequest}/dispute', [SwapController::class, 'dispute'])->name('swaps.dispute');

    Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/create/{swapRequest}', [SessionController::class, 'create'])->name('sessions.create');
    Route::post('/sessions/store/{swapRequest}', [SessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{session}', [SessionController::class, 'show'])->name('sessions.show');
    Route::post('/sessions/{session}/complete', [SessionController::class, 'complete'])->name('sessions.complete');
    Route::post('/sessions/{session}/cancel', [SessionController::class, 'cancel'])->name('sessions.cancel');
    Route::post('/sessions/{session}/reschedule', [SessionController::class, 'reschedule'])->name('sessions.reschedule');

    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/create/{swapRequest}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews/store/{swapRequest}', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/reviews/{review}/report', [ReviewController::class, 'report'])->name('reviews.report');
    Route::post('/reviews/{review}/helpful', [ReviewController::class, 'markHelpful'])->name('reviews.helpful');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}/send', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/{message}/react', [MessageController::class, 'react'])->name('messages.react');
    Route::put('/messages/{message}/edit', [MessageController::class, 'edit'])->name('messages.edit');
    Route::delete('/messages/{message}/delete', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::post('/messages/{conversation}/archive', [MessageController::class, 'archive'])->name('messages.archive');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{id}/delete', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications/clear-all', [NotificationController::class, 'destroyAll'])->name('notifications.clearAll');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.count');
    Route::get('/notifications/latest', [NotificationController::class, 'latest'])->name('notifications.latest');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/ban', [AdminController::class, 'banUser'])->name('users.ban');
    Route::post('/users/{user}/unban', [AdminController::class, 'unbanUser'])->name('users.unban');
    Route::post('/users/{user}/verify', [AdminController::class, 'verifyUser'])->name('users.verify');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/{report}/resolve', [AdminController::class, 'resolveReport'])->name('reports.resolve');
    Route::get('/swaps', [AdminController::class, 'swaps'])->name('swaps');
    Route::get('/skills', [AdminController::class, 'skills'])->name('skills');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::post('/notifications/send', [AdminController::class, 'sendSystemNotification'])->name('notifications.send');
});


================================================================
FILE: database/seeders/DatabaseSeeder.php
================================================================

<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin User', 'email' => 'admin@skillswap.com', 'password' => Hash::make('password'), 'is_admin' => true, 'is_verified' => true, 'account_type' => 'premium', 'bio' => 'SkillSwap platform administrator.', 'profession' => 'Platform Admin']);

        $categories = [
            ['Technology', '💻', '#3b82f6'], ['Design', '🎨', '#ec4899'],
            ['Business', '📊', '#f59e0b'], ['Languages', '🗣️', '#10b981'],
            ['Music', '🎵', '#8b5cf6'], ['Photography', '📸', '#ef4444'],
            ['Fitness', '🏋️', '#f97316'], ['Cooking', '🍳', '#14b8a6'],
        ];
        foreach ($categories as $cat) {
            SkillCategory::create(['name' => $cat[0], 'slug' => str()->slug($cat[0]), 'icon' => $cat[1], 'color' => $cat[2], 'is_active' => true, 'is_featured' => true]);
        }

        $skills = [
            ['Laravel','Technology'],['React','Technology'],['Python','Technology'],
            ['Node.js','Technology'],['Vue.js','Technology'],['Flutter','Technology'],
            ['UI/UX Design','Design'],['Figma','Design'],['Photoshop','Design'],
            ['Graphic Design','Design'],['Video Editing','Design'],
            ['Digital Marketing','Business'],['SEO','Business'],['Copywriting','Business'],
            ['Spanish','Languages'],['French','Languages'],['Mandarin','Languages'],
            ['Guitar','Music'],['Piano','Music'],['Music Production','Music'],
            ['Photography','Photography'],['Video Production','Photography'],
            ['Yoga','Fitness'],['Personal Training','Fitness'],
            ['Baking','Cooking'],['Italian Cooking','Cooking'],
        ];
        foreach ($skills as $s) Skill::create(['name' => $s[0], 'slug' => str()->slug($s[0]), 'category' => $s[1], 'is_active' => true, 'is_featured' => rand(0,1)]);

        $users = [
            ['Alice Johnson','alice@example.com','UI/UX Designer','Lagos, Nigeria',['UI/UX Design','Figma'],['Python','React']],
            ['Bob Smith','bob@example.com','Full Stack Developer','London, UK',['Laravel','React'],['Graphic Design','Photography']],
            ['Clara Diaz','clara@example.com','Language Teacher','Madrid, Spain',['Spanish','French'],['Guitar','Video Editing']],
            ['David Chen','david@example.com','Music Producer','New York, USA',['Music Production','Piano'],['Flutter','SEO']],
            ['Emma Wilson','emma@example.com','Photographer','Cape Town, SA',['Photography','Video Production'],['UI/UX Design','Figma']],
            ['Frank Osei','frank@example.com','Digital Marketer','Accra, Ghana',['Digital Marketing','SEO'],['Laravel','Python']],
        ];
        foreach ($users as $u) {
            $user = User::create(['name' => $u[0], 'email' => $u[1], 'password' => Hash::make('password'), 'profession' => $u[2], 'location' => $u[3], 'is_available' => true, 'is_verified' => rand(0,1), 'average_rating' => rand(35,50)/10, 'completed_swaps' => rand(2,20), 'total_reviews' => rand(1,15), 'bio' => "Hi! I'm {$u[0]}, a passionate {$u[2]}.", 'account_type' => rand(0,1) ? 'premium' : 'free']);
            foreach ($u[4] as $sn) { $s = Skill::where('name',$sn)->first(); if($s) $user->skillsOffered()->attach($s->id, ['type'=>'offer','level'=>collect(['beginner','intermediate','expert'])->random(),'years_experience'=>rand(1,10)]); }
            foreach ($u[5] as $sn) { $s = Skill::where('name',$sn)->first(); if($s) $user->skillsWanted()->attach($s->id, ['type'=>'want','level'=>collect(['beginner','intermediate'])->random()]); }
        }
    }
}


================================================================
FILE: public/css/skillswap.css
================================================================

@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
[x-cloak] { display: none !important; }
html { scroll-behavior: smooth; }

body { font-family: 'DM Sans', sans-serif; background: #f8fafc; color: #1e293b; -webkit-font-smoothing: antialiased; line-height: 1.6; }
h1,h2,h3,h4,h5,h6,.font-display { font-family: 'Syne', sans-serif; line-height: 1.15; }
a { text-decoration: none; color: inherit; }
img { max-width: 100%; display: block; }
button { cursor: pointer; font-family: 'DM Sans', sans-serif; }
input,textarea,select { font-family: 'DM Sans', sans-serif; }

:root {
    --brand-50: #f0fdf9; --brand-100: #ccfbef; --brand-200: #99f6e0; --brand-300: #5eead4;
    --brand-400: #2dd4bf; --brand-500: #14b8a6; --brand-600: #0d9488; --brand-700: #0f766e;
    --brand-800: #115e59; --brand-900: #134e4a;
    --ink-50: #f8fafc; --ink-100: #f1f5f9; --ink-200: #e2e8f0; --ink-300: #cbd5e1;
    --ink-400: #94a3b8; --ink-500: #64748b; --ink-600: #475569; --ink-700: #334155;
    --ink-800: #1e293b; --ink-900: #0f172a;
    --success: #22c55e; --warning: #f59e0b; --danger: #ef4444; --info: #3b82f6;
    --grad-brand: linear-gradient(135deg, #0d9488 0%, #0891b2 100%);
    --grad-dark: linear-gradient(135deg, #0f172a 0%, #134e4a 50%, #0c4a6e 100%);
    --shadow-sm: 0 1px 3px rgba(15,23,42,0.06), 0 1px 2px rgba(15,23,42,0.04);
    --shadow-md: 0 4px 16px rgba(15,23,42,0.08), 0 2px 6px rgba(15,23,42,0.04);
    --shadow-lg: 0 16px 48px rgba(15,23,42,0.12), 0 4px 12px rgba(15,23,42,0.06);
    --shadow-xl: 0 24px 64px rgba(15,23,42,0.16);
    --shadow-brand: 0 8px 24px rgba(13,148,136,0.28);
    --radius-sm: 6px; --radius-md: 10px; --radius-lg: 14px; --radius-xl: 18px; --radius-2xl: 24px; --radius-full: 9999px;
    --transition: all 0.2s ease; --transition-slow: all 0.35s ease;
}

.container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; }
.container-sm { max-width: 768px; margin: 0 auto; padding: 0 1.5rem; }
.container-md { max-width: 960px; margin: 0 auto; padding: 0 1.5rem; }
.section { padding: 5rem 0; }
.section-sm { padding: 3rem 0; }
.section-lg { padding: 7rem 0; }

.brand-gradient { background: var(--grad-brand); }
.dark-gradient { background: var(--grad-dark); }
.brand-gradient-text { background: var(--grad-brand); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }

.hero-bg { background: var(--grad-dark); position: relative; overflow: hidden; }
.hero-bg::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at 30% 50%, rgba(20,184,166,0.18) 0%, transparent 55%), radial-gradient(ellipse at 80% 20%, rgba(8,145,178,0.12) 0%, transparent 45%); animation: heroPulse 10s ease-in-out infinite alternate; }
.hero-bg > * { position: relative; z-index: 1; }
@keyframes heroPulse { from { transform: scale(1); } to { transform: scale(1.04); } }

.heading-xl { font-family: 'Syne', sans-serif; font-weight: 800; font-size: clamp(2.2rem, 5vw, 4rem); line-height: 1.05; color: #0f172a; }
.heading-lg { font-family: 'Syne', sans-serif; font-weight: 700; font-size: clamp(1.5rem, 3vw, 2.25rem); color: #0f172a; }
.heading-md { font-family: 'Syne', sans-serif; font-weight: 600; font-size: 1.25rem; color: #1e293b; }
.heading-sm { font-family: 'Syne', sans-serif; font-weight: 600; font-size: 1rem; color: #1e293b; }
.section-label { font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--brand-600); display: block; }
.text-muted { color: var(--ink-500); font-size: 14px; }
.text-subtle { color: var(--ink-400); font-size: 13px; }
.text-tiny { color: var(--ink-400); font-size: 12px; }

.btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 20px; border-radius: var(--radius-md); font-weight: 600; font-size: 14px; font-family: 'DM Sans', sans-serif; letter-spacing: 0.01em; transition: var(--transition); border: none; cursor: pointer; white-space: nowrap; text-decoration: none; }
.btn:disabled { opacity: 0.55; cursor: not-allowed; transform: none !important; }
.btn-primary { background: var(--grad-brand); color: white; box-shadow: 0 2px 8px rgba(13,148,136,0.2); }
.btn-primary:hover { opacity: 0.92; transform: translateY(-1px); box-shadow: var(--shadow-brand); }
.btn-secondary { background: white; color: var(--brand-700); border: 1.5px solid var(--brand-600); }
.btn-secondary:hover { background: var(--brand-50); transform: translateY(-1px); }
.btn-ghost { background: transparent; color: var(--ink-600); border: 1.5px solid var(--ink-200); }
.btn-ghost:hover { background: var(--ink-50); border-color: var(--ink-300); }
.btn-danger { background: #ef4444; color: white; }
.btn-danger:hover { background: #dc2626; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(239,68,68,0.3); }
.btn-success { background: #22c55e; color: white; }
.btn-success:hover { background: #16a34a; transform: translateY(-1px); }
.btn-warning { background: #f59e0b; color: white; }
.btn-warning:hover { background: #d97706; transform: translateY(-1px); }
.btn-dark { background: var(--ink-900); color: white; }
.btn-dark:hover { background: var(--ink-800); transform: translateY(-1px); }
.btn-sm { padding: 7px 14px; font-size: 13px; border-radius: var(--radius-sm); }
.btn-lg { padding: 14px 32px; font-size: 16px; border-radius: var(--radius-lg); }
.btn-xl { padding: 16px 40px; font-size: 17px; border-radius: var(--radius-lg); }
.btn-block { width: 100%; }
.btn-icon { width: 38px; height: 38px; padding: 0; border-radius: var(--radius-md); display: inline-flex; align-items: center; justify-content: center; background: white; color: var(--ink-500); border: 1.5px solid var(--ink-200); transition: var(--transition); }
.btn-icon:hover { background: var(--ink-50); color: var(--brand-600); border-color: var(--brand-300); }

.form-group { margin-bottom: 1.25rem; }
.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--ink-600); margin-bottom: 6px; letter-spacing: 0.01em; }
.form-label.required::after { content: ' *'; color: var(--danger); }
.input,.textarea,.select { width: 100%; padding: 11px 16px; border: 1.5px solid var(--ink-200); border-radius: var(--radius-md); font-size: 14px; font-family: 'DM Sans', sans-serif; background: white; color: var(--ink-800); transition: var(--transition); outline: none; appearance: none; }
.input:focus,.textarea:focus,.select:focus { border-color: var(--brand-500); box-shadow: 0 0 0 3px rgba(20,184,166,0.12); }
.input:hover,.textarea:hover,.select:hover { border-color: var(--ink-300); }
.input::placeholder,.textarea::placeholder { color: var(--ink-400); }
.input.error { border-color: var(--danger); }
.textarea { resize: vertical; min-height: 100px; }
.select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2394a3b8' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 40px; cursor: pointer; }
.input-group { position: relative; display: flex; align-items: center; }
.input-group .input { padding-left: 42px; }
.input-group .input-icon { position: absolute; left: 14px; color: var(--ink-400); font-size: 15px; pointer-events: none; }
.form-hint { font-size: 12px; color: var(--ink-400); margin-top: 5px; }
.form-error { font-size: 12px; color: var(--danger); margin-top: 5px; display: flex; align-items: center; gap: 4px; }
.checkbox-group { display: flex; align-items: center; gap: 10px; cursor: pointer; }
.checkbox-group input[type="checkbox"] { width: 18px; height: 18px; border-radius: 5px; accent-color: var(--brand-600); cursor: pointer; }

.card { background: white; border: 1px solid var(--ink-200); border-radius: var(--radius-xl); transition: var(--transition); }
.card:hover { border-color: var(--brand-200); box-shadow: 0 8px 32px rgba(13,148,136,0.07); transform: translateY(-2px); }
.card-flat { background: white; border: 1px solid var(--ink-200); border-radius: var(--radius-xl); }
.card-body { padding: 1.5rem; }
.card-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--ink-100); display: flex; align-items: center; justify-content: space-between; }
.card-header .card-title { font-family: 'Syne', sans-serif; font-weight: 600; font-size: 16px; color: var(--ink-800); }
.card-footer { padding: 1rem 1.5rem; border-top: 1px solid var(--ink-100); background: var(--ink-50); border-radius: 0 0 var(--radius-xl) var(--radius-xl); }
.stat-card { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-lg); padding: 1.25rem 1.75rem; backdrop-filter: blur(12px); text-align: center; }
.stat-card .stat-number { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 2rem; color: white; line-height: 1; }
.stat-card .stat-label { font-size: 12px; color: rgba(255,255,255,0.5); margin-top: 4px; }
.profile-card { background: white; border: 1px solid var(--ink-200); border-radius: var(--radius-xl); overflow: hidden; transition: var(--transition); }
.profile-card:hover { border-color: var(--brand-200); box-shadow: 0 12px 40px rgba(13,148,136,0.08); transform: translateY(-3px); }
.profile-card .profile-cover { height: 72px; background: var(--grad-brand); position: relative; }
.profile-card .profile-avatar-wrap { position: absolute; bottom: -22px; left: 20px; }
.profile-card .profile-body { padding: 32px 20px 20px; }

.navbar { height: 64px; background: rgba(255,255,255,0.94); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid var(--ink-200); position: sticky; top: 0; z-index: 200; display: flex; align-items: center; }
.navbar-inner { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
.navbar-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0; }
.navbar-logo-icon { width: 36px; height: 36px; background: var(--grad-brand); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-family: 'Syne', sans-serif; font-weight: 800; color: white; font-size: 14px; box-shadow: 0 2px 8px rgba(13,148,136,0.3); }
.navbar-logo-text { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 18px; background: var(--grad-brand); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
.navbar-nav { display: flex; align-items: center; gap: 2px; }
.nav-link { padding: 7px 14px; border-radius: var(--radius-md); font-size: 14px; font-weight: 500; color: var(--ink-600); transition: var(--transition); text-decoration: none; white-space: nowrap; }
.nav-link:hover { color: var(--brand-600); background: var(--brand-50); }
.nav-link.active { color: var(--brand-700); background: var(--brand-100); font-weight: 600; }
.navbar-actions { display: flex; align-items: center; gap: 8px; }
.nav-icon-btn { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: var(--radius-md); color: var(--ink-500); transition: var(--transition); position: relative; background: transparent; border: none; }
.nav-icon-btn:hover { color: var(--brand-600); background: var(--brand-50); }
.nav-badge { position: absolute; top: -2px; right: -2px; min-width: 18px; height: 18px; background: #ef4444; color: white; border-radius: var(--radius-full); font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; padding: 0 4px; border: 2px solid white; }

.dropdown { background: white; border: 1px solid var(--ink-200); border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); overflow: hidden; min-width: 180px; }
.dropdown-item { display: flex; align-items: center; gap: 10px; padding: 10px 16px; font-size: 14px; color: var(--ink-600); transition: var(--transition); text-decoration: none; cursor: pointer; border: none; background: none; width: 100%; text-align: left; font-family: 'DM Sans', sans-serif; }
.dropdown-item:hover { background: var(--ink-50); color: var(--brand-600); }
.dropdown-item.danger:hover { background: #fef2f2; color: var(--danger); }
.dropdown-item .item-icon { width: 16px; color: var(--ink-400); text-align: center; flex-shrink: 0; }
.dropdown-divider { border: none; border-top: 1px solid var(--ink-100); margin: 4px 0; }
.dropdown-header { padding: 12px 16px; border-bottom: 1px solid var(--ink-100); }

.badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: var(--radius-full); font-size: 12px; font-weight: 600; letter-spacing: 0.02em; white-space: nowrap; }
.badge-teal { background: var(--brand-100); color: var(--brand-700); }
.badge-blue { background: #dbeafe; color: #1d4ed8; }
.badge-yellow { background: #fef9c3; color: #854d0e; }
.badge-red { background: #fee2e2; color: #991b1b; }
.badge-green { background: #dcfce7; color: #166534; }
.badge-gray { background: var(--ink-100); color: var(--ink-600); }
.badge-purple { background: #f3e8ff; color: #7e22ce; }
.badge-orange { background: #ffedd5; color: #9a3412; }
.skill-pill { display: inline-block; padding: 3px 10px; background: var(--brand-50); color: var(--brand-700); border: 1px solid var(--brand-200); border-radius: var(--radius-full); font-size: 12px; font-weight: 500; white-space: nowrap; }
.skill-pill-want { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
.status-pending { background: #fef9c3; color: #854d0e; }
.status-accepted { background: #dcfce7; color: #166534; }
.status-completed { background: #dbeafe; color: #1d4ed8; }
.status-rejected { background: #fee2e2; color: #991b1b; }
.status-cancelled { background: var(--ink-100); color: var(--ink-600); }
.status-ongoing { background: #f3e8ff; color: #7e22ce; }
.status-disputed { background: #ffedd5; color: #9a3412; }

.avatar { display: inline-block; border-radius: var(--radius-md); object-fit: cover; border: 2px solid var(--ink-200); flex-shrink: 0; }
.avatar-sm { width: 32px; height: 32px; border-radius: 8px; }
.avatar-md { width: 44px; height: 44px; border-radius: 10px; }
.avatar-lg { width: 56px; height: 56px; border-radius: 12px; }
.avatar-xl { width: 80px; height: 80px; border-radius: 16px; }
.avatar-2xl { width: 100px; height: 100px; border-radius: 18px; }
.avatar-ring { border-color: var(--brand-400); }
.avatar-wrap { position: relative; display: inline-block; }
.online-indicator { position: absolute; bottom: 1px; right: 1px; width: 10px; height: 10px; background: #22c55e; border-radius: 50%; border: 2px solid white; }

.toast { position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; align-items: center; gap: 10px; padding: 14px 20px; border-radius: var(--radius-lg); font-size: 14px; font-weight: 500; box-shadow: var(--shadow-lg); min-width: 280px; max-width: 400px; animation: toastIn 0.3s ease; }
@keyframes toastIn { from { opacity: 0; transform: translateX(20px) translateY(-10px); } to { opacity: 1; transform: translateX(0) translateY(0); } }
.toast-success { background: #16a34a; color: white; }
.toast-error { background: #dc2626; color: white; }
.toast-info { background: #2563eb; color: white; }
.toast-warning { background: #d97706; color: white; }
.alert { display: flex; align-items: flex-start; gap: 12px; padding: 14px 18px; border-radius: var(--radius-lg); font-size: 14px; border: 1px solid transparent; }
.alert-success { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
.alert-error { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
.alert-warning { background: #fffbeb; border-color: #fde68a; color: #b45309; }
.alert-info { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }

.table-wrap { overflow-x: auto; border: 1px solid var(--ink-200); border-radius: var(--radius-xl); background: white; }
.table { width: 100%; border-collapse: collapse; }
.table th { padding: 12px 16px; background: var(--ink-50); text-align: left; font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--ink-500); border-bottom: 1px solid var(--ink-200); white-space: nowrap; }
.table td { padding: 14px 16px; font-size: 14px; color: var(--ink-700); border-bottom: 1px solid var(--ink-100); vertical-align: middle; }
.table tr:last-child td { border-bottom: none; }
.table tbody tr { transition: var(--transition); }
.table tbody tr:hover td { background: var(--ink-50); }

.tabs { display: flex; background: var(--ink-100); border-radius: var(--radius-lg); padding: 4px; gap: 2px; width: fit-content; }
.tab-btn { padding: 8px 20px; border-radius: var(--radius-md); font-size: 14px; font-weight: 500; color: var(--ink-500); transition: var(--transition); cursor: pointer; border: none; background: transparent; font-family: 'DM Sans', sans-serif; white-space: nowrap; }
.tab-btn.active { background: white; color: var(--brand-700); font-weight: 600; box-shadow: var(--shadow-sm); }
.tab-btn:hover:not(.active) { color: var(--ink-700); background: rgba(255,255,255,0.5); }

.modal-overlay { position: fixed; inset: 0; background: rgba(15,23,42,0.55); backdrop-filter: blur(4px); z-index: 500; display: flex; align-items: center; justify-content: center; padding: 1.5rem; animation: overlayIn 0.2s ease; }
@keyframes overlayIn { from { opacity: 0; } to { opacity: 1; } }
.modal { background: white; border-radius: var(--radius-2xl); box-shadow: var(--shadow-xl); width: 100%; max-width: 480px; animation: modalIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
@keyframes modalIn { from { opacity: 0; transform: scale(0.92) translateY(20px); } to { opacity: 1; transform: scale(1) translateY(0); } }
.modal-header { padding: 1.5rem 1.5rem 1rem; border-bottom: 1px solid var(--ink-100); display: flex; align-items: center; justify-content: space-between; }
.modal-body { padding: 1.5rem; }
.modal-footer { padding: 1rem 1.5rem; border-top: 1px solid var(--ink-100); display: flex; gap: 10px; justify-content: flex-end; }

.chat-wrap { display: flex; flex-direction: column; height: calc(100vh - 120px); background: white; border: 1px solid var(--ink-200); border-radius: var(--radius-2xl); overflow: hidden; }
.chat-header { padding: 1rem 1.25rem; border-bottom: 1px solid var(--ink-100); display: flex; align-items: center; gap: 12px; background: white; flex-shrink: 0; }
.chat-messages { flex: 1; overflow-y: auto; padding: 1.25rem; display: flex; flex-direction: column; gap: 12px; background: var(--ink-50); }
.chat-input-wrap { padding: 1rem 1.25rem; border-top: 1px solid var(--ink-100); background: white; flex-shrink: 0; }
.message-row { display: flex; gap: 8px; align-items: flex-end; }
.message-row.sent { flex-direction: row-reverse; }
.message-bubble { max-width: 70%; padding: 10px 14px; border-radius: 14px; font-size: 14px; line-height: 1.5; word-break: break-word; }
.message-bubble.received { background: white; color: var(--ink-800); border: 1px solid var(--ink-200); border-bottom-left-radius: 4px; }
.message-bubble.sent { background: var(--grad-brand); color: white; border-bottom-right-radius: 4px; }
.message-time { font-size: 11px; color: var(--ink-400); margin-top: 3px; display: block; }

.notif-item { display: flex; gap: 12px; padding: 14px 20px; border-bottom: 1px solid var(--ink-50); transition: var(--transition); cursor: pointer; }
.notif-item:hover { background: var(--ink-50); }
.notif-item.unread { background: rgba(20,184,166,0.04); }
.notif-icon { width: 40px; height: 40px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; background: var(--brand-50); }
.notif-dot { width: 8px; height: 8px; background: var(--brand-500); border-radius: 50%; flex-shrink: 0; margin-top: 6px; }

.admin-sidebar { width: 250px; height: 100vh; background: var(--ink-900); position: fixed; left: 0; top: 0; z-index: 300; overflow-y: auto; padding: 1.5rem 0; }
.admin-sidebar .sidebar-logo { padding: 0 1.5rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.08); margin-bottom: 1rem; }
.admin-nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 20px; font-size: 14px; color: rgba(255,255,255,0.55); transition: var(--transition); text-decoration: none; border-left: 3px solid transparent; }
.admin-nav-item:hover { color: white; background: rgba(255,255,255,0.06); }
.admin-nav-item.active { color: white; background: rgba(20,184,166,0.12); border-left-color: var(--brand-500); }
.admin-nav-item .nav-icon { width: 20px; text-align: center; font-size: 15px; }
.admin-main { margin-left: 250px; padding: 2rem; min-height: 100vh; }
.admin-topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--ink-200); }
.kpi-card { background: white; border: 1px solid var(--ink-200); border-radius: var(--radius-xl); padding: 1.5rem; transition: var(--transition); }
.kpi-card:hover { border-color: var(--brand-200); box-shadow: var(--shadow-md); }
.kpi-card .kpi-icon { width: 48px; height: 48px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 1rem; }
.kpi-card .kpi-value { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.875rem; color: var(--ink-900); line-height: 1; margin-bottom: 4px; }
.kpi-card .kpi-label { font-size: 13px; color: var(--ink-500); }
.kpi-card .kpi-change { font-size: 12px; font-weight: 600; margin-top: 8px; display: flex; align-items: center; gap: 4px; }
.kpi-change.up { color: #16a34a; }
.kpi-change.down { color: #dc2626; }

.divider { border: none; border-top: 1px solid var(--ink-200); }
.skeleton { background: linear-gradient(90deg, var(--ink-100) 25%, var(--ink-50) 50%, var(--ink-100) 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; border-radius: var(--radius-md); }
@keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
.empty-state { text-align: center; padding: 4rem 2rem; }
.empty-state .empty-icon { font-size: 3.5rem; margin-bottom: 1rem; display: block; }
.empty-state .empty-title { font-family: 'Syne', sans-serif; font-weight: 600; font-size: 1.125rem; color: var(--ink-700); margin-bottom: 8px; }
.empty-state .empty-text { font-size: 14px; color: var(--ink-400); margin-bottom: 1.5rem; max-width: 320px; margin-left: auto; margin-right: auto; }
.feature-icon { width: 52px; height: 52px; background: linear-gradient(135deg, var(--brand-100), var(--brand-200)); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
.step-number { width: 38px; height: 38px; background: var(--grad-brand); color: white; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-family: 'Syne', sans-serif; font-weight: 700; font-size: 15px; flex-shrink: 0; }
.stars { color: #f59e0b; }
.stars-empty { color: var(--ink-300); }

::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--ink-300); border-radius: 3px; }
::-webkit-scrollbar-thumb:hover { background: var(--ink-400); }

main { animation: pageIn 0.25s ease; }
@keyframes pageIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

.truncate-2 { overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
.truncate-3 { overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; }
.hover-lift { transition: var(--transition); }
.hover-lift:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
.glass { background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.12); }

nav[role="navigation"] a,
nav[role="navigation"] span > span { display: inline-flex; align-items: center; justify-content: center; min-width: 38px; height: 38px; padding: 0 12px; border-radius: var(--radius-md); font-size: 14px; font-weight: 500; border: 1.5px solid var(--ink-200); transition: var(--transition); color: var(--ink-600); background: white; text-decoration: none; }
nav[role="navigation"] a:hover { border-color: var(--brand-400); color: var(--brand-600); background: var(--brand-50); }
nav[role="navigation"] span[aria-current="page"] > span { background: var(--grad-brand); color: white; border-color: transparent; }

@media (max-width: 768px) {
    .admin-sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
    .admin-sidebar.open { transform: translateX(0); }
    .admin-main { margin-left: 0; padding: 1rem; }
    .chat-wrap { height: calc(100vh - 80px); border-radius: 0; border: none; }
    .modal { max-width: 100%; margin: 0; border-radius: var(--radius-xl) var(--radius-xl) 0 0; }
    .modal-overlay { align-items: flex-end; padding: 0; }
    .section { padding: 3rem 0; }
}
@media (max-width: 480px) {
    .btn-xl { padding: 13px 24px; font-size: 15px; }
    .heading-xl { font-size: 2rem; }
}


================================================================
ALL BLADE VIEWS ARE IN resources/views/
================================================================
NOTE: Blade views contain both HTML structure AND inline CSS classes.
When enhancing CSS, update both public/css/skillswap.css AND the
Tailwind utility classes inside the blade files for consistency.

KEY BLADE FILES THAT NEED CSS ENHANCEMENT:
- resources/views/layouts/app.blade.php  (navbar, footer, toasts)
- resources/views/home.blade.php         (hero, categories, users, CTA)
- resources/views/search.blade.php       (search bar, user cards)
- resources/views/profile/show.blade.php (profile layout, stats)
- resources/views/profile/edit.blade.php (settings forms)
- resources/views/swaps/index.blade.php  (tabs, swap cards)
- resources/views/swaps/create.blade.php (swap request form)
- resources/views/swaps/show.blade.php   (swap detail, actions)
- resources/views/sessions/index.blade.php
- resources/views/sessions/create.blade.php
- resources/views/sessions/show.blade.php
- resources/views/reviews/index.blade.php
- resources/views/reviews/create.blade.php
- resources/views/messages/index.blade.php
- resources/views/messages/show.blade.php
- resources/views/notifications/index.blade.php
- resources/views/admin/dashboard.blade.php
- resources/views/admin/users/index.blade.php
- resources/views/admin/reports/index.blade.php
- resources/views/admin/swaps/index.blade.php
- resources/views/admin/skills/index.blade.php
- resources/views/admin/transactions/index.blade.php
- resources/views/admin/partials/sidebar.blade.php
- resources/views/about.blade.php
- resources/views/contact.blade.php
- resources/views/privacy.blade.php
- resources/views/terms.blade.php
- resources/views/profile/saved.blade.php

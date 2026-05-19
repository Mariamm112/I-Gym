<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table Course Categories
        Schema::create('course_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable();
            $table->string('color', 20)->nullable();
            $table->timestamps();
        });

        // Table Coaches
        Schema::create('coaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->json('specializations')->nullable();
            $table->text('bio')->nullable();
            $table->integer('experience_years')->default(0);
            $table->json('certifications')->nullable();
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->enum('availability_status', ['available', 'busy', 'on_leave'])->default('available');
            $table->string('profile_image_url', 255)->nullable();
            $table->timestamps();
            
            $table->index('user_id');
        });

        // Table Courses
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->foreignId('course_category_id')->constrained('course_categories')->onDelete('restrict');
            $table->foreignId('coach_id')->nullable()->constrained('coaches')->onDelete('set null');
            $table->integer('capacity')->default(20);
            $table->integer('duration_minutes')->default(60);
            $table->enum('difficulty_level', ['beginner', 'intermediate', 'advanced'])->default('intermediate');
            $table->string('room', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('coach_id');
            $table->index('is_active');
        });

        // Table Course Schedules
        Schema::create('course_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->integer('day_of_week'); // 0=dimanche ... 6=samedi
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('course_id');
        });

        // Table Reservations
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('restrict');
            $table->foreignId('course_schedule_id')->constrained('course_schedules')->onDelete('cascade');
            $table->enum('status', ['confirmed', 'cancelled', 'no-show'])->default('confirmed');
            $table->timestamp('reserved_at');
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason', 255)->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('course_id');
            $table->index('status');
            $table->unique(['user_id', 'course_schedule_id']);
        });

        // Table Attendances
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('restrict');
            $table->foreignId('course_schedule_id')->constrained('course_schedules')->onDelete('cascade');
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->onDelete('set null');
            $table->timestamp('check_in_time');
            $table->timestamp('check_out_time')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->enum('check_in_method', ['qr_code', 'manual', 'api'])->default('qr_code');
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('course_id');
            $table->index('check_in_time');
        });

        // Table Coaching Sessions
        Schema::create('coaching_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coach_id')->constrained('coaches')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->date('scheduled_date');
            $table->time('scheduled_time');
            $table->integer('duration_minutes')->default(60);
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no-show'])->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            $table->index('coach_id');
            $table->index('client_id');
            $table->index('scheduled_date');
        });

        // Pivot : Coach Clients
        Schema::create('coach_clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coach_id')->constrained('coaches')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'paused', 'ended'])->default('active');
            $table->timestamps();
            
            $table->unique(['coach_id', 'client_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coach_clients');
        Schema::dropIfExists('coaching_sessions');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('course_schedules');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('coaches');
        Schema::dropIfExists('course_categories');
    }
};

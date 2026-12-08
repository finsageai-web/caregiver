<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');       // {"en","bn"}
            $table->json('description')->nullable();
            $table->string('level', 20)->index();
            $table->unsignedBigInteger('fee_amount')->default(0); // smallest unit (poisha)
            $table->string('fee_currency', 3)->default('BDT');
            $table->unsignedSmallInteger('duration_hours')->nullable();
            $table->boolean('requires_practical')->default(false);
            $table->unsignedSmallInteger('certificate_validity_months')->nullable()->default(24);
            $table->unsignedSmallInteger('retake_wait_days')->default(14);
            $table->string('cover_image_path')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('course_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->json('title');
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_module_id')->constrained()->cascadeOnDelete();
            $table->json('title');
            $table->string('type', 10); // video, pdf, text
            $table->json('body')->nullable();       // text lessons, per locale
            $table->json('media_url')->nullable();  // video / pdf per locale (video service URL or storage key)
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->boolean('downloadable')->default(true); // offline viewing in the app
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->json('title');
            $table->string('type', 10); // quiz, practical
            $table->unsignedTinyInteger('pass_mark')->default(70); // percent
            // Quiz questions: [{"question":{"en","bn"},"options":[{"en","bn"}],"answer":index}]
            $table->json('questions')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('training_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('venue')->nullable();
            $table->string('district', 60)->nullable();
            $table->foreignId('trainer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->unsignedSmallInteger('capacity')->default(20);
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caregiver_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('training_batch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('active')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['caregiver_profile_id', 'course_id']);
        });

        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->timestamp('completed_at');
            $table->unique(['enrollment_id', 'lesson_id']);
        });

        Schema::create('batch_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_batch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->date('session_date');
            $table->boolean('present')->default(true);
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['training_batch_id', 'enrollment_id', 'session_date']);
        });

        Schema::create('assessment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->json('answers')->nullable();
            $table->unsignedTinyInteger('score'); // percent
            $table->boolean('passed');
            $table->text('feedback')->nullable();
            $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at');
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('caregiver_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20)->unique(); // public verify code
            $table->timestamp('issued_at');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->text('revoked_reason')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['certificates', 'assessment_attempts', 'batch_attendances', 'lesson_progress', 'enrollments',
            'training_batches', 'assessments', 'lessons', 'course_modules', 'courses'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};

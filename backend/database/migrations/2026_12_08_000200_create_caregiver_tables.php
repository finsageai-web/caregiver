<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('caregiver_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            // Name exactly as on the passport (English letters) plus an optional Bangla spelling.
            $table->string('full_name_en')->nullable();
            $table->string('full_name_bn')->nullable();
            $table->string('gender', 10)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('nid_number')->nullable();       // encrypted cast
            $table->text('passport_number')->nullable();  // encrypted cast
            $table->string('district', 60)->nullable()->index();
            $table->text('address')->nullable();
            $table->unsignedSmallInteger('height_cm')->nullable();
            $table->unsignedSmallInteger('weight_kg')->nullable();
            $table->unsignedTinyInteger('years_experience')->default(0);
            $table->text('bio')->nullable();
            // Money: integer in smallest unit + currency code.
            $table->unsignedBigInteger('expected_salary_amount')->nullable();
            $table->string('expected_salary_currency', 3)->default('BDT');
            $table->json('preferred_countries')->nullable(); // ISO 3166-1 alpha-2 codes
            $table->boolean('available_for_local')->default(true);
            $table->boolean('available_for_overseas')->default(true);
            $table->string('photo_path')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->text('status_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // The caregiver's journey is kept as history rows, not only the current status.
        Schema::create('caregiver_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caregiver_profile_id')->constrained()->cascadeOnDelete();
            $table->string('from_status', 20)->nullable();
            $table->string('to_status', 20);
            $table->text('reason')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('caregiver_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caregiver_profile_id')->constrained()->cascadeOnDelete();
            $table->string('skill', 60);
            $table->unique(['caregiver_profile_id', 'skill']);
        });

        Schema::create('caregiver_languages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caregiver_profile_id')->constrained()->cascadeOnDelete();
            $table->string('language', 10); // ISO 639-1, e.g. bn, en, ja, ar
            $table->string('proficiency', 20); // basic, conversational, fluent, native
            $table->string('test_name')->nullable(); // e.g. JLPT N4, IELTS
            $table->string('test_score')->nullable();
            $table->unique(['caregiver_profile_id', 'language']);
        });

        Schema::create('work_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caregiver_profile_id')->constrained()->cascadeOnDelete();
            $table->string('employer_name');
            $table->string('role');
            $table->string('country', 2)->default('BD');
            $table->date('started_on')->nullable();
            $table->date('ended_on')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caregiver_profile_id')->constrained()->cascadeOnDelete();
            $table->string('level', 40); // ssc, hsc, diploma, bachelor, ...
            $table->string('institution');
            $table->unsignedSmallInteger('passing_year')->nullable();
            $table->string('result')->nullable();
            $table->timestamps();
        });

        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->json('name'); // {"en": "...", "bn": "..."}
            $table->boolean('required_for_verification')->default(false);
            $table->boolean('required_for_overseas')->default(false);
            $table->boolean('has_expiry')->default(false);
            $table->boolean('is_sensitive')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caregiver_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained()->restrictOnDelete();
            // Files live in private storage; the table holds the key, never the file.
            $table->string('disk', 20);
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedInteger('size_bytes');
            $table->text('document_number')->nullable(); // encrypted cast
            $table->date('issued_on')->nullable();
            $table->date('expires_on')->nullable()->index();
            $table->string('status', 20)->default('pending')->index();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('document_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('decision', 20);
            $table->text('reason')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach (['document_reviews', 'documents', 'document_types', 'education', 'work_experiences',
            'caregiver_languages', 'caregiver_skills', 'caregiver_status_history', 'caregiver_profiles'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};

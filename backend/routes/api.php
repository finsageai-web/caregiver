<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CaregiverProfileController;
use App\Http\Controllers\Api\V1\CertificateController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\DocumentController;
use App\Http\Controllers\Api\V1\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    // Public
    Route::post('auth/otp/request', [AuthController::class, 'requestOtp'])->middleware('throttle:otp')->name('auth.otp.request');
    Route::post('auth/otp/verify', [AuthController::class, 'verifyOtp'])->middleware('throttle:otp-verify')->name('auth.otp.verify');
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('auth.login');
    Route::get('certificates/verify/{code}', [CertificateController::class, 'verify'])->middleware('throttle:60,1')->name('certificates.verify');
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('document-types', [DocumentController::class, 'types'])->name('document-types.index');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::patch('me', [AuthController::class, 'updateMe'])->name('me.update');
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::post('devices', [AuthController::class, 'registerDevice'])->name('devices.store');

        Route::middleware('caregiver')->prefix('caregiver')->name('caregiver.')->group(function () {
            Route::get('profile', [CaregiverProfileController::class, 'show'])->name('profile.show');
            Route::patch('profile', [CaregiverProfileController::class, 'update'])->name('profile.update');
            Route::put('profile/skills', [CaregiverProfileController::class, 'updateSkills'])->name('profile.skills');
            Route::put('profile/languages', [CaregiverProfileController::class, 'updateLanguages'])->name('profile.languages');
            Route::put('profile/work-experiences', [CaregiverProfileController::class, 'updateExperiences'])->name('profile.experiences');
            Route::put('profile/education', [CaregiverProfileController::class, 'updateEducation'])->name('profile.education');
            Route::post('profile/submit', [CaregiverProfileController::class, 'submit'])->name('profile.submit');

            Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
            Route::post('documents', [DocumentController::class, 'store'])->middleware('throttle:30,1')->name('documents.store');
            Route::get('documents/{document}/link', [DocumentController::class, 'link'])->name('documents.link');
            Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

            Route::get('enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
            Route::post('courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('enrollments.store');
            Route::get('enrollments/{enrollment}', [EnrollmentController::class, 'show'])->name('enrollments.show');
            Route::get('enrollments/{enrollment}/lessons/{lesson}', [EnrollmentController::class, 'lesson'])->name('enrollments.lesson');
            Route::post('enrollments/{enrollment}/lessons/{lesson}/complete', [EnrollmentController::class, 'completeLesson'])->name('enrollments.lesson.complete');
            Route::get('enrollments/{enrollment}/quizzes/{assessment}', [EnrollmentController::class, 'quiz'])->name('enrollments.quiz');
            Route::post('enrollments/{enrollment}/quizzes/{assessment}/attempts', [EnrollmentController::class, 'submitQuiz'])->name('enrollments.quiz.submit');

            Route::get('certificates', [CertificateController::class, 'index'])->name('certificates.index');
        });
    });
});

<?php

namespace App\Filament\Widgets;

use App\Enums\CaregiverStatus;
use App\Enums\EnrollmentStatus;
use App\Models\CaregiverProfile;
use App\Models\Certificate;
use App\Models\Enrollment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PlatformStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Waiting for review', CaregiverProfile::where('status', CaregiverStatus::PendingReview)->count())
                ->description('Caregiver profiles to verify')
                ->color('warning'),
            Stat::make('Verified caregivers', CaregiverProfile::where('status', CaregiverStatus::Verified)->count())
                ->description(CaregiverProfile::count().' signed up in total'),
            Stat::make('In training', Enrollment::where('status', EnrollmentStatus::Active)->count())
                ->description(Enrollment::where('status', EnrollmentStatus::PendingPayment)->count().' waiting for payment'),
            Stat::make('Certificates issued', Certificate::whereNull('revoked_at')->count())
                ->description(Certificate::where('issued_at', '>=', now()->subDays(30))->count().' in the last 30 days'),
        ];
    }
}

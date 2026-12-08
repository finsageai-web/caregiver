<?php

namespace App\Filament\Resources\TrainingBatches\RelationManagers;

use App\Filament\Resources\Shared\EnrollmentActions;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'enrollments';

    protected static ?string $title = 'Trainees';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['caregiverProfile.user', 'course', 'certificate'])->withCount(['attendances as present_count' => fn ($a) => $a->where('present', true)]))
            ->columns([
                TextColumn::make('caregiverProfile.full_name_en')->label('Name'),
                TextColumn::make('caregiverProfile.user.phone')->label('Phone'),
                TextColumn::make('status')->badge(),
                TextColumn::make('present_count')->label('Days present'),
                TextColumn::make('certificate.code')->label('Certificate')->placeholder('—'),
            ])
            ->recordActions([
                EnrollmentActions::markAttendance(),
                EnrollmentActions::gradePractical(),
            ]);
    }
}

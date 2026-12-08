<?php

namespace App\Filament\Resources\CaregiverProfiles\RelationManagers;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'enrollments';

    protected static ?string $title = 'Training';

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['course', 'certificate']))
            ->columns([
                TextColumn::make('course.title')->label('Course')->formatStateUsing(fn (Enrollment $record) => $record->course->tr('title', 'en')),
                TextColumn::make('status')->badge()->formatStateUsing(fn (EnrollmentStatus $state) => EnrollmentStatus::options()[$state->value]),
                TextColumn::make('progress')->state(fn (Enrollment $record) => $record->progressPercent().'%'),
                TextColumn::make('certificate.code')->label('Certificate')->placeholder('—'),
                TextColumn::make('created_at')->label('Enrolled')->date(),
            ]);
    }
}

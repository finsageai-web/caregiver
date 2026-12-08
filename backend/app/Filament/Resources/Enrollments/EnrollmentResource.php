<?php

namespace App\Filament\Resources\Enrollments;

use App\Enums\EnrollmentStatus;
use App\Filament\Resources\Enrollments\Pages\ListEnrollments;
use App\Filament\Resources\Shared\EnrollmentActions;
use App\Models\Course;
use App\Models\Enrollment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class EnrollmentResource extends Resource
{
    protected static ?string $model = Enrollment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Training';

    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['caregiverProfile.user', 'course', 'batch', 'certificate']))
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('caregiverProfile.full_name_en')->label('Caregiver')->searchable()->placeholder('(no name)'),
                TextColumn::make('caregiverProfile.user.phone')->label('Phone')->searchable(),
                TextColumn::make('course.title')->label('Course')->formatStateUsing(fn (Enrollment $record) => $record->course->tr('title', 'en')),
                TextColumn::make('batch.name')->label('Batch')->placeholder('—'),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (EnrollmentStatus $state) => EnrollmentStatus::options()[$state->value])
                    ->color(fn (EnrollmentStatus $state) => match ($state) {
                        EnrollmentStatus::Completed => 'success',
                        EnrollmentStatus::PendingPayment => 'warning',
                        EnrollmentStatus::Cancelled => 'gray',
                        default => 'info',
                    }),
                TextColumn::make('progress')->state(fn (Enrollment $record) => $record->progressPercent().'%'),
                TextColumn::make('certificate.code')->label('Certificate')->placeholder('—'),
                TextColumn::make('created_at')->label('Enrolled')->date()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(EnrollmentStatus::options()),
                SelectFilter::make('course_id')->label('Course')
                    ->options(fn () => Course::query()->get()->mapWithKeys(fn (Course $c) => [$c->id => $c->tr('title', 'en')])),
            ])
            ->recordActions([
                EnrollmentActions::markPaid(),
                EnrollmentActions::gradePractical(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListEnrollments::route('/')];
    }
}

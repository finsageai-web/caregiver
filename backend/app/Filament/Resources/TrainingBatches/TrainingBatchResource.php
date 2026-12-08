<?php

namespace App\Filament\Resources\TrainingBatches;

use App\Enums\Role;
use App\Filament\Resources\TrainingBatches\Pages\CreateTrainingBatch;
use App\Filament\Resources\TrainingBatches\Pages\EditTrainingBatch;
use App\Filament\Resources\TrainingBatches\Pages\ListTrainingBatches;
use App\Filament\Resources\TrainingBatches\RelationManagers\EnrollmentsRelationManager;
use App\Models\Course;
use App\Models\TrainingBatch;
use App\Models\User;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class TrainingBatchResource extends Resource
{
    protected static ?string $model = TrainingBatch::class;

    protected static ?string $modelLabel = 'practical batch';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Training';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('course_id')->label('Course')->required()
                ->options(fn () => Course::query()->orderBy('position')->get()->mapWithKeys(fn (Course $c) => [$c->id => $c->tr('title', 'en')])),
            TextInput::make('name')->required()->maxLength(100)->placeholder('Dhaka, January 2027'),
            TextInput::make('venue')->maxLength(200),
            TextInput::make('district')->maxLength(60),
            Select::make('trainer_id')->label('Trainer')
                ->options(fn () => User::role(Role::Trainer->value)->pluck('name', 'id')),
            TextInput::make('capacity')->numeric()->minValue(1)->default(20)->required(),
            DateTimePicker::make('starts_at')->required()->seconds(false),
            DateTimePicker::make('ends_at')->seconds(false)->after('starts_at'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['course', 'trainer'])->withCount('enrollments'))
            ->defaultSort('starts_at', 'desc')
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('course.title')->label('Course')->formatStateUsing(fn (TrainingBatch $record) => $record->course->tr('title', 'en')),
                TextColumn::make('district')->placeholder('—'),
                TextColumn::make('trainer.name')->placeholder('—'),
                TextColumn::make('starts_at')->dateTime()->sortable(),
                TextColumn::make('seats')->state(fn (TrainingBatch $record) => $record->enrollments_count.' / '.$record->capacity),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [EnrollmentsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTrainingBatches::route('/'),
            'create' => CreateTrainingBatch::route('/create'),
            'edit' => EditTrainingBatch::route('/{record}/edit'),
        ];
    }
}

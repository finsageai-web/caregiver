<?php

namespace App\Filament\Resources\Courses;

use App\Enums\CourseLevel;
use App\Filament\Resources\Courses\Pages\CreateCourse;
use App\Filament\Resources\Courses\Pages\EditCourse;
use App\Filament\Resources\Courses\Pages\ListCourses;
use App\Filament\Resources\Courses\RelationManagers\AssessmentsRelationManager;
use App\Filament\Resources\Courses\RelationManagers\ModulesRelationManager;
use App\Models\Course;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Training';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Course')->columns(2)->columnSpanFull()->schema([
                TextInput::make('title.en')->label('Title (English)')->required()->maxLength(150)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set, $get, string $operation) => $operation === 'create' && ! $get('slug') ? $set('slug', Str::slug($state)) : null),
                TextInput::make('title.bn')->label('Title (Bangla)')->required()->maxLength(150),
                Textarea::make('description.en')->label('Description (English)')->rows(3),
                Textarea::make('description.bn')->label('Description (Bangla)')->rows(3),
                TextInput::make('slug')->required()->alphaDash()->unique(ignoreRecord: true),
                Select::make('level')->options(CourseLevel::options())->required(),
            ]),
            Section::make('Rules')->columns(3)->columnSpanFull()->schema([
                TextInput::make('fee_amount')->label('Fee (BDT)')->numeric()->minValue(0)->default(0)
                    ->helperText('0 means free.')
                    // Stored in poisha (1/100 taka).
                    ->formatStateUsing(fn ($state) => $state === null ? 0 : $state / 100)
                    ->dehydrateStateUsing(fn ($state) => (int) round(((float) $state) * 100)),
                TextInput::make('duration_hours')->numeric()->minValue(0),
                TextInput::make('certificate_validity_months')->numeric()->minValue(0)->default(24)->helperText('Empty means it never expires.'),
                TextInput::make('retake_wait_days')->numeric()->minValue(0)->default(14),
                Toggle::make('requires_practical')->helperText('Certificate needs an in-person practical graded by a trainer.'),
                Toggle::make('is_published')->helperText('Visible in the app.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('title')->formatStateUsing(fn (Course $record) => $record->tr('title', 'en'))->searchable(query: fn ($query, $search) => $query->where('slug', 'like', "%{$search}%")),
                TextColumn::make('level')->badge(),
                TextColumn::make('fee_amount')->label('Fee')->formatStateUsing(fn ($state) => $state ? number_format($state / 100).' BDT' : 'Free'),
                IconColumn::make('requires_practical')->label('Practical')->boolean(),
                TextColumn::make('enrollments_count')->counts('enrollments')->label('Enrolled'),
                IconColumn::make('is_published')->label('Published')->boolean(),
            ])
            ->filters([SelectFilter::make('level')->options(CourseLevel::options())])
            ->recordActions([EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [ModulesRelationManager::class, AssessmentsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCourses::route('/'),
            'create' => CreateCourse::route('/create'),
            'edit' => EditCourse::route('/{record}/edit'),
        ];
    }
}

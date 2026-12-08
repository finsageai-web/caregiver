<?php

namespace App\Filament\Resources\Courses\RelationManagers;

use App\Enums\AssessmentType;
use App\Models\Assessment;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AssessmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'assessments';

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title.en')->label('Title (English)')->required(),
            TextInput::make('title.bn')->label('Title (Bangla)')->required(),
            Select::make('type')->options(AssessmentType::options())->required()->live(),
            TextInput::make('pass_mark')->numeric()->minValue(1)->maxValue(100)->default(70)->suffix('%'),
            Repeater::make('questions')
                ->visible(fn (Get $get) => $get('type') === 'quiz')
                ->columnSpanFull()
                ->collapsible()
                ->minItems(1)
                ->itemLabel(fn (array $state) => $state['question']['en'] ?? null)
                ->schema([
                    TextInput::make('question.en')->label('Question (English)')->required(),
                    TextInput::make('question.bn')->label('Question (Bangla)')->required(),
                    Repeater::make('options')
                        ->minItems(2)->maxItems(6)->defaultItems(2)
                        ->grid(2)
                        ->schema([
                            TextInput::make('en')->label('Option (English)')->required(),
                            TextInput::make('bn')->label('Option (Bangla)')->required(),
                        ]),
                    TextInput::make('answer')->label('Correct option number')
                        ->helperText('1 for the first option, 2 for the second, and so on.')
                        ->numeric()->minValue(1)->required()
                        // Stored 0-based.
                        ->formatStateUsing(fn ($state) => $state === null ? null : $state + 1)
                        ->dehydrateStateUsing(fn ($state) => (int) $state - 1),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->defaultSort('position')
            ->columns([
                TextColumn::make('title')->formatStateUsing(fn (Assessment $record) => $record->tr('title', 'en')),
                TextColumn::make('type')->badge(),
                TextColumn::make('pass_mark')->suffix('%'),
                TextColumn::make('questions')->label('Questions')->state(fn (Assessment $record) => count($record->questions ?? [])),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}

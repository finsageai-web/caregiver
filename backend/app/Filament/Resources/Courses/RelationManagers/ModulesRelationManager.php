<?php

namespace App\Filament\Resources\Courses\RelationManagers;

use App\Enums\LessonType;
use App\Models\CourseModule;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ModulesRelationManager extends RelationManager
{
    protected static string $relationship = 'modules';

    protected static ?string $title = 'Modules and lessons';

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title.en')->label('Module title (English)')->required(),
            TextInput::make('title.bn')->label('Module title (Bangla)')->required(),
            Repeater::make('lessons')
                ->relationship()
                ->orderColumn('position')
                ->columnSpanFull()
                ->collapsible()
                ->itemLabel(fn (array $state) => $state['title']['en'] ?? null)
                ->schema([
                    Grid::make(3)->schema([
                        TextInput::make('title.en')->label('Title (English)')->required(),
                        TextInput::make('title.bn')->label('Title (Bangla)')->required(),
                        Select::make('type')->options(LessonType::options())->required()->live(),
                    ]),
                    Grid::make(2)->visible(fn (Get $get) => in_array($get('type'), ['video', 'pdf'], true))->schema([
                        TextInput::make('media_url.en')->label('Video / PDF link (English)')->url(),
                        TextInput::make('media_url.bn')->label('Video / PDF link (Bangla)')->url(),
                    ]),
                    Grid::make(2)->visible(fn (Get $get) => $get('type') === 'text')->schema([
                        Textarea::make('body.en')->label('Text (English)')->rows(5),
                        Textarea::make('body.bn')->label('Text (Bangla)')->rows(5),
                    ]),
                    Grid::make(2)->schema([
                        TextInput::make('duration_minutes')->numeric()->minValue(0),
                        Toggle::make('downloadable')->default(true)->label('Can be saved for offline'),
                    ]),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->defaultSort('position')
            ->columns([
                TextColumn::make('title')->formatStateUsing(fn (CourseModule $record) => $record->tr('title', 'en')),
                TextColumn::make('lessons_count')->counts('lessons')->label('Lessons'),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}

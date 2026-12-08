<?php

namespace App\Filament\Resources\CaregiverProfiles\RelationManagers;

use App\Enums\CaregiverStatus;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StatusHistoryRelationManager extends RelationManager
{
    protected static string $relationship = 'statusHistory';

    protected static ?string $title = 'Status history';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime(),
                TextColumn::make('from_status')->formatStateUsing(fn (?CaregiverStatus $state) => $state?->label())->placeholder('—'),
                TextColumn::make('to_status')->formatStateUsing(fn (CaregiverStatus $state) => $state->label())->badge(),
                TextColumn::make('reason')->placeholder('—')->wrap(),
                TextColumn::make('changedBy.name')->label('By')->placeholder('Caregiver'),
            ]);
    }
}

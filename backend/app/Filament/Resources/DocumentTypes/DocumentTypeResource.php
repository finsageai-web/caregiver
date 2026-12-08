<?php

namespace App\Filament\Resources\DocumentTypes;

use App\Filament\Resources\DocumentTypes\Pages\CreateDocumentType;
use App\Filament\Resources\DocumentTypes\Pages\EditDocumentType;
use App\Filament\Resources\DocumentTypes\Pages\ListDocumentTypes;
use App\Models\DocumentType;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class DocumentTypeResource extends Resource
{
    protected static ?string $model = DocumentType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('code')->required()->alphaDash()->maxLength(40)->unique(ignoreRecord: true)
                ->disabledOn('edit')->helperText('Used by the apps. Cannot change later.'),
            TextInput::make('position')->numeric()->default(0),
            TextInput::make('name.en')->label('Name (English)')->required(),
            TextInput::make('name.bn')->label('Name (Bangla)')->required(),
            Toggle::make('required_for_verification')->helperText('Must be uploaded before the profile can be submitted.'),
            Toggle::make('required_for_overseas')->helperText('Needed before an overseas offer.'),
            Toggle::make('has_expiry')->helperText('Caregiver must enter an expiry date.'),
            Toggle::make('is_sensitive')->default(true),
            Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('code')->searchable(),
                TextColumn::make('name')->formatStateUsing(fn (DocumentType $record) => $record->tr('name', 'en')),
                IconColumn::make('required_for_verification')->label('Verification')->boolean(),
                IconColumn::make('required_for_overseas')->label('Overseas')->boolean(),
                IconColumn::make('has_expiry')->label('Expiry')->boolean(),
                IconColumn::make('is_active')->label('Active')->boolean(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDocumentTypes::route('/'),
            'create' => CreateDocumentType::route('/create'),
            'edit' => EditDocumentType::route('/{record}/edit'),
        ];
    }
}

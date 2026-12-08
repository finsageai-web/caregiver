<?php

namespace App\Filament\Resources\CaregiverProfiles\RelationManagers;

use App\Enums\DocumentStatus;
use App\Enums\Permission;
use App\Models\Document;
use App\Services\DocumentService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'documents';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        $can = fn (Permission $p) => auth()->user()->can($p->value);

        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('type'))
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('type.name')->label('Type')->formatStateUsing(fn (Document $record) => $record->type->tr('name', 'en')),
                TextColumn::make('original_name')->label('File')->limit(30),
                TextColumn::make('expires_on')->date()->placeholder('—')
                    ->color(fn (Document $record) => $record->expires_on?->isBefore(now()->addDays(60)) ? 'danger' : null),
                TextColumn::make('status')->badge()
                    ->color(fn (DocumentStatus $state) => match ($state) {
                        DocumentStatus::Approved => 'success',
                        DocumentStatus::Rejected => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('rejection_reason')->placeholder('—')->limit(40)->toggleable(),
                TextColumn::make('created_at')->label('Uploaded')->since(),
            ])
            ->recordActions([
                // Every open is written to the audit log before the link is generated.
                Action::make('open')
                    ->icon('heroicon-o-eye')
                    ->visible(fn () => $can(Permission::ViewSensitiveDocuments))
                    ->action(function (Document $record) {
                        $url = app(DocumentService::class)->linkFor($record, auth()->user());
                        $this->js('window.open('.json_encode($url).', "_blank")');
                    }),
                Action::make('approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (Document $record) => $can(Permission::ReviewDocuments) && $record->status !== DocumentStatus::Approved)
                    ->action(function (Document $record) {
                        app(DocumentService::class)->approve($record, auth()->user());
                        Notification::make()->success()->title('Document approved')->send();
                    }),
                Action::make('reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->schema([Textarea::make('reason')->required()->maxLength(500)])
                    ->visible(fn (Document $record) => $can(Permission::ReviewDocuments) && $record->status !== DocumentStatus::Rejected)
                    ->action(function (Document $record, array $data) {
                        app(DocumentService::class)->reject($record, auth()->user(), $data['reason']);
                        Notification::make()->warning()->title('Document rejected')->send();
                    }),
            ]);
    }
}

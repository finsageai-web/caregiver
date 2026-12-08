<?php

namespace App\Filament\Resources\Certificates;

use App\Enums\Permission;
use App\Filament\Resources\Certificates\Pages\ListCertificates;
use App\Models\Certificate;
use App\Services\TrainingService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class CertificateResource extends Resource
{
    protected static ?string $model = Certificate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static string|UnitEnum|null $navigationGroup = 'Training';

    protected static ?int $navigationSort = 4;

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['caregiverProfile', 'course']))
            ->defaultSort('issued_at', 'desc')
            ->columns([
                TextColumn::make('code')->searchable()->copyable()->fontFamily('mono'),
                TextColumn::make('caregiverProfile.full_name_en')->label('Holder')->searchable(),
                TextColumn::make('course.title')->label('Course')->formatStateUsing(fn (Certificate $record) => $record->course->tr('title', 'en')),
                TextColumn::make('issued_at')->date()->sortable(),
                TextColumn::make('expires_at')->date()->placeholder('Never'),
                TextColumn::make('status')->state(fn (Certificate $record) => $record->status())->badge()
                    ->color(fn (string $state) => match ($state) {
                        'valid' => 'success',
                        'expired' => 'warning',
                        default => 'danger',
                    }),
            ])
            ->recordActions([
                Action::make('revoke')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->visible(fn (Certificate $record) => $record->revoked_at === null && auth()->user()->can(Permission::IssueCertificates->value))
                    ->schema([Textarea::make('reason')->required()->maxLength(500)])
                    ->action(function (Certificate $record, array $data) {
                        app(TrainingService::class)->revokeCertificate($record, auth()->user(), $data['reason']);
                        Notification::make()->warning()->title('Certificate revoked')->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListCertificates::route('/')];
    }
}

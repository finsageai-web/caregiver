<?php

namespace App\Filament\Resources\CaregiverProfiles;

use App\Enums\CaregiverStatus;
use App\Filament\Resources\CaregiverProfiles\Pages\ListCaregiverProfiles;
use App\Filament\Resources\CaregiverProfiles\Pages\ViewCaregiverProfile;
use App\Filament\Resources\CaregiverProfiles\RelationManagers\DocumentsRelationManager;
use App\Filament\Resources\CaregiverProfiles\RelationManagers\EnrollmentsRelationManager;
use App\Filament\Resources\CaregiverProfiles\RelationManagers\StatusHistoryRelationManager;
use App\Models\CaregiverProfile;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class CaregiverProfileResource extends Resource
{
    protected static ?string $model = CaregiverProfile::class;

    protected static ?string $modelLabel = 'caregiver';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Caregivers';

    protected static ?int $navigationSort = 1;

    public static function statusColor(?CaregiverStatus $status): string
    {
        return match ($status) {
            CaregiverStatus::Verified => 'success',
            CaregiverStatus::PendingReview => 'warning',
            CaregiverStatus::Rejected, CaregiverStatus::Suspended => 'danger',
            default => 'gray',
        };
    }

    public static function getNavigationBadge(): ?string
    {
        $count = CaregiverProfile::where('status', CaregiverStatus::PendingReview)->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Waiting for review';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identity')->columns(3)->schema([
                TextEntry::make('full_name_en')->label('Name (passport)'),
                TextEntry::make('full_name_bn')->label('Name (Bangla)')->placeholder('—'),
                TextEntry::make('user.phone')->label('Phone'),
                TextEntry::make('gender')->placeholder('—'),
                TextEntry::make('date_of_birth')->date()->placeholder('—'),
                TextEntry::make('nid_number')->label('NID')->placeholder('—'),
                TextEntry::make('passport_number')->placeholder('—'),
                TextEntry::make('district')->placeholder('—'),
                TextEntry::make('address')->placeholder('—'),
            ]),
            Section::make('Work')->columns(3)->schema([
                TextEntry::make('years_experience')->suffix(' years'),
                TextEntry::make('height_cm')->suffix(' cm')->placeholder('—'),
                TextEntry::make('weight_kg')->suffix(' kg')->placeholder('—'),
                TextEntry::make('skills.skill')->badge()->label('Skills')->placeholder('—'),
                TextEntry::make('languages')->label('Languages')
                    ->state(fn (CaregiverProfile $r) => $r->languages->map(fn ($l) => "{$l->language} ({$l->proficiency})")->implode(', '))
                    ->placeholder('—'),
                TextEntry::make('preferred_countries')->badge()->placeholder('—'),
                IconEntry::make('available_for_local')->boolean(),
                IconEntry::make('available_for_overseas')->boolean(),
                TextEntry::make('bio')->columnSpanFull()->placeholder('—'),
            ]),
            Section::make('Verification')->columns(3)->schema([
                TextEntry::make('status')->badge()
                    ->formatStateUsing(fn (CaregiverStatus $state) => $state->label())
                    ->color(fn (CaregiverStatus $state) => self::statusColor($state)),
                TextEntry::make('submitted_at')->dateTime()->placeholder('—'),
                TextEntry::make('verified_at')->dateTime()->placeholder('—'),
                TextEntry::make('verifier.name')->label('Verified by')->placeholder('—'),
                TextEntry::make('status_reason')->label('Reason')->placeholder('—')->columnSpan(2),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'))
            ->defaultSort('submitted_at', 'desc')
            ->columns([
                TextColumn::make('full_name_en')->label('Name')->searchable()->placeholder('(not filled)'),
                TextColumn::make('user.phone')->label('Phone')->searchable(),
                TextColumn::make('district')->sortable()->toggleable(),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (CaregiverStatus $state) => $state->label())
                    ->color(fn (CaregiverStatus $state) => self::statusColor($state)),
                TextColumn::make('submitted_at')->since()->sortable()->placeholder('—'),
                TextColumn::make('created_at')->label('Signed up')->date()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options(CaregiverStatus::options()),
                SelectFilter::make('district')->options(fn () => CaregiverProfile::query()->whereNotNull('district')->distinct()->orderBy('district')->pluck('district', 'district')->all()),
            ])
            ->recordActions([ViewAction::make()]);
    }

    public static function getRelations(): array
    {
        return [
            DocumentsRelationManager::class,
            EnrollmentsRelationManager::class,
            StatusHistoryRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCaregiverProfiles::route('/'),
            'view' => ViewCaregiverProfile::route('/{record}'),
        ];
    }
}

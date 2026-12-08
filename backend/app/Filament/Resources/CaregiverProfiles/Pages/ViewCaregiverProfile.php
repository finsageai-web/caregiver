<?php

namespace App\Filament\Resources\CaregiverProfiles\Pages;

use App\Enums\CaregiverStatus;
use App\Enums\Permission;
use App\Filament\Resources\CaregiverProfiles\CaregiverProfileResource;
use App\Models\CaregiverProfile;
use App\Services\CaregiverVerificationService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewCaregiverProfile extends ViewRecord
{
    protected static string $resource = CaregiverProfileResource::class;

    protected function getHeaderActions(): array
    {
        $service = fn () => app(CaregiverVerificationService::class);
        $can = fn (Permission $p) => auth()->user()->can($p->value);

        return [
            Action::make('approve')
                ->label('Approve')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->modalDescription('The caregiver gets the Verified badge and becomes visible to clients and employers.')
                ->visible(fn (CaregiverProfile $record) => $can(Permission::VerifyCaregivers)
                    && in_array($record->status, [CaregiverStatus::PendingReview, CaregiverStatus::Suspended], true))
                ->action(function (CaregiverProfile $record) use ($service) {
                    $service()->approve($record, auth()->user());
                    Notification::make()->success()->title('Caregiver verified')->send();
                }),
            Action::make('reject')
                ->label('Reject')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->schema([Textarea::make('reason')->label('Reason shown to the caregiver')->required()->maxLength(500)])
                ->visible(fn (CaregiverProfile $record) => $can(Permission::VerifyCaregivers) && $record->status === CaregiverStatus::PendingReview)
                ->action(function (CaregiverProfile $record, array $data) use ($service) {
                    $service()->reject($record, auth()->user(), $data['reason']);
                    Notification::make()->warning()->title('Profile sent back to the caregiver')->send();
                }),
            Action::make('suspend')
                ->label('Suspend')
                ->icon('heroicon-o-no-symbol')
                ->color('gray')
                ->schema([Textarea::make('reason')->required()->maxLength(500)])
                ->visible(fn (CaregiverProfile $record) => $can(Permission::SuspendCaregivers)
                    && in_array($record->status, [CaregiverStatus::Verified, CaregiverStatus::PendingReview], true))
                ->action(function (CaregiverProfile $record, array $data) use ($service) {
                    $service()->suspend($record, auth()->user(), $data['reason']);
                    Notification::make()->warning()->title('Caregiver suspended')->send();
                }),
        ];
    }
}

<?php

namespace App\Filament\Resources\CaregiverProfiles\Pages;

use App\Enums\CaregiverStatus;
use App\Filament\Resources\CaregiverProfiles\CaregiverProfileResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListCaregiverProfiles extends ListRecords
{
    protected static string $resource = CaregiverProfileResource::class;

    public function getTabs(): array
    {
        return [
            'review' => Tab::make('Waiting for review')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', CaregiverStatus::PendingReview)),
            'verified' => Tab::make('Verified')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', CaregiverStatus::Verified)),
            'all' => Tab::make('All'),
        ];
    }
}

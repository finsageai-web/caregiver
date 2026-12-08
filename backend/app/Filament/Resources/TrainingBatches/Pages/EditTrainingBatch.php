<?php

namespace App\Filament\Resources\TrainingBatches\Pages;

use App\Filament\Resources\TrainingBatches\TrainingBatchResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTrainingBatch extends EditRecord
{
    protected static string $resource = TrainingBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

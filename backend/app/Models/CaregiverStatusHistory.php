<?php

namespace App\Models;

use App\Enums\CaregiverStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaregiverStatusHistory extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'caregiver_status_history';

    protected $fillable = ['caregiver_profile_id', 'from_status', 'to_status', 'reason', 'changed_by'];

    protected function casts(): array
    {
        return ['from_status' => CaregiverStatus::class, 'to_status' => CaregiverStatus::class];
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

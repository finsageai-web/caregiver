<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BatchAttendance extends Model
{
    protected $fillable = ['training_batch_id', 'enrollment_id', 'session_date', 'present', 'marked_by'];

    protected function casts(): array
    {
        return ['session_date' => 'date', 'present' => 'boolean'];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}

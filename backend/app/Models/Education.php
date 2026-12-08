<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'education';

    protected $fillable = ['caregiver_profile_id', 'level', 'institution', 'passing_year', 'result'];
}

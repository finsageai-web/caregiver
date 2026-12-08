<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaregiverLanguage extends Model
{
    public $timestamps = false;

    public const PROFICIENCIES = ['basic', 'conversational', 'fluent', 'native'];

    protected $fillable = ['caregiver_profile_id', 'language', 'proficiency', 'test_name', 'test_score'];
}

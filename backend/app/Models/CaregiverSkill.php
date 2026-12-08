<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaregiverSkill extends Model
{
    public $timestamps = false;

    /** Skill tags offered in the apps. Free text is rejected so search stays clean. */
    public const ALLOWED = [
        'elderly_care', 'dementia_care', 'patient_care', 'post_surgery_care', 'disability_care',
        'child_care', 'first_aid', 'cooking', 'housekeeping', 'mobility_support', 'medication_support',
    ];

    protected $fillable = ['caregiver_profile_id', 'skill'];
}

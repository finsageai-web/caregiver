<?php

namespace App\Enums;

/**
 * Roles from the architecture doc. Outside users: caregiver, employer, local_client.
 * Staff (admin panel): verification_officer, recruiter, trainer, finance, super_admin.
 */
enum Role: string
{
    case Caregiver = 'caregiver';
    case Employer = 'employer';
    case LocalClient = 'local_client';
    case VerificationOfficer = 'verification_officer';
    case Recruiter = 'recruiter';
    case Trainer = 'trainer';
    case Finance = 'finance';
    case SuperAdmin = 'super_admin';

    /** @return list<self> */
    public static function staff(): array
    {
        return [self::VerificationOfficer, self::Recruiter, self::Trainer, self::Finance, self::SuperAdmin];
    }

    /** @return list<string> */
    public static function staffValues(): array
    {
        return array_map(fn (self $r) => $r->value, self::staff());
    }
}

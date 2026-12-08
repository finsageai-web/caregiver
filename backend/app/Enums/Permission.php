<?php

namespace App\Enums;

/**
 * Fine-grained permissions checked in policies and the admin panel.
 * The map of role => permissions lives in RolesAndPermissionsSeeder.
 */
enum Permission: string
{
    case ViewCaregivers = 'caregivers.view';
    case VerifyCaregivers = 'caregivers.verify';
    case SuspendCaregivers = 'caregivers.suspend';
    case ViewSensitiveDocuments = 'documents.view_sensitive';
    case ReviewDocuments = 'documents.review';
    case ManageDocumentTypes = 'document_types.manage';
    case ManageCourses = 'courses.manage';
    case ManageBatches = 'batches.manage';
    case GradeAssessments = 'assessments.grade';
    case ManageEnrollments = 'enrollments.manage';
    case IssueCertificates = 'certificates.issue';
    case ManageStaff = 'staff.manage';
    case ViewAuditLog = 'audit_log.view';
}

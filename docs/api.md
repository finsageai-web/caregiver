# API v1

Base URL: `/api/v1`. JSON in and out. Send `Accept: application/json` and, after sign-in,
`Authorization: Bearer <token>`. Messages come back in the user's language (`bn` or `en`); before
sign-in the `Accept-Language` header decides. Validation errors are HTTP 422 with an `errors` object.

## Auth

| Method | Path | Body | Notes |
| --- | --- | --- | --- |
| POST | `/auth/otp/request` | `phone` | Sends a 6-digit code. 1 per minute, 5 per hour per phone. |
| POST | `/auth/otp/verify` | `phone, code, device_name, platform?, push_token?, locale?` | 201 on first sign-up, 200 after. Returns `token`. |
| POST | `/auth/login` | `email, password, device_name` | Staff and employer accounts. |
| POST | `/auth/logout` | | Revokes this device's token only. |
| GET / PATCH | `/me` | `name?, locale?` | |
| POST | `/devices` | `push_token, platform` | Update the push token for this device. |

Phone numbers are accepted as `01XXXXXXXXX`, `8801XXXXXXXXX` or `+8801XXXXXXXXX` and stored as E.164.

## Caregiver profile (role: caregiver)

| Method | Path | Notes |
| --- | --- | --- |
| GET | `/caregiver/profile` | Includes `completion.percent`, `missing_fields`, `missing_documents`. |
| PATCH | `/caregiver/profile` | Any of the profile fields. Blocked while under review. |
| PUT | `/caregiver/profile/skills` | `skills: [elderly_care, first_aid, ...]` replaces the list. |
| PUT | `/caregiver/profile/languages` | `languages: [{language, proficiency, test_name?, test_score?}]` |
| PUT | `/caregiver/profile/work-experiences` | `work_experiences: [...]` |
| PUT | `/caregiver/profile/education` | `education: [...]` |
| POST | `/caregiver/profile/submit` | Draft or rejected → pending review. |

## Documents

| Method | Path | Notes |
| --- | --- | --- |
| GET | `/document-types` | Public. Which documents exist and which are required. |
| GET | `/caregiver/documents` | |
| POST | `/caregiver/documents` | multipart: `type, file, document_number?, issued_on?, expires_on?`. jpg/png/webp/pdf, 10 MB. |
| GET | `/caregiver/documents/{id}/link` | Link valid for 5 minutes. Logged. |
| DELETE | `/caregiver/documents/{id}` | Only while pending. |

## Training

| Method | Path | Notes |
| --- | --- | --- |
| GET | `/courses?level=` | Public catalogue. |
| GET | `/courses/{slug}` | Modules, lessons, assessments, upcoming practical batches. No answers. |
| POST | `/caregiver/courses/{slug}/enroll` | `training_batch_id?`. Paid courses start as `pending_payment`. |
| GET | `/caregiver/enrollments` | |
| GET | `/caregiver/enrollments/{id}` | Progress, attempts, certificate. |
| GET | `/caregiver/enrollments/{id}/lessons/{lessonId}` | Lesson content (text or media link). |
| POST | `/caregiver/enrollments/{id}/lessons/{lessonId}/complete` | |
| GET | `/caregiver/enrollments/{id}/quizzes/{assessmentId}` | Questions and options, no answers. |
| POST | `/caregiver/enrollments/{id}/quizzes/{assessmentId}/attempts` | `answers: [optionIndex, ...]` by question order. |
| GET | `/caregiver/certificates` | |
| GET | `/certificates/verify/{code}` | Public. Holder name, course, dates, status (valid, expired, revoked). |

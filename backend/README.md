# CareGiver backend

Laravel 13 API and Filament 5 admin panel on PostgreSQL.

## Run locally

Requirements: PHP 8.3+, Composer, PostgreSQL 16.

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
# create the database named in .env (default: caregiver / caregiver / secret)
php artisan migrate --seed
php artisan serve
```

- Admin panel: http://localhost:8000/admin, sign in as `admin@caregiver.test` / `password`
  (created by the seeder in `local` only; change it immediately anywhere else).
- API: http://localhost:8000/api/v1. Endpoint list in [../docs/api.md](../docs/api.md).
- In development, SMS messages are written to `storage/logs/laravel.log` and the OTP is always
  `OTP_TEST_CODE` (123456) unless `APP_ENV=production`.

## Tests

```bash
php artisan test              # SQLite in memory, fast
vendor/bin/pint --test        # code style
```

CI runs the same suite on PostgreSQL 16 for every pull request.

## How it is put together

| Area | Where |
| --- | --- |
| Roles and permissions | `app/Enums/Role.php`, `app/Enums/Permission.php`, `database/seeders/RolesAndPermissionsSeeder.php` |
| Phone OTP sign-in | `app/Services/OtpService.php`, `app/Http/Controllers/Api/V1/AuthController.php` |
| Caregiver verification | `app/Services/CaregiverVerificationService.php` (status history + audit log) |
| Documents | `app/Services/DocumentService.php`, private `documents` disk, links expire after 5 minutes |
| Training and certificates | `app/Services/TrainingService.php` |
| Admin panel | `app/Filament/Resources/*` |
| Bangla / English | `lang/bn`, `lang/en`; content columns are JSON `{"en": ..., "bn": ...}` |

### Rules worth knowing

- Caregivers sign in with phone + SMS code; staff with email + password. One API token per device.
- A profile can be submitted only when the required fields and the documents marked
  "required for verification" (NID front, NID back, selfie) are uploaded. It is locked while under review.
- NID, passport and document numbers are encrypted at rest. Every time staff or the caregiver opens a
  document, an `audit_logs` row is written first.
- Money is stored as integers in the smallest unit (poisha) with a currency code.
- A course is complete when every lesson is done and every assessment has a passing attempt. Courses
  that require a practical exam wait for a trainer's grade. Completion issues a certificate with a
  public code (`CG-XXXX-XXXX`) checked at `GET /api/v1/certificates/verify/{code}`.
- Failed quizzes can be retaken after the course's wait period (14 days by default).

### Staff roles

| Role | Can |
| --- | --- |
| verification_officer | View caregivers, open documents, approve or reject documents and profiles |
| recruiter | As above, plus suspend caregivers |
| trainer | Courses, practical batches, attendance, grading, certificates |
| finance | Mark paid enrollments |
| super_admin | Everything, including staff accounts and the audit log |

## Not built yet

- Real SMS gateway driver (the `SmsSender` interface is ready; only the log driver exists).
- Online payments (SSLCommerz / bKash). Paid enrollments wait for staff to mark them paid.
- Push notifications (device tokens are already stored), document expiry reminders, virus scanning.
- Direct-to-storage uploads with presigned URLs (uploads go through the API for now).

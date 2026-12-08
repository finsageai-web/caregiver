# CareGiver

Platform for registering, verifying and training caregivers in Bangladesh, and placing them in
overseas jobs and local home-care work.

## Repository layout

| Path | What | Status |
| --- | --- | --- |
| `backend/` | Laravel 13 API (`/api/v1`) and Filament admin panel (`/admin`), PostgreSQL | Phase 1 in progress |
| `apps/mobile/` | Flutter caregiver app (Android first) | Phase 1 in progress |
| `apps/web/` | Next.js public site and certificate check; employer portal in phase 2 | Phase 1 in progress |
| `docs/` | API notes and decisions | |

One API serves every front end. The apps never talk to the database or outside services directly;
the API enforces roles and writes the audit log.

## Build phases

1. **Register, verify, train** (this phase): phone sign-up, profile and documents, staff verification,
   courses with quizzes and practical exams, certificates, Bangla and English.
2. Overseas employers and placements.
3. Local home-care bookings.
4. Scale and extras.

## Getting started

See [backend/README.md](backend/README.md), [apps/web/README.md](apps/web/README.md) and
[apps/mobile/README.md](apps/mobile/README.md).

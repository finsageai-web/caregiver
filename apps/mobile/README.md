# CareGiver app (Flutter)

The caregiver's app: sign in with a phone number and SMS code, fill in the profile, upload
documents, send the profile for review, take courses and quizzes, and see certificates.
Bangla and English, Android first.

## Run

Requires the Flutter stable SDK (3.50 or newer, which ships Material as `material_ui`).

```bash
cd apps/mobile
flutter pub get
# Android emulator talking to `php artisan serve` on your computer:
flutter run --dart-define=API_URL=http://10.0.2.2:8000
```

In development the backend accepts the code `123456` for any phone number.
Release builds must point `API_URL` at an https address.

## Checks

```bash
flutter analyze
dart format --set-exit-if-changed lib test
flutter test
```

Widget tests run the real screens against a small fake of the API (`test/fake_backend.dart`).

## Layout

| Path | What |
| --- | --- |
| `lib/api/` | `ApiClient` (one method per endpoint in `docs/api.md`) and models |
| `lib/state/` | `Session`: token, signed-in user, app language |
| `lib/screens/` | Sign-in, home, profile and documents, training, quizzes, certificates |
| `lib/l10n/` | `app_en.arb` and `app_bn.arb`; `flutter gen-l10n` writes the Dart files next to them |

## Not built yet

- In-app video player with offline download (lessons link out for now).
- Push notifications (the API already stores device tokens).
- Online payment for paid courses.
- Jobs tab (phase 2 and 3).

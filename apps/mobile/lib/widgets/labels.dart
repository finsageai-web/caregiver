import 'package:flutter/widgets.dart';

import '../l10n/app_localizations.dart';

/// Display names for codes the API returns.
extension Labels on AppLocalizations {
  String status(String code) => switch (code) {
    'pending_review' => statusPendingReview,
    'verified' => statusVerified,
    'rejected' => statusRejected,
    'suspended' => statusSuspended,
    _ => statusDraft,
  };

  String level(String code) => switch (code) {
    'specialised' => levelSpecialised,
    'overseas_ready' => levelOverseasReady,
    _ => levelFoundation,
  };

  String skill(String code) => switch (code) {
    'elderly_care' => skillElderlyCare,
    'dementia_care' => skillDementiaCare,
    'patient_care' => skillPatientCare,
    'post_surgery_care' => skillPostSurgeryCare,
    'disability_care' => skillDisabilityCare,
    'child_care' => skillChildCare,
    'first_aid' => skillFirstAid,
    'cooking' => skillCooking,
    'housekeeping' => skillHousekeeping,
    'mobility_support' => skillMobilitySupport,
    'medication_support' => skillMedicationSupport,
    _ => code,
  };

  String field(String code) => switch (code) {
    'full_name_en' => fieldFullNameEn,
    'gender' => fieldGender,
    'date_of_birth' => fieldDateOfBirth,
    'district' => fieldDistrict,
    'nid_number' => fieldNid,
    _ => code,
  };

  String certStatus(String code) => switch (code) {
    'expired' => certExpired,
    'revoked' => certRevoked,
    _ => certValid,
  };
}

const skillCodes = [
  'elderly_care',
  'dementia_care',
  'patient_care',
  'post_surgery_care',
  'disability_care',
  'child_care',
  'first_aid',
  'cooking',
  'housekeeping',
  'mobility_support',
  'medication_support',
];

/// Bangla digits in Bangla mode.
String localDigits(BuildContext context, Object value) {
  final s = value.toString();
  if (Localizations.localeOf(context).languageCode != 'bn') return s;
  const bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
  return s.replaceAllMapped(RegExp(r'\d'), (m) => bn[int.parse(m[0]!)]);
}

String money(BuildContext context, int amount) => '৳${localDigits(context, (amount / 100).round())}';

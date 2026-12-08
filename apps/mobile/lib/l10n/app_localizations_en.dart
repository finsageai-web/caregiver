// ignore: unused_import
import 'package:intl/intl.dart' as intl;

import 'app_localizations.dart';

// ignore_for_file: type=lint

/// The translations for English (`en`).
class AppLocalizationsEn extends AppLocalizations {
  AppLocalizationsEn([String locale = 'en']) : super(locale);

  @override
  String get appTitle => 'CareGiver';

  @override
  String get signInTitle => 'Sign in with your phone';

  @override
  String get signInLead => 'We will send a 6-digit code by SMS.';

  @override
  String get phoneLabel => 'Mobile number';

  @override
  String get phoneInvalid => 'Enter a valid Bangladeshi mobile number, for example 01712345678.';

  @override
  String get sendCode => 'Send code';

  @override
  String get otpTitle => 'Enter the code';

  @override
  String otpLead(String phone) {
    return 'We sent a code to $phone.';
  }

  @override
  String get otpLabel => '6-digit code';

  @override
  String get verify => 'Continue';

  @override
  String get resendCode => 'Send a new code';

  @override
  String get networkError => 'Could not reach the server. Check your internet and try again.';

  @override
  String get retry => 'Try again';

  @override
  String get tabHome => 'Home';

  @override
  String get tabTraining => 'Training';

  @override
  String get tabProfile => 'Profile';

  @override
  String get tabCertificates => 'Certificates';

  @override
  String get language => 'Language';

  @override
  String get signOut => 'Sign out';

  @override
  String get greeting => 'Welcome';

  @override
  String profileProgress(String percent) {
    return 'Profile $percent% complete';
  }

  @override
  String get statusDraft => 'Not submitted';

  @override
  String get statusPendingReview => 'Under review';

  @override
  String get statusVerified => 'Verified';

  @override
  String get statusRejected => 'Needs changes';

  @override
  String get statusSuspended => 'Suspended';

  @override
  String get statusDraftHelp => 'Complete your profile and upload your documents, then send it for review.';

  @override
  String get statusPendingHelp => 'Our team is checking your documents. This takes up to 3 working days.';

  @override
  String get statusVerifiedHelp => 'You are verified. Clients and employers can now see your profile.';

  @override
  String statusRejectedHelp(String reason) {
    return 'Please fix this and send your profile again: $reason';
  }

  @override
  String get statusSuspendedHelp => 'Your account is paused. Please contact support.';

  @override
  String get continueTraining => 'Continue training';

  @override
  String get noTrainingYet => 'You have not started a course yet.';

  @override
  String get browseCourses => 'Browse courses';

  @override
  String get editProfile => 'Edit details';

  @override
  String get documents => 'Documents';

  @override
  String get skills => 'Skills';

  @override
  String get submitForReview => 'Send for review';

  @override
  String get submitted => 'Sent for review.';

  @override
  String missingFields(String items) {
    return 'Still needed: $items';
  }

  @override
  String get nameEn => 'Full name as on passport (English)';

  @override
  String get nameBn => 'Name in Bangla';

  @override
  String get gender => 'Gender';

  @override
  String get genderFemale => 'Female';

  @override
  String get genderMale => 'Male';

  @override
  String get genderOther => 'Other';

  @override
  String get dateOfBirth => 'Date of birth';

  @override
  String get nid => 'NID number';

  @override
  String get district => 'District';

  @override
  String get yearsExperience => 'Years of care experience';

  @override
  String get availableLocal => 'I want local home-care jobs';

  @override
  String get availableOverseas => 'I want to work overseas';

  @override
  String get save => 'Save';

  @override
  String get saved => 'Saved.';

  @override
  String get required => 'Required';

  @override
  String get requiredDoc => 'Required';

  @override
  String get upload => 'Upload';

  @override
  String get takePhoto => 'Take a photo';

  @override
  String get chooseFromGallery => 'Choose from gallery';

  @override
  String get docPending => 'Waiting for review';

  @override
  String get docApproved => 'Approved';

  @override
  String docRejected(String reason) {
    return 'Rejected: $reason';
  }

  @override
  String get notUploaded => 'Not uploaded';

  @override
  String get expiryDate => 'Expiry date';

  @override
  String get delete => 'Delete';

  @override
  String get uploaded => 'Uploaded.';

  @override
  String get courses => 'Courses';

  @override
  String get myCourses => 'My courses';

  @override
  String get free => 'Free';

  @override
  String hours(String n) {
    return '$n hours';
  }

  @override
  String get practicalExam => 'Practical exam';

  @override
  String get levelFoundation => 'Foundation';

  @override
  String get levelSpecialised => 'Specialised';

  @override
  String get levelOverseasReady => 'Overseas ready';

  @override
  String get enroll => 'Enrol';

  @override
  String get enrolled => 'Enrolled';

  @override
  String get pendingPayment =>
      'Waiting for payment. Pay the fee at the training centre; online payment is coming soon.';

  @override
  String progress(String percent) {
    return '$percent% done';
  }

  @override
  String get lessons => 'Lessons';

  @override
  String get tests => 'Tests';

  @override
  String get markDone => 'Mark as done';

  @override
  String get done => 'Done';

  @override
  String get openLink => 'Open the video or PDF';

  @override
  String get linkCopied => 'Link copied. Paste it in your browser.';

  @override
  String get startQuiz => 'Start test';

  @override
  String passMark(String n) {
    return 'Pass mark $n%';
  }

  @override
  String get passed => 'Passed';

  @override
  String lastScore(String n) {
    return 'Last score $n%';
  }

  @override
  String get practicalHelp => 'Book your practical exam at a training centre. The trainer will enter your result.';

  @override
  String questionOf(String current, String total) {
    return 'Question $current of $total';
  }

  @override
  String get next => 'Next';

  @override
  String get back => 'Back';

  @override
  String get submit => 'Submit';

  @override
  String quizPassed(String score) {
    return 'You passed with $score%.';
  }

  @override
  String quizFailed(String score, String passMark) {
    return 'You scored $score%. You need $passMark% to pass.';
  }

  @override
  String certificateEarned(String code) {
    return 'Certificate earned: $code';
  }

  @override
  String get noCertificates => 'Finish a course to earn your first certificate.';

  @override
  String certificateCode(String code) {
    return 'Code $code';
  }

  @override
  String validUntil(String date) {
    return 'Valid until $date';
  }

  @override
  String get certValid => 'Valid';

  @override
  String get certExpired => 'Expired';

  @override
  String get certRevoked => 'Revoked';

  @override
  String get shareCode => 'Copy check link';

  @override
  String get copied => 'Copied.';

  @override
  String get fieldFullNameEn => 'name';

  @override
  String get fieldGender => 'gender';

  @override
  String get fieldDateOfBirth => 'date of birth';

  @override
  String get fieldDistrict => 'district';

  @override
  String get fieldNid => 'NID number';

  @override
  String get skillElderlyCare => 'Elderly care';

  @override
  String get skillDementiaCare => 'Dementia care';

  @override
  String get skillPatientCare => 'Patient care';

  @override
  String get skillPostSurgeryCare => 'Post-surgery care';

  @override
  String get skillDisabilityCare => 'Disability care';

  @override
  String get skillChildCare => 'Child care';

  @override
  String get skillFirstAid => 'First aid';

  @override
  String get skillCooking => 'Cooking';

  @override
  String get skillHousekeeping => 'Housekeeping';

  @override
  String get skillMobilitySupport => 'Mobility support';

  @override
  String get skillMedicationSupport => 'Medication support';

  @override
  String get welcomeTagline => 'Train in Bangla, get certified, and work in Bangladesh or abroad.';

  @override
  String get signInBenefitFree => 'Free registration and Foundation course';

  @override
  String get signInBenefitCertificate => 'A certificate employers can check online';

  @override
  String get signInBenefitJobs => 'Home-care jobs in Bangladesh and placements overseas';

  @override
  String get signInPrivacy => 'We use your number only to sign you in and to send you updates about your account.';

  @override
  String get journeyTitle => 'Your path';

  @override
  String get journeyRegister => 'Register';

  @override
  String get journeyVerify => 'Get verified';

  @override
  String get journeyTrain => 'Train';

  @override
  String get journeyCertify => 'Get certified';

  @override
  String get journeyWork => 'Find work';

  @override
  String journeyNext(String step) {
    return 'Next step: $step';
  }

  @override
  String get quickLinks => 'Quick links';

  @override
  String get quickDocuments => 'Upload documents';

  @override
  String get quickCourses => 'Find a course';

  @override
  String get quickCertificates => 'My certificates';

  @override
  String get safetyTitle => 'Stay safe';

  @override
  String get safetyBody =>
      'CareGiver never asks for money for a job promise. Never pay anyone to get an overseas job, and never hand your passport to a stranger.';

  @override
  String get dashboardLead => 'Here is where you are on your caregiving path.';
}

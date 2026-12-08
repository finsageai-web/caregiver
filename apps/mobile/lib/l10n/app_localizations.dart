import 'dart:async';

import 'package:flutter/foundation.dart';
import 'package:flutter/widgets.dart';
import 'package:material_ui/material_ui.dart' show GlobalMaterialLocalizations;
import 'package:intl/intl.dart' as intl;

import 'app_localizations_bn.dart';
import 'app_localizations_en.dart';

// ignore_for_file: type=lint

/// Callers can lookup localized strings with an instance of AppLocalizations
/// returned by `AppLocalizations.of(context)`.
///
/// Applications need to include `AppLocalizations.delegate()` in their app's
/// `localizationDelegates` list, and the locales they support in the app's
/// `supportedLocales` list. For example:
///
/// ```dart
/// import 'l10n/app_localizations.dart';
///
/// return MaterialApp(
///   localizationsDelegates: AppLocalizations.localizationsDelegates,
///   supportedLocales: AppLocalizations.supportedLocales,
///   home: MyApplicationHome(),
/// );
/// ```
///
/// ## Update pubspec.yaml
///
/// Please make sure to update your pubspec.yaml to include the following
/// packages:
///
/// ```yaml
/// dependencies:
///   # Internationalization support.
///   flutter_localizations:
///     sdk: flutter
///   intl: any # Use the pinned version from flutter_localizations
///
///   # Rest of dependencies
/// ```
///
/// ## iOS Applications
///
/// iOS applications define key application metadata, including supported
/// locales, in an Info.plist file that is built into the application bundle.
/// To configure the locales supported by your app, you’ll need to edit this
/// file.
///
/// First, open your project’s ios/Runner.xcworkspace Xcode workspace file.
/// Then, in the Project Navigator, open the Info.plist file under the Runner
/// project’s Runner folder.
///
/// Next, select the Information Property List item, select Add Item from the
/// Editor menu, then select Localizations from the pop-up menu.
///
/// Select and expand the newly-created Localizations item then, for each
/// locale your application supports, add a new item and select the locale
/// you wish to add from the pop-up menu in the Value field. This list should
/// be consistent with the languages listed in the AppLocalizations.supportedLocales
/// property.
abstract class AppLocalizations {
  AppLocalizations(String locale) : localeName = intl.Intl.canonicalizedLocale(locale.toString());

  final String localeName;

  static AppLocalizations of(BuildContext context) {
    return Localizations.of<AppLocalizations>(context, AppLocalizations)!;
  }

  static const LocalizationsDelegate<AppLocalizations> delegate = _AppLocalizationsDelegate();

  /// A list of this localizations delegate along with the default localizations
  /// delegates.
  ///
  /// Returns a list of localizations delegates containing this delegate along with
  /// GlobalMaterialLocalizations.delegates.
  ///
  /// Additional delegates can be added by appending to this list in
  /// MaterialApp. This list does not have to be used at all if a custom list
  /// of delegates is preferred or required.
  static const List<LocalizationsDelegate<dynamic>> localizationsDelegates = <LocalizationsDelegate<dynamic>>[
    delegate,
    ...GlobalMaterialLocalizations.delegates,
  ];

  /// A list of this localizations delegate's supported locales.
  static const List<Locale> supportedLocales = <Locale>[Locale('bn'), Locale('en')];

  /// No description provided for @appTitle.
  ///
  /// In en, this message translates to:
  /// **'CareGiver'**
  String get appTitle;

  /// No description provided for @signInTitle.
  ///
  /// In en, this message translates to:
  /// **'Sign in with your phone'**
  String get signInTitle;

  /// No description provided for @signInLead.
  ///
  /// In en, this message translates to:
  /// **'We will send a 6-digit code by SMS.'**
  String get signInLead;

  /// No description provided for @phoneLabel.
  ///
  /// In en, this message translates to:
  /// **'Mobile number'**
  String get phoneLabel;

  /// No description provided for @phoneInvalid.
  ///
  /// In en, this message translates to:
  /// **'Enter a valid Bangladeshi mobile number, for example 01712345678.'**
  String get phoneInvalid;

  /// No description provided for @sendCode.
  ///
  /// In en, this message translates to:
  /// **'Send code'**
  String get sendCode;

  /// No description provided for @otpTitle.
  ///
  /// In en, this message translates to:
  /// **'Enter the code'**
  String get otpTitle;

  /// No description provided for @otpLead.
  ///
  /// In en, this message translates to:
  /// **'We sent a code to {phone}.'**
  String otpLead(String phone);

  /// No description provided for @otpLabel.
  ///
  /// In en, this message translates to:
  /// **'6-digit code'**
  String get otpLabel;

  /// No description provided for @verify.
  ///
  /// In en, this message translates to:
  /// **'Continue'**
  String get verify;

  /// No description provided for @resendCode.
  ///
  /// In en, this message translates to:
  /// **'Send a new code'**
  String get resendCode;

  /// No description provided for @networkError.
  ///
  /// In en, this message translates to:
  /// **'Could not reach the server. Check your internet and try again.'**
  String get networkError;

  /// No description provided for @retry.
  ///
  /// In en, this message translates to:
  /// **'Try again'**
  String get retry;

  /// No description provided for @tabHome.
  ///
  /// In en, this message translates to:
  /// **'Home'**
  String get tabHome;

  /// No description provided for @tabTraining.
  ///
  /// In en, this message translates to:
  /// **'Training'**
  String get tabTraining;

  /// No description provided for @tabProfile.
  ///
  /// In en, this message translates to:
  /// **'Profile'**
  String get tabProfile;

  /// No description provided for @tabCertificates.
  ///
  /// In en, this message translates to:
  /// **'Certificates'**
  String get tabCertificates;

  /// No description provided for @language.
  ///
  /// In en, this message translates to:
  /// **'Language'**
  String get language;

  /// No description provided for @signOut.
  ///
  /// In en, this message translates to:
  /// **'Sign out'**
  String get signOut;

  /// No description provided for @greeting.
  ///
  /// In en, this message translates to:
  /// **'Welcome'**
  String get greeting;

  /// No description provided for @profileProgress.
  ///
  /// In en, this message translates to:
  /// **'Profile {percent}% complete'**
  String profileProgress(String percent);

  /// No description provided for @statusDraft.
  ///
  /// In en, this message translates to:
  /// **'Not submitted'**
  String get statusDraft;

  /// No description provided for @statusPendingReview.
  ///
  /// In en, this message translates to:
  /// **'Under review'**
  String get statusPendingReview;

  /// No description provided for @statusVerified.
  ///
  /// In en, this message translates to:
  /// **'Verified'**
  String get statusVerified;

  /// No description provided for @statusRejected.
  ///
  /// In en, this message translates to:
  /// **'Needs changes'**
  String get statusRejected;

  /// No description provided for @statusSuspended.
  ///
  /// In en, this message translates to:
  /// **'Suspended'**
  String get statusSuspended;

  /// No description provided for @statusDraftHelp.
  ///
  /// In en, this message translates to:
  /// **'Complete your profile and upload your documents, then send it for review.'**
  String get statusDraftHelp;

  /// No description provided for @statusPendingHelp.
  ///
  /// In en, this message translates to:
  /// **'Our team is checking your documents. This takes up to 3 working days.'**
  String get statusPendingHelp;

  /// No description provided for @statusVerifiedHelp.
  ///
  /// In en, this message translates to:
  /// **'You are verified. Clients and employers can now see your profile.'**
  String get statusVerifiedHelp;

  /// No description provided for @statusRejectedHelp.
  ///
  /// In en, this message translates to:
  /// **'Please fix this and send your profile again: {reason}'**
  String statusRejectedHelp(String reason);

  /// No description provided for @statusSuspendedHelp.
  ///
  /// In en, this message translates to:
  /// **'Your account is paused. Please contact support.'**
  String get statusSuspendedHelp;

  /// No description provided for @continueTraining.
  ///
  /// In en, this message translates to:
  /// **'Continue training'**
  String get continueTraining;

  /// No description provided for @noTrainingYet.
  ///
  /// In en, this message translates to:
  /// **'You have not started a course yet.'**
  String get noTrainingYet;

  /// No description provided for @browseCourses.
  ///
  /// In en, this message translates to:
  /// **'Browse courses'**
  String get browseCourses;

  /// No description provided for @editProfile.
  ///
  /// In en, this message translates to:
  /// **'Edit details'**
  String get editProfile;

  /// No description provided for @documents.
  ///
  /// In en, this message translates to:
  /// **'Documents'**
  String get documents;

  /// No description provided for @skills.
  ///
  /// In en, this message translates to:
  /// **'Skills'**
  String get skills;

  /// No description provided for @submitForReview.
  ///
  /// In en, this message translates to:
  /// **'Send for review'**
  String get submitForReview;

  /// No description provided for @submitted.
  ///
  /// In en, this message translates to:
  /// **'Sent for review.'**
  String get submitted;

  /// No description provided for @missingFields.
  ///
  /// In en, this message translates to:
  /// **'Still needed: {items}'**
  String missingFields(String items);

  /// No description provided for @nameEn.
  ///
  /// In en, this message translates to:
  /// **'Full name as on passport (English)'**
  String get nameEn;

  /// No description provided for @nameBn.
  ///
  /// In en, this message translates to:
  /// **'Name in Bangla'**
  String get nameBn;

  /// No description provided for @gender.
  ///
  /// In en, this message translates to:
  /// **'Gender'**
  String get gender;

  /// No description provided for @genderFemale.
  ///
  /// In en, this message translates to:
  /// **'Female'**
  String get genderFemale;

  /// No description provided for @genderMale.
  ///
  /// In en, this message translates to:
  /// **'Male'**
  String get genderMale;

  /// No description provided for @genderOther.
  ///
  /// In en, this message translates to:
  /// **'Other'**
  String get genderOther;

  /// No description provided for @dateOfBirth.
  ///
  /// In en, this message translates to:
  /// **'Date of birth'**
  String get dateOfBirth;

  /// No description provided for @nid.
  ///
  /// In en, this message translates to:
  /// **'NID number'**
  String get nid;

  /// No description provided for @district.
  ///
  /// In en, this message translates to:
  /// **'District'**
  String get district;

  /// No description provided for @yearsExperience.
  ///
  /// In en, this message translates to:
  /// **'Years of care experience'**
  String get yearsExperience;

  /// No description provided for @availableLocal.
  ///
  /// In en, this message translates to:
  /// **'I want local home-care jobs'**
  String get availableLocal;

  /// No description provided for @availableOverseas.
  ///
  /// In en, this message translates to:
  /// **'I want to work overseas'**
  String get availableOverseas;

  /// No description provided for @save.
  ///
  /// In en, this message translates to:
  /// **'Save'**
  String get save;

  /// No description provided for @saved.
  ///
  /// In en, this message translates to:
  /// **'Saved.'**
  String get saved;

  /// No description provided for @required.
  ///
  /// In en, this message translates to:
  /// **'Required'**
  String get required;

  /// No description provided for @requiredDoc.
  ///
  /// In en, this message translates to:
  /// **'Required'**
  String get requiredDoc;

  /// No description provided for @upload.
  ///
  /// In en, this message translates to:
  /// **'Upload'**
  String get upload;

  /// No description provided for @takePhoto.
  ///
  /// In en, this message translates to:
  /// **'Take a photo'**
  String get takePhoto;

  /// No description provided for @chooseFromGallery.
  ///
  /// In en, this message translates to:
  /// **'Choose from gallery'**
  String get chooseFromGallery;

  /// No description provided for @docPending.
  ///
  /// In en, this message translates to:
  /// **'Waiting for review'**
  String get docPending;

  /// No description provided for @docApproved.
  ///
  /// In en, this message translates to:
  /// **'Approved'**
  String get docApproved;

  /// No description provided for @docRejected.
  ///
  /// In en, this message translates to:
  /// **'Rejected: {reason}'**
  String docRejected(String reason);

  /// No description provided for @notUploaded.
  ///
  /// In en, this message translates to:
  /// **'Not uploaded'**
  String get notUploaded;

  /// No description provided for @expiryDate.
  ///
  /// In en, this message translates to:
  /// **'Expiry date'**
  String get expiryDate;

  /// No description provided for @delete.
  ///
  /// In en, this message translates to:
  /// **'Delete'**
  String get delete;

  /// No description provided for @uploaded.
  ///
  /// In en, this message translates to:
  /// **'Uploaded.'**
  String get uploaded;

  /// No description provided for @courses.
  ///
  /// In en, this message translates to:
  /// **'Courses'**
  String get courses;

  /// No description provided for @myCourses.
  ///
  /// In en, this message translates to:
  /// **'My courses'**
  String get myCourses;

  /// No description provided for @free.
  ///
  /// In en, this message translates to:
  /// **'Free'**
  String get free;

  /// No description provided for @hours.
  ///
  /// In en, this message translates to:
  /// **'{n} hours'**
  String hours(String n);

  /// No description provided for @practicalExam.
  ///
  /// In en, this message translates to:
  /// **'Practical exam'**
  String get practicalExam;

  /// No description provided for @levelFoundation.
  ///
  /// In en, this message translates to:
  /// **'Foundation'**
  String get levelFoundation;

  /// No description provided for @levelSpecialised.
  ///
  /// In en, this message translates to:
  /// **'Specialised'**
  String get levelSpecialised;

  /// No description provided for @levelOverseasReady.
  ///
  /// In en, this message translates to:
  /// **'Overseas ready'**
  String get levelOverseasReady;

  /// No description provided for @enroll.
  ///
  /// In en, this message translates to:
  /// **'Enrol'**
  String get enroll;

  /// No description provided for @enrolled.
  ///
  /// In en, this message translates to:
  /// **'Enrolled'**
  String get enrolled;

  /// No description provided for @pendingPayment.
  ///
  /// In en, this message translates to:
  /// **'Waiting for payment. Pay the fee at the training centre; online payment is coming soon.'**
  String get pendingPayment;

  /// No description provided for @progress.
  ///
  /// In en, this message translates to:
  /// **'{percent}% done'**
  String progress(String percent);

  /// No description provided for @lessons.
  ///
  /// In en, this message translates to:
  /// **'Lessons'**
  String get lessons;

  /// No description provided for @tests.
  ///
  /// In en, this message translates to:
  /// **'Tests'**
  String get tests;

  /// No description provided for @markDone.
  ///
  /// In en, this message translates to:
  /// **'Mark as done'**
  String get markDone;

  /// No description provided for @done.
  ///
  /// In en, this message translates to:
  /// **'Done'**
  String get done;

  /// No description provided for @openLink.
  ///
  /// In en, this message translates to:
  /// **'Open the video or PDF'**
  String get openLink;

  /// No description provided for @linkCopied.
  ///
  /// In en, this message translates to:
  /// **'Link copied. Paste it in your browser.'**
  String get linkCopied;

  /// No description provided for @startQuiz.
  ///
  /// In en, this message translates to:
  /// **'Start test'**
  String get startQuiz;

  /// No description provided for @passMark.
  ///
  /// In en, this message translates to:
  /// **'Pass mark {n}%'**
  String passMark(String n);

  /// No description provided for @passed.
  ///
  /// In en, this message translates to:
  /// **'Passed'**
  String get passed;

  /// No description provided for @lastScore.
  ///
  /// In en, this message translates to:
  /// **'Last score {n}%'**
  String lastScore(String n);

  /// No description provided for @practicalHelp.
  ///
  /// In en, this message translates to:
  /// **'Book your practical exam at a training centre. The trainer will enter your result.'**
  String get practicalHelp;

  /// No description provided for @questionOf.
  ///
  /// In en, this message translates to:
  /// **'Question {current} of {total}'**
  String questionOf(String current, String total);

  /// No description provided for @next.
  ///
  /// In en, this message translates to:
  /// **'Next'**
  String get next;

  /// No description provided for @back.
  ///
  /// In en, this message translates to:
  /// **'Back'**
  String get back;

  /// No description provided for @submit.
  ///
  /// In en, this message translates to:
  /// **'Submit'**
  String get submit;

  /// No description provided for @quizPassed.
  ///
  /// In en, this message translates to:
  /// **'You passed with {score}%.'**
  String quizPassed(String score);

  /// No description provided for @quizFailed.
  ///
  /// In en, this message translates to:
  /// **'You scored {score}%. You need {passMark}% to pass.'**
  String quizFailed(String score, String passMark);

  /// No description provided for @certificateEarned.
  ///
  /// In en, this message translates to:
  /// **'Certificate earned: {code}'**
  String certificateEarned(String code);

  /// No description provided for @noCertificates.
  ///
  /// In en, this message translates to:
  /// **'Finish a course to earn your first certificate.'**
  String get noCertificates;

  /// No description provided for @certificateCode.
  ///
  /// In en, this message translates to:
  /// **'Code {code}'**
  String certificateCode(String code);

  /// No description provided for @validUntil.
  ///
  /// In en, this message translates to:
  /// **'Valid until {date}'**
  String validUntil(String date);

  /// No description provided for @certValid.
  ///
  /// In en, this message translates to:
  /// **'Valid'**
  String get certValid;

  /// No description provided for @certExpired.
  ///
  /// In en, this message translates to:
  /// **'Expired'**
  String get certExpired;

  /// No description provided for @certRevoked.
  ///
  /// In en, this message translates to:
  /// **'Revoked'**
  String get certRevoked;

  /// No description provided for @shareCode.
  ///
  /// In en, this message translates to:
  /// **'Copy check link'**
  String get shareCode;

  /// No description provided for @copied.
  ///
  /// In en, this message translates to:
  /// **'Copied.'**
  String get copied;

  /// No description provided for @fieldFullNameEn.
  ///
  /// In en, this message translates to:
  /// **'name'**
  String get fieldFullNameEn;

  /// No description provided for @fieldGender.
  ///
  /// In en, this message translates to:
  /// **'gender'**
  String get fieldGender;

  /// No description provided for @fieldDateOfBirth.
  ///
  /// In en, this message translates to:
  /// **'date of birth'**
  String get fieldDateOfBirth;

  /// No description provided for @fieldDistrict.
  ///
  /// In en, this message translates to:
  /// **'district'**
  String get fieldDistrict;

  /// No description provided for @fieldNid.
  ///
  /// In en, this message translates to:
  /// **'NID number'**
  String get fieldNid;

  /// No description provided for @skillElderlyCare.
  ///
  /// In en, this message translates to:
  /// **'Elderly care'**
  String get skillElderlyCare;

  /// No description provided for @skillDementiaCare.
  ///
  /// In en, this message translates to:
  /// **'Dementia care'**
  String get skillDementiaCare;

  /// No description provided for @skillPatientCare.
  ///
  /// In en, this message translates to:
  /// **'Patient care'**
  String get skillPatientCare;

  /// No description provided for @skillPostSurgeryCare.
  ///
  /// In en, this message translates to:
  /// **'Post-surgery care'**
  String get skillPostSurgeryCare;

  /// No description provided for @skillDisabilityCare.
  ///
  /// In en, this message translates to:
  /// **'Disability care'**
  String get skillDisabilityCare;

  /// No description provided for @skillChildCare.
  ///
  /// In en, this message translates to:
  /// **'Child care'**
  String get skillChildCare;

  /// No description provided for @skillFirstAid.
  ///
  /// In en, this message translates to:
  /// **'First aid'**
  String get skillFirstAid;

  /// No description provided for @skillCooking.
  ///
  /// In en, this message translates to:
  /// **'Cooking'**
  String get skillCooking;

  /// No description provided for @skillHousekeeping.
  ///
  /// In en, this message translates to:
  /// **'Housekeeping'**
  String get skillHousekeeping;

  /// No description provided for @skillMobilitySupport.
  ///
  /// In en, this message translates to:
  /// **'Mobility support'**
  String get skillMobilitySupport;

  /// No description provided for @skillMedicationSupport.
  ///
  /// In en, this message translates to:
  /// **'Medication support'**
  String get skillMedicationSupport;

  /// No description provided for @welcomeTagline.
  ///
  /// In en, this message translates to:
  /// **'Train in Bangla, get certified, and work in Bangladesh or abroad.'**
  String get welcomeTagline;

  /// No description provided for @signInBenefitFree.
  ///
  /// In en, this message translates to:
  /// **'Free registration and Foundation course'**
  String get signInBenefitFree;

  /// No description provided for @signInBenefitCertificate.
  ///
  /// In en, this message translates to:
  /// **'A certificate employers can check online'**
  String get signInBenefitCertificate;

  /// No description provided for @signInBenefitJobs.
  ///
  /// In en, this message translates to:
  /// **'Home-care jobs in Bangladesh and placements overseas'**
  String get signInBenefitJobs;

  /// No description provided for @signInPrivacy.
  ///
  /// In en, this message translates to:
  /// **'We use your number only to sign you in and to send you updates about your account.'**
  String get signInPrivacy;

  /// No description provided for @journeyTitle.
  ///
  /// In en, this message translates to:
  /// **'Your path'**
  String get journeyTitle;

  /// No description provided for @journeyRegister.
  ///
  /// In en, this message translates to:
  /// **'Register'**
  String get journeyRegister;

  /// No description provided for @journeyVerify.
  ///
  /// In en, this message translates to:
  /// **'Get verified'**
  String get journeyVerify;

  /// No description provided for @journeyTrain.
  ///
  /// In en, this message translates to:
  /// **'Train'**
  String get journeyTrain;

  /// No description provided for @journeyCertify.
  ///
  /// In en, this message translates to:
  /// **'Get certified'**
  String get journeyCertify;

  /// No description provided for @journeyWork.
  ///
  /// In en, this message translates to:
  /// **'Find work'**
  String get journeyWork;

  /// No description provided for @journeyNext.
  ///
  /// In en, this message translates to:
  /// **'Next step: {step}'**
  String journeyNext(String step);

  /// No description provided for @quickLinks.
  ///
  /// In en, this message translates to:
  /// **'Quick links'**
  String get quickLinks;

  /// No description provided for @quickDocuments.
  ///
  /// In en, this message translates to:
  /// **'Upload documents'**
  String get quickDocuments;

  /// No description provided for @quickCourses.
  ///
  /// In en, this message translates to:
  /// **'Find a course'**
  String get quickCourses;

  /// No description provided for @quickCertificates.
  ///
  /// In en, this message translates to:
  /// **'My certificates'**
  String get quickCertificates;

  /// No description provided for @safetyTitle.
  ///
  /// In en, this message translates to:
  /// **'Stay safe'**
  String get safetyTitle;

  /// No description provided for @safetyBody.
  ///
  /// In en, this message translates to:
  /// **'CareGiver never asks for money for a job promise. Never pay anyone to get an overseas job, and never hand your passport to a stranger.'**
  String get safetyBody;

  /// No description provided for @dashboardLead.
  ///
  /// In en, this message translates to:
  /// **'Here is where you are on your caregiving path.'**
  String get dashboardLead;
}

class _AppLocalizationsDelegate extends LocalizationsDelegate<AppLocalizations> {
  const _AppLocalizationsDelegate();

  @override
  Future<AppLocalizations> load(Locale locale) {
    return SynchronousFuture<AppLocalizations>(lookupAppLocalizations(locale));
  }

  @override
  bool isSupported(Locale locale) => <String>['bn', 'en'].contains(locale.languageCode);

  @override
  bool shouldReload(_AppLocalizationsDelegate old) => false;
}

AppLocalizations lookupAppLocalizations(Locale locale) {
  // Lookup logic when only language code is specified.
  switch (locale.languageCode) {
    case 'bn':
      return AppLocalizationsBn();
    case 'en':
      return AppLocalizationsEn();
  }

  throw FlutterError(
    'AppLocalizations.delegate failed to load unsupported locale "$locale". This is likely '
    'an issue with the localizations generation tool. Please file an issue '
    'on GitHub with a reproducible sample app and the gen-l10n configuration '
    'that was used.',
  );
}

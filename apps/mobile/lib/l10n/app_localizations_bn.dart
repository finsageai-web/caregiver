// ignore: unused_import
import 'package:intl/intl.dart' as intl;

import 'app_localizations.dart';

// ignore_for_file: type=lint

/// The translations for Bengali Bangla (`bn`).
class AppLocalizationsBn extends AppLocalizations {
  AppLocalizationsBn([String locale = 'bn']) : super(locale);

  @override
  String get appTitle => 'CareGiver';

  @override
  String get signInTitle => 'ফোন নম্বর দিয়ে প্রবেশ করুন';

  @override
  String get signInLead => 'আমরা এসএমএসে ৬ সংখ্যার একটি কোড পাঠাব।';

  @override
  String get phoneLabel => 'মোবাইল নম্বর';

  @override
  String get phoneInvalid => 'সঠিক মোবাইল নম্বর দিন, যেমন ০১৭১২৩৪৫৬৭৮।';

  @override
  String get sendCode => 'কোড পাঠান';

  @override
  String get otpTitle => 'কোডটি লিখুন';

  @override
  String otpLead(String phone) {
    return '$phone নম্বরে একটি কোড পাঠানো হয়েছে।';
  }

  @override
  String get otpLabel => '৬ সংখ্যার কোড';

  @override
  String get verify => 'এগিয়ে যান';

  @override
  String get resendCode => 'নতুন কোড পাঠান';

  @override
  String get networkError => 'সার্ভারে পৌঁছানো যায়নি। ইন্টারনেট সংযোগ দেখে আবার চেষ্টা করুন।';

  @override
  String get retry => 'আবার চেষ্টা করুন';

  @override
  String get tabHome => 'হোম';

  @override
  String get tabTraining => 'প্রশিক্ষণ';

  @override
  String get tabProfile => 'প্রোফাইল';

  @override
  String get tabCertificates => 'সনদ';

  @override
  String get language => 'ভাষা';

  @override
  String get signOut => 'বের হোন';

  @override
  String get greeting => 'স্বাগতম';

  @override
  String profileProgress(String percent) {
    return 'প্রোফাইল $percent% সম্পূর্ণ';
  }

  @override
  String get statusDraft => 'জমা দেওয়া হয়নি';

  @override
  String get statusPendingReview => 'যাচাই চলছে';

  @override
  String get statusVerified => 'যাচাইকৃত';

  @override
  String get statusRejected => 'সংশোধন প্রয়োজন';

  @override
  String get statusSuspended => 'স্থগিত';

  @override
  String get statusDraftHelp => 'প্রোফাইল পূরণ করে কাগজপত্র আপলোড করুন, তারপর যাচাইয়ের জন্য পাঠান।';

  @override
  String get statusPendingHelp => 'আমাদের টিম আপনার কাগজপত্র যাচাই করছে। এতে ৩ কর্মদিবস পর্যন্ত লাগতে পারে।';

  @override
  String get statusVerifiedHelp => 'আপনি যাচাইকৃত। এখন ক্লায়েন্ট ও নিয়োগকর্তারা আপনার প্রোফাইল দেখতে পাবেন।';

  @override
  String statusRejectedHelp(String reason) {
    return 'এটি ঠিক করে আবার পাঠান: $reason';
  }

  @override
  String get statusSuspendedHelp => 'আপনার অ্যাকাউন্ট স্থগিত আছে। সাপোর্টে যোগাযোগ করুন।';

  @override
  String get continueTraining => 'প্রশিক্ষণ চালিয়ে যান';

  @override
  String get noTrainingYet => 'আপনি এখনো কোনো কোর্স শুরু করেননি।';

  @override
  String get browseCourses => 'কোর্স দেখুন';

  @override
  String get editProfile => 'তথ্য সম্পাদনা';

  @override
  String get documents => 'কাগজপত্র';

  @override
  String get skills => 'দক্ষতা';

  @override
  String get submitForReview => 'যাচাইয়ের জন্য পাঠান';

  @override
  String get submitted => 'যাচাইয়ের জন্য পাঠানো হয়েছে।';

  @override
  String missingFields(String items) {
    return 'এখনো প্রয়োজন: $items';
  }

  @override
  String get nameEn => 'পাসপোর্ট অনুযায়ী পূর্ণ নাম (ইংরেজিতে)';

  @override
  String get nameBn => 'বাংলায় নাম';

  @override
  String get gender => 'লিঙ্গ';

  @override
  String get genderFemale => 'নারী';

  @override
  String get genderMale => 'পুরুষ';

  @override
  String get genderOther => 'অন্যান্য';

  @override
  String get dateOfBirth => 'জন্ম তারিখ';

  @override
  String get nid => 'জাতীয় পরিচয়পত্র নম্বর';

  @override
  String get district => 'জেলা';

  @override
  String get yearsExperience => 'সেবাদানের অভিজ্ঞতা (বছর)';

  @override
  String get availableLocal => 'দেশে হোম-কেয়ার কাজ চাই';

  @override
  String get availableOverseas => 'বিদেশে কাজ করতে চাই';

  @override
  String get save => 'সংরক্ষণ';

  @override
  String get saved => 'সংরক্ষণ হয়েছে।';

  @override
  String get required => 'আবশ্যক';

  @override
  String get requiredDoc => 'আবশ্যক';

  @override
  String get upload => 'আপলোড';

  @override
  String get takePhoto => 'ছবি তুলুন';

  @override
  String get chooseFromGallery => 'গ্যালারি থেকে নিন';

  @override
  String get docPending => 'যাচাইয়ের অপেক্ষায়';

  @override
  String get docApproved => 'অনুমোদিত';

  @override
  String docRejected(String reason) {
    return 'বাতিল: $reason';
  }

  @override
  String get notUploaded => 'আপলোড করা হয়নি';

  @override
  String get expiryDate => 'মেয়াদ শেষের তারিখ';

  @override
  String get delete => 'মুছুন';

  @override
  String get uploaded => 'আপলোড হয়েছে।';

  @override
  String get courses => 'কোর্স';

  @override
  String get myCourses => 'আমার কোর্স';

  @override
  String get free => 'বিনামূল্যে';

  @override
  String hours(String n) {
    return '$n ঘণ্টা';
  }

  @override
  String get practicalExam => 'প্র্যাকটিক্যাল পরীক্ষা';

  @override
  String get levelFoundation => 'মৌলিক';

  @override
  String get levelSpecialised => 'বিশেষায়িত';

  @override
  String get levelOverseasReady => 'বিদেশে কাজের প্রস্তুতি';

  @override
  String get enroll => 'ভর্তি হোন';

  @override
  String get enrolled => 'ভর্তি হয়েছেন';

  @override
  String get pendingPayment => 'পেমেন্টের অপেক্ষায়। প্রশিক্ষণ কেন্দ্রে ফি জমা দিন; অনলাইন পেমেন্ট শিগগিরই আসছে।';

  @override
  String progress(String percent) {
    return '$percent% সম্পন্ন';
  }

  @override
  String get lessons => 'পাঠ';

  @override
  String get tests => 'পরীক্ষা';

  @override
  String get markDone => 'সম্পন্ন হিসেবে চিহ্নিত করুন';

  @override
  String get done => 'সম্পন্ন';

  @override
  String get openLink => 'ভিডিও বা পিডিএফ খুলুন';

  @override
  String get linkCopied => 'লিংক কপি হয়েছে। ব্রাউজারে পেস্ট করুন।';

  @override
  String get startQuiz => 'পরীক্ষা শুরু করুন';

  @override
  String passMark(String n) {
    return 'পাস নম্বর $n%';
  }

  @override
  String get passed => 'পাস';

  @override
  String lastScore(String n) {
    return 'সর্বশেষ নম্বর $n%';
  }

  @override
  String get practicalHelp => 'প্রশিক্ষণ কেন্দ্রে প্র্যাকটিক্যাল পরীক্ষার সময় নিন। প্রশিক্ষক আপনার ফলাফল দেবেন।';

  @override
  String questionOf(String current, String total) {
    return 'প্রশ্ন $current / $total';
  }

  @override
  String get next => 'পরবর্তী';

  @override
  String get back => 'পেছনে';

  @override
  String get submit => 'জমা দিন';

  @override
  String quizPassed(String score) {
    return 'আপনি $score% নম্বর পেয়ে পাস করেছেন।';
  }

  @override
  String quizFailed(String score, String passMark) {
    return 'আপনি $score% পেয়েছেন। পাস করতে $passMark% প্রয়োজন।';
  }

  @override
  String certificateEarned(String code) {
    return 'সনদ অর্জিত: $code';
  }

  @override
  String get noCertificates => 'প্রথম সনদ পেতে একটি কোর্স শেষ করুন।';

  @override
  String certificateCode(String code) {
    return 'কোড $code';
  }

  @override
  String validUntil(String date) {
    return 'মেয়াদ $date পর্যন্ত';
  }

  @override
  String get certValid => 'বৈধ';

  @override
  String get certExpired => 'মেয়াদোত্তীর্ণ';

  @override
  String get certRevoked => 'বাতিল';

  @override
  String get shareCode => 'যাচাই লিংক কপি করুন';

  @override
  String get copied => 'কপি হয়েছে।';

  @override
  String get fieldFullNameEn => 'নাম';

  @override
  String get fieldGender => 'লিঙ্গ';

  @override
  String get fieldDateOfBirth => 'জন্ম তারিখ';

  @override
  String get fieldDistrict => 'জেলা';

  @override
  String get fieldNid => 'এনআইডি নম্বর';

  @override
  String get skillElderlyCare => 'বয়স্ক সেবা';

  @override
  String get skillDementiaCare => 'ডিমেনশিয়া সেবা';

  @override
  String get skillPatientCare => 'রোগীর সেবা';

  @override
  String get skillPostSurgeryCare => 'অস্ত্রোপচার পরবর্তী সেবা';

  @override
  String get skillDisabilityCare => 'প্রতিবন্ধী সেবা';

  @override
  String get skillChildCare => 'শিশু যত্ন';

  @override
  String get skillFirstAid => 'প্রাথমিক চিকিৎসা';

  @override
  String get skillCooking => 'রান্না';

  @override
  String get skillHousekeeping => 'গৃহস্থালি কাজ';

  @override
  String get skillMobilitySupport => 'চলাফেরায় সহায়তা';

  @override
  String get skillMedicationSupport => 'ওষুধ খাওয়ানোয় সহায়তা';

  @override
  String get welcomeTagline => 'বাংলায় প্রশিক্ষণ নিন, সনদ অর্জন করুন, আর দেশে বা বিদেশে কাজ করুন।';

  @override
  String get signInBenefitFree => 'বিনামূল্যে নিবন্ধন ও ফাউন্ডেশন কোর্স';

  @override
  String get signInBenefitCertificate => 'নিয়োগকর্তারা অনলাইনে যাচাই করতে পারেন এমন সনদ';

  @override
  String get signInBenefitJobs => 'দেশে হোম কেয়ারের কাজ ও বিদেশে নিয়োগ';

  @override
  String get signInPrivacy => 'আপনার নম্বর শুধু সাইন ইন এবং আপনার অ্যাকাউন্টের খবর জানাতে ব্যবহার করা হয়।';

  @override
  String get journeyTitle => 'আপনার পথ';

  @override
  String get journeyRegister => 'নিবন্ধন';

  @override
  String get journeyVerify => 'যাচাই';

  @override
  String get journeyTrain => 'প্রশিক্ষণ';

  @override
  String get journeyCertify => 'সনদ';

  @override
  String get journeyWork => 'কাজ';

  @override
  String journeyNext(String step) {
    return 'পরের ধাপ: $step';
  }

  @override
  String get quickLinks => 'দ্রুত যান';

  @override
  String get quickDocuments => 'কাগজপত্র আপলোড';

  @override
  String get quickCourses => 'কোর্স খুঁজুন';

  @override
  String get quickCertificates => 'আমার সনদ';

  @override
  String get safetyTitle => 'নিরাপদ থাকুন';

  @override
  String get safetyBody =>
      'CareGiver কখনো চাকরির প্রতিশ্রুতির জন্য টাকা চায় না। বিদেশে চাকরির জন্য কাউকে টাকা দেবেন না, আর অচেনা কারও হাতে পাসপোর্ট দেবেন না।';

  @override
  String get dashboardLead => 'কেয়ারগিভার হওয়ার পথে আপনি এখন কোথায় আছেন, দেখুন।';
}

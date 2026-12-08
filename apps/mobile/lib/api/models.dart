// Mirrors backend/app/Http/Resources. See docs/api.md.

class AppUser {
  AppUser({required this.id, required this.name, this.phone, required this.locale, required this.roles});

  factory AppUser.fromJson(Map<String, dynamic> j) => AppUser(
    id: j['id'] as int,
    name: j['name'] as String? ?? '',
    phone: j['phone'] as String?,
    locale: j['locale'] as String? ?? 'bn',
    roles: (j['roles'] as List? ?? const []).cast<String>(),
  );

  final int id;
  final String name;
  final String? phone;
  final String locale;
  final List<String> roles;
}

class CaregiverProfile {
  CaregiverProfile(this.raw);

  factory CaregiverProfile.fromJson(Map<String, dynamic> j) => CaregiverProfile(j);

  final Map<String, dynamic> raw;

  String? get fullNameEn => raw['full_name_en'] as String?;
  String? get fullNameBn => raw['full_name_bn'] as String?;
  String? get gender => raw['gender'] as String?;
  String? get dateOfBirth => raw['date_of_birth'] as String?;
  String? get nidNumber => raw['nid_number'] as String?;
  String? get district => raw['district'] as String?;
  int get yearsExperience => raw['years_experience'] as int? ?? 0;
  String get status => raw['status'] as String? ?? 'draft';
  String? get statusReason => raw['status_reason'] as String?;
  List<String> get skills => (raw['skills'] as List? ?? const []).cast<String>();
  bool get availableForLocal => raw['available_for_local'] as bool? ?? true;
  bool get availableForOverseas => raw['available_for_overseas'] as bool? ?? true;

  Map<String, dynamic> get _completion => (raw['completion'] as Map?)?.cast<String, dynamic>() ?? const {};
  int get completionPercent => _completion['percent'] as int? ?? 0;
  List<String> get missingFields => (_completion['missing_fields'] as List? ?? const []).cast<String>();
  List<String> get missingDocuments => (_completion['missing_documents'] as List? ?? const []).cast<String>();

  bool get canEdit => status == 'draft' || status == 'rejected' || status == 'verified';
  bool get canSubmit =>
      (status == 'draft' || status == 'rejected') && missingFields.isEmpty && missingDocuments.isEmpty;
}

class DocumentType {
  DocumentType({
    required this.code,
    required this.name,
    required this.requiredForVerification,
    required this.hasExpiry,
  });

  factory DocumentType.fromJson(Map<String, dynamic> j) => DocumentType(
    code: j['code'] as String,
    name: j['name'] as String? ?? j['code'] as String,
    requiredForVerification: j['required_for_verification'] as bool? ?? false,
    hasExpiry: j['has_expiry'] as bool? ?? false,
  );

  final String code;
  final String name;
  final bool requiredForVerification;
  final bool hasExpiry;
}

class CaregiverDocument {
  CaregiverDocument({
    required this.id,
    required this.type,
    required this.typeName,
    required this.status,
    this.rejectionReason,
    this.expiresOn,
  });

  factory CaregiverDocument.fromJson(Map<String, dynamic> j) => CaregiverDocument(
    id: j['id'] as int,
    type: j['type'] as String? ?? '',
    typeName: j['type_name'] as String? ?? '',
    status: j['status'] as String? ?? 'pending',
    rejectionReason: j['rejection_reason'] as String?,
    expiresOn: j['expires_on'] as String?,
  );

  final int id;
  final String type;
  final String typeName;
  final String status;
  final String? rejectionReason;
  final String? expiresOn;
}

class Money {
  Money(this.amount, this.currency);
  factory Money.fromJson(Map<String, dynamic> j) => Money(j['amount'] as int? ?? 0, j['currency'] as String? ?? 'BDT');
  final int amount; // smallest unit
  final String currency;
  bool get isFree => amount == 0;
}

class Lesson {
  Lesson({required this.id, required this.title, required this.type, this.durationMinutes, this.body, this.mediaUrl});

  factory Lesson.fromJson(Map<String, dynamic> j) => Lesson(
    id: j['id'] as int,
    title: j['title'] as String? ?? '',
    type: j['type'] as String? ?? 'text',
    durationMinutes: j['duration_minutes'] as int?,
    body: j['body'] as String?,
    mediaUrl: j['media_url'] as String?,
  );

  final int id;
  final String title;
  final String type;
  final int? durationMinutes;
  final String? body;
  final String? mediaUrl;
}

class CourseModule {
  CourseModule({required this.id, required this.title, required this.lessons});

  factory CourseModule.fromJson(Map<String, dynamic> j) => CourseModule(
    id: j['id'] as int,
    title: j['title'] as String? ?? '',
    lessons: (j['lessons'] as List? ?? const []).map((l) => Lesson.fromJson((l as Map).cast())).toList(),
  );

  final int id;
  final String title;
  final List<Lesson> lessons;
}

class Assessment {
  Assessment({
    required this.id,
    required this.title,
    required this.type,
    required this.passMark,
    required this.questionCount,
  });

  factory Assessment.fromJson(Map<String, dynamic> j) => Assessment(
    id: j['id'] as int,
    title: j['title'] as String? ?? '',
    type: j['type'] as String? ?? 'quiz',
    passMark: j['pass_mark'] as int? ?? 70,
    questionCount: j['question_count'] as int? ?? 0,
  );

  final int id;
  final String title;
  final String type;
  final int passMark;
  final int questionCount;
  bool get isQuiz => type == 'quiz';
}

class Course {
  Course({
    required this.slug,
    required this.title,
    this.description,
    required this.level,
    required this.fee,
    this.durationHours,
    required this.requiresPractical,
    this.modules = const [],
    this.assessments = const [],
  });

  factory Course.fromJson(Map<String, dynamic> j) => Course(
    slug: j['slug'] as String,
    title: j['title'] as String? ?? '',
    description: j['description'] as String?,
    level: j['level'] as String? ?? 'foundation',
    fee: Money.fromJson((j['fee'] as Map? ?? const {}).cast()),
    durationHours: j['duration_hours'] as int?,
    requiresPractical: j['requires_practical'] as bool? ?? false,
    modules: (j['modules'] as List? ?? const []).map((m) => CourseModule.fromJson((m as Map).cast())).toList(),
    assessments: (j['assessments'] as List? ?? const []).map((a) => Assessment.fromJson((a as Map).cast())).toList(),
  );

  final String slug;
  final String title;
  final String? description;
  final String level;
  final Money fee;
  final int? durationHours;
  final bool requiresPractical;
  final List<CourseModule> modules;
  final List<Assessment> assessments;

  List<Lesson> get lessons => [for (final m in modules) ...m.lessons];
}

class Attempt {
  Attempt({required this.assessmentId, required this.score, required this.passed, this.feedback});

  factory Attempt.fromJson(Map<String, dynamic> j) => Attempt(
    assessmentId: j['assessment_id'] as int,
    score: j['score'] as int? ?? 0,
    passed: j['passed'] as bool? ?? false,
    feedback: j['feedback'] as String?,
  );

  final int assessmentId;
  final int score;
  final bool passed;
  final String? feedback;
}

class Certificate {
  Certificate({
    required this.code,
    required this.course,
    required this.status,
    required this.issuedAt,
    this.expiresAt,
    required this.verifyUrl,
  });

  factory Certificate.fromJson(Map<String, dynamic> j) => Certificate(
    code: j['code'] as String,
    course: j['course'] as String? ?? '',
    status: j['status'] as String? ?? 'valid',
    issuedAt: DateTime.parse(j['issued_at'] as String),
    expiresAt: j['expires_at'] == null ? null : DateTime.parse(j['expires_at'] as String),
    verifyUrl: j['verify_url'] as String? ?? '',
  );

  final String code;
  final String course;
  final String status;
  final DateTime issuedAt;
  final DateTime? expiresAt;
  final String verifyUrl;
}

class Enrollment {
  Enrollment({
    required this.id,
    this.course,
    required this.status,
    required this.progressPercent,
    required this.completedLessonIds,
    required this.attempts,
    this.certificate,
  });

  factory Enrollment.fromJson(Map<String, dynamic> j) => Enrollment(
    id: j['id'] as int,
    course: j['course'] == null ? null : Course.fromJson((j['course'] as Map).cast()),
    status: j['status'] as String? ?? 'active',
    progressPercent: j['progress_percent'] as int? ?? 0,
    completedLessonIds: (j['completed_lesson_ids'] as List? ?? const []).cast<int>().toSet(),
    attempts: (j['attempts'] as List? ?? const []).map((a) => Attempt.fromJson((a as Map).cast())).toList(),
    certificate: j['certificate'] == null ? null : Certificate.fromJson((j['certificate'] as Map).cast()),
  );

  final int id;
  final Course? course;
  final String status;
  final int progressPercent;
  final Set<int> completedLessonIds;
  final List<Attempt> attempts;
  final Certificate? certificate;

  bool get isActive => status == 'active';
  bool passed(int assessmentId) => attempts.any((a) => a.assessmentId == assessmentId && a.passed);
  Attempt? lastAttempt(int assessmentId) {
    for (final a in attempts) {
      if (a.assessmentId == assessmentId) return a; // API returns newest first
    }
    return null;
  }
}

class QuizQuestion {
  QuizQuestion({required this.index, required this.question, required this.options});

  factory QuizQuestion.fromJson(Map<String, dynamic> j) => QuizQuestion(
    index: j['index'] as int,
    question: j['question'] as String? ?? '',
    options: (j['options'] as List? ?? const []).map((o) => o.toString()).toList(),
  );

  final int index;
  final String question;
  final List<String> options;
}

class Quiz {
  Quiz({required this.id, required this.title, required this.passMark, required this.questions});

  factory Quiz.fromJson(Map<String, dynamic> j) => Quiz(
    id: j['id'] as int,
    title: j['title'] as String? ?? '',
    passMark: j['pass_mark'] as int? ?? 70,
    questions: (j['questions'] as List? ?? const []).map((q) => QuizQuestion.fromJson((q as Map).cast())).toList(),
  );

  final int id;
  final String title;
  final int passMark;
  final List<QuizQuestion> questions;
}

class QuizResult {
  QuizResult({required this.score, required this.passed, required this.passMark, required this.enrollment});

  factory QuizResult.fromJson(Map<String, dynamic> j) => QuizResult(
    score: j['score'] as int? ?? 0,
    passed: j['passed'] as bool? ?? false,
    passMark: j['pass_mark'] as int? ?? 70,
    enrollment: Enrollment.fromJson((j['enrollment'] as Map).cast()),
  );

  final int score;
  final bool passed;
  final int passMark;
  final Enrollment enrollment;
}

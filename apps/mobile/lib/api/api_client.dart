import 'dart:convert';

import 'package:http/http.dart' as http;

import 'models.dart';

/// Error from the API. [fieldErrors] holds Laravel's validation messages (HTTP 422),
/// already in the user's language.
class ApiException implements Exception {
  ApiException(this.statusCode, this.message, [this.fieldErrors = const {}]);

  final int statusCode;
  final String message;
  final Map<String, List<String>> fieldErrors;

  bool get isUnauthorized => statusCode == 401;
  bool get isNetwork => statusCode == 0;

  /// First message to show the user.
  String get firstMessage => fieldErrors.values.expand((m) => m).firstOrNull ?? message;

  @override
  String toString() => 'ApiException($statusCode, $message)';
}

class ApiClient {
  ApiClient({required String baseUrl, http.Client? httpClient, this.locale = 'bn'})
    : _base = '${baseUrl.replaceAll(RegExp(r'/$'), '')}/api/v1',
      _http = httpClient ?? http.Client();

  static const defaultBaseUrl = String.fromEnvironment('API_URL', defaultValue: 'http://10.0.2.2:8000');

  final String _base;
  final http.Client _http;
  String? token;
  String locale;

  /// Called when the server rejects the token, so the app can sign out.
  void Function()? onUnauthorized;

  Map<String, String> get _headers => {
    'Accept': 'application/json',
    'Accept-Language': locale,
    if (token != null) 'Authorization': 'Bearer $token',
  };

  Future<dynamic> _send(String method, String path, {Object? body}) async {
    final uri = Uri.parse('$_base$path');
    final headers = {..._headers, if (body != null) 'Content-Type': 'application/json'};
    http.Response res;
    try {
      final req = http.Request(method, uri)..headers.addAll(headers);
      if (body != null) req.body = jsonEncode(body);
      res = await http.Response.fromStream(await _http.send(req));
    } catch (e) {
      throw ApiException(0, e.toString());
    }
    return _decode(res);
  }

  dynamic _decode(http.Response res) {
    final dynamic json = res.body.isEmpty ? null : jsonDecode(utf8.decode(res.bodyBytes));
    if (res.statusCode >= 200 && res.statusCode < 300) return json;

    if (res.statusCode == 401) onUnauthorized?.call();
    final map = json is Map ? json.cast<String, dynamic>() : const <String, dynamic>{};
    final errors = <String, List<String>>{};
    (map['errors'] as Map?)?.forEach((k, v) => errors[k.toString()] = (v as List).map((e) => e.toString()).toList());
    throw ApiException(res.statusCode, map['message']?.toString() ?? 'HTTP ${res.statusCode}', errors);
  }

  Map<String, dynamic> _data(dynamic json) => ((json as Map)['data'] as Map).cast<String, dynamic>();
  List<Map<String, dynamic>> _list(dynamic json) =>
      ((json as Map)['data'] as List).map((e) => (e as Map).cast<String, dynamic>()).toList();

  // Auth

  Future<void> requestOtp(String phone) => _send('POST', '/auth/otp/request', body: {'phone': phone});

  /// Returns the token and user.
  Future<(String, AppUser)> verifyOtp({
    required String phone,
    required String code,
    required String deviceName,
    String platform = 'android',
  }) async {
    final json = await _send(
      'POST',
      '/auth/otp/verify',
      body: {'phone': phone, 'code': code, 'device_name': deviceName, 'platform': platform, 'locale': locale},
    ) as Map;
    return (json['token'] as String, AppUser.fromJson((json['user'] as Map).cast()));
  }

  Future<void> logout() => _send('POST', '/auth/logout');

  Future<AppUser> me() async => AppUser.fromJson(_data(await _send('GET', '/me')));

  Future<AppUser> updateMe({String? locale}) async =>
      AppUser.fromJson(_data(await _send('PATCH', '/me', body: {'locale': ?locale})));

  // Profile

  Future<CaregiverProfile> profile() async =>
      CaregiverProfile.fromJson(_data(await _send('GET', '/caregiver/profile')));

  Future<CaregiverProfile> updateProfile(Map<String, dynamic> fields) async =>
      CaregiverProfile.fromJson(_data(await _send('PATCH', '/caregiver/profile', body: fields)));

  Future<CaregiverProfile> updateSkills(List<String> skills) async =>
      CaregiverProfile.fromJson(_data(await _send('PUT', '/caregiver/profile/skills', body: {'skills': skills})));

  Future<CaregiverProfile> submitProfile() async =>
      CaregiverProfile.fromJson(_data(await _send('POST', '/caregiver/profile/submit')));

  // Documents

  Future<List<DocumentType>> documentTypes() async =>
      _list(await _send('GET', '/document-types')).map(DocumentType.fromJson).toList();

  Future<List<CaregiverDocument>> documents() async =>
      _list(await _send('GET', '/caregiver/documents')).map(CaregiverDocument.fromJson).toList();

  Future<CaregiverDocument> uploadDocument({
    required String type,
    required List<int> bytes,
    required String filename,
    String? expiresOn,
  }) async {
    final req = http.MultipartRequest('POST', Uri.parse('$_base/caregiver/documents'))
      ..headers.addAll(_headers)
      ..fields['type'] = type
      ..files.add(http.MultipartFile.fromBytes('file', bytes, filename: filename));
    if (expiresOn != null) req.fields['expires_on'] = expiresOn;
    http.Response res;
    try {
      res = await http.Response.fromStream(await _http.send(req));
    } catch (e) {
      throw ApiException(0, e.toString());
    }
    return CaregiverDocument.fromJson(_data(_decode(res)));
  }

  Future<void> deleteDocument(int id) => _send('DELETE', '/caregiver/documents/$id');

  // Training

  Future<List<Course>> courses() async => _list(await _send('GET', '/courses')).map(Course.fromJson).toList();

  Future<Course> course(String slug) async =>
      Course.fromJson(_data(await _send('GET', '/courses/${Uri.encodeComponent(slug)}')));

  Future<List<Enrollment>> enrollments() async =>
      _list(await _send('GET', '/caregiver/enrollments')).map(Enrollment.fromJson).toList();

  Future<Enrollment> enroll(String slug) async =>
      Enrollment.fromJson(_data(await _send('POST', '/caregiver/courses/${Uri.encodeComponent(slug)}/enroll')));

  Future<Enrollment> enrollment(int id) async =>
      Enrollment.fromJson(_data(await _send('GET', '/caregiver/enrollments/$id')));

  Future<Lesson> lesson(int enrollmentId, int lessonId) async =>
      Lesson.fromJson(_data(await _send('GET', '/caregiver/enrollments/$enrollmentId/lessons/$lessonId')));

  Future<Enrollment> completeLesson(int enrollmentId, int lessonId) async => Enrollment.fromJson(
    _data(await _send('POST', '/caregiver/enrollments/$enrollmentId/lessons/$lessonId/complete')),
  );

  Future<Quiz> quiz(int enrollmentId, int assessmentId) async =>
      Quiz.fromJson(_data(await _send('GET', '/caregiver/enrollments/$enrollmentId/quizzes/$assessmentId')));

  Future<QuizResult> submitQuiz(int enrollmentId, int assessmentId, List<int> answers) async => QuizResult.fromJson(
    _data(
      await _send(
        'POST',
        '/caregiver/enrollments/$enrollmentId/quizzes/$assessmentId/attempts',
        body: {'answers': answers},
      ),
    ),
  );

  Future<List<Certificate>> certificates() async =>
      _list(await _send('GET', '/caregiver/certificates')).map(Certificate.fromJson).toList();
}

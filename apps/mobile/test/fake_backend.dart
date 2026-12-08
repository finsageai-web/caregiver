import 'dart:convert';

import 'package:caregiver_app/api/api_client.dart';
import 'package:caregiver_app/state/session.dart';
import 'package:caregiver_app/state/token_store.dart';
import 'package:http/http.dart' as http;
import 'package:http/testing.dart';

/// A tiny in-memory stand-in for the Laravel API, enough for widget tests.
class FakeBackend {
  final requests = <http.Request>[];
  String profileStatus = 'draft';
  final completedLessons = <int>{};
  bool quizPassed = false;

  late final client = MockClient((req) async {
    requests.add(req);
    final key = '${req.method} ${req.url.path.replaceFirst('/api/v1', '')}';
    Object? body;
    var status = 200;

    switch (key) {
      case 'POST /auth/otp/request':
        body = {'message': 'sent'};
      case 'POST /auth/otp/verify':
        final code = (jsonDecode(req.body) as Map)['code'];
        if (code != '123456') {
          status = 422;
          body = {
            'message': 'The code is not correct.',
            'errors': {
              'code': ['The code is not correct.'],
            },
          };
        } else {
          status = 201;
          body = {'token': 'tok', 'user': _user};
        }
      case 'GET /me':
        body = {'data': _user};
      case 'GET /caregiver/profile':
        body = {'data': _profile};
      case 'POST /caregiver/profile/submit':
        profileStatus = 'pending_review';
        body = {'message': 'ok', 'data': _profile};
      case 'GET /caregiver/enrollments':
        body = {
          'data': [_enrollment],
        };
      case 'GET /caregiver/enrollments/1':
        body = {'data': _enrollment};
      case 'GET /courses':
        body = {
          'data': [_course(detail: false)],
        };
      case 'GET /caregiver/enrollments/1/quizzes/5':
        body = {
          'data': {
            'id': 5,
            'title': 'Safety quiz',
            'pass_mark': 70,
            'questions': [
              {
                'index': 0,
                'question': 'Wash hands for?',
                'options': ['5 seconds', '20 seconds'],
              },
            ],
          },
        };
      case 'POST /caregiver/enrollments/1/quizzes/5/attempts':
        final answers = (jsonDecode(req.body) as Map)['answers'] as List;
        quizPassed = answers.first == 1;
        status = 201;
        body = {
          'data': {'score': quizPassed ? 100 : 0, 'passed': quizPassed, 'pass_mark': 70, 'enrollment': _enrollment},
        };
      default:
        status = 404;
        body = {'message': 'Not found: $key'};
    }
    return http.Response(jsonEncode(body), status, headers: {'content-type': 'application/json; charset=utf-8'});
  });

  Map<String, dynamic> get _user => {
    'id': 1,
    'name': '+8801712345678',
    'phone': '+8801712345678',
    'locale': 'en',
    'roles': ['caregiver'],
  };

  Map<String, dynamic> get _profile => {
    'id': 1,
    'full_name_en': 'Ayesha Akter',
    'status': profileStatus,
    'status_reason': null,
    'skills': ['first_aid'],
    'years_experience': 2,
    'completion': {'percent': 100, 'missing_fields': [], 'missing_documents': []},
  };

  Map<String, dynamic> _course({bool detail = true}) => {
    'slug': 'foundation',
    'title': 'Foundation caregiving',
    'level': 'foundation',
    'fee': {'amount': 0, 'currency': 'BDT'},
    'requires_practical': false,
    if (detail) ...{
      'modules': [
        {
          'id': 1,
          'title': 'Hygiene',
          'lessons': [
            {'id': 10, 'title': 'Hand washing', 'type': 'text'},
          ],
        },
      ],
      'assessments': [
        {'id': 5, 'title': 'Safety quiz', 'type': 'quiz', 'pass_mark': 70, 'question_count': 1},
      ],
    },
  };

  Map<String, dynamic> get _enrollment => {
    'id': 1,
    'course': _course(),
    'status': quizPassed ? 'completed' : 'active',
    'progress_percent': quizPassed ? 100 : 50,
    'completed_lesson_ids': [10],
    'attempts': [
      if (quizPassed) {'assessment_id': 5, 'score': 100, 'passed': true},
    ],
    'certificate': quizPassed
        ? {
            'code': 'CG-7KQ2-M8XP',
            'course': 'Foundation caregiving',
            'status': 'valid',
            'issued_at': '2026-12-08T10:00:00Z',
            'expires_at': '2028-12-08T10:00:00Z',
            'verify_url': 'https://caregiver.test/verify/CG-7KQ2-M8XP',
          }
        : null,
  };

  Session session({String? token}) {
    final store = MemoryTokenStore()..values['locale'] = 'en';
    if (token != null) store.values['token'] = token;
    return Session(
      api: ApiClient(baseUrl: 'https://api.test', httpClient: client, locale: 'en'),
      store: store,
    );
  }
}

import 'dart:convert';

import 'package:caregiver_app/api/api_client.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:http/http.dart' as http;
import 'package:http/testing.dart';

void main() {
  test('sends token and language, and parses validation errors', () async {
    late http.Request seen;
    final api = ApiClient(
      baseUrl: 'https://api.test/',
      locale: 'bn',
      httpClient: MockClient((req) async {
        seen = req;
        return http.Response(
          jsonEncode({
            'message': 'bad',
            'errors': {
              'phone': ['ভুল নম্বর'],
            },
          }),
          422,
          headers: {'content-type': 'application/json; charset=utf-8'},
        );
      }),
    )..token = 'abc';

    try {
      await api.requestOtp('+8801712345678');
      fail('should throw');
    } on ApiException catch (e) {
      expect(e.statusCode, 422);
      expect(e.firstMessage, 'ভুল নম্বর');
    }
    expect(seen.url.toString(), 'https://api.test/api/v1/auth/otp/request');
    expect(seen.headers['Authorization'], 'Bearer abc');
    expect(seen.headers['Accept-Language'], 'bn');
  });

  test('a 401 calls onUnauthorized', () async {
    var called = false;
    final api = ApiClient(
      baseUrl: 'https://api.test',
      httpClient: MockClient((_) async => http.Response('{"message":"Unauthenticated."}', 401)),
    )..onUnauthorized = () => called = true;

    await expectLater(api.me(), throwsA(isA<ApiException>()));
    expect(called, isTrue);
  });

  test('network failures become status 0', () async {
    final api = ApiClient(baseUrl: 'https://api.test', httpClient: MockClient((_) async => throw Exception('offline')));
    await expectLater(api.courses(), throwsA(isA<ApiException>().having((e) => e.isNetwork, 'isNetwork', true)));
  });
}

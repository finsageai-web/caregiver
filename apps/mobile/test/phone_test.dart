import 'package:caregiver_app/util/phone.dart';
import 'package:flutter_test/flutter_test.dart';

void main() {
  test('normalises Bangladeshi mobile numbers like the backend', () {
    expect(normalizeBdPhone('01712345678'), '+8801712345678');
    expect(normalizeBdPhone('+880 1712-345678'), '+8801712345678');
    expect(normalizeBdPhone('8801912345678'), '+8801912345678');
    expect(normalizeBdPhone('01212345678'), isNull);
    expect(normalizeBdPhone('12345'), isNull);
  });
}

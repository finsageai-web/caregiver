/// Bangladeshi mobile numbers, same rules as the backend's App\Support\Phone.
/// Accepts 01XXXXXXXXX, 8801XXXXXXXXX or +8801XXXXXXXXX; returns +8801XXXXXXXXX or null.
String? normalizeBdPhone(String input) {
  final digits = input.replaceAll(RegExp(r'\D'), '');
  final m = RegExp(r'^(?:880|0)?(1[3-9]\d{8})$').firstMatch(digits);
  return m == null ? null : '+880${m.group(1)}';
}

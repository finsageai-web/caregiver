import 'package:caregiver_app/app.dart';
import 'package:caregiver_app/state/session.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:material_ui/material_ui.dart';

import 'fake_backend.dart';

/// Lays the app out on a typical Android phone screen (360 x 780 logical pixels).
void usePhoneScreen(WidgetTester tester) {
  tester.view.physicalSize = const Size(1080, 2340);
  tester.view.devicePixelRatio = 3;
  addTearDown(tester.view.reset);
}

/// Scrolls [finder] into view, then taps it.
Future<void> scrollAndTap(WidgetTester tester, Finder finder) async {
  // Lists build lazily, so scroll the first list until the target has been built and shown.
  await tester.scrollUntilVisible(finder, 200, scrollable: find.byType(Scrollable).first);
  await tester.pumpAndSettle();
  await tester.tap(finder);
}

void main() {
  testWidgets('signs in with phone and code', (tester) async {
    usePhoneScreen(tester);
    final backend = FakeBackend();
    final session = backend.session();
    await session.restore();
    await tester.pumpWidget(CaregiverApp(session: session));
    await tester.pumpAndSettle();

    await tester.enterText(find.byKey(const Key('phone')), '123');
    await scrollAndTap(tester, find.byKey(const Key('send-code')));
    await tester.pump();
    expect(find.textContaining('valid Bangladeshi'), findsOneWidget);

    await tester.enterText(find.byKey(const Key('phone')), '01712345678');
    await scrollAndTap(tester, find.byKey(const Key('send-code')));
    await tester.pumpAndSettle();
    expect(find.textContaining('+8801712345678'), findsOneWidget);

    await tester.enterText(find.byKey(const Key('otp')), '000000');
    await tester.pumpAndSettle();
    expect(find.text('The code is not correct.'), findsOneWidget);

    await tester.enterText(find.byKey(const Key('otp')), '123456');
    await tester.pumpAndSettle();
    expect(session.status, SessionStatus.signedIn);
    expect(find.textContaining('Welcome, Ayesha Akter'), findsOneWidget);
  });

  testWidgets('sends a complete profile for review', (tester) async {
    usePhoneScreen(tester);
    final backend = FakeBackend();
    final session = backend.session(token: 'tok');
    await session.restore();
    await tester.pumpWidget(CaregiverApp(session: session));
    await tester.pumpAndSettle();

    await tester.tap(find.text('Profile').last);
    await tester.pumpAndSettle();
    expect(find.text('Not submitted'), findsOneWidget);

    await tester.tap(find.byKey(const Key('submit-profile')));
    await tester.pumpAndSettle();
    expect(backend.profileStatus, 'pending_review');
    expect(find.text('Under review'), findsOneWidget);
  });

  testWidgets('passes a quiz and sees the certificate', (tester) async {
    usePhoneScreen(tester);
    final backend = FakeBackend();
    final session = backend.session(token: 'tok');
    await session.restore();
    await tester.pumpWidget(CaregiverApp(session: session));
    await tester.pumpAndSettle();

    await scrollAndTap(tester, find.text('Foundation caregiving'));
    await tester.pumpAndSettle();
    await tester.tap(find.text('Start test'));
    await tester.pumpAndSettle();

    await tester.tap(find.text('20 seconds'));
    await tester.pump();
    await tester.tap(find.byKey(const Key('quiz-next')));
    await tester.pumpAndSettle();

    expect(find.text('You passed with 100%.'), findsOneWidget);
    expect(find.text('Certificate earned: CG-7KQ2-M8XP'), findsOneWidget);
  });

  testWidgets('switches the app to Bangla', (tester) async {
    usePhoneScreen(tester);
    final backend = FakeBackend();
    final session = backend.session();
    await session.restore();
    await tester.pumpWidget(CaregiverApp(session: session));
    await tester.pumpAndSettle();

    await session.setLocale('bn');
    await tester.pumpAndSettle();
    expect(find.text('কোড পাঠান'), findsOneWidget);
  });
}

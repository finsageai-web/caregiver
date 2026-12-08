import 'package:flutter/widgets.dart';

import '../api/api_client.dart';
import '../state/session.dart';

/// Makes the [Session] (and its [ApiClient]) available to every screen.
class SessionScope extends InheritedWidget {
  const SessionScope({super.key, required this.session, required super.child});

  final Session session;

  static Session of(BuildContext context) => context.getInheritedWidgetOfExactType<SessionScope>()!.session;

  @override
  bool updateShouldNotify(SessionScope oldWidget) => session != oldWidget.session;
}

extension SessionContext on BuildContext {
  Session get session => SessionScope.of(this);
  ApiClient get api => SessionScope.of(this).api;
}

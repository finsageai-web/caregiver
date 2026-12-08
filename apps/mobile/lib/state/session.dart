import 'package:flutter/foundation.dart';

import '../api/api_client.dart';
import '../api/models.dart';
import 'token_store.dart';

enum SessionStatus { loading, signedOut, signedIn }

/// Signed-in state and the app language. One instance for the whole app.
class Session extends ChangeNotifier {
  Session({required this.api, required this.store}) {
    api.onUnauthorized = () {
      if (status == SessionStatus.signedIn) signOut(remote: false);
    };
  }

  final ApiClient api;
  final TokenStore store;

  SessionStatus status = SessionStatus.loading;
  AppUser? user;
  String locale = 'bn';

  Future<void> restore() async {
    locale = await store.read('locale') ?? 'bn';
    api.locale = locale;
    final token = await store.read('token');
    if (token == null) {
      status = SessionStatus.signedOut;
    } else {
      api.token = token;
      try {
        user = await api.me();
        status = SessionStatus.signedIn;
      } on ApiException catch (e) {
        // Offline: stay signed in with the saved token; a 401 has already signed us out.
        status = e.isUnauthorized ? SessionStatus.signedOut : SessionStatus.signedIn;
      }
    }
    notifyListeners();
  }

  Future<void> signIn(String phone, String code, {String deviceName = 'Android phone'}) async {
    final (token, u) = await api.verifyOtp(phone: phone, code: code, deviceName: deviceName);
    api.token = token;
    await store.write('token', token);
    user = u;
    status = SessionStatus.signedIn;
    notifyListeners();
  }

  Future<void> signOut({bool remote = true}) async {
    if (remote) {
      try {
        await api.logout();
      } on ApiException {
        // Token is dropped locally either way.
      }
    }
    api.token = null;
    user = null;
    await store.write('token', null);
    status = SessionStatus.signedOut;
    notifyListeners();
  }

  Future<void> setLocale(String value) async {
    locale = value;
    api.locale = value;
    await store.write('locale', value);
    notifyListeners();
    if (status == SessionStatus.signedIn) {
      try {
        await api.updateMe(locale: value);
      } on ApiException {
        // The server copy only affects SMS and notification language; retry next time.
      }
    }
  }
}

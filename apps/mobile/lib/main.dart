import 'package:material_ui/material_ui.dart';

import 'api/api_client.dart';
import 'app.dart';
import 'state/session.dart';
import 'state/token_store.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  final session = Session(
    api: ApiClient(baseUrl: ApiClient.defaultBaseUrl),
    store: const SecureTokenStore(),
  )..restore();
  runApp(CaregiverApp(session: session));
}

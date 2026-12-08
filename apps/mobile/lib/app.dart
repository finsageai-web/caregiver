import 'package:material_ui/material_ui.dart';

import 'l10n/app_localizations.dart';
import 'screens/home_shell.dart';
import 'screens/sign_in/phone_screen.dart';
import 'state/session.dart';
import 'widgets/session_scope.dart';

class CaregiverApp extends StatelessWidget {
  const CaregiverApp({super.key, required this.session});

  final Session session;

  @override
  Widget build(BuildContext context) {
    return SessionScope(
      session: session,
      child: ListenableBuilder(
        listenable: session,
        builder: (context, _) => MaterialApp(
          onGenerateTitle: (c) => AppLocalizations.of(c).appTitle,
          debugShowCheckedModeBanner: false,
          locale: Locale(session.locale),
          supportedLocales: AppLocalizations.supportedLocales,
          // The plural form also brings the matching Cupertino and widgets delegates.
          localizationsDelegates: const [AppLocalizations.delegate, ...GlobalMaterialLocalizations.delegates],
          theme: ThemeData(
            colorScheme: ColorScheme.fromSeed(seedColor: const Color(0xFF0F766E)),
            useMaterial3: true,
            inputDecorationTheme: const InputDecorationTheme(border: OutlineInputBorder()),
          ),
          home: switch (session.status) {
            SessionStatus.loading => const Scaffold(body: Center(child: CircularProgressIndicator())),
            SessionStatus.signedOut => const PhoneScreen(),
            SessionStatus.signedIn => const HomeShell(),
          },
        ),
      ),
    );
  }
}

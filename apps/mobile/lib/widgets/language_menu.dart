import 'package:material_ui/material_ui.dart';

import '../l10n/app_localizations.dart';
import 'session_scope.dart';

/// App bar menu: switch between Bangla and English, and sign out when signed in.
class LanguageMenu extends StatelessWidget {
  const LanguageMenu({super.key, this.showSignOut = false});

  final bool showSignOut;

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final session = context.session;
    return PopupMenuButton<String>(
      icon: const Icon(Icons.translate),
      tooltip: l.language,
      onSelected: (v) => v == 'signout' ? session.signOut() : session.setLocale(v),
      itemBuilder: (_) => [
        CheckedPopupMenuItem(value: 'bn', checked: session.locale == 'bn', child: const Text('বাংলা')),
        CheckedPopupMenuItem(value: 'en', checked: session.locale == 'en', child: const Text('English')),
        if (showSignOut) ...[const PopupMenuDivider(), PopupMenuItem(value: 'signout', child: Text(l.signOut))],
      ],
    );
  }
}

import 'package:material_ui/material_ui.dart';

import '../l10n/app_localizations.dart';
import '../widgets/language_menu.dart';
import 'certificates_screen.dart';
import 'dashboard_screen.dart';
import 'profile/profile_screen.dart';
import 'training/training_screen.dart';

class HomeShell extends StatefulWidget {
  const HomeShell({super.key});

  @override
  State<HomeShell> createState() => _HomeShellState();
}

class _HomeShellState extends State<HomeShell> {
  int _tab = 0;

  void _go(int tab) => setState(() => _tab = tab);

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final titles = [l.appTitle, l.tabTraining, l.tabProfile, l.tabCertificates];
    return Scaffold(
      appBar: AppBar(title: Text(titles[_tab]), actions: const [LanguageMenu(showSignOut: true)]),
      // Tabs rebuild on switch so they always show fresh data.
      body: switch (_tab) {
        0 => DashboardScreen(onOpenTab: _go),
        1 => const TrainingScreen(),
        2 => const ProfileScreen(),
        _ => const CertificatesScreen(),
      },
      bottomNavigationBar: NavigationBar(
        selectedIndex: _tab,
        onDestinationSelected: _go,
        destinations: [
          NavigationDestination(
            icon: const Icon(Icons.home_outlined),
            selectedIcon: const Icon(Icons.home),
            label: l.tabHome,
          ),
          NavigationDestination(
            icon: const Icon(Icons.school_outlined),
            selectedIcon: const Icon(Icons.school),
            label: l.tabTraining,
          ),
          NavigationDestination(
            icon: const Icon(Icons.person_outline),
            selectedIcon: const Icon(Icons.person),
            label: l.tabProfile,
          ),
          NavigationDestination(
            icon: const Icon(Icons.verified_outlined),
            selectedIcon: const Icon(Icons.verified),
            label: l.tabCertificates,
          ),
        ],
      ),
    );
  }
}

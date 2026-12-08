import 'package:material_ui/material_ui.dart';

import '../api/models.dart';
import '../l10n/app_localizations.dart';
import '../widgets/async_view.dart';
import '../widgets/labels.dart';
import '../widgets/session_scope.dart';
import '../widgets/status_card.dart';
import 'training/enrollment_screen.dart';

class DashboardScreen extends StatelessWidget {
  const DashboardScreen({super.key, required this.onOpenTab});

  final void Function(int tab) onOpenTab;

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final api = context.api;
    return AsyncView<(CaregiverProfile, List<Enrollment>)>(
      load: () async => (await api.profile(), await api.enrollments()),
      builder: (context, data, reload) {
        final (profile, enrollments) = data;
        final active = enrollments.where((e) => e.status != 'completed' && e.status != 'cancelled').toList();
        return RefreshIndicator(
          onRefresh: reload,
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: [
              Text(
                '${l.greeting}${profile.fullNameEn != null ? ', ${profile.fullNameEn}' : ''}',
                style: Theme.of(context).textTheme.headlineSmall,
              ),
              const SizedBox(height: 16),
              StatusCard(
                profile: profile,
                action: profile.canEdit && profile.status != 'verified'
                    ? FilledButton.tonal(onPressed: () => onOpenTab(2), child: Text(l.tabProfile))
                    : null,
              ),
              const SizedBox(height: 16),
              Text(l.continueTraining, style: Theme.of(context).textTheme.titleMedium),
              const SizedBox(height: 8),
              if (active.isEmpty)
                Card(
                  child: ListTile(
                    title: Text(l.noTrainingYet),
                    trailing: TextButton(onPressed: () => onOpenTab(1), child: Text(l.browseCourses)),
                  ),
                )
              else
                for (final e in active)
                  Card(
                    child: ListTile(
                      title: Text(e.course?.title ?? ''),
                      subtitle: Padding(
                        padding: const EdgeInsets.only(top: 6),
                        child: LinearProgressIndicator(value: e.progressPercent / 100),
                      ),
                      trailing: Text(localDigits(context, '${e.progressPercent}%')),
                      onTap: () async {
                        await Navigator.of(context)
                            .push(MaterialPageRoute<void>(builder: (_) => EnrollmentScreen(enrollmentId: e.id)));
                        reload();
                      },
                    ),
                  ),
            ],
          ),
        );
      },
    );
  }
}

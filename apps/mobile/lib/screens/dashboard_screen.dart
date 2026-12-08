import 'package:material_ui/material_ui.dart';

import '../api/models.dart';
import '../l10n/app_localizations.dart';
import '../theme.dart';
import '../widgets/async_view.dart';
import '../widgets/labels.dart';
import '../widgets/session_scope.dart';
import '../widgets/status_card.dart';
import 'profile/documents_screen.dart';
import 'training/enrollment_screen.dart';

class DashboardScreen extends StatelessWidget {
  const DashboardScreen({super.key, required this.onOpenTab});

  final void Function(int tab) onOpenTab;

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final text = Theme.of(context).textTheme;
    final api = context.api;
    return AsyncView<(CaregiverProfile, List<Enrollment>)>(
      load: () async => (await api.profile(), await api.enrollments()),
      builder: (context, data, reload) {
        final (profile, enrollments) = data;
        final active = enrollments.where((e) => e.status != 'completed' && e.status != 'cancelled').toList();
        final certified = enrollments.any((e) => e.certificate != null);
        final steps = [
          (l.journeyRegister, true),
          (l.journeyVerify, profile.status == 'verified'),
          (l.journeyTrain, enrollments.any((e) => e.status == 'completed')),
          (l.journeyCertify, certified),
          (l.journeyWork, false),
        ];
        return RefreshIndicator(
          onRefresh: reload,
          child: ListView(
            padding: const EdgeInsets.fromLTRB(16, 8, 16, 24),
            children: [
              Text(
                '${l.greeting}${profile.fullNameEn != null ? ', ${profile.fullNameEn}' : ''}',
                style: text.headlineSmall,
              ),
              const SizedBox(height: 4),
              Text(l.dashboardLead, style: text.bodyMedium),
              const SizedBox(height: 16),
              _Journey(title: l.journeyTitle, steps: steps, nextLabel: l.journeyNext),
              const SizedBox(height: 12),
              StatusCard(
                profile: profile,
                action: profile.canEdit && profile.status != 'verified'
                    ? FilledButton.tonal(onPressed: () => onOpenTab(2), child: Text(l.tabProfile))
                    : null,
              ),
              const SizedBox(height: 20),
              Text(l.continueTraining, style: text.titleMedium),
              const SizedBox(height: 8),
              if (active.isEmpty)
                Card(
                  child: ListTile(
                    leading: const _IconBadge(Icons.school_outlined),
                    title: Text(l.noTrainingYet),
                    trailing: TextButton(onPressed: () => onOpenTab(1), child: Text(l.browseCourses)),
                  ),
                )
              else
                for (final e in active)
                  Card(
                    child: ListTile(
                      leading: const _IconBadge(Icons.play_lesson_outlined),
                      title: Text(e.course?.title ?? '', style: text.titleMedium),
                      subtitle: Padding(
                        padding: const EdgeInsets.only(top: 8),
                        child: LinearProgressIndicator(value: e.progressPercent / 100),
                      ),
                      trailing: Text(localDigits(context, '${e.progressPercent}%'), style: text.titleMedium),
                      onTap: () async {
                        await Navigator.of(context)
                            .push(MaterialPageRoute<void>(builder: (_) => EnrollmentScreen(enrollmentId: e.id)));
                        reload();
                      },
                    ),
                  ),
              const SizedBox(height: 20),
              Text(l.quickLinks, style: text.titleMedium),
              const SizedBox(height: 8),
              IntrinsicHeight(
                child: Row(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    _QuickLink(
                      icon: Icons.upload_file_outlined,
                      label: l.quickDocuments,
                      onTap: () =>
                          Navigator.of(context).push(MaterialPageRoute<void>(builder: (_) => const DocumentsScreen())),
                    ),
                    const SizedBox(width: 10),
                    _QuickLink(icon: Icons.menu_book_outlined, label: l.quickCourses, onTap: () => onOpenTab(1)),
                    const SizedBox(width: 10),
                    _QuickLink(
                      icon: Icons.workspace_premium_outlined,
                      label: l.quickCertificates,
                      onTap: () => onOpenTab(3),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 20),
              Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: const Color(0xFFFFFBEB),
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(color: const Color(0xFFFCD34D)),
                ),
                child: Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Icon(Icons.shield_outlined, color: Brand.warning),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(l.safetyTitle, style: text.titleMedium?.copyWith(color: const Color(0xFF78350F))),
                          const SizedBox(height: 4),
                          Text(l.safetyBody, style: text.bodyMedium?.copyWith(color: const Color(0xFF78350F))),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        );
      },
    );
  }
}

/// Five-step progress from registration to work, with the next step named.
class _Journey extends StatelessWidget {
  const _Journey({required this.title, required this.steps, required this.nextLabel});

  final String title;
  final List<(String, bool)> steps;
  final String Function(String step) nextLabel;

  @override
  Widget build(BuildContext context) {
    final text = Theme.of(context).textTheme;
    final next = steps.indexWhere((s) => !s.$2);
    return Container(
      padding: const EdgeInsets.fromLTRB(16, 16, 16, 18),
      decoration: BoxDecoration(
        gradient: const LinearGradient(colors: [Brand.teal, Brand.tealDark]),
        borderRadius: BorderRadius.circular(20),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(title, style: text.titleMedium?.copyWith(color: Colors.white)),
          if (next >= 0) ...[
            const SizedBox(height: 2),
            Text(nextLabel(steps[next].$1), style: text.bodyMedium?.copyWith(color: Brand.tealSoft)),
          ],
          const SizedBox(height: 16),
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              for (var i = 0; i < steps.length; i++) ...[
                Expanded(
                  child: Column(
                    children: [
                      _StepDot(done: steps[i].$2, current: i == next),
                      const SizedBox(height: 6),
                      Text(
                        steps[i].$1,
                        textAlign: TextAlign.center,
                        maxLines: 2,
                        style: text.labelSmall?.copyWith(
                          color: steps[i].$2 || i == next ? Colors.white : Brand.tealSoft.withValues(alpha: 0.7),
                          fontWeight: i == next ? FontWeight.w700 : FontWeight.w500,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ],
          ),
        ],
      ),
    );
  }
}

class _StepDot extends StatelessWidget {
  const _StepDot({required this.done, required this.current});

  final bool done;
  final bool current;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 30,
      height: 30,
      decoration: BoxDecoration(
        color: done ? Colors.white : Colors.transparent,
        shape: BoxShape.circle,
        border: Border.all(color: done || current ? Colors.white : Brand.tealSoft.withValues(alpha: 0.5), width: 2),
      ),
      child: done
          ? const Icon(Icons.check_rounded, size: 18, color: Brand.teal)
          : current
          ? const Center(child: CircleAvatar(radius: 5, backgroundColor: Colors.white))
          : null,
    );
  }
}

class _IconBadge extends StatelessWidget {
  const _IconBadge(this.icon);

  final IconData icon;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 40,
      height: 40,
      decoration: BoxDecoration(color: Brand.tealLight, borderRadius: BorderRadius.circular(12)),
      child: Icon(icon, color: Brand.teal),
    );
  }
}

class _QuickLink extends StatelessWidget {
  const _QuickLink({required this.icon, required this.label, required this.onTap});

  final IconData icon;
  final String label;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: Card(
        margin: EdgeInsets.zero,
        child: InkWell(
          onTap: onTap,
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 14),
            child: Column(
              children: [
                _IconBadge(icon),
                const SizedBox(height: 8),
                Text(
                  label,
                  textAlign: TextAlign.center,
                  maxLines: 2,
                  style: Theme.of(context).textTheme.labelMedium?.copyWith(fontWeight: FontWeight.w600),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

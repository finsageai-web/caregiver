import 'package:material_ui/material_ui.dart';

import '../../api/models.dart';
import '../../l10n/app_localizations.dart';
import '../../widgets/async_view.dart';
import '../../widgets/labels.dart';
import '../../widgets/session_scope.dart';
import 'course_screen.dart';
import 'enrollment_screen.dart';

class TrainingScreen extends StatelessWidget {
  const TrainingScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final api = context.api;
    return AsyncView<(List<Enrollment>, List<Course>)>(
      load: () async => (await api.enrollments(), await api.courses()),
      builder: (context, data, reload) {
        final (enrollments, courses) = data;
        final enrolledSlugs = {for (final e in enrollments) e.course?.slug};

        Future<void> open(Widget screen) async {
          await Navigator.of(context).push(MaterialPageRoute<void>(builder: (_) => screen));
          await reload();
        }

        return RefreshIndicator(
          onRefresh: reload,
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: [
              if (enrollments.isNotEmpty) ...[
                Text(l.myCourses, style: Theme.of(context).textTheme.titleMedium),
                const SizedBox(height: 8),
                for (final e in enrollments)
                  Card(
                    child: ListTile(
                      title: Text(e.course?.title ?? ''),
                      subtitle: e.status == 'pending_payment'
                          ? Text(l.pendingPayment, maxLines: 2, overflow: TextOverflow.ellipsis)
                          : Padding(
                              padding: const EdgeInsets.only(top: 6),
                              child: LinearProgressIndicator(value: e.progressPercent / 100),
                            ),
                      trailing: e.certificate != null
                          ? const Icon(Icons.verified, color: Colors.green)
                          : Text(localDigits(context, '${e.progressPercent}%')),
                      onTap: () => open(EnrollmentScreen(enrollmentId: e.id)),
                    ),
                  ),
                const SizedBox(height: 16),
              ],
              Text(l.courses, style: Theme.of(context).textTheme.titleMedium),
              const SizedBox(height: 8),
              for (final c in courses)
                Card(
                  child: ListTile(
                    title: Text(c.title),
                    subtitle: Text(
                      [
                        l.level(c.level),
                        c.fee.isFree ? l.free : money(context, c.fee.amount),
                        if (c.durationHours != null) l.hours(localDigits(context, c.durationHours!)),
                      ].join(' · '),
                    ),
                    trailing: enrolledSlugs.contains(c.slug)
                        ? Chip(label: Text(l.enrolled))
                        : const Icon(Icons.chevron_right),
                    onTap: () => open(CourseScreen(slug: c.slug)),
                  ),
                ),
            ],
          ),
        );
      },
    );
  }
}

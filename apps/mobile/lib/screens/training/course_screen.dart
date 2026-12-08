import 'package:material_ui/material_ui.dart';

import '../../api/models.dart';
import '../../l10n/app_localizations.dart';
import '../../widgets/async_view.dart';
import '../../widgets/labels.dart';
import '../../widgets/session_scope.dart';
import 'enrollment_screen.dart';

class CourseScreen extends StatelessWidget {
  const CourseScreen({super.key, required this.slug});

  final String slug;

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final api = context.api;
    return Scaffold(
      appBar: AppBar(),
      body: AsyncView<(Course, Enrollment?)>(
        load: () async {
          final course = await api.course(slug);
          final mine = (await api.enrollments()).where((e) => e.course?.slug == slug).firstOrNull;
          return (course, mine);
        },
        builder: (context, data, reload) {
          final (course, enrollment) = data;
          final text = Theme.of(context).textTheme;
          return ListView(
            padding: const EdgeInsets.all(16),
            children: [
              Text(
                l.level(course.level),
                style: text.labelLarge?.copyWith(color: Theme.of(context).colorScheme.primary),
              ),
              const SizedBox(height: 4),
              Text(course.title, style: text.headlineSmall),
              if (course.description != null) ...[const SizedBox(height: 8), Text(course.description!)],
              const SizedBox(height: 12),
              Wrap(
                spacing: 8,
                children: [
                  Chip(label: Text(course.fee.isFree ? l.free : money(context, course.fee.amount))),
                  if (course.durationHours != null)
                    Chip(label: Text(l.hours(localDigits(context, course.durationHours!)))),
                  if (course.requiresPractical) Chip(label: Text(l.practicalExam)),
                ],
              ),
              const SizedBox(height: 16),
              Text(l.lessons, style: text.titleMedium),
              for (final m in course.modules) ...[
                Padding(
                  padding: const EdgeInsets.only(top: 12, bottom: 4),
                  child: Text(m.title, style: text.titleSmall),
                ),
                for (final lesson in m.lessons)
                  ListTile(
                    dense: true,
                    contentPadding: EdgeInsets.zero,
                    leading: Icon(lessonIcon(lesson.type)),
                    title: Text(lesson.title),
                  ),
              ],
              const SizedBox(height: 24),
              if (enrollment == null)
                FilledButton(
                  key: const Key('enroll'),
                  onPressed: () async {
                    try {
                      final e = await api.enroll(slug);
                      if (!context.mounted) return;
                      await Navigator.of(
                        context,
                      ).pushReplacement(MaterialPageRoute<void>(builder: (_) => EnrollmentScreen(enrollmentId: e.id)));
                    } catch (e) {
                      if (context.mounted) showSnack(context, errorText(context, e));
                    }
                  },
                  child: Text(l.enroll),
                )
              else
                FilledButton.tonal(
                  onPressed: () => Navigator.of(context).pushReplacement(
                    MaterialPageRoute<void>(builder: (_) => EnrollmentScreen(enrollmentId: enrollment.id)),
                  ),
                  child: Text(l.continueTraining),
                ),
            ],
          );
        },
      ),
    );
  }
}

IconData lessonIcon(String type) => switch (type) {
  'video' => Icons.play_circle_outline,
  'pdf' => Icons.picture_as_pdf_outlined,
  _ => Icons.article_outlined,
};

import 'package:material_ui/material_ui.dart';

import '../../api/models.dart';
import '../../l10n/app_localizations.dart';
import '../../widgets/async_view.dart';
import '../../widgets/labels.dart';
import '../../widgets/session_scope.dart';
import 'course_screen.dart' show lessonIcon;
import 'lesson_screen.dart';
import 'quiz_screen.dart';

class EnrollmentScreen extends StatefulWidget {
  const EnrollmentScreen({super.key, required this.enrollmentId});

  final int enrollmentId;

  @override
  State<EnrollmentScreen> createState() => _EnrollmentScreenState();
}

class _EnrollmentScreenState extends State<EnrollmentScreen> {
  final _view = GlobalKey<AsyncViewState<Enrollment>>();

  Future<void> _open(Widget screen) async {
    await Navigator.of(context).push(MaterialPageRoute<void>(builder: (_) => screen));
    await _view.currentState?.reload();
  }

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    return Scaffold(
      appBar: AppBar(),
      body: AsyncView<Enrollment>(
        key: _view,
        load: () => context.api.enrollment(widget.enrollmentId),
        builder: (context, e, reload) {
          final course = e.course!;
          final text = Theme.of(context).textTheme;
          final usable = e.status == 'active' || e.status == 'completed';
          return RefreshIndicator(
            onRefresh: reload,
            child: ListView(
              padding: const EdgeInsets.all(16),
              children: [
                Text(course.title, style: text.headlineSmall),
                const SizedBox(height: 12),
                LinearProgressIndicator(value: e.progressPercent / 100),
                const SizedBox(height: 4),
                Text(l.progress(localDigits(context, e.progressPercent)), style: text.bodySmall),
                if (e.status == 'pending_payment') ...[
                  const SizedBox(height: 12),
                  Card(
                    child: Padding(padding: const EdgeInsets.all(16), child: Text(l.pendingPayment)),
                  ),
                ],
                if (e.certificate != null) ...[
                  const SizedBox(height: 12),
                  Card(
                    color: Colors.green.shade50,
                    child: ListTile(
                      leading: const Icon(Icons.verified, color: Colors.green),
                      title: Text(l.certificateEarned(e.certificate!.code)),
                    ),
                  ),
                ],
                const SizedBox(height: 16),
                Text(l.lessons, style: text.titleMedium),
                for (final m in course.modules) ...[
                  Padding(
                    padding: const EdgeInsets.only(top: 12, bottom: 4),
                    child: Text(m.title, style: text.titleSmall),
                  ),
                  for (final lesson in m.lessons)
                    Card(
                      child: ListTile(
                        enabled: usable,
                        leading: Icon(lessonIcon(lesson.type)),
                        title: Text(lesson.title),
                        trailing: e.completedLessonIds.contains(lesson.id)
                            ? const Icon(Icons.check_circle, color: Colors.green)
                            : const Icon(Icons.chevron_right),
                        onTap: () => _open(
                          LessonScreen(
                            enrollmentId: e.id,
                            lessonId: lesson.id,
                            done: e.completedLessonIds.contains(lesson.id),
                          ),
                        ),
                      ),
                    ),
                ],
                if (course.assessments.isNotEmpty) ...[
                  const SizedBox(height: 16),
                  Text(l.tests, style: text.titleMedium),
                  for (final a in course.assessments) _AssessmentTile(enrollment: e, assessment: a, onOpen: _open),
                ],
              ],
            ),
          );
        },
      ),
    );
  }
}

class _AssessmentTile extends StatelessWidget {
  const _AssessmentTile({required this.enrollment, required this.assessment, required this.onOpen});

  final Enrollment enrollment;
  final Assessment assessment;
  final Future<void> Function(Widget) onOpen;

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final passed = enrollment.passed(assessment.id);
    final last = enrollment.lastAttempt(assessment.id);
    final subtitle = [
      l.passMark(localDigits(context, assessment.passMark)),
      if (last != null && !passed) l.lastScore(localDigits(context, last.score)),
      if (!assessment.isQuiz && !passed) l.practicalHelp,
    ].join(' · ');

    return Card(
      child: ListTile(
        leading: Icon(assessment.isQuiz ? Icons.quiz_outlined : Icons.front_hand_outlined),
        title: Text(assessment.title),
        subtitle: Text(subtitle),
        isThreeLine: !assessment.isQuiz,
        trailing: passed
            ? Chip(label: Text(l.passed), avatar: const Icon(Icons.check, size: 16))
            : assessment.isQuiz && enrollment.isActive
            ? FilledButton.tonal(
                onPressed: () => onOpen(QuizScreen(enrollmentId: enrollment.id, assessmentId: assessment.id)),
                child: Text(l.startQuiz),
              )
            : null,
      ),
    );
  }
}

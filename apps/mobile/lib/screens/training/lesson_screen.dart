import 'package:flutter/services.dart';
import 'package:material_ui/material_ui.dart';

import '../../api/models.dart';
import '../../l10n/app_localizations.dart';
import '../../widgets/async_view.dart';
import '../../widgets/session_scope.dart';

/// Text lessons show inline. Video and PDF lessons give the link; an in-app player with
/// offline download comes with the video service integration.
class LessonScreen extends StatelessWidget {
  const LessonScreen({super.key, required this.enrollmentId, required this.lessonId, required this.done});

  final int enrollmentId;
  final int lessonId;
  final bool done;

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final api = context.api;
    return Scaffold(
      appBar: AppBar(),
      body: AsyncView<Lesson>(
        load: () => api.lesson(enrollmentId, lessonId),
        builder: (context, lesson, _) => ListView(
          padding: const EdgeInsets.all(16),
          children: [
            Text(lesson.title, style: Theme.of(context).textTheme.headlineSmall),
            const SizedBox(height: 16),
            if (lesson.body != null)
              Text(lesson.body!, style: Theme.of(context).textTheme.bodyLarge?.copyWith(height: 1.6)),
            if (lesson.mediaUrl != null)
              OutlinedButton.icon(
                icon: const Icon(Icons.link),
                label: Text(l.openLink),
                onPressed: () async {
                  await Clipboard.setData(ClipboardData(text: lesson.mediaUrl!));
                  if (context.mounted) showSnack(context, l.linkCopied);
                },
              ),
            const SizedBox(height: 32),
            if (done)
              Center(
                child: Chip(avatar: const Icon(Icons.check, size: 16), label: Text(l.done)),
              )
            else
              FilledButton(
                key: const Key('mark-done'),
                onPressed: () async {
                  try {
                    await api.completeLesson(enrollmentId, lessonId);
                    if (context.mounted) Navigator.of(context).pop();
                  } catch (e) {
                    if (context.mounted) showSnack(context, errorText(context, e));
                  }
                },
                child: Text(l.markDone),
              ),
          ],
        ),
      ),
    );
  }
}

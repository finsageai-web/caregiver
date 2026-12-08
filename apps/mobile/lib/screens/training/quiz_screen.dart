import 'package:material_ui/material_ui.dart';

import '../../api/models.dart';
import '../../l10n/app_localizations.dart';
import '../../widgets/async_view.dart';
import '../../widgets/labels.dart';
import '../../widgets/session_scope.dart';

class QuizScreen extends StatelessWidget {
  const QuizScreen({super.key, required this.enrollmentId, required this.assessmentId});

  final int enrollmentId;
  final int assessmentId;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(),
      body: AsyncView<Quiz>(
        load: () => context.api.quiz(enrollmentId, assessmentId),
        builder: (context, quiz, _) => _QuizRunner(enrollmentId: enrollmentId, quiz: quiz),
      ),
    );
  }
}

class _QuizRunner extends StatefulWidget {
  const _QuizRunner({required this.enrollmentId, required this.quiz});

  final int enrollmentId;
  final Quiz quiz;

  @override
  State<_QuizRunner> createState() => _QuizRunnerState();
}

class _QuizRunnerState extends State<_QuizRunner> {
  late final List<int?> _answers = List.filled(widget.quiz.questions.length, null);
  int _current = 0;
  bool _busy = false;
  QuizResult? _result;

  Future<void> _submit() async {
    setState(() => _busy = true);
    try {
      final result = await context.api.submitQuiz(
        widget.enrollmentId,
        widget.quiz.id,
        _answers.map((a) => a ?? -1).toList(),
      );
      setState(() => _result = result);
    } catch (e) {
      if (mounted) showSnack(context, errorText(context, e));
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final text = Theme.of(context).textTheme;
    final result = _result;

    if (result != null) {
      final cert = result.enrollment.certificate;
      return Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Icon(
              result.passed ? Icons.emoji_events_outlined : Icons.refresh,
              size: 64,
              color: result.passed ? Colors.green : Theme.of(context).colorScheme.error,
            ),
            const SizedBox(height: 16),
            Text(
              result.passed
                  ? l.quizPassed(localDigits(context, result.score))
                  : l.quizFailed(localDigits(context, result.score), localDigits(context, result.passMark)),
              style: text.titleLarge,
              textAlign: TextAlign.center,
            ),
            if (cert != null) ...[
              const SizedBox(height: 12),
              Text(l.certificateEarned(cert.code), textAlign: TextAlign.center),
            ],
            const SizedBox(height: 24),
            FilledButton(onPressed: () => Navigator.of(context).pop(), child: Text(l.back)),
          ],
        ),
      );
    }

    final q = widget.quiz.questions[_current];
    final last = _current == widget.quiz.questions.length - 1;
    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Text(widget.quiz.title, style: text.titleMedium),
        const SizedBox(height: 4),
        Text(
          l.questionOf(localDigits(context, _current + 1), localDigits(context, widget.quiz.questions.length)),
          style: text.bodySmall,
        ),
        const SizedBox(height: 16),
        Text(q.question, style: text.titleLarge),
        const SizedBox(height: 12),
        RadioGroup<int>(
          groupValue: _answers[_current],
          onChanged: (v) => setState(() => _answers[_current] = v),
          child: Column(
            children: [
              for (var i = 0; i < q.options.length; i++) RadioListTile<int>(value: i, title: Text(q.options[i])),
            ],
          ),
        ),
        const SizedBox(height: 16),
        Row(
          children: [
            if (_current > 0) OutlinedButton(onPressed: () => setState(() => _current--), child: Text(l.back)),
            const Spacer(),
            FilledButton(
              key: const Key('quiz-next'),
              onPressed: _answers[_current] == null || _busy
                  ? null
                  : (last ? _submit : () => setState(() => _current++)),
              child: Text(last ? l.submit : l.next),
            ),
          ],
        ),
      ],
    );
  }
}

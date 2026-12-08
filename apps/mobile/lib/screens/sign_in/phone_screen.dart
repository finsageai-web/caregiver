import 'package:material_ui/material_ui.dart';

import '../../l10n/app_localizations.dart';
import '../../util/phone.dart';
import '../../widgets/async_view.dart';
import '../../widgets/language_menu.dart';
import '../../widgets/session_scope.dart';
import 'otp_screen.dart';

class PhoneScreen extends StatefulWidget {
  const PhoneScreen({super.key});

  @override
  State<PhoneScreen> createState() => _PhoneScreenState();
}

class _PhoneScreenState extends State<PhoneScreen> {
  final _controller = TextEditingController();
  String? _error;
  bool _busy = false;

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  Future<void> _send() async {
    final l = AppLocalizations.of(context);
    final phone = normalizeBdPhone(_controller.text);
    if (phone == null) {
      setState(() => _error = l.phoneInvalid);
      return;
    }
    setState(() {
      _error = null;
      _busy = true;
    });
    try {
      await context.api.requestOtp(phone);
      if (!mounted) return;
      await Navigator.of(context).push(MaterialPageRoute<void>(builder: (_) => OtpScreen(phone: phone)));
    } catch (e) {
      if (mounted) setState(() => _error = errorText(context, e));
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    return Scaffold(
      appBar: AppBar(actions: const [LanguageMenu()]),
      body: SafeArea(
        child: ListView(
          padding: const EdgeInsets.all(24),
          children: [
            Text(
              l.appTitle,
              style: Theme.of(context).textTheme.labelLarge?.copyWith(color: Theme.of(context).colorScheme.primary),
            ),
            const SizedBox(height: 8),
            Text(l.signInTitle, style: Theme.of(context).textTheme.headlineSmall),
            const SizedBox(height: 8),
            Text(l.signInLead),
            const SizedBox(height: 24),
            TextField(
              key: const Key('phone'),
              controller: _controller,
              keyboardType: TextInputType.phone,
              autofillHints: const [AutofillHints.telephoneNumber],
              decoration: InputDecoration(
                labelText: l.phoneLabel,
                hintText: '01XXXXXXXXX',
                errorText: _error,
                errorMaxLines: 3,
              ),
              onSubmitted: (_) => _send(),
            ),
            const SizedBox(height: 16),
            FilledButton(
              key: const Key('send-code'),
              onPressed: _busy ? null : _send,
              child: _busy
                  ? const SizedBox.square(dimension: 20, child: CircularProgressIndicator(strokeWidth: 2))
                  : Text(l.sendCode),
            ),
          ],
        ),
      ),
    );
  }
}

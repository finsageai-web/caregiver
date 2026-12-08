import 'package:material_ui/material_ui.dart';

import '../../l10n/app_localizations.dart';
import '../../widgets/async_view.dart';
import '../../widgets/brand.dart';
import '../../widgets/session_scope.dart';

class OtpScreen extends StatefulWidget {
  const OtpScreen({super.key, required this.phone});

  final String phone;

  @override
  State<OtpScreen> createState() => _OtpScreenState();
}

class _OtpScreenState extends State<OtpScreen> {
  final _controller = TextEditingController();
  String? _error;
  bool _busy = false;

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  Future<void> _verify() async {
    final code = _controller.text.trim();
    if (code.length != 6) return;
    setState(() {
      _busy = true;
      _error = null;
    });
    try {
      await context.session.signIn(widget.phone, code);
      if (mounted) Navigator.of(context).popUntil((r) => r.isFirst);
    } catch (e) {
      if (mounted) setState(() => _error = errorText(context, e));
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  Future<void> _resend() async {
    try {
      await context.api.requestOtp(widget.phone);
      if (mounted) showSnack(context, AppLocalizations.of(context).otpLead(widget.phone));
    } catch (e) {
      if (mounted) setState(() => _error = errorText(context, e));
    }
  }

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    return Scaffold(
      appBar: AppBar(),
      body: SafeArea(
        child: ListView(
          padding: const EdgeInsets.all(24),
          children: [
            const Align(alignment: Alignment.centerLeft, child: BrandMark(size: 48)),
            const SizedBox(height: 20),
            Text(l.otpTitle, style: Theme.of(context).textTheme.headlineSmall),
            const SizedBox(height: 8),
            Text(l.otpLead(widget.phone), style: Theme.of(context).textTheme.bodyLarge),
            const SizedBox(height: 24),
            TextField(
              key: const Key('otp'),
              controller: _controller,
              keyboardType: TextInputType.number,
              autofocus: true,
              maxLength: 6,
              autofillHints: const [AutofillHints.oneTimeCode],
              textAlign: TextAlign.center,
              style: const TextStyle(fontSize: 28, fontWeight: FontWeight.w600, letterSpacing: 12),
              decoration: InputDecoration(labelText: l.otpLabel, errorText: _error, errorMaxLines: 3, counterText: ''),
              onChanged: (v) {
                if (v.length == 6) _verify();
              },
            ),
            const SizedBox(height: 8),
            FilledButton(
              key: const Key('verify'),
              onPressed: _busy ? null : _verify,
              child: _busy
                  ? const SizedBox.square(dimension: 20, child: CircularProgressIndicator(strokeWidth: 2))
                  : Text(l.verify),
            ),
            TextButton(onPressed: _busy ? null : _resend, child: Text(l.resendCode)),
          ],
        ),
      ),
    );
  }
}

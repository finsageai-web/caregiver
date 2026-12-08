import 'package:material_ui/material_ui.dart';

import '../../l10n/app_localizations.dart';
import '../../util/phone.dart';
import '../../theme.dart';
import '../../widgets/async_view.dart';
import '../../widgets/brand.dart';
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
    final text = Theme.of(context).textTheme;
    return Scaffold(
      body: ListView(
        padding: EdgeInsets.zero,
        children: [
          // Brand panel with the promise of the app.
          Container(
            decoration: const BoxDecoration(
              gradient: LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [Brand.teal, Brand.tealDark],
              ),
            ),
            child: SafeArea(
              bottom: false,
              child: Padding(
                padding: const EdgeInsets.fromLTRB(24, 8, 8, 32),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        const BrandMark(size: 40, invert: true),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Text(l.appTitle, style: text.titleLarge?.copyWith(color: Colors.white)),
                        ),
                        const IconTheme(
                          data: IconThemeData(color: Colors.white),
                          child: LanguageMenu(),
                        ),
                      ],
                    ),
                    const SizedBox(height: 28),
                    Padding(
                      padding: const EdgeInsets.only(right: 16),
                      child: Text(
                        l.welcomeTagline,
                        style: text.headlineSmall?.copyWith(color: Colors.white, height: 1.35),
                      ),
                    ),
                    const SizedBox(height: 16),
                    TickLine(l.signInBenefitFree, light: true),
                    TickLine(l.signInBenefitCertificate, light: true),
                    TickLine(l.signInBenefitJobs, light: true),
                  ],
                ),
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.fromLTRB(24, 28, 24, 24),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Text(l.signInTitle, style: text.titleLarge),
                const SizedBox(height: 6),
                Text(l.signInLead, style: text.bodyMedium),
                const SizedBox(height: 20),
                TextField(
                  key: const Key('phone'),
                  controller: _controller,
                  keyboardType: TextInputType.phone,
                  autofillHints: const [AutofillHints.telephoneNumber],
                  style: const TextStyle(fontSize: 18, letterSpacing: 0.5),
                  decoration: InputDecoration(
                    labelText: l.phoneLabel,
                    hintText: '01XXXXXXXXX',
                    prefixIcon: const Icon(Icons.phone_iphone),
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
                const SizedBox(height: 20),
                Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Icon(Icons.lock_outline, size: 18, color: Brand.muted),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(l.signInPrivacy, style: text.bodySmall?.copyWith(color: Brand.muted)),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

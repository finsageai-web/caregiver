import 'package:material_ui/material_ui.dart';

import '../api/models.dart';
import '../l10n/app_localizations.dart';
import 'labels.dart';

/// Verification status with what the caregiver should do next.
class StatusCard extends StatelessWidget {
  const StatusCard({super.key, required this.profile, this.action});

  final CaregiverProfile profile;
  final Widget? action;

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final scheme = Theme.of(context).colorScheme;
    final (color, icon, help) = switch (profile.status) {
      'verified' => (Colors.green.shade700, Icons.verified, l.statusVerifiedHelp),
      'pending_review' => (Colors.orange.shade800, Icons.hourglass_top, l.statusPendingHelp),
      'rejected' => (scheme.error, Icons.error_outline, l.statusRejectedHelp(profile.statusReason ?? '')),
      'suspended' => (scheme.error, Icons.block, l.statusSuspendedHelp),
      _ => (scheme.primary, Icons.assignment_outlined, l.statusDraftHelp),
    };

    return Card(
      color: Color.alphaBlend(color.withValues(alpha: 0.06), Colors.white),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16),
        side: BorderSide(color: color.withValues(alpha: 0.3)),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(6),
                  decoration: BoxDecoration(color: color.withValues(alpha: 0.12), shape: BoxShape.circle),
                  child: Icon(icon, color: color, size: 20),
                ),
                const SizedBox(width: 10),
                Text(l.status(profile.status), style: Theme.of(context).textTheme.titleMedium?.copyWith(color: color)),
              ],
            ),
            const SizedBox(height: 8),
            Text(help, style: Theme.of(context).textTheme.bodyMedium?.copyWith(color: const Color(0xFF292524))),
            if (profile.status == 'draft' || profile.status == 'rejected') ...[
              const SizedBox(height: 12),
              LinearProgressIndicator(value: profile.completionPercent / 100),
              const SizedBox(height: 4),
              Text(
                l.profileProgress(localDigits(context, profile.completionPercent)),
                style: Theme.of(context).textTheme.bodySmall,
              ),
            ],
            if (action != null) ...[const SizedBox(height: 12), action!],
          ],
        ),
      ),
    );
  }
}

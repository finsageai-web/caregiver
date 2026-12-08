import 'package:flutter/services.dart';
import 'package:material_ui/material_ui.dart';

import '../api/models.dart';
import '../l10n/app_localizations.dart';
import '../widgets/async_view.dart';
import '../widgets/labels.dart';
import '../widgets/session_scope.dart';

class CertificatesScreen extends StatelessWidget {
  const CertificatesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    return AsyncView<List<Certificate>>(
      load: context.api.certificates,
      builder: (context, certs, reload) {
        if (certs.isEmpty) {
          return Center(
            child: Padding(
              padding: const EdgeInsets.all(24),
              child: Text(l.noCertificates, textAlign: TextAlign.center),
            ),
          );
        }
        final dates = MaterialLocalizations.of(context);
        return RefreshIndicator(
          onRefresh: reload,
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: [
              for (final c in certs)
                Card(
                  child: Padding(
                    padding: const EdgeInsets.all(16),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            Expanded(child: Text(c.course, style: Theme.of(context).textTheme.titleMedium)),
                            Chip(label: Text(l.certStatus(c.status))),
                          ],
                        ),
                        Text(l.certificateCode(c.code), style: const TextStyle(fontFamily: 'monospace')),
                        if (c.expiresAt != null) Text(l.validUntil(dates.formatMediumDate(c.expiresAt!.toLocal()))),
                        Align(
                          alignment: Alignment.centerRight,
                          child: TextButton.icon(
                            icon: const Icon(Icons.copy, size: 18),
                            label: Text(l.shareCode),
                            onPressed: () async {
                              await Clipboard.setData(ClipboardData(text: c.verifyUrl));
                              if (context.mounted) showSnack(context, l.copied);
                            },
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
            ],
          ),
        );
      },
    );
  }
}

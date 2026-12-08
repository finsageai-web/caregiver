import 'package:image_picker/image_picker.dart';
import 'package:material_ui/material_ui.dart';

import '../../api/models.dart';
import '../../l10n/app_localizations.dart';
import '../../widgets/async_view.dart';
import '../../widgets/session_scope.dart';

class DocumentsScreen extends StatelessWidget {
  const DocumentsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final api = context.api;
    return Scaffold(
      appBar: AppBar(title: Text(l.documents)),
      body: AsyncView<(List<DocumentType>, List<CaregiverDocument>)>(
        load: () async => (await api.documentTypes(), await api.documents()),
        builder: (context, data, reload) {
          final (types, docs) = data;
          return RefreshIndicator(
            onRefresh: reload,
            child: ListView(
              padding: const EdgeInsets.all(8),
              children: [
                for (final type in types)
                  _DocumentTile(
                    type: type,
                    // Newest upload of this type (API lists newest first).
                    document: docs.where((d) => d.type == type.code).firstOrNull,
                    onChanged: reload,
                  ),
              ],
            ),
          );
        },
      ),
    );
  }
}

class _DocumentTile extends StatelessWidget {
  const _DocumentTile({required this.type, required this.document, required this.onChanged});

  final DocumentType type;
  final CaregiverDocument? document;
  final Future<void> Function() onChanged;

  Future<void> _upload(BuildContext context) async {
    final l = AppLocalizations.of(context);
    final source = await showModalBottomSheet<ImageSource>(
      context: context,
      builder: (c) => SafeArea(
        child: Wrap(
          children: [
            ListTile(
              leading: const Icon(Icons.photo_camera),
              title: Text(l.takePhoto),
              onTap: () => Navigator.pop(c, ImageSource.camera),
            ),
            ListTile(
              leading: const Icon(Icons.photo_library),
              title: Text(l.chooseFromGallery),
              onTap: () => Navigator.pop(c, ImageSource.gallery),
            ),
          ],
        ),
      ),
    );
    if (source == null || !context.mounted) return;

    String? expiresOn;
    if (type.hasExpiry) {
      final now = DateTime.now();
      final picked = await showDatePicker(
        context: context,
        helpText: l.expiryDate,
        initialDate: now.add(const Duration(days: 365)),
        firstDate: now.add(const Duration(days: 1)),
        lastDate: DateTime(now.year + 15),
      );
      if (picked == null) return;
      expiresOn = picked.toIso8601String().substring(0, 10);
    }

    // Compressed on the phone so uploads work on slow mobile data.
    final file = await ImagePicker().pickImage(source: source, maxWidth: 2000, imageQuality: 80);
    if (file == null || !context.mounted) return;

    try {
      await context.api.uploadDocument(
        type: type.code,
        bytes: await file.readAsBytes(),
        filename: file.name,
        expiresOn: expiresOn,
      );
      if (context.mounted) showSnack(context, l.uploaded);
      await onChanged();
    } catch (e) {
      if (context.mounted) showSnack(context, errorText(context, e));
    }
  }

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    final doc = document;
    final (icon, color, status) = switch (doc?.status) {
      'approved' => (Icons.check_circle, Colors.green.shade700, l.docApproved),
      'rejected' => (Icons.cancel, Theme.of(context).colorScheme.error, l.docRejected(doc?.rejectionReason ?? '')),
      'pending' => (Icons.schedule, Colors.orange.shade800, l.docPending),
      _ => (Icons.upload_file, Theme.of(context).colorScheme.outline, l.notUploaded),
    };
    final canReplace = doc == null || doc.status == 'rejected';

    return Card(
      child: ListTile(
        leading: Icon(icon, color: color),
        title: Text(type.name),
        subtitle: Text([status, if (type.requiredForVerification && doc == null) l.requiredDoc].join(' · ')),
        isThreeLine: doc?.status == 'rejected',
        trailing: canReplace
            ? TextButton(onPressed: () => _upload(context), child: Text(l.upload))
            : doc.status == 'pending'
            ? IconButton(
                tooltip: l.delete,
                icon: const Icon(Icons.delete_outline),
                onPressed: () async {
                  try {
                    await context.api.deleteDocument(doc.id);
                    await onChanged();
                  } catch (e) {
                    if (context.mounted) showSnack(context, errorText(context, e));
                  }
                },
              )
            : null,
      ),
    );
  }
}

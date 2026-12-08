import 'package:material_ui/material_ui.dart';

import '../../api/models.dart';
import '../../l10n/app_localizations.dart';
import '../../widgets/async_view.dart';
import '../../widgets/labels.dart';
import '../../widgets/session_scope.dart';
import '../../widgets/status_card.dart';
import 'documents_screen.dart';
import 'edit_profile_screen.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    return AsyncView<CaregiverProfile>(
      load: context.api.profile,
      builder: (context, profile, reload) {
        Future<void> open(Widget screen) async {
          await Navigator.of(context).push(MaterialPageRoute<void>(builder: (_) => screen));
          await reload();
        }

        final missing = [...profile.missingFields.map(l.field), ...profile.missingDocuments];

        return RefreshIndicator(
          onRefresh: reload,
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: [
              StatusCard(
                profile: profile,
                action: profile.status == 'draft' || profile.status == 'rejected'
                    ? Column(
                        crossAxisAlignment: CrossAxisAlignment.stretch,
                        children: [
                          if (missing.isNotEmpty)
                            Text(l.missingFields(missing.join(', ')), style: Theme.of(context).textTheme.bodySmall),
                          const SizedBox(height: 8),
                          FilledButton(
                            key: const Key('submit-profile'),
                            onPressed: profile.canSubmit
                                ? () async {
                                    try {
                                      await context.api.submitProfile();
                                      if (context.mounted) showSnack(context, l.submitted);
                                      await reload();
                                    } catch (e) {
                                      if (context.mounted) showSnack(context, errorText(context, e));
                                    }
                                  }
                                : null,
                            child: Text(l.submitForReview),
                          ),
                        ],
                      )
                    : null,
              ),
              const SizedBox(height: 8),
              Card(
                child: Column(
                  children: [
                    ListTile(
                      leading: const Icon(Icons.badge_outlined),
                      title: Text(l.editProfile),
                      subtitle: Text([profile.fullNameEn, profile.district].whereType<String>().join(' · ')),
                      trailing: const Icon(Icons.chevron_right),
                      enabled: profile.canEdit,
                      onTap: () => open(EditProfileScreen(profile: profile)),
                    ),
                    const Divider(height: 1),
                    ListTile(
                      leading: const Icon(Icons.description_outlined),
                      title: Text(l.documents),
                      trailing: const Icon(Icons.chevron_right),
                      onTap: () => open(const DocumentsScreen()),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 8),
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(l.skills, style: Theme.of(context).textTheme.titleMedium),
                      const SizedBox(height: 8),
                      _SkillsEditor(profile: profile, onSaved: reload),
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

class _SkillsEditor extends StatefulWidget {
  const _SkillsEditor({required this.profile, required this.onSaved});

  final CaregiverProfile profile;
  final Future<void> Function() onSaved;

  @override
  State<_SkillsEditor> createState() => _SkillsEditorState();
}

class _SkillsEditorState extends State<_SkillsEditor> {
  late final Set<String> _selected = widget.profile.skills.toSet();

  Future<void> _toggle(String code, bool on) async {
    setState(() => on ? _selected.add(code) : _selected.remove(code));
    try {
      await context.api.updateSkills(_selected.toList());
    } catch (e) {
      if (!mounted) return;
      setState(() => on ? _selected.remove(code) : _selected.add(code));
      showSnack(context, errorText(context, e));
    }
  }

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    return Wrap(
      spacing: 8,
      runSpacing: 4,
      children: [
        for (final code in skillCodes)
          FilterChip(
            label: Text(l.skill(code)),
            selected: _selected.contains(code),
            onSelected: widget.profile.canEdit ? (on) => _toggle(code, on) : null,
          ),
      ],
    );
  }
}

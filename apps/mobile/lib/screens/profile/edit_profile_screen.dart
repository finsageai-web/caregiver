import 'package:material_ui/material_ui.dart';

import '../../api/api_client.dart';
import '../../api/models.dart';
import '../../l10n/app_localizations.dart';
import '../../widgets/async_view.dart';
import '../../widgets/session_scope.dart';

/// The 64 districts of Bangladesh, in English as the backend stores them.
const districts = [
  'Bagerhat',
  'Bandarban',
  'Barguna',
  'Barishal',
  'Bhola',
  'Bogura',
  'Brahmanbaria',
  'Chandpur',
  'Chapai Nawabganj',
  'Chattogram',
  'Chuadanga',
  "Cox's Bazar",
  'Cumilla',
  'Dhaka',
  'Dinajpur',
  'Faridpur',
  'Feni',
  'Gaibandha',
  'Gazipur',
  'Gopalganj',
  'Habiganj',
  'Jamalpur',
  'Jashore',
  'Jhalokathi',
  'Jhenaidah',
  'Joypurhat',
  'Khagrachhari',
  'Khulna',
  'Kishoreganj',
  'Kurigram',
  'Kushtia',
  'Lakshmipur',
  'Lalmonirhat',
  'Madaripur',
  'Magura',
  'Manikganj',
  'Meherpur',
  'Moulvibazar',
  'Munshiganj',
  'Mymensingh',
  'Naogaon',
  'Narail',
  'Narayanganj',
  'Narsingdi',
  'Natore',
  'Netrokona',
  'Nilphamari',
  'Noakhali',
  'Pabna',
  'Panchagarh',
  'Patuakhali',
  'Pirojpur',
  'Rajbari',
  'Rajshahi',
  'Rangamati',
  'Rangpur',
  'Satkhira',
  'Shariatpur',
  'Sherpur',
  'Sirajganj',
  'Sunamganj',
  'Sylhet',
  'Tangail',
  'Thakurgaon',
];

class EditProfileScreen extends StatefulWidget {
  const EditProfileScreen({super.key, required this.profile});

  final CaregiverProfile profile;

  @override
  State<EditProfileScreen> createState() => _EditProfileScreenState();
}

class _EditProfileScreenState extends State<EditProfileScreen> {
  final _form = GlobalKey<FormState>();
  late final _nameEn = TextEditingController(text: widget.profile.fullNameEn);
  late final _nameBn = TextEditingController(text: widget.profile.fullNameBn);
  late final _nid = TextEditingController(text: widget.profile.nidNumber);
  late final _years = TextEditingController(text: '${widget.profile.yearsExperience}');
  late String? _gender = widget.profile.gender;
  late String? _district = districts.contains(widget.profile.district) ? widget.profile.district : null;
  late DateTime? _dob = widget.profile.dateOfBirth == null ? null : DateTime.tryParse(widget.profile.dateOfBirth!);
  late bool _local = widget.profile.availableForLocal;
  late bool _overseas = widget.profile.availableForOverseas;
  Map<String, List<String>> _serverErrors = {};
  bool _busy = false;

  @override
  void dispose() {
    for (final c in [_nameEn, _nameBn, _nid, _years]) {
      c.dispose();
    }
    super.dispose();
  }

  String? _err(String field) => _serverErrors[field]?.first;

  Future<void> _save() async {
    if (!_form.currentState!.validate()) return;
    setState(() {
      _busy = true;
      _serverErrors = {};
    });
    try {
      await context.api.updateProfile({
        'full_name_en': _nameEn.text.trim(),
        'full_name_bn': _nameBn.text.trim().isEmpty ? null : _nameBn.text.trim(),
        'gender': _gender,
        'date_of_birth': _dob?.toIso8601String().substring(0, 10),
        'nid_number': _nid.text.trim().isEmpty ? null : _nid.text.trim(),
        'district': _district,
        'years_experience': int.tryParse(_years.text) ?? 0,
        'available_for_local': _local,
        'available_for_overseas': _overseas,
      });
      if (!mounted) return;
      showSnack(context, AppLocalizations.of(context).saved);
      Navigator.of(context).pop();
    } catch (e) {
      if (!mounted) return;
      if (e case final ApiException ex when ex.fieldErrors.isNotEmpty) {
        setState(() => _serverErrors = ex.fieldErrors);
      } else {
        showSnack(context, errorText(context, e));
      }
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final l = AppLocalizations.of(context);
    String? required(String? v) => (v == null || v.trim().isEmpty) ? l.required : null;
    const gap = SizedBox(height: 16);

    return Scaffold(
      appBar: AppBar(title: Text(l.editProfile)),
      body: Form(
        key: _form,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            TextFormField(
              controller: _nameEn,
              decoration: InputDecoration(labelText: l.nameEn, errorText: _err('full_name_en')),
              textCapitalization: TextCapitalization.words,
              validator: required,
            ),
            gap,
            TextFormField(
              controller: _nameBn,
              decoration: InputDecoration(labelText: l.nameBn, errorText: _err('full_name_bn')),
            ),
            gap,
            DropdownButtonFormField<String>(
              initialValue: _gender,
              decoration: InputDecoration(labelText: l.gender, errorText: _err('gender')),
              items: [
                DropdownMenuItem(value: 'female', child: Text(l.genderFemale)),
                DropdownMenuItem(value: 'male', child: Text(l.genderMale)),
                DropdownMenuItem(value: 'other', child: Text(l.genderOther)),
              ],
              onChanged: (v) => setState(() => _gender = v),
              validator: required,
            ),
            gap,
            InkWell(
              onTap: () async {
                final now = DateTime.now();
                final picked = await showDatePicker(
                  context: context,
                  initialDate: _dob ?? DateTime(now.year - 25),
                  firstDate: DateTime(now.year - 70),
                  lastDate: DateTime(now.year - 18, now.month, now.day),
                );
                if (picked != null) setState(() => _dob = picked);
              },
              child: InputDecorator(
                decoration: InputDecoration(labelText: l.dateOfBirth, errorText: _err('date_of_birth')),
                child: Text(_dob == null ? '' : MaterialLocalizations.of(context).formatMediumDate(_dob!)),
              ),
            ),
            gap,
            TextFormField(
              controller: _nid,
              decoration: InputDecoration(labelText: l.nid, errorText: _err('nid_number')),
              keyboardType: TextInputType.number,
              validator: required,
            ),
            gap,
            DropdownButtonFormField<String>(
              initialValue: _district,
              isExpanded: true,
              decoration: InputDecoration(labelText: l.district, errorText: _err('district')),
              items: [for (final d in districts) DropdownMenuItem(value: d, child: Text(d))],
              onChanged: (v) => setState(() => _district = v),
              validator: required,
            ),
            gap,
            TextFormField(
              controller: _years,
              decoration: InputDecoration(labelText: l.yearsExperience, errorText: _err('years_experience')),
              keyboardType: TextInputType.number,
            ),
            gap,
            SwitchListTile(
              contentPadding: EdgeInsets.zero,
              title: Text(l.availableLocal),
              value: _local,
              onChanged: (v) => setState(() => _local = v),
            ),
            SwitchListTile(
              contentPadding: EdgeInsets.zero,
              title: Text(l.availableOverseas),
              value: _overseas,
              onChanged: (v) => setState(() => _overseas = v),
            ),
            gap,
            FilledButton(onPressed: _busy ? null : _save, child: Text(l.save)),
          ],
        ),
      ),
    );
  }
}

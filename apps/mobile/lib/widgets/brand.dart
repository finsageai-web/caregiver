import 'package:material_ui/material_ui.dart';

import '../theme.dart';

/// App mark: a heart with a check, matching the website logo.
class BrandMark extends StatelessWidget {
  const BrandMark({super.key, this.size = 44, this.invert = false});

  final double size;
  final bool invert;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: size,
      height: size,
      decoration: BoxDecoration(
        color: invert ? Colors.white : Brand.teal,
        borderRadius: BorderRadius.circular(size * 0.28),
      ),
      child: Icon(Icons.favorite_rounded, size: size * 0.6, color: invert ? Brand.teal : Colors.white),
    );
  }
}

/// A row with a round tick and text, used for short benefit lists.
class TickLine extends StatelessWidget {
  const TickLine(this.text, {super.key, this.light = false});

  final String text;
  final bool light;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 6),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 24,
            height: 24,
            decoration: BoxDecoration(
              color: light ? Colors.white.withValues(alpha: 0.18) : Brand.tealSoft,
              shape: BoxShape.circle,
            ),
            child: Icon(Icons.check_rounded, size: 16, color: light ? Colors.white : Brand.teal),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              text,
              style: Theme.of(context).textTheme.bodyLarge?.copyWith(color: light ? Colors.white : Brand.ink),
            ),
          ),
        ],
      ),
    );
  }
}

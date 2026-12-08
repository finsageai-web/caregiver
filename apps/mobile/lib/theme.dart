import 'package:material_ui/material_ui.dart';

/// Brand colours shared with the website (apps/web/src/app/globals.css).
abstract final class Brand {
  static const teal = Color(0xFF115E59);
  static const tealDark = Color(0xFF0B3F3B);
  static const tealLight = Color(0xFFEFFAF8);
  static const tealSoft = Color(0xFFD6F2ED);
  static const surface = Color(0xFFFBFBF9);
  static const ink = Color(0xFF1C1917);
  static const muted = Color(0xFF57534E);
  static const line = Color(0xFFE7E5E4);
  static const success = Color(0xFF047857);
  static const warning = Color(0xFFB45309);
}

ThemeData buildTheme() {
  final scheme = ColorScheme.fromSeed(
    seedColor: Brand.teal,
    primary: Brand.teal,
    surface: Brand.surface,
    onSurface: Brand.ink,
  );
  final shape = RoundedRectangleBorder(borderRadius: BorderRadius.circular(14));
  const buttonSize = Size(64, 52);
  const buttonText = TextStyle(fontSize: 16, fontWeight: FontWeight.w600);

  return ThemeData(
    useMaterial3: true,
    colorScheme: scheme,
    scaffoldBackgroundColor: Brand.surface,
    textTheme: const TextTheme(
      headlineMedium: TextStyle(fontWeight: FontWeight.w700, height: 1.2, color: Brand.ink),
      headlineSmall: TextStyle(fontWeight: FontWeight.w700, height: 1.25, color: Brand.ink),
      titleLarge: TextStyle(fontWeight: FontWeight.w700, color: Brand.ink),
      titleMedium: TextStyle(fontWeight: FontWeight.w600, color: Brand.ink),
      bodyLarge: TextStyle(height: 1.5, color: Brand.ink),
      bodyMedium: TextStyle(height: 1.5, color: Brand.muted),
    ),
    appBarTheme: const AppBarTheme(
      backgroundColor: Brand.surface,
      surfaceTintColor: Colors.transparent,
      foregroundColor: Brand.ink,
      centerTitle: false,
      titleTextStyle: TextStyle(fontSize: 20, fontWeight: FontWeight.w700, color: Brand.ink),
    ),
    cardTheme: CardThemeData(
      color: Colors.white,
      elevation: 0,
      margin: const EdgeInsets.symmetric(vertical: 6),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16),
        side: const BorderSide(color: Brand.line),
      ),
      clipBehavior: Clip.antiAlias,
    ),
    listTileTheme: const ListTileThemeData(contentPadding: EdgeInsets.symmetric(horizontal: 16, vertical: 4)),
    filledButtonTheme: FilledButtonThemeData(
      style: FilledButton.styleFrom(minimumSize: buttonSize, shape: shape, textStyle: buttonText),
    ),
    outlinedButtonTheme: OutlinedButtonThemeData(
      style: OutlinedButton.styleFrom(
        minimumSize: buttonSize,
        shape: shape,
        textStyle: buttonText,
        side: const BorderSide(color: Brand.line),
      ),
    ),
    textButtonTheme: TextButtonThemeData(style: TextButton.styleFrom(textStyle: buttonText)),
    inputDecorationTheme: InputDecorationTheme(
      filled: true,
      fillColor: Colors.white,
      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: Brand.line),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: Color(0xFFD6D3D1)),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: Brand.teal, width: 2),
      ),
    ),
    navigationBarTheme: NavigationBarThemeData(
      backgroundColor: Colors.white,
      indicatorColor: Brand.tealSoft,
      surfaceTintColor: Colors.transparent,
      height: 68,
      labelTextStyle: WidgetStateProperty.resolveWith(
        (states) => TextStyle(
          fontSize: 12.5,
          fontWeight: states.contains(WidgetState.selected) ? FontWeight.w700 : FontWeight.w500,
          color: states.contains(WidgetState.selected) ? Brand.teal : Brand.muted,
        ),
      ),
    ),
    progressIndicatorTheme: const ProgressIndicatorThemeData(
      linearTrackColor: Brand.tealSoft,
      linearMinHeight: 6,
      borderRadius: BorderRadius.all(Radius.circular(6)),
    ),
    snackBarTheme: SnackBarThemeData(behavior: SnackBarBehavior.floating, shape: shape),
    dividerTheme: const DividerThemeData(color: Brand.line, space: 1),
  );
}

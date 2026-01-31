import 'package:flutter/material.dart';
import 'package:get/get.dart';

import 'app/app_bindings.dart';
import 'app/env.dart';
import 'common/theme/app_theme.dart';
import 'screens/home_screen.dart';

void main() {
  runTthApp();
}

void runTthApp({EnvConfig? config}) {
  final resolved = config ?? buildEnvConfig();
  runApp(TthApp(config: resolved));
}

class TthApp extends StatelessWidget {
  const TthApp({super.key, required this.config, this.bindingsOverride});

  final EnvConfig config;
  final Bindings? bindingsOverride;

  @override
  Widget build(BuildContext context) {
    return GetMaterialApp(
      title: 'TTH Mobile',
      theme: AppTheme.lightTheme,
      initialBinding: bindingsOverride ?? AppBindings(config),
      home: const HomeScreen(),
    );
  }
}

enum AppEnv { dev, uat, prod }

class EnvConfig {
  EnvConfig({
    required this.env,
    required this.apiBaseUrl,
    required this.enableHttpLogs,
  });

  final AppEnv env;
  final String apiBaseUrl;
  final bool enableHttpLogs;
}

AppEnv parseEnv(String value) {
  switch (value.trim().toLowerCase()) {
    case 'dev':
      return AppEnv.dev;
    case 'uat':
      return AppEnv.uat;
    case 'prod':
      return AppEnv.prod;
    default:
      return AppEnv.dev;
  }
}

EnvConfig buildEnvConfig() {
  final env = parseEnv(
    const String.fromEnvironment('APP_ENV', defaultValue: 'dev'),
  );

  final apiBaseUrl = const String.fromEnvironment(
    'API_BASE_URL',
    defaultValue: 'http://10.0.2.2:8000/api',
  );

  final enableHttpLogs =
      env != AppEnv.prod &&
      const String.fromEnvironment('HTTP_LOGS', defaultValue: 'true') == 'true';

  return EnvConfig(
    env: env,
    apiBaseUrl: apiBaseUrl,
    enableHttpLogs: enableHttpLogs,
  );
}

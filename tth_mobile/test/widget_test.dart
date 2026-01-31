import 'package:flutter_test/flutter_test.dart';
import 'package:dio/dio.dart';
import 'package:get/get.dart' hide Response;

import 'package:tth_mobile/app/env.dart';
import 'package:tth_mobile/controllers/customer_list_controller.dart';
import 'package:tth_mobile/controllers/tth_list_controller.dart';
import 'package:tth_mobile/data/customers/customer_repository.dart';
import 'package:tth_mobile/data/tths/tth_repository.dart';
import 'package:tth_mobile/main.dart';

class TestBindings extends Bindings {
  TestBindings(this.config);

  final EnvConfig config;

  @override
  void dependencies() {
    Get.put<EnvConfig>(config, permanent: true);

    final dio = Dio(
      BaseOptions(
        baseUrl: config.apiBaseUrl,
        headers: const {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
      ),
    );

    dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) {
          if (options.path == '/tths' && options.method == 'GET') {
            handler.resolve(
              Response(
                requestOptions: options,
                statusCode: 200,
                data: {'tths': []},
              ),
            );
            return;
          }
          if (options.path == '/customers' && options.method == 'GET') {
            handler.resolve(
              Response(
                requestOptions: options,
                statusCode: 200,
                data: {'customers': []},
              ),
            );
            return;
          }

          handler.resolve(
            Response(requestOptions: options, statusCode: 200, data: {}),
          );
        },
      ),
    );

    Get.put<Dio>(dio, permanent: true);

    Get.put<CustomerRepository>(
      CustomerRepository(dio: dio, baseUrl: config.apiBaseUrl),
      permanent: true,
    );
    Get.put<TthRepository>(
      TthRepository(dio: dio, baseUrl: config.apiBaseUrl),
      permanent: true,
    );

    Get.put<CustomerListController>(
      CustomerListController(customers: Get.find<CustomerRepository>()),
      permanent: true,
    );
    Get.put<TthListController>(
      TthListController(tths: Get.find<TthRepository>()),
      permanent: true,
    );
  }
}

void main() {
  testWidgets('App boots', (WidgetTester tester) async {
    Get.testMode = true;

    final config = EnvConfig(
      env: AppEnv.dev,
      apiBaseUrl: 'http://example.com/api',
      enableHttpLogs: false,
    );

    await tester.pumpWidget(
      TthApp(config: config, bindingsOverride: TestBindings(config)),
    );
    await tester.pumpAndSettle();

    expect(find.text('Customer TTH'), findsOneWidget);
  });
}

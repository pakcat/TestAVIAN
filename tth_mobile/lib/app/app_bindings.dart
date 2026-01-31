import 'package:dio/dio.dart';
import 'package:get/get.dart';

import '../controllers/customer_list_controller.dart';
import '../controllers/tth_list_controller.dart';
import '../data/customers/customer_repository.dart';
import '../data/tths/tth_repository.dart';
import '../network/dio_factory.dart';
import 'env.dart';

class AppBindings extends Bindings {
  AppBindings(this.config);

  final EnvConfig config;

  @override
  void dependencies() {
    Get.put<EnvConfig>(config, permanent: true);

    final dio = createDio(config);
    Get.put<Dio>(dio, permanent: true);

    Get.put(
      CustomerRepository(dio: dio, baseUrl: config.apiBaseUrl),
      permanent: true,
    );
    Get.put(
      TthRepository(dio: dio, baseUrl: config.apiBaseUrl),
      permanent: true,
    );

    Get.lazyPut(
      () => CustomerListController(customers: Get.find<CustomerRepository>()),
      fenix: true,
    );
    Get.lazyPut(
      () => TthListController(tths: Get.find<TthRepository>()),
      fenix: true,
    );
  }
}

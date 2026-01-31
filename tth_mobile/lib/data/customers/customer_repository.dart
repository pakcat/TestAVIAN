import 'package:dio/dio.dart';

import '../../models/customer.dart';
import '../../network/dio_factory.dart';

class CustomerRepository {
  CustomerRepository({required this.dio, required this.baseUrl});

  final Dio dio;
  final String baseUrl;

  Future<List<Customer>> list({String? search, int page = 1}) async {
    try {
      final query = <String, dynamic>{'page': page};
      if (search != null && search.isNotEmpty) query['search'] = search;

      final resp = await dio.get<Map<String, dynamic>>('/customers', queryParameters: query);
      final data = resp.data ?? const <String, dynamic>{};
      final items = (data['customers'] as List<dynamic>? ?? const []);
      return items.map((e) => Customer.fromJson(e as Map<String, dynamic>)).toList();
    } on DioException catch (e) {
      throwApiError(e);
    }
  }

  Future<Customer> create(Customer customer) async {
    try {
      final resp = await dio.post<Map<String, dynamic>>('/customers', data: customer.toJson());
      final data = resp.data ?? const <String, dynamic>{};
      return Customer.fromJson(data['customer'] as Map<String, dynamic>);
    } on DioException catch (e) {
      throwApiError(e);
    }
  }

  Future<void> delete(String custId) async {
    try {
      await dio.delete<void>('/customers/$custId');
    } on DioException catch (e) {
      throwApiError(e);
    }
  }
}

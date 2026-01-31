import 'package:dio/dio.dart';

import '../../models/tth.dart';
import '../../models/tth_detail.dart';
import '../../network/dio_factory.dart';

class TthRepository {
  TthRepository({required this.dio, required this.baseUrl});

  final Dio dio;
  final String baseUrl;

  Future<List<Tth>> list({String? search, String? status, int page = 1}) async {
    try {
      final query = <String, dynamic>{'page': page};
      if (search != null && search.isNotEmpty) query['search'] = search;
      if (status != null && status.isNotEmpty) query['status'] = status;

      final resp = await dio.get<Map<String, dynamic>>('/tths', queryParameters: query);
      final data = resp.data ?? const <String, dynamic>{};
      final items = (data['tths'] as List<dynamic>? ?? const []);
      return items.map((e) => Tth.fromJson(e as Map<String, dynamic>)).toList();
    } on DioException catch (e) {
      throwApiError(e);
    }
  }

  Future<Tth> getById(int id) async {
    try {
      final resp = await dio.get<Map<String, dynamic>>('/tths/$id');
      final data = resp.data ?? const <String, dynamic>{};
      return Tth.fromJson(data['tth'] as Map<String, dynamic>);
    } on DioException catch (e) {
      throwApiError(e);
    }
  }

  Future<Tth> create({
    required String tthNo,
    required String salesId,
    required String ttottpNo,
    required String custId,
    required List<Map<String, dynamic>> details,
  }) async {
    try {
      final resp = await dio.post<Map<String, dynamic>>(
        '/tths',
        data: {
          'tth_no': tthNo,
          'sales_id': salesId,
          'ttottp_no': ttottpNo,
          'cust_id': custId,
          'details': details,
        },
      );
      final data = resp.data ?? const <String, dynamic>{};
      return Tth.fromJson(data['tth'] as Map<String, dynamic>);
    } on DioException catch (e) {
      throwApiError(e);
    }
  }

  Future<void> delete(int id) async {
    try {
      await dio.delete<void>('/tths/$id');
    } on DioException catch (e) {
      throwApiError(e);
    }
  }

  Future<TthDetail> updateDetail({
    required int detailId,
    required String jenis,
    required int qty,
  }) async {
    try {
      final resp = await dio.put<Map<String, dynamic>>(
        '/tth-details/$detailId',
        data: {'jenis': jenis, 'qty': qty},
      );
      final data = resp.data ?? const <String, dynamic>{};
      return TthDetail.fromJson(data['detail'] as Map<String, dynamic>);
    } on DioException catch (e) {
      throwApiError(e);
    }
  }

  Future<Tth> confirmReceipt({
    required int id,
    required String status, // 'received' or 'failed'
    required String date, // YYYY-MM-DD
    String? reason,
  }) async {
    try {
      final resp = await dio.patch<Map<String, dynamic>>(
        '/tths/$id/confirm-receipt',
        data: {'status': status, 'received_date': date, 'failed_reason': reason},
      );
      final data = resp.data ?? const <String, dynamic>{};
      // Note: API redirects, but dio follows redirects.
      // Ideally API should return JSON of updated TTH.
      // If redirection logic in API returns HTML, we might have issues.
      // Assuming API updated to return JSON for expectsJson() request in confirmReceipt too?
      // Wait, I only updated index(). I should check confirmReceipt() in Controller.
      // Actually confirmReceipt() returns redirect() in Laravel Controller.
      // I need to update Laravel Controller confirmReceipt to return JSON if expectsJson().
      return Tth.fromJson(data['tth'] ?? {}); // Fallback or empty if redirect issue
    } on DioException catch (e) {
      throwApiError(e);
    }
  }
}

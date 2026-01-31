import 'package:get/get.dart';

import '../data/tths/tth_repository.dart';
import '../models/tth.dart';

class TthDetailController extends GetxController {
  TthDetailController({required TthRepository tths, required this.tthId}) : _tths = tths;

  final TthRepository _tths;
  final int tthId;

  final tth = Rxn<Tth>();
  final loading = false.obs;
  final error = RxnString();

  @override
  void onInit() {
    super.onInit();
    refreshDetail();
  }

  Future<void> refreshDetail() async {
    loading.value = true;
    error.value = null;
    try {
      tth.value = await _tths.getById(tthId);
    } catch (e) {
      error.value = e.toString();
    } finally {
      loading.value = false;
    }
  }

  Future<bool> confirmReceipt({
    required String status,
    required String date,
    String? reason,
  }) async {
    try {
      await _tths.confirmReceipt(id: tthId, status: status, date: date, reason: reason);
      await refreshDetail(); // Reload data to show updated status
      return true;
    } catch (e) {
      error.value = e.toString();
      return false;
    }
  }

  Future<bool> deleteTth() async {
    try {
      await _tths.delete(tthId);
      return true;
    } catch (e) {
      error.value = e.toString();
      return false;
    }
  }
}

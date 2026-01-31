import 'package:get/get.dart';

import '../data/tths/tth_repository.dart';
import '../models/tth.dart';

class TthListController extends GetxController {
  TthListController({required TthRepository tths}) : _tths = tths;

  final TthRepository _tths;

  final items = <Tth>[].obs;
  final loading = false.obs;
  final error = RxnString();

  final search = ''.obs;
  final status = ''.obs; // '', 'pending', 'received', 'failed'

  @override
  void onInit() {
    super.onInit();
    // Debounce search
    debounce(search, (_) => refreshList(), time: const Duration(milliseconds: 500));
    refreshList();
  }

  Future<void> refreshList() async {
    loading.value = true;
    error.value = null;
    try {
      items.value = await _tths.list(search: search.value, status: status.value);
    } catch (e) {
      error.value = e.toString();
    } finally {
      loading.value = false;
    }
  }

  void setStatus(String value) {
    status.value = value;
    refreshList();
  }
}

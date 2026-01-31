import 'package:get/get.dart';

import '../data/customers/customer_repository.dart';
import '../models/customer.dart';

class CustomerListController extends GetxController {
  CustomerListController({required CustomerRepository customers}) : _customers = customers;

  final CustomerRepository _customers;

  final items = <Customer>[].obs;
  final loading = false.obs;
  final error = RxnString();
  final search = ''.obs;

  @override
  void onInit() {
    super.onInit();
    debounce(search, (_) => refreshList(), time: const Duration(milliseconds: 500));
    refreshList();
  }

  Future<void> refreshList() async {
    loading.value = true;
    error.value = null;
    try {
      items.value = await _customers.list(search: search.value);
    } catch (e) {
      error.value = e.toString();
    } finally {
      loading.value = false;
    }
  }

  Future<Customer?> create(Customer customer) async {
    try {
      final created = await _customers.create(customer);
      await refreshList();
      return created;
    } catch (e) {
      error.value = e.toString();
      return null;
    }
  }

  Future<bool> delete(String custId) async {
    try {
      await _customers.delete(custId);
      await refreshList();
      return true;
    } catch (e) {
      error.value = e.toString();
      return false;
    }
  }
}

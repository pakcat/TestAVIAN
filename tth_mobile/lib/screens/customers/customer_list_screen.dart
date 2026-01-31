import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../../common/widgets/dot_matrix_background.dart';
import '../../common/widgets/glass_card.dart';
import '../../controllers/customer_list_controller.dart';
import '../../models/customer.dart';
import '../common/error_view.dart';
import '../common/loading_view.dart';
import 'customer_create_screen.dart';

class CustomerListScreen extends StatelessWidget {
  const CustomerListScreen({super.key});

  Future<void> _create(BuildContext context) async {
    final created = await Navigator.push<Customer?>(
      context,
      MaterialPageRoute(builder: (_) => const CustomerCreateScreen()),
    );
    if (created == null) return;
    await Get.find<CustomerListController>().refreshList();
  }

  Future<void> _delete(BuildContext context, Customer customer) async {
    final ok =
        await showDialog<bool>(
          context: context,
          builder: (ctx) => AlertDialog(
            title: const Text('Hapus customer?'),
            content: Text('${customer.name} (${customer.custId})'),
            actions: [
              TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Batal')),
              FilledButton(onPressed: () => Navigator.pop(ctx, true), child: const Text('Hapus')),
            ],
          ),
        ) ??
        false;
    if (!ok) return;

    final success = await Get.find<CustomerListController>().delete(customer.custId);
    if (!context.mounted) return;
    if (!success) {
      final message = Get.find<CustomerListController>().error.value ?? 'Gagal hapus.';
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(message)));
    }
  }

  @override
  Widget build(BuildContext context) {
    final c = Get.find<CustomerListController>();

    return DotMatrixBackground(
      child: Scaffold(
        backgroundColor: Colors.transparent,
        appBar: AppBar(
          title: const Text('Daftar Customer'),
          backgroundColor: Colors.transparent,
          surfaceTintColor: Colors.transparent,
          centerTitle: true,
        ),
        floatingActionButton: FloatingActionButton(
          onPressed: () => _create(context),
          backgroundColor: Colors.indigo,
          child: const Icon(Icons.add, color: Colors.white),
        ),
        body: Column(
          children: [
            // Search Bar
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
              child: GlassCard(
                padding: const EdgeInsets.symmetric(horizontal: 16),
                child: TextField(
                  decoration: const InputDecoration(
                    hintText: 'Cari Nama, Kota, atau No Telepon...',
                    border: InputBorder.none,
                    enabledBorder: InputBorder.none,
                    focusedBorder: InputBorder.none,
                    icon: Icon(Icons.search),
                  ),
                  onChanged: (val) => c.search.value = val,
                ),
              ),
            ),

            Expanded(
              child: Obx(() {
                if (c.loading.value) return const LoadingView();

                final err = c.error.value;
                if (err != null) {
                  return ErrorView(message: err, onRetry: c.refreshList);
                }

                final customers = c.items;
                if (customers.isEmpty) {
                  return RefreshIndicator(
                    onRefresh: c.refreshList,
                    child: ListView(
                      physics: const AlwaysScrollableScrollPhysics(),
                      children: const [
                        SizedBox(height: 120),
                        Center(child: Text('Belum ada customer.')),
                      ],
                    ),
                  );
                }

                return RefreshIndicator(
                  onRefresh: c.refreshList,
                  child: ListView.separated(
                    padding: const EdgeInsets.all(20),
                    itemCount: customers.length,
                    separatorBuilder: (context, index) => const SizedBox(height: 12),
                    itemBuilder: (context, i) {
                      final customer = customers[i];
                      return _CustomerCard(
                        customer: customer,
                        onDelete: () => _delete(context, customer),
                      );
                    },
                  ),
                );
              }),
            ),
          ],
        ),
      ),
    );
  }
}

class _CustomerCard extends StatelessWidget {
  const _CustomerCard({required this.customer, required this.onDelete});
  final Customer customer;
  final VoidCallback onDelete;

  @override
  Widget build(BuildContext context) {
    return GlassCard(
      padding: const EdgeInsets.all(16),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          CircleAvatar(
            backgroundColor: Colors.indigo.withAlpha(26),
            child: Text(
              customer.name.isNotEmpty ? customer.name[0].toUpperCase() : '?',
              style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.indigo),
            ),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  customer.name,
                  style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                ),
                const SizedBox(height: 4),
                Text(
                  customer.custId,
                  style: TextStyle(
                    color: Colors.grey[600],
                    fontSize: 13,
                    fontWeight: FontWeight.w600,
                  ),
                ),
                const SizedBox(height: 8),
                if (customer.address != null && customer.address!.isNotEmpty)
                  _buildIconText(Icons.location_on, customer.address!),
                if (customer.phoneNo != null && customer.phoneNo!.isNotEmpty) ...[
                  const SizedBox(height: 4),
                  _buildIconText(Icons.phone, customer.phoneNo!),
                ],
              ],
            ),
          ),
          IconButton(
            icon: const Icon(Icons.delete_outline, color: Colors.red),
            onPressed: onDelete,
          ),
        ],
      ),
    );
  }

  Widget _buildIconText(IconData icon, String text) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Icon(icon, size: 14, color: Colors.grey),
        const SizedBox(width: 6),
        Expanded(
          child: Text(text, style: TextStyle(color: Colors.grey[700], fontSize: 13)),
        ),
      ],
    );
  }
}

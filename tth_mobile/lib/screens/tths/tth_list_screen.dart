import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../../common/widgets/dot_matrix_background.dart';
import '../../common/widgets/glass_card.dart';
import '../../controllers/tth_list_controller.dart';
import '../../models/tth.dart';
import 'tth_create_screen.dart';
import 'tth_detail_screen.dart';

class TthListScreen extends StatelessWidget {
  const TthListScreen({super.key});

  Future<void> _create(BuildContext context) async {
    final created = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (_) => const TthCreateScreen()),
    );
    if (created == true) {
      await Get.find<TthListController>().refreshList();
    }
  }

  @override
  Widget build(BuildContext context) {
    final c = Get.find<TthListController>();

    return DotMatrixBackground(
      child: Scaffold(
        // Transparency handled by AppTheme or manually
        backgroundColor: Colors.transparent,
        appBar: AppBar(
          title: const Text('Daftar Tanda Terima'),
          backgroundColor: Colors.transparent,
          surfaceTintColor: Colors.transparent,
          centerTitle: true,
        ),
        floatingActionButton: FloatingActionButton(
          onPressed: () => _create(context),
          backgroundColor: Theme.of(context).primaryColor,
          child: const Icon(Icons.add, color: Colors.white),
        ),
        body: Column(
          children: [
            // Search Bar
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
              child: GlassCard(
                padding: const EdgeInsets.symmetric(horizontal: 16),
                child: TextField(
                  decoration: const InputDecoration(
                    hintText: 'Cari No TTH, Sales ID, atau Customer...',
                    border: InputBorder.none,
                    enabledBorder: InputBorder.none,
                    focusedBorder: InputBorder.none,
                    icon: Icon(Icons.search),
                  ),
                  onChanged: (val) => c.search.value = val,
                ),
              ),
            ),

            // Filters
            SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
              child: Row(
                children: [
                  _FilterChip(label: 'Semua', value: '', controller: c),
                  const SizedBox(width: 8),
                  _FilterChip(label: 'Pending', value: 'pending', controller: c),
                  const SizedBox(width: 8),
                  _FilterChip(label: 'Diterima', value: 'received', controller: c),
                  const SizedBox(width: 8),
                  _FilterChip(label: 'Gagal', value: 'failed', controller: c),
                ],
              ),
            ),

            // List
            Expanded(
              child: Obx(() {
                if (c.loading.value) return const Center(child: CircularProgressIndicator());

                final err = c.error.value;
                if (err != null) {
                  return Center(child: Text(err));
                }

                final tths = c.items;
                if (tths.isEmpty) {
                  return RefreshIndicator(
                    onRefresh: c.refreshList,
                    child: ListView(
                      physics: const AlwaysScrollableScrollPhysics(),
                      children: const [
                        SizedBox(height: 120),
                        Center(child: Text('Belum ada TTH yang sesuai fileter.')),
                      ],
                    ),
                  );
                }

                return RefreshIndicator(
                  onRefresh: c.refreshList,
                  child: ListView.separated(
                    padding: const EdgeInsets.all(20),
                    itemCount: tths.length,
                    separatorBuilder: (context, index) => const SizedBox(height: 12),
                    itemBuilder: (context, i) {
                      final tth = tths[i];
                      return _TthCard(tth: tth);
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

class _FilterChip extends StatelessWidget {
  final String label;
  final String value;
  final TthListController controller;

  const _FilterChip({required this.label, required this.value, required this.controller});

  @override
  Widget build(BuildContext context) {
    return Obx(() {
      final isSelected = controller.status.value == value;
      return GestureDetector(
        onTap: () => controller.setStatus(value),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 200),
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
          decoration: BoxDecoration(
            color: isSelected ? Theme.of(context).primaryColor : Colors.white.withAlpha(153),
            borderRadius: BorderRadius.circular(20),
            border: Border.all(
              color: isSelected ? Theme.of(context).primaryColor : Colors.white.withAlpha(204),
            ),
            boxShadow: isSelected
                ? [
                    BoxShadow(
                      color: Theme.of(context).primaryColor.withAlpha(77),
                      blurRadius: 8,
                      offset: const Offset(0, 4),
                    ),
                  ]
                : [],
          ),
          child: Text(
            label,
            style: TextStyle(
              color: isSelected ? Colors.white : Colors.black87,
              fontWeight: FontWeight.w600,
            ),
          ),
        ),
      );
    });
  }
}

class _TthCard extends StatelessWidget {
  const _TthCard({required this.tth});
  final Tth tth;

  @override
  Widget build(BuildContext context) {
    return GlassCard(
      padding: EdgeInsets.zero,
      onTap: () async {
        await Navigator.push(
          context,
          MaterialPageRoute(builder: (_) => TthDetailScreen(tthId: tth.id)),
        );
        await Get.find<TthListController>().refreshList();
      },
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          // Header
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
            decoration: BoxDecoration(
              color: Colors.white.withAlpha(102),
              border: Border(bottom: BorderSide(color: Colors.grey.withAlpha(26))),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  tth.tthNo,
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.indigo,
                  ),
                ),
                _buildStatusBadge(tth),
              ],
            ),
          ),

          // Body
          Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Icon(Icons.person, size: 16, color: Colors.grey),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        tth.customer?.name ?? 'Unknown Customer',
                        style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 15),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Icon(Icons.card_giftcard, size: 16, color: Colors.grey),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        tth.details.map((d) => '${d.qty} ${d.unit} ${d.jenis}').join(', '),
                        style: const TextStyle(fontSize: 14, color: Colors.black87),
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                Align(
                  alignment: Alignment.centerRight,
                  child: Text(
                    tth.createdAt ?? '',
                    style: const TextStyle(fontSize: 12, color: Colors.grey),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatusBadge(Tth tth) {
    bool isReceived = tth.received == true || tth.received == 1; // Handle API bool/int variance
    bool isFailed = (tth.failedReason != null && tth.failedReason!.isNotEmpty);

    Color bg;
    Color text;
    String label;

    if (isReceived) {
      bg = Colors.green.shade100;
      text = Colors.green.shade800;
      label = 'Diterima';
    } else if (isFailed) {
      bg = Colors.red.shade100;
      text = Colors.red.shade800;
      label = 'Gagal';
    } else {
      bg = Colors.grey.shade200;
      text = Colors.grey.shade700;
      label = 'Pending';
    }

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(color: bg, borderRadius: BorderRadius.circular(12)),
      child: Text(
        label,
        style: TextStyle(color: text, fontSize: 11, fontWeight: FontWeight.bold),
      ),
    );
  }
}

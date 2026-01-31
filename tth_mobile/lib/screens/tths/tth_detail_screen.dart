import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:intl/intl.dart';

import '../../common/widgets/dot_matrix_background.dart';
import '../../common/widgets/glass_card.dart';
import '../../controllers/tth_detail_controller.dart';
import '../../data/tths/tth_repository.dart';
import '../common/error_view.dart';
import '../common/loading_view.dart';

class TthDetailScreen extends StatefulWidget {
  const TthDetailScreen({super.key, required this.tthId});

  final int tthId;

  @override
  State<TthDetailScreen> createState() => _TthDetailScreenState();
}

class _TthDetailScreenState extends State<TthDetailScreen> {
  late final String _tag;
  late final TthDetailController _c;

  @override
  void initState() {
    super.initState();
    _tag = 'tth-${widget.tthId}';
    _c = Get.put(
      TthDetailController(tths: Get.find<TthRepository>(), tthId: widget.tthId),
      tag: _tag,
    );
  }

  @override
  void dispose() {
    Get.delete<TthDetailController>(tag: _tag);
    super.dispose();
  }

  void _showConfirmModal(BuildContext context) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => _ConfirmReceiptModal(controller: _c),
    );
  }

  @override
  Widget build(BuildContext context) {
    return DotMatrixBackground(
      child: Scaffold(
        backgroundColor: Colors.transparent,
        appBar: AppBar(
          title: const Text('Detail TTH'),
          backgroundColor: Colors.transparent,
          surfaceTintColor: Colors.transparent,
        ),
        body: Obx(() {
          if (_c.loading.value) return const LoadingView();

          final err = _c.error.value;
          if (err != null) return ErrorView(message: err, onRetry: _c.refreshDetail);

          final tth = _c.tth.value;
          if (tth == null) return const ErrorView(message: 'Data tidak ditemukan.');

          bool isReceived = tth.received == true || tth.received == 1;
          bool isFailed = (tth.failedReason != null && tth.failedReason!.isNotEmpty);

          return RefreshIndicator(
            onRefresh: _c.refreshDetail,
            child: ListView(
              padding: const EdgeInsets.all(20),
              children: [
                // Status Card
                GlassCard(
                  child: Column(
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            'Status Penerimaan',
                            style: TextStyle(fontWeight: FontWeight.bold),
                          ),
                          _buildStatusBadge(isReceived, isFailed),
                        ],
                      ),
                      const SizedBox(height: 12),
                      if (isReceived)
                        Row(
                          children: [
                            const Icon(Icons.calendar_today, size: 16, color: Colors.green),
                            const SizedBox(width: 8),
                            Text(
                              'Diterima: ${tth.receivedDate ?? '-'}',
                              style: const TextStyle(
                                color: Colors.green,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                          ],
                        )
                      else if (isFailed)
                        Row(
                          children: [
                            const Icon(Icons.info_outline, size: 16, color: Colors.red),
                            const SizedBox(width: 8),
                            Text(
                              'Gagal: ${tth.failedReason}',
                              style: const TextStyle(
                                color: Colors.red,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                          ],
                        )
                      else
                        FilledButton.icon(
                          onPressed: () => _showConfirmModal(context),
                          icon: const Icon(Icons.edit),
                          label: const Text('Update Status'),
                          style: FilledButton.styleFrom(
                            backgroundColor: Colors.indigo,
                            foregroundColor: Colors.white,
                          ),
                        ),
                    ],
                  ),
                ),
                const SizedBox(height: 16),

                // Header Info
                GlassCard(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _buildInfoRow('No TTH', tth.tthNo),
                      const Divider(),
                      _buildInfoRow('Customer', tth.customer?.name ?? '-'),
                      const Divider(),
                      _buildInfoRow('Sales ID', tth.salesId),
                      const Divider(),
                      _buildInfoRow('TTOTTP No', tth.ttottpNo),
                    ],
                  ),
                ),
                const SizedBox(height: 16),

                // Details Text
                const Text(
                  'Daftar Barang',
                  style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 12),

                // Items
                ...tth.details.map((d) {
                  return Padding(
                    padding: const EdgeInsets.only(bottom: 12),
                    child: GlassCard(
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                d.jenis,
                                style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                              ),
                              Text('${d.qty} ${d.unit}', style: TextStyle(color: Colors.grey[600])),
                            ],
                          ),
                          // Edit button removed for simplicity or can be re-added if requested.
                          // keeping it read-only mostly as per instructions "Features: ... Confirm Receipt",
                          // edit detail was existing but maybe not primary focus now.
                        ],
                      ),
                    ),
                  );
                }),
                const SizedBox(height: 40),
              ],
            ),
          );
        }),
      ),
    );
  }

  Widget _buildInfoRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: TextStyle(color: Colors.grey[600])),
          Text(value, style: const TextStyle(fontWeight: FontWeight.w600)),
        ],
      ),
    );
  }

  Widget _buildStatusBadge(bool isReceived, bool isFailed) {
    if (isReceived) {
      return Container(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
        decoration: BoxDecoration(
          color: Colors.green[100],
          borderRadius: BorderRadius.circular(20),
        ),
        child: Text(
          'Diterima',
          style: TextStyle(color: Colors.green[800], fontWeight: FontWeight.bold),
        ),
      );
    } else if (isFailed) {
      return Container(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
        decoration: BoxDecoration(color: Colors.red[100], borderRadius: BorderRadius.circular(20)),
        child: Text(
          'Gagal',
          style: TextStyle(color: Colors.red[800], fontWeight: FontWeight.bold),
        ),
      );
    } else {
      return Container(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
        decoration: BoxDecoration(color: Colors.grey[200], borderRadius: BorderRadius.circular(20)),
        child: Text(
          'Pending',
          style: TextStyle(color: Colors.grey[800], fontWeight: FontWeight.bold),
        ),
      );
    }
  }
}

class _ConfirmReceiptModal extends StatefulWidget {
  final TthDetailController controller;
  const _ConfirmReceiptModal({required this.controller});

  @override
  State<_ConfirmReceiptModal> createState() => _ConfirmReceiptModalState();
}

class _ConfirmReceiptModalState extends State<_ConfirmReceiptModal> {
  String _status = 'received';
  final _reason = TextEditingController();
  DateTime _selectedDate = DateTime.now();
  bool _saving = false;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(24),
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          const Text(
            'Update Status Penerimaan',
            style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 20),

          // Status Selection
          Row(
            children: [
              Expanded(child: _buildOption('received', 'Diterima', Colors.green)),
              const SizedBox(width: 12),
              Expanded(child: _buildOption('failed', 'Gagal', Colors.red)),
            ],
          ),
          const SizedBox(height: 20),

          // Date Picker
          InkWell(
            onTap: () async {
              final d = await showDatePicker(
                context: context,
                initialDate: _selectedDate,
                firstDate: DateTime(2020),
                lastDate: DateTime(2030),
              );
              if (d != null) setState(() => _selectedDate = d);
            },
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
              decoration: BoxDecoration(
                border: Border.all(color: Colors.grey[300]!),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Tanggal Terima'),
                  Text(
                    DateFormat('yyyy-MM-dd').format(_selectedDate),
                    style: const TextStyle(fontWeight: FontWeight.bold),
                  ),
                ],
              ),
            ),
          ),

          if (_status == 'failed') ...[
            const SizedBox(height: 20),
            TextField(
              controller: _reason,
              decoration: const InputDecoration(
                labelText: 'Alasan Gagal',
                border: OutlineInputBorder(),
              ),
            ),
          ],

          const SizedBox(height: 24),
          Padding(
            padding: EdgeInsets.only(bottom: MediaQuery.of(context).viewInsets.bottom),
            child: SizedBox(
              height: 50,
              child: ElevatedButton(
                onPressed: _saving ? null : _submit,
                style: ElevatedButton.styleFrom(
                  backgroundColor: _status == 'received' ? Colors.green : Colors.red,
                  foregroundColor: Colors.white,
                ),
                child: _saving
                    ? const CircularProgressIndicator(color: Colors.white)
                    : const Text('Simpan Status'),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildOption(String val, String label, Color color) {
    final isSelected = _status == val;
    return GestureDetector(
      onTap: () => setState(() => _status = val),
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 12),
        decoration: BoxDecoration(
          color: isSelected ? color.withAlpha(26) : Colors.white,
          border: Border.all(color: isSelected ? color : Colors.grey[300]!, width: 2),
          borderRadius: BorderRadius.circular(12),
        ),
        alignment: Alignment.center,
        child: Text(
          label,
          style: TextStyle(color: isSelected ? color : Colors.grey, fontWeight: FontWeight.bold),
        ),
      ),
    );
  }

  Future<void> _submit() async {
    if (_status == 'failed' && _reason.text.isEmpty) {
      // Simple toast or snackbar
      return;
    }
    setState(() => _saving = true);
    final success = await widget.controller.confirmReceipt(
      status: _status,
      date: DateFormat('yyyy-MM-dd').format(_selectedDate),
      reason: _status == 'failed' ? _reason.text : null,
    );
    if (mounted) {
      setState(() => _saving = false);
      if (success) Navigator.pop(context);
    }
  }
}

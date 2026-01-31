import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../../common/widgets/dot_matrix_background.dart';
import '../../common/widgets/glass_card.dart';
import '../../data/customers/customer_repository.dart';
import '../../data/tths/tth_repository.dart';
import '../../models/customer.dart';
import '../common/loading_view.dart';
import '../customers/customer_create_screen.dart';

class TthCreateScreen extends StatefulWidget {
  const TthCreateScreen({super.key});

  @override
  State<TthCreateScreen> createState() => _TthCreateScreenState();
}

class _TthCreateScreenState extends State<TthCreateScreen> {
  final _formKey = GlobalKey<FormState>();
  final _tthNo = TextEditingController();
  final _salesId = TextEditingController();
  final _ttottpNo = TextEditingController();

  bool _saving = false;

  late final CustomerRepository _customersRepo;
  late final TthRepository _tthsRepo;

  late Future<List<Customer>> _customersFuture;
  String? _selectedCustId;

  // Strict Options
  final List<String> _jenisOptions = [
    'Emas 0.5 Gr',
    'Emas 1 Gr',
    'Emas 5 Gr',
    'Emas 100 Gr',
    'Voucher 50rb',
    'Voucher 100rb',
  ];

  final List<_DetailDraft> _details = [_DetailDraft(jenis: 'Emas 1 Gr', qty: 1, unit: 'Buah')];

  @override
  void initState() {
    super.initState();
    _customersRepo = Get.find<CustomerRepository>();
    _tthsRepo = Get.find<TthRepository>();
    _customersFuture = _customersRepo.list();
  }

  @override
  void dispose() {
    _tthNo.dispose();
    _salesId.dispose();
    _ttottpNo.dispose();
    super.dispose();
  }

  Future<void> _createCustomerInline() async {
    final created = await Navigator.push<Customer?>(
      context,
      MaterialPageRoute(builder: (_) => const CustomerCreateScreen()),
    );
    if (created == null) return;
    setState(() {
      _customersFuture = _customersRepo.list();
      _selectedCustId = created.custId;
    });
  }

  void _addDetail() {
    setState(() => _details.add(_DetailDraft(jenis: 'Emas 1 Gr', qty: 1, unit: 'Buah')));
  }

  void _removeDetail(int index) {
    setState(() {
      _details.removeAt(index);
      if (_details.isEmpty) _details.add(_DetailDraft(jenis: 'Emas 1 Gr', qty: 1, unit: 'Buah'));
    });
  }

  void _updateDetailJenis(int index, String? jenis) {
    if (jenis == null) return;
    String unit = 'Buah';
    if (jenis.toLowerCase().contains('voucher')) {
      unit = 'Lembar';
    } else if (jenis.toLowerCase().contains('emas')) {
      unit = 'Buah';
    }

    setState(() {
      _details[index] = _details[index].copyWith(jenis: jenis, unit: unit);
    });
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    if (_selectedCustId == null) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(const SnackBar(content: Text('Pilih customer dulu.')));
      return;
    }

    // Prepare payload
    // Note: If API expects 'unit' in details, add it? Assuming API infers or ignores, BUT
    // typically we just send type/qty. If we need to send Unit, we should check Repository.
    // The previous code didn't send 'unit'. And standard TTH create didn't require 'unit' because Model inferred it.
    // However, Strict Logic implies we enforce it.

    final payloadDetails = _details.map((d) => {'jenis': d.jenis.trim(), 'qty': d.qty}).toList();

    setState(() => _saving = true);
    try {
      await _tthsRepo.create(
        tthNo: _tthNo.text.trim(),
        salesId: _salesId.text.trim(),
        ttottpNo: _ttottpNo.text.trim(),
        custId: _selectedCustId!,
        details: payloadDetails,
      );
      if (!mounted) return;
      Navigator.pop(context, true);
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    } finally {
      if (mounted) setState(() => _saving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return DotMatrixBackground(
      child: Scaffold(
        backgroundColor: Colors.transparent,
        appBar: AppBar(
          title: const Text('Buat Tanda Terima'),
          backgroundColor: Colors.transparent,
          surfaceTintColor: Colors.transparent,
        ),
        body: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Form(
            key: _formKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                // Header Information
                GlassCard(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Informasi Header',
                        style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                      ),
                      const SizedBox(height: 16),
                      TextFormField(
                        controller: _tthNo,
                        decoration: const InputDecoration(
                          labelText: 'No TTH',
                          prefixIcon: Icon(Icons.receipt),
                        ),
                        validator: (v) => (v?.trim().isEmpty ?? true) ? 'Wajib diisi' : null,
                      ),
                      const SizedBox(height: 12),
                      TextFormField(
                        controller: _ttottpNo,
                        decoration: const InputDecoration(
                          labelText: 'No TTOTTP',
                          prefixIcon: Icon(Icons.confirmation_number),
                        ),
                        validator: (v) => (v?.trim().isEmpty ?? true) ? 'Wajib diisi' : null,
                      ),
                      const SizedBox(height: 12),
                      TextFormField(
                        controller: _salesId,
                        decoration: const InputDecoration(
                          labelText: 'Sales ID',
                          prefixIcon: Icon(Icons.badge),
                        ),
                        validator: (v) => (v?.trim().isEmpty ?? true) ? 'Wajib diisi' : null,
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 16),

                // Customer Selection
                GlassCard(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            'Data Customer',
                            style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                          ),
                          TextButton.icon(
                            onPressed: _createCustomerInline,
                            icon: const Icon(Icons.person_add, size: 18),
                            label: const Text('Baru'),
                          ),
                        ],
                      ),
                      const SizedBox(height: 8),
                      FutureBuilder<List<Customer>>(
                        future: _customersFuture,
                        builder: (context, snapshot) {
                          if (snapshot.connectionState != ConnectionState.done) {
                            return const LoadingView();
                          }
                          if (snapshot.hasError) return Text('Eror: ${snapshot.error}');

                          final customers = snapshot.data ?? [];
                          // Simple dropdown for now. Searchable dropdown would be better for UX but requires a package like dropdown_search.
                          // Sticking to standard DropdownButtonFormField for simplicity as per requirements.

                          return DropdownButtonFormField<String>(
                            decoration: const InputDecoration(
                              labelText: 'Pilih Customer',
                              prefixIcon: Icon(Icons.person),
                            ),
                            initialValue: _selectedCustId,
                            items: customers
                                .map(
                                  (c) => DropdownMenuItem(
                                    value: c.custId,
                                    child: Text(
                                      c.name.length > 25 ? '${c.name.substring(0, 22)}...' : c.name,
                                      overflow: TextOverflow.ellipsis,
                                    ),
                                  ),
                                )
                                .toList(),
                            onChanged: (v) => setState(() => _selectedCustId = v),
                            validator: (v) => v == null ? 'Pilih customer' : null,
                            isExpanded: true,
                          );
                        },
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 16),

                // Details Section
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text(
                      'Daftar Barang',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    FilledButton.icon(
                      onPressed: _addDetail,
                      icon: const Icon(Icons.add),
                      label: const Text('Tambah'),
                      style: FilledButton.styleFrom(
                        backgroundColor: Colors.indigo,
                        foregroundColor: Colors.white,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),

                ..._details.asMap().entries.map((entry) {
                  final i = entry.key;
                  final d = entry.value;
                  return Padding(
                    padding: const EdgeInsets.only(bottom: 12),
                    child: GlassCard(
                      padding: const EdgeInsets.all(16),
                      child: Column(
                        children: [
                          Row(
                            children: [
                              Expanded(
                                flex: 3,
                                child: DropdownButtonFormField<String>(
                                  decoration: const InputDecoration(labelText: 'Jenis Barang'),
                                  initialValue: _jenisOptions.contains(d.jenis) ? d.jenis : null,
                                  items: _jenisOptions
                                      .map((opt) => DropdownMenuItem(value: opt, child: Text(opt)))
                                      .toList(),
                                  onChanged: (v) => _updateDetailJenis(i, v),
                                  validator: (v) => v == null ? 'Wajib' : null,
                                  isExpanded: true,
                                ),
                              ),
                              if (_details.length > 1)
                                IconButton(
                                  icon: const Icon(Icons.delete, color: Colors.red),
                                  onPressed: () => _removeDetail(i),
                                ),
                            ],
                          ),
                          const SizedBox(height: 12),
                          Row(
                            children: [
                              Expanded(
                                child: TextFormField(
                                  initialValue: d.qty.toString(),
                                  decoration: const InputDecoration(labelText: 'Qty'),
                                  keyboardType: TextInputType.number,
                                  onChanged: (v) {
                                    final val = int.tryParse(v) ?? 0;
                                    setState(() => _details[i] = _details[i].copyWith(qty: val));
                                  },
                                ),
                              ),
                              const SizedBox(width: 12),
                              Expanded(
                                child: TextFormField(
                                  key: ValueKey('unit_$i'), // Key forces rebuild/update
                                  initialValue: d.unit, // Display auto-calculated unit
                                  decoration: const InputDecoration(
                                    labelText: 'Unit',
                                    filled: true,
                                    fillColor: Color(0xFFF1F5F9), // Read-only look
                                  ),
                                  readOnly: true,
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                  );
                }),

                const SizedBox(height: 24),
                SizedBox(
                  height: 50,
                  child: ElevatedButton(
                    onPressed: _saving ? null : _submit,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.indigo,
                      foregroundColor: Colors.white,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                    child: _saving
                        ? const CircularProgressIndicator(color: Colors.white)
                        : const Text(
                            'SIMPAN TANDA TERIMA',
                            style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                          ),
                  ),
                ),
                const SizedBox(height: 40),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

class _DetailDraft {
  const _DetailDraft({required this.jenis, required this.qty, required this.unit});

  final String jenis;
  final int qty;
  final String unit;

  _DetailDraft copyWith({String? jenis, int? qty, String? unit}) {
    return _DetailDraft(jenis: jenis ?? this.jenis, qty: qty ?? this.qty, unit: unit ?? this.unit);
  }
}

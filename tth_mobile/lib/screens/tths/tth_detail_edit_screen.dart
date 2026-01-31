import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../../data/tths/tth_repository.dart';

class TthDetailEditScreen extends StatefulWidget {
  const TthDetailEditScreen({
    super.key,
    required this.detailId,
    required this.initialJenis,
    required this.initialQty,
  });

  final int detailId;
  final String initialJenis;
  final int initialQty;

  @override
  State<TthDetailEditScreen> createState() => _TthDetailEditScreenState();
}

class _TthDetailEditScreenState extends State<TthDetailEditScreen> {
  final _formKey = GlobalKey<FormState>();
  late final TextEditingController _jenis;
  late final TextEditingController _qty;
  bool _saving = false;

  @override
  void initState() {
    super.initState();
    _jenis = TextEditingController(text: widget.initialJenis);
    _qty = TextEditingController(text: widget.initialQty.toString());
  }

  @override
  void dispose() {
    _jenis.dispose();
    _qty.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => _saving = true);
    try {
      await Get.find<TthRepository>().updateDetail(
        detailId: widget.detailId,
        jenis: _jenis.text.trim(),
        qty: int.parse(_qty.text.trim()),
      );
      if (!mounted) return;
      Navigator.pop(context, true);
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text(e.toString())));
    } finally {
      if (mounted) setState(() => _saving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Edit Detail')),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: Form(
          key: _formKey,
          child: ListView(
            children: [
              TextFormField(
                controller: _jenis,
                decoration: const InputDecoration(labelText: 'Jenis'),
                validator: (v) =>
                    (v == null || v.trim().isEmpty) ? 'Wajib' : null,
              ),
              const SizedBox(height: 12),
              TextFormField(
                controller: _qty,
                decoration: const InputDecoration(labelText: 'Qty'),
                keyboardType: TextInputType.number,
                validator: (v) {
                  final n = int.tryParse(v ?? '');
                  if (n == null || n < 1) return 'Min 1';
                  return null;
                },
              ),
              const SizedBox(height: 16),
              FilledButton(
                onPressed: _saving ? null : _submit,
                child: Text(_saving ? 'Menyimpan...' : 'Update'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

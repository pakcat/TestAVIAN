class TthDetail {
  TthDetail({
    required this.id,
    required this.tthNo,
    required this.ttottpNo,
    required this.jenis,
    required this.qty,
    required this.unit,
  });

  final int id;
  final String tthNo;
  final String ttottpNo;
  final String jenis;
  final int qty;
  final String unit;

  factory TthDetail.fromJson(Map<String, dynamic> json) {
    return TthDetail(
      id: (json['id'] as num).toInt(),
      tthNo: json['tth_no'] as String,
      ttottpNo: json['ttottp_no'] as String,
      jenis: json['jenis'] as String,
      qty: (json['qty'] as num).toInt(),
      unit: json['unit'] as String,
    );
  }
}

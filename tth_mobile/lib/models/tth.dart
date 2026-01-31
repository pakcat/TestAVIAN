import 'customer.dart';
import 'tth_detail.dart';

class Tth {
  Tth({
    required this.id,
    required this.tthNo,
    required this.salesId,
    required this.ttottpNo,
    required this.customer,
    required this.details,
    this.received,
    this.receivedDate,
    this.failedReason,
    this.createdAt,
  });

  final int id;
  final String tthNo;
  final String salesId;
  final String ttottpNo;
  final Customer? customer;
  final List<TthDetail> details;
  final dynamic received; // API returns 1/0 (int) or true/false (bool)
  final String? receivedDate;
  final String? failedReason;
  final String? createdAt;

  factory Tth.fromJson(Map<String, dynamic> json) {
    return Tth(
      id: (json['id'] as num).toInt(),
      tthNo: json['tth_no'] as String,
      salesId: json['sales_id'] as String,
      ttottpNo: json['ttottp_no'] as String,
      customer: json['customer'] == null
          ? null
          : Customer.fromJson(json['customer'] as Map<String, dynamic>),
      details: (json['details'] as List<dynamic>? ?? const [])
          .map((e) => TthDetail.fromJson(e as Map<String, dynamic>))
          .toList(),
      received: json['received'],
      receivedDate: json['received_date'] as String?,
      failedReason: json['failed_reason'] as String?,
      createdAt: json['created_at'] as String?,
    );
  }
}

class Customer {
  Customer({
    required this.custId,
    required this.name,
    this.address,
    this.branchCode,
    this.phoneNo,
  });

  final String custId;
  final String name;
  final String? address;
  final String? branchCode;
  final String? phoneNo;

  factory Customer.fromJson(Map<String, dynamic> json) {
    return Customer(
      custId: json['cust_id'] as String,
      name: json['name'] as String,
      address: json['address'] as String?,
      branchCode: json['branch_code'] as String?,
      phoneNo: json['phone_no'] as String?,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'cust_id': custId,
      'name': name,
      'address': address,
      'branch_code': branchCode,
      'phone_no': phoneNo,
    };
  }
}

class Reservation {
  final int id;
  final String clientName;
  final String? clientPhone;
  final String? clientEmail;
  final String reservationDate;
  final int peopleCount;
  final String? tableNumber;
  final String status;
  final String statusLabel;
  final String? notes;

  Reservation({
    required this.id,
    required this.clientName,
    this.clientPhone,
    this.clientEmail,
    required this.reservationDate,
    required this.peopleCount,
    this.tableNumber,
    required this.status,
    required this.statusLabel,
    this.notes,
  });

  factory Reservation.fromJson(Map<String, dynamic> json) {
    return Reservation(
      id: json['id'] as int,
      clientName: json['client_name'] as String,
      clientPhone: json['client_phone'] as String?,
      clientEmail: json['client_email'] as String?,
      reservationDate: json['reservation_date'] as String,
      peopleCount: json['people_count'] as int,
      tableNumber: json['table_number'] as String?,
      status: json['status'] as String,
      statusLabel: json['status_label'] as String,
      notes: json['notes'] as String?,
    );
  }
}

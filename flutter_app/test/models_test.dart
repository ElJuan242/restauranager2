import 'package:flutter_test/flutter_test.dart';
import 'package:restauranager_app/models/user.dart';
import 'package:restauranager_app/models/inventory_item.dart';
import 'package:restauranager_app/models/reservation.dart';

void main() {
  group('Model Tests', () {
    test('User.fromJson parses correctly', () {
      final json = {
        'id': 1,
        'name': 'Admin',
        'email': 'admin@restauranager.com',
        'role': 'admin',
      };

      final user = User.fromJson(json);

      expect(user.id, 1);
      expect(user.name, 'Admin');
      expect(user.email, 'admin@restauranager.com');
      expect(user.role, 'admin');
    });

    test('User.toJson produces correct map', () {
      final user = User(
        id: 1,
        name: 'Admin',
        email: 'admin@test.com',
        role: 'admin',
      );

      final json = user.toJson();

      expect(json['id'], 1);
      expect(json['name'], 'Admin');
      expect(json['email'], 'admin@test.com');
    });

    test('InventoryItem.fromJson parses correctly', () {
      final json = {
        'id': 1,
        'name': 'Res',
        'description': 'Carne de res',
        'category': 'carnes',
        'quantity': 50.0,
        'unit': 'kg',
        'price': 25000.0,
        'min_stock': 5.0,
        'is_low_stock': false,
      };

      final item = InventoryItem.fromJson(json);

      expect(item.id, 1);
      expect(item.name, 'Res');
      expect(item.category, 'carnes');
      expect(item.quantity, 50.0);
      expect(item.isLowStock, false);
    });

    test('InventoryItem detects low stock', () {
      final json = {
        'id': 2,
        'name': 'Queso',
        'description': null,
        'category': 'lácteos',
        'quantity': 2.0,
        'unit': 'unidades',
        'price': 5000.0,
        'min_stock': 5.0,
        'is_low_stock': true,
      };

      final item = InventoryItem.fromJson(json);

      expect(item.isLowStock, true);
      expect(item.quantity, lessThan(item.minStock));
    });

    test('Reservation.fromJson parses correctly', () {
      final json = {
        'id': 1,
        'client_name': 'Juan Pérez',
        'client_phone': '3001234567',
        'client_email': 'juan@example.com',
        'reservation_date': '2026-05-08T19:00:00+00:00',
        'people_count': 4,
        'table_number': '5',
        'status': 'pending',
        'status_label': 'Pendiente',
        'notes': 'Mesa cerca de la ventana',
      };

      final reservation = Reservation.fromJson(json);

      expect(reservation.id, 1);
      expect(reservation.clientName, 'Juan Pérez');
      expect(reservation.peopleCount, 4);
      expect(reservation.status, 'pending');
      expect(reservation.statusLabel, 'Pendiente');
    });

    test('Reservation has correct properties for UI rendering', () {
      final json = {
        'id': 2,
        'client_name': 'Maria Lopez',
        'client_phone': null,
        'client_email': null,
        'reservation_date': '2026-05-10T20:00:00+00:00',
        'people_count': 2,
        'table_number': null,
        'status': 'confirmed',
        'status_label': 'Confirmada',
        'notes': null,
      };

      final r = Reservation.fromJson(json);

      expect(r.clientPhone, isNull);
      expect(r.tableNumber, isNull);
      expect(r.notes, isNull);
      expect(r.status, 'confirmed');
      expect(r.statusLabel, 'Confirmada');
    });
  });
}

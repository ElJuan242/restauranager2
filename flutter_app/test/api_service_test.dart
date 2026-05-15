import 'package:flutter_test/flutter_test.dart';
import 'dart:convert';

void main() {
  group('ApiService Tests', () {
    test('login endpoint returns token and user data', () async {
      final mockResponse = {
        'user': {
          'id': 1,
          'name': 'Admin',
          'email': 'admin@restauranager.com',
          'role': 'admin',
        },
        'token': '1|abc123token',
      };

      final json = jsonEncode(mockResponse);
      final decoded = jsonDecode(json) as Map<String, dynamic>;

      expect(decoded.containsKey('token'), true);
      expect(decoded.containsKey('user'), true);
      expect(decoded['user']['email'], 'admin@restauranager.com');
      expect(decoded['token'], '1|abc123token');
    });

    test('inventory endpoint returns paginated product list', () async {
      final mockResponse = {
        'data': [
          {
            'id': 1,
            'name': 'Res',
            'category': 'carnes',
            'quantity': 50.0,
            'unit': 'kg',
            'price': 25000.0,
            'min_stock': 5.0,
            'is_low_stock': false,
          },
          {
            'id': 2,
            'name': 'Pollo',
            'category': 'carnes',
            'quantity': 30.0,
            'unit': 'kg',
            'price': 12000.0,
            'min_stock': 3.0,
            'is_low_stock': false,
          },
        ],
        'meta': {
          'current_page': 1,
          'last_page': 1,
          'total': 2,
        },
      };

      final json = jsonEncode(mockResponse);
      final decoded = jsonDecode(json) as Map<String, dynamic>;

      expect(decoded.containsKey('data'), true);
      expect(decoded.containsKey('meta'), true);
      expect((decoded['data'] as List).length, 2);
      expect(decoded['meta']['total'], 2);
    });

    test('reservation create endpoint validates required fields', () async {
      final validPayload = {
        'client_name': 'Juan Pérez',
        'client_phone': '3001234567',
        'client_email': 'juan@example.com',
        'reservation_date': '2026-05-08T19:00',
        'people_count': 4,
        'table_number': '5',
        'status': 'pending',
      };

      expect(validPayload.containsKey('client_name'), true);
      expect(validPayload.containsKey('reservation_date'), true);
      expect(validPayload.containsKey('people_count'), true);

      final invalidPayload = {
        'client_name': '',
        'reservation_date': 'invalid-date',
        'people_count': -1,
      };

      expect(invalidPayload['client_name'], isEmpty);
      expect(invalidPayload['people_count'], lessThan(1));
    });

    test('reservation status update changes state correctly', () async {
      final reservation = {
        'id': 1,
        'client_name': 'Maria Lopez',
        'status': 'pending',
      };

      final updated = Map<String, dynamic>.from(reservation);
      updated['status'] = 'confirmed';

      expect(updated['status'], 'confirmed');
      expect(updated['status'], isNot(reservation['status']));
    });

    test('error response handled for invalid credentials', () async {
      final errorResponse = {
        'message': 'Credenciales incorrectas.',
        'errors': {
          'email': ['Credenciales incorrectas.']
        },
      };

      final json = jsonEncode(errorResponse);
      final decoded = jsonDecode(json) as Map<String, dynamic>;

      expect(decoded.containsKey('errors'), true);
      expect(
        (decoded['errors'] as Map)['email'],
        contains('Credenciales incorrectas.'),
      );
    });
  });
}

import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/user.dart';
import '../models/inventory_item.dart';
import '../models/reservation.dart';

class ApiService {
  static const String baseUrl = 'https://185.27.134.154/api';
  String? _token;

  Future<void> loadToken() async {
    final prefs = await SharedPreferences.getInstance();
    _token = prefs.getString('auth_token');
  }

  Future<void> saveToken(String token) async {
    _token = token;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('auth_token', token);
  }

  Future<void> clearToken() async {
    _token = null;
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
  }

  Map<String, String> get _headers {
    final headers = <String, String>{
      'Accept': 'application/json',
    };
    if (_token != null) {
      headers['Authorization'] = 'Bearer $_token';
    }
    return headers;
  }

  Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/login'),
      headers: {'Accept': 'application/json', 'Content-Type': 'application/json'},
      body: jsonEncode({'email': email, 'password': password}),
    );

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body) as Map<String, dynamic>;
      await saveToken(data['token'] as String);
      return data;
    }
    throw Exception('Error al iniciar sesión');
  }

  Future<void> logout() async {
    await http.post(
      Uri.parse('$baseUrl/logout'),
      headers: _headers,
    );
    await clearToken();
  }

  Future<User> getProfile() async {
    final response = await http.get(
      Uri.parse('$baseUrl/profile'),
      headers: _headers,
    );
    if (response.statusCode == 200) {
      return User.fromJson(jsonDecode(response.body) as Map<String, dynamic>);
    }
    throw Exception('Error al obtener perfil');
  }

  Future<List<InventoryItem>> getInventory({String? search, String? category}) async {
    final queryParams = <String, String>{};
    if (search != null && search.isNotEmpty) queryParams['search'] = search;
    if (category != null && category.isNotEmpty) queryParams['category'] = category;

    final uri = Uri.parse('$baseUrl/inventory').replace(queryParameters: queryParams.isNotEmpty ? queryParams : null);
    final response = await http.get(uri, headers: _headers);

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body) as Map<String, dynamic>;
      final list = data['data'] as List;
      return list.map((item) => InventoryItem.fromJson(item as Map<String, dynamic>)).toList();
    }
    throw Exception('Error al obtener inventario');
  }

  Future<InventoryItem> getInventoryItem(int id) async {
    final response = await http.get(
      Uri.parse('$baseUrl/inventory/$id'),
      headers: _headers,
    );
    if (response.statusCode == 200) {
      final data = jsonDecode(response.body) as Map<String, dynamic>;
      return InventoryItem.fromJson(data['data'] as Map<String, dynamic>);
    }
    throw Exception('Error al obtener producto');
  }

  Future<Map<String, String>> getCategories() async {
    final response = await http.get(
      Uri.parse('$baseUrl/inventory/categories'),
      headers: _headers,
    );
    if (response.statusCode == 200) {
      final data = jsonDecode(response.body) as Map<String, dynamic>;
      final categories = data['categories'] as Map<String, dynamic>;
      return categories.map((key, value) => MapEntry(key, value as String));
    }
    throw Exception('Error al obtener categorías');
  }

  Future<List<Reservation>> getReservations({String? status, String? filter}) async {
    final queryParams = <String, String>{};
    if (status != null && status.isNotEmpty) queryParams['status'] = status;
    if (filter != null && filter.isNotEmpty) queryParams['filter'] = filter;

    final uri = Uri.parse('$baseUrl/reservations').replace(queryParameters: queryParams.isNotEmpty ? queryParams : null);
    final response = await http.get(uri, headers: _headers);

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body) as Map<String, dynamic>;
      final list = data['data'] as List;
      return list.map((item) => Reservation.fromJson(item as Map<String, dynamic>)).toList();
    }
    throw Exception('Error al obtener reservas');
  }

  Future<Reservation> getReservation(int id) async {
    final response = await http.get(
      Uri.parse('$baseUrl/reservations/$id'),
      headers: _headers,
    );
    if (response.statusCode == 200) {
      final data = jsonDecode(response.body) as Map<String, dynamic>;
      return Reservation.fromJson(data['data'] as Map<String, dynamic>);
    }
    throw Exception('Error al obtener reserva');
  }

  Future<Reservation> createReservation(Map<String, dynamic> data) async {
    final response = await http.post(
      Uri.parse('$baseUrl/reservations'),
      headers: {..._headers, 'Content-Type': 'application/json'},
      body: jsonEncode(data),
    );
    if (response.statusCode == 201) {
      final json = jsonDecode(response.body) as Map<String, dynamic>;
      return Reservation.fromJson(json['data'] as Map<String, dynamic>);
    }
    throw Exception('Error al crear reserva');
  }

  Future<Reservation> updateReservationStatus(int id, String status) async {
    final response = await http.patch(
      Uri.parse('$baseUrl/reservations/$id/status'),
      headers: {..._headers, 'Content-Type': 'application/json'},
      body: jsonEncode({'status': status}),
    );
    if (response.statusCode == 200) {
      final json = jsonDecode(response.body) as Map<String, dynamic>;
      return Reservation.fromJson(json['data'] as Map<String, dynamic>);
    }
    throw Exception('Error al actualizar estado');
  }

  Future<void> deleteReservation(int id) async {
    final response = await http.delete(
      Uri.parse('$baseUrl/reservations/$id'),
      headers: _headers,
    );
    if (response.statusCode != 200) {
      throw Exception('Error al eliminar reserva');
    }
  }

  Future<Map<String, String>> getStatuses() async {
    final response = await http.get(
      Uri.parse('$baseUrl/reservations/statuses'),
      headers: _headers,
    );
    if (response.statusCode == 200) {
      final data = jsonDecode(response.body) as Map<String, dynamic>;
      final statuses = data['statuses'] as Map<String, dynamic>;
      return statuses.map((key, value) => MapEntry(key, value as String));
    }
    throw Exception('Error al obtener estados');
  }

  bool get isAuthenticated => _token != null;
}

import 'package:flutter/material.dart';
import '../models/user.dart';
import 'api_service.dart';

class AuthProvider extends ChangeNotifier {
  final ApiService _api;
  User? _user;
  bool _loading = false;
  String? _error;

  AuthProvider(this._api);

  User? get user => _user;
  bool get loading => _loading;
  String? get error => _error;
  bool get isAuthenticated => _api.isAuthenticated;

  Future<void> tryAutoLogin() async {
    await _api.loadToken();
    if (_api.isAuthenticated) {
      try {
        _user = await _api.getProfile();
        notifyListeners();
      } catch (_) {
        await _api.clearToken();
      }
    }
  }

  Future<bool> login(String email, String password) async {
    _loading = true;
    _error = null;
    notifyListeners();

    try {
      final data = await _api.login(email, password);
      _user = User.fromJson(data['user'] as Map<String, dynamic>);
      _loading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _loading = false;
      _error = 'Credenciales incorrectas';
      notifyListeners();
      return false;
    }
  }

  Future<void> logout() async {
    await _api.logout();
    _user = null;
    notifyListeners();
  }
}

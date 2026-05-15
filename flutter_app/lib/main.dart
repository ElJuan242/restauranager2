import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'services/api_service.dart';
import 'services/auth_provider.dart';
import 'screens/login_screen.dart';
import 'screens/home_screen.dart';

void main() {
  runApp(const RestauManagerApp());
}

class RestauManagerApp extends StatelessWidget {
  const RestauManagerApp({super.key});

  @override
  Widget build(BuildContext context) {
    final apiService = ApiService();

    return ChangeNotifierProvider(
      create: (_) => AuthProvider(apiService)..tryAutoLogin(),
      child: MaterialApp(
        title: 'RestauManager',
        debugShowCheckedModeBanner: false,
        theme: ThemeData(
          colorSchemeSeed: Colors.orange,
          useMaterial3: true,
        ),
        home: Consumer<AuthProvider>(
          builder: (_, auth, __) {
            if (auth.isAuthenticated) {
              return const HomeScreen();
            }
            return const LoginScreen();
          },
        ),
      ),
    );
  }
}

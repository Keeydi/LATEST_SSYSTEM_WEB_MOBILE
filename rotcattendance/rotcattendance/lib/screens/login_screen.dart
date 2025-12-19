import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../services/auth_service.dart';
import '../widgets/custom_input.dart';

class LoginScreen extends StatefulWidget {
  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _email = TextEditingController();
  final _pass = TextEditingController();
  bool _loading = false;

  Future<void> _login() async {
    setState(() => _loading = true);
    try {
      final res = await ApiService.login(_email.text.trim(), _pass.text.trim());
      if (res['status'] == 'success') {
        await AuthService.saveLogin(res['user'], res['token']);
        Navigator.pushReplacementNamed(context, '/component/home');
      } else {
        ScaffoldMessenger.of(context)
            .showSnackBar(SnackBar(content: Text(res['error'] ?? 'Login failed')));
      }
    } catch (e) {
      ScaffoldMessenger.of(context)
          .showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final size = MediaQuery.of(context).size;
    final Color primaryGreen = Colors.green[600]!;       // main green
    final Color lightGreen = Colors.lightGreen[400]!;    // button color

    var primaryGreen2 = primaryGreen;
    return Scaffold(
      backgroundColor: primaryGreen,
      body: Stack(
        children: [
          // Logo on top
          Align(
            alignment: Alignment.topCenter,
            child: Padding(
              padding: const EdgeInsets.only(top: 80),
              child: Image.asset(
                'assets/logos/logos.png',
                width: 250,
              ),
            ),
          ),

          // Floating white card with login form
          Align(
            alignment: Alignment.bottomCenter,
            child: Container(
              width: double.infinity,
              height: size.height * 0.55,
              padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 32),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: const BorderRadius.only(
                  topLeft: Radius.circular(24),
                  topRight: Radius.circular(24),
                ),
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withOpacity(0.2),
                    blurRadius: 8,
                    offset: const Offset(0, -2),
                  ),
                ],
              ),
              child: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    // Title with icon
                    Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Icon(Icons.login, color: primaryGreen, size: 28),
                        const SizedBox(width: 8),
                        Text(
                          'Login',
                          style: Theme.of(context).textTheme.titleLarge?.copyWith(
                                color: primaryGreen,
                                fontWeight: FontWeight.bold,
                              ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),

                    // Email field with green icon
                    CustomInput(
                      label: 'Email',
                      controller: _email,
                      keyboardType: TextInputType.emailAddress,
                      icon: Icons.email,
                      iconColor: primaryGreen2, // <-- ensure CustomInput uses this
                      validator: (val) =>
                          val == null || val.isEmpty ? 'Enter email' : null,
                    ),
                    const SizedBox(height: 12),

                    // Password field with green icon
                    CustomInput(
                      label: 'Password',
                      controller: _pass,
                      keyboardType: TextInputType.visiblePassword,
                      icon: Icons.key,
                      iconColor: primaryGreen, // <-- ensure CustomInput uses this
                      obscureText: true,
                      validator: (val) =>
                          val == null || val.isEmpty ? 'Enter password' : null,
                    ),
                    const SizedBox(height: 24),

                    // Light-green button with white text
                    ElevatedButton(
                      onPressed: _loading ? null : _login,
                      style: ElevatedButton.styleFrom(
                        minimumSize: const Size(double.infinity, 50),
                        backgroundColor: primaryGreen,
                        foregroundColor: Colors.white, // text color
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                      ),
                      child: _loading
                          ? const CircularProgressIndicator(color: Colors.white)
                          : const Text('Login',
                              style: TextStyle(
                                  fontWeight: FontWeight.bold, fontSize: 16)),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

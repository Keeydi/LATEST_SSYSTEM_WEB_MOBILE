import 'package:flutter/material.dart';
import 'services/auth_service.dart';
import 'routes/app_routes.dart';        // <-- import mo rito

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await AuthService.init();
  runApp(MyApp());
}

class MyApp extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Attendance App',
      theme: ThemeData(primarySwatch: Colors.blue),
      initialRoute:
          AuthService.isLoggedIn ? '/component/home' : '/component/login',
      onGenerateRoute: (settings) {
        final uri = Uri.parse(settings.name ?? '');
        if (uri.pathSegments.length == 2 &&
            uri.pathSegments[0] == 'component') {
          final page = uri.pathSegments[1];
          final builder = componentRoutes[page]; // <-- galing sa hiwalay na file
          if (builder != null) {
            return MaterialPageRoute(builder: builder);
          }
        }
        return MaterialPageRoute(
          builder: (_) => const Scaffold(
            body: Center(child: Text('404 – Page not found')),
          ),
        );
      },
    );
  }
}

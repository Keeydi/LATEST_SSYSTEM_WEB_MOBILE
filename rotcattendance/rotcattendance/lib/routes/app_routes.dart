import 'package:flutter/material.dart';
import '../screens/login_screen.dart';
import '../screens/home_screen.dart';
import '../screens/profile_screen.dart';
import '../screens/attendance_screen.dart';

/// Central registry ng lahat ng component routes.
/// Key = path segment (hal. 'login'), Value = WidgetBuilder
final Map<String, WidgetBuilder> componentRoutes = {
  'login': (_) => LoginScreen(),
  'home': (_) => HomeScreen(),
  'profile': (_) => ProfileScreen(),
  'attendance': (_) => AttendanceScreen(),
};

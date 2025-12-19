import 'dart:convert';
import 'package:http/http.dart' as http;
import 'auth_service.dart';

class ApiService {
  static const String API_BASE = 'http://192.168.254.110:7070/api'; // CHANGE

  static Map<String,String> authHeaders() {
    final token = AuthService.token;
    return {
      'Content-Type':'application/json',
      if (token != null) 'Authorization': token
    };
  }

  static Future<Map> login(String email, String password) async {
    final res = await http.post(Uri.parse('$API_BASE/login.php'),
      body: jsonEncode({'email': email, 'password': password}),
      headers: {'Content-Type':'application/json'}
    );

    
    return jsonDecode(res.body);
  }

  static Future<Map> profile() async {
    final res = await http.get(Uri.parse('$API_BASE/profile.php'), headers: authHeaders());
    return jsonDecode(res.body);
  }

  static Future<Map> classes() async {
    final res = await http.get(Uri.parse('$API_BASE/classes.php'), headers: authHeaders());
    return jsonDecode(res.body);
  }

  static Future<Map> classStudents(int classId) async {
    final res = await http.get(Uri.parse('$API_BASE/class_students.php?class_id=$classId'),
      headers: authHeaders());
    return jsonDecode(res.body);
  }

  static Future<Map> createAttendance(int classId, String date,Map<String,String> records) async {
    final res = await http.post(Uri.parse('$API_BASE/attendance_create.php'),
      headers: authHeaders(),
      body: jsonEncode({'class_id': classId, 'date': date, 'records' : records}),
    );
    return jsonDecode(res.body);
  }

  static Future<Map> markAttendance(int attendanceId, Map<int,String> records) async {
    final body = {'attendance_id': attendanceId, 'records': records};
    final res = await http.post(Uri.parse('$API_BASE/attendance_mark.php'),
      headers: authHeaders(), body: jsonEncode(body));
    return jsonDecode(res.body);
  }

  static Future<Map> studentAttendance() async {
    final res = await http.get(Uri.parse('$API_BASE/attendance_student.php'), headers: authHeaders());
    return jsonDecode(res.body);
  }
}

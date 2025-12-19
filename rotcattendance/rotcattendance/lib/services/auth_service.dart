import 'package:shared_preferences/shared_preferences.dart';

class AuthService {
  static SharedPreferences? _prefs;
  static String? token;
  static int? userId;
  static String? userName;
  static String? role;
  static String? email;
  static String? address;
  static String? contact;


  static Future<void> init() async {
    _prefs = await SharedPreferences.getInstance();
    token = _prefs!.getString('token');
    userId = _prefs!.getInt('userId');
    userName = _prefs!.getString('userName');
    role = _prefs!.getString('role');
    email = _prefs!.getString('email');
    address = _prefs!.getString('address');
    contact = _prefs!.getString('contact');
  }

  static bool get isLoggedIn => token != null;

  static Future<void> saveLogin(Map user, String tkn) async {
    token = tkn;
    userId = user['id'];
    userName = user['name'];
    role = user['role'];
    email = user['email'];
    address = user['address'];
    contact = user['contact'];

    await _prefs!.setString('token', tkn);
    await _prefs!.setInt('userId', userId!);
    await _prefs!.setString('userName', userName!);
    await _prefs!.setString('role', role!);
    await _prefs!.setString('email', email!);
    await _prefs!.setString('address', address!);
    await _prefs!.setString('contact', contact!);

  }

  static Future<void> logout() async {
    await _prefs!.remove('token');
    await _prefs!.remove('userId');
    await _prefs!.remove('userName');
    await _prefs!.remove('role');
    await _prefs!.remove('email');
    await _prefs!.remove('address');
    await _prefs!.remove('contact');

    token = null;
    userId = null;
    userName = null;
    role = null;
    email = null;
    address = null;
    contact = null;

  }
}

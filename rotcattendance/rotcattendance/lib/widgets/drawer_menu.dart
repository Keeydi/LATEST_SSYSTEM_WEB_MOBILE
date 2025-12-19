import 'package:flutter/material.dart';
import '../services/auth_service.dart';

class DrawerMenu extends StatelessWidget {
  const DrawerMenu({super.key});

  @override
  Widget build(BuildContext context) {
    const armyGreen = Color(0xFF6B8E23);
    const lightArmy = Color(0xFF9DBF6B);

    Widget menuItem({
      required IconData icon,
      required String title,
      required VoidCallback onTap,
    }) {
      return Padding(
        padding: const EdgeInsets.symmetric(horizontal: 12.0, vertical: 4.0),
        child: Material(
          color: Colors.white,
          borderRadius: BorderRadius.circular(14),
          elevation: 2,
          child: InkWell(
            borderRadius: BorderRadius.circular(14),
            onTap: onTap,
            child: ListTile(
              leading: Icon(icon, color: armyGreen, size: 26),
              title: Text(
                title,
                style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w500),
              ),
              trailing: const Icon(Icons.chevron_right, color: Colors.grey),
            ),
          ),
        ),
      );
    }

    return Drawer(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          // Enhanced header with gradient & profile
          Container(
            padding: const EdgeInsets.only(top: 48, bottom: 32),
            decoration: const BoxDecoration(
              gradient: LinearGradient(
                colors: [Color.fromARGB(255, 101, 228, 122), Color.fromARGB(255, 181, 219, 123)],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              boxShadow: [BoxShadow(blurRadius: 4, color: Colors.black26)],
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                // profile image with subtle animation
                Hero(
                  tag: 'profileAvatar',
                  child: CircleAvatar(
                    radius: 42,
                    backgroundColor: Colors.white,
                    child: Icon(Icons.person,
                        size: 48, color: Colors.grey.shade700),
                  ),
                ),
                const SizedBox(height: 12),
                Text(
                  AuthService.userName ?? 'User',
                  style: const TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                    color: Colors.white,
                    letterSpacing: 0.5,
                  ),
                ),
              
              ],
            ),
          ),

          const SizedBox(height: 8),

          // Menu options
          menuItem(
            icon: Icons.home_rounded,
            title: 'Home',
            onTap: () => Navigator.pushReplacementNamed(context, '/component/home'),
          ),
          menuItem(
            icon: Icons.person_outline,
            title: 'Profile',
            onTap: () => Navigator.pushNamed(context, '/component/profile'),
          ),
          menuItem(
            icon: Icons.checklist_outlined,
            title: 'Attendance',
            onTap: () => Navigator.pushNamed(context, '/component/attendance'),
          ),

          const Spacer(),

          // Logout with red accent
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 12.0, vertical: 8.0),
            child: Material(
              color: Colors.red.shade50,
              borderRadius: BorderRadius.circular(14),
              child: InkWell(
                borderRadius: BorderRadius.circular(14),
                onTap: () async {
                  await AuthService.logout();
                  Navigator.pushNamedAndRemoveUntil(
                      context, '/component/login', (r) => false);
                },
                child: ListTile(
                  leading: Icon(Icons.logout, color: Colors.red.shade700),
                  title: const Text(
                    'Logout',
                    style:
                        TextStyle(fontSize: 16, fontWeight: FontWeight.w500),
                  ),
                ),
              ),
            ),
          ),
          const SizedBox(height: 16),
        ],
      ),
    );
  }
}

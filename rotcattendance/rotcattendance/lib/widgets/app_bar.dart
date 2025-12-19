import 'package:flutter/material.dart';

class CustomGradientAppBar extends StatelessWidget implements PreferredSizeWidget {
  final String title;

  CustomGradientAppBar({
    super.key,
    required this.title,
  });
  @override
  Size get preferredSize => Size.fromHeight(kToolbarHeight);

  @override
  Widget build(BuildContext context) {
    return AppBar(
      backgroundColor: Colors.transparent,
      elevation: 0,
      title: Text(
        title,
        style: TextStyle(
          color: Colors.white,
          fontWeight: FontWeight.bold,
        ),
      ),
      actions: [
        Padding(
          padding: EdgeInsets.only(right: 12.0),
          child: Image.asset(
            'assets/logos/logos.png',
            height: 36,
            width: 36,
            fit: BoxFit.contain,
          ),
        ),
      ],
      flexibleSpace: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
            colors: [
              Color(0xFFB2F0C0), // very light mint green
              Color(0xFF81D694), // soft pastel green
              Color(0xFF6BBE78), // slightly deeper green
            ],
          ),
        ),
      ),
    );
  }
}

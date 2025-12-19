import 'package:flutter/material.dart';
import '../services/auth_service.dart';
import '../widgets/drawer_menu.dart';
import '../widgets/app_bar.dart';

class ProfileScreen extends StatefulWidget {
  @override
  State<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends State<ProfileScreen> {
  Map? profile;
  bool loading = false;


  // sample user data (replace with your own model / data source)
  final String avatarUrl =
  'https://www.pngkey.com/png/detail/115-1150152_default-profile-picture-avatar-png-green.png';
  final String name = AuthService.userName.toString();
  final String address = AuthService.address.toString();
  final String email = AuthService.email.toString();
  final String contact = AuthService.contact.toString();
  final String userId = AuthService.userId.toString();

  @override
  void initState() {
    super.initState();
  }



  @override
   Widget build(BuildContext context) {
    return Scaffold(
      appBar: CustomGradientAppBar(title: 'My Profile'),
      drawer: DrawerMenu(),
      body: SingleChildScrollView(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 24),
        child: Center(
          child: ConstrainedBox(
            constraints: const BoxConstraints(maxWidth: 700),
            child: Stack(
              clipBehavior: Clip.none,
              children: [
                // The card (second layer)
                Container(
                  margin: const EdgeInsets.only(top: 80),
                  child: Card(
                    elevation: 6,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(16),
                      side: BorderSide(
                        color: Colors.grey.shade300,
                      ),
                    ),
                    child: Padding(
                      padding: const EdgeInsets.fromLTRB(20, 80, 20, 20),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.stretch,
                        children: [
                          // label row
                          const Text(
                            'Personal Details',
                            style: TextStyle(
                              fontSize: 18,
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                          const SizedBox(height: 12),

                          // Input-like fields (read-only)
                          _buildReadOnlyField(label: 'Name', value: name),
                          const SizedBox(height: 12),
                          _buildReadOnlyField(label: 'Address', value: address),
                          const SizedBox(height: 12),
                          _buildReadOnlyField(label: 'Email', value: email),
                          const SizedBox(height: 12),
                          _buildReadOnlyField(label: 'Contact', value: contact),
                          const SizedBox(height: 12),
                          _buildReadOnlyField(label: 'ID', value: userId),

                          const SizedBox(height: 18),

                          // Buttons
                          Row(
                            children: [
                              Expanded(
                                child: ElevatedButton.icon(
                                  onPressed: () async {
                                    await AuthService.logout();
                                    Navigator.pushNamedAndRemoveUntil(context, '/component/login', (r) => false);
                                  },
                                  icon: const Icon(Icons.logout),
                                  label: const Text('Logout'),
                                ),
                              ),
                              
                            ],
                          ),
                        ],
                      ),
                    ),
                  ),
                ),

                // Avatar (first/top layer) - overlapping the card
                Positioned(
                  top: 0,
                  left: 0,
                  right: 0,
                  child: Column(
                    children: [
                      // Circular avatar with border and shadow
                      Container(
                        decoration: BoxDecoration(
                          shape: BoxShape.circle,
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withOpacity(0.15),
                              blurRadius: 10,
                              offset: const Offset(0, 6),
                            ),
                          ],
                        ),
                        child: CircleAvatar(
                          radius: 60,
                          backgroundColor: Colors.white,
                          child: CircleAvatar(
                            radius: 56,
                            backgroundImage: NetworkImage(avatarUrl),
                          ),
                        ),
                      ),

                      const SizedBox(height: 8),

                      // small label under avatar
                      const Text(
                        'Tap to change photo',
                        style: TextStyle(fontSize: 12, color: Colors.grey),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildReadOnlyField({required String label, required String value}) {
    return TextFormField(
      initialValue: value,
      readOnly: true,
      decoration: InputDecoration(
        labelText: label,
        floatingLabelBehavior: FloatingLabelBehavior.always,
        isDense: true,
        filled: true,
        fillColor: Colors.grey.shade50,
        contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 16),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
        ),
      ),
    );
  }
}

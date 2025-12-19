import 'package:flutter/material.dart';
import '../widgets/drawer_menu.dart';
import '../widgets/app_bar.dart';
import '../services/api_service.dart';
import '../services/auth_service.dart';

class HomeScreen extends StatefulWidget { @override State<HomeScreen> createState() => _HomeScreenState(); }
class _HomeScreenState extends State<HomeScreen> {
  List classes = [];
  bool loading = true;

  @override void initState() { super.initState(); _load(); }
  void _load() async {
    final res = await ApiService.classes();
 
    setState(() { classes = res['classes']; loading=false; });

  }

  @override 
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: CustomGradientAppBar(title: 'Home'),
      drawer: DrawerMenu(),
      body: loading
          ?  Center(child: CircularProgressIndicator())
          : Padding(
              padding: EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // === First Layer: User Summary Card ===
                  Card(
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(16),
                    ),
                    elevation: 4,
                    child: Container(
                      padding: EdgeInsets.all(16),
                      height: 120,
                      child: Row(
                        crossAxisAlignment: CrossAxisAlignment.center,
                        children: [
                          Container(
                            width: 60,
                            height: 60,
                            decoration: BoxDecoration(
                              color: Colors.grey.shade300,
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: Icon(Icons.person,
                                size: 40, color: Colors.green),
                          ),
                          SizedBox(width: 16),
                          Expanded(
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children:  [
                                Text(
                                  'Hello! ' + AuthService.userName.toString(),
                                  style: TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                                SizedBox(height: 4),
                                Text(
                                  AuthService.email.toString(),
                                  style: TextStyle(
                                    fontSize: 14,
                                    color: Colors.black54,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),

                  SizedBox(height: 20),
                  Text(
                    'Your Platoon',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),

                  // === Second Layer: Classes List ===
                  Expanded(
                    child: ListView.builder(
                      itemCount: classes.length,
                      itemBuilder: (context, i) {
                        final cls = classes[i];
                        return Card(
                          margin: EdgeInsets.symmetric(vertical: 8),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12),
                          ),
                          elevation: 2,
                          child: ListTile(
                            leading: Container(
                              padding: EdgeInsets.all(8),
                              decoration: BoxDecoration(
                                color: Colors.blue.shade50,
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: Icon(Icons.school, color: Colors.blue),
                            ),
                            title: Text(
                              cls['name'],
                              style: TextStyle(fontWeight: FontWeight.w600),
                            ),
                            onTap: () {
                              // TODO: Navigate to attendance or details
                            },
                          ),
                        );
                      },
                    ),
                  ),
                ],
              ),
            ),
    );
  }
}

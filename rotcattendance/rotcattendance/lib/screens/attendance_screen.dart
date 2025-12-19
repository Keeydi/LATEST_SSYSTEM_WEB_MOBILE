import 'package:flutter/material.dart';
import '../widgets/drawer_menu.dart';
import '../widgets/app_bar.dart';
import '../services/api_service.dart';
import '../services/auth_service.dart';

class AttendanceScreen extends StatefulWidget {
  @override
  State<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends State<AttendanceScreen> {
  List classes = [];
  int? selectedClass;
  List students = [];
  Map<int, bool> present = {};
  bool loadingClasses = true;
  bool loadingStudents = false;
  DateTime selectedDate = DateTime.now();

  @override
  void initState() {
    super.initState();
    _loadClasses();
  }

  void _loadClasses() async {
    final res = await ApiService.classes();
    setState(() {
      classes = res['classes'] ?? [];
      loadingClasses = false;
    });
  }

  void _loadStudents(int classId) async {
    setState(() {
      loadingStudents = true;
      students = [];
      present = {};
    });
    final res = await ApiService.classStudents(classId);
    final list = res['students'] ?? [];
    setState(() {
      students = list;
      for (var s in list) present[s['id']] = true;
      loadingStudents = false;
    });
  }

  Future<void> _pickDate() async {
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: selectedDate,
      firstDate: DateTime(2020),
      lastDate: DateTime(2100),
    );
    if (picked != null && picked != selectedDate) {
      setState(() {
        selectedDate = picked;
      });
    }
  }

  void _createAndSave() async {
    if (selectedClass == null) return;

    // Gumawa ng map: { studentId : 'present'/'absent' }
    final recs = <String, String>{};
    present.forEach((k, v) => recs[k.toString()] = v ? 'present' : 'absent');

    // Format ng petsa: yyyy-MM-dd
    final date = "${selectedDate.year}-"
        "${selectedDate.month.toString().padLeft(2, '0')}-"
        "${selectedDate.day.toString().padLeft(2, '0')}";

    try {
      // I-send lahat sa isang request
      final created = await ApiService.createAttendance(
        selectedClass!,   // class id
        date,            // date
        recs,            // lahat ng student status
      );

      // Tingnan ang sagot ng server
      print('Server response: $created');

      if (created['status'] == 'ok') {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Attendance saved successfully')),
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed: ${created['message'] ?? 'Unknown error'}')),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: $e')),
      );
    }
  }


  @override
  Widget build(BuildContext context) {
    final formattedDate =
        "${selectedDate.year}-${selectedDate.month.toString().padLeft(2, '0')}-${selectedDate.day.toString().padLeft(2, '0')}";

    return Scaffold(
      appBar: CustomGradientAppBar(title: 'Attendance'),
      drawer: DrawerMenu(),
      body: Padding(
        padding: EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Date header with profile icon and selectable date
            Row(
              children: [
                Container(
                  width: 50,
                  height: 50,
                  decoration: BoxDecoration(
                    color: Colors.blue.shade100,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Icon(Icons.person, color: Colors.blue, size: 30),
                ),
                SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Attendance Date',
                        style:
                            TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                      ),
                      InkWell(
                        onTap: _pickDate,
                        child: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            Text(
                              formattedDate,
                              style: TextStyle(
                                  fontSize: 14, color: Colors.black87),
                            ),
                            SizedBox(width: 6),
                            Icon(Icons.calendar_today,
                                size: 18, color: Colors.blue),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            SizedBox(height: 20),

            if (loadingClasses) Center(child: CircularProgressIndicator()),

            if (!loadingClasses)
              DropdownButtonFormField<int>(
                decoration: InputDecoration(
                  labelText: 'Select Platoon',
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  contentPadding:
                      EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                ),
                value: selectedClass,
                items: classes
                    .map<DropdownMenuItem<int>>((c) => DropdownMenuItem<int>(
                          value: c['id'],
                          child: Text(c['name']),
                        ))
                    .toList(),
                onChanged: (v) {
                  setState(() => selectedClass = v);
                  _loadStudents(v!);
                },
              ),

            SizedBox(height: 16),

            if (loadingStudents) Center(child: CircularProgressIndicator()),

            if (!loadingStudents && students.isEmpty)
              Center(child: Text('No students')),

            if (!loadingStudents && students.isNotEmpty)
              Expanded(
                child: ListView.builder(
                  itemCount: students.length,
                  itemBuilder: (context, index) {
                    final s = students[index];
                    return Card(
                      margin: EdgeInsets.symmetric(vertical: 6),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: CheckboxListTile(
                        title: Text(
                          s['name'],
                          style: TextStyle(fontWeight: FontWeight.w600),
                        ),
                        value: present[s['id']] ?? false,
                        onChanged: (val) =>
                            setState(() => present[s['id']] = val ?? false),
                      ),
                    );
                  },
                ),
              ),

            SizedBox(height: 20),

            // Save button pinned at bottom
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                onPressed: _createAndSave,
                style: ElevatedButton.styleFrom(
                  padding: EdgeInsets.symmetric(vertical: 14),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                icon: Icon(Icons.save),
                label: Text(
                  'Save Attendance',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
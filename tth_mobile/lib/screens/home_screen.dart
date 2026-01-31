import 'package:flutter/material.dart';

import 'customers/customer_list_screen.dart';
import 'dashboard/dashboard_screen.dart';
import 'tths/tth_list_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  int _index = 0;

  @override
  Widget build(BuildContext context) {
    final pages = [const DashboardScreen(), const TthListScreen(), const CustomerListScreen()];

    return Scaffold(
      body: SafeArea(child: pages[_index]),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _index,
        onDestinationSelected: (i) => setState(() => _index = i),
        destinations: const [
          NavigationDestination(icon: Icon(Icons.dashboard_rounded), label: 'Home'),
          NavigationDestination(icon: Icon(Icons.receipt_long_rounded), label: 'TTH'),
          NavigationDestination(icon: Icon(Icons.store_rounded), label: 'Customer'),
        ],
      ),
    );
  }
}

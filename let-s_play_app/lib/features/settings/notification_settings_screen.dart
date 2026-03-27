import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:lets_play/common/constants/app_constants.dart';
import 'package:lets_play/data/services/notification_handler.dart';

class NotificationSettingsScreen extends StatefulWidget {
  const NotificationSettingsScreen({super.key});

  @override
  State<NotificationSettingsScreen> createState() => _NotificationSettingsScreenState();
}

class _NotificationSettingsScreenState extends State<NotificationSettingsScreen> {
  bool _chatNotifications = true;
  bool _matchNotifications = true;
  bool _bookingNotifications = true;
  bool _friendNotifications = true;
  bool _generalNotifications = true;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Notification Settings', style: AppStyles.mont16Bold),
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Colors.black),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: ListView(
        padding: EdgeInsets.all(20.w),
        children: [
          _buildSectionTitle('Notifications'),
          SizedBox(height: 20.h),
          _buildNotificationToggle(
            'Chat Messages',
            'Receive notifications for new messages',
            _chatNotifications,
            (value) => setState(() => _chatNotifications = value),
            Icons.chat,
          ),
          _buildNotificationToggle(
            'Match Updates',
            'Get notified about match changes',
            _matchNotifications,
            (value) => setState(() => _matchNotifications = value),
            Icons.sports_soccer,
          ),
          _buildNotificationToggle(
            'Booking Reminders',
            'Reminders for upcoming bookings',
            _bookingNotifications,
            (value) => setState(() => _bookingNotifications = value),
            Icons.calendar_today,
          ),
          _buildNotificationToggle(
            'Friend Requests',
            'Notifications for friend activities',
            _friendNotifications,
            (value) => setState(() => _friendNotifications = value),
            Icons.people,
          ),
          _buildNotificationToggle(
            'General Updates',
            'App news and announcements',
            _generalNotifications,
            (value) => setState(() => _generalNotifications = value),
            Icons.notifications,
          ),
          SizedBox(height: 30.h),
          _buildSectionTitle('Permissions'),
          SizedBox(height: 20.h),
          _buildPermissionStatus(),
          SizedBox(height: 30.h),
          _buildSaveButton(),
        ],
      ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Text(
      title,
      style: AppStyles.mont16Bold.copyWith(color: AppColors.purple),
    );
  }

  Widget _buildNotificationToggle(
    String title,
    String description,
    bool value,
    Function(bool) onChanged,
    IconData icon,
  ) {
    return Container(
      margin: EdgeInsets.only(bottom: 16.h),
      padding: EdgeInsets.all(16.w),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12.r),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withOpacity(0.1),
            spreadRadius: 1,
            blurRadius: 4,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: EdgeInsets.all(8.w),
            decoration: BoxDecoration(
              color: AppColors.purple.withOpacity(0.1),
              borderRadius: BorderRadius.circular(8.r),
            ),
            child: Icon(icon, color: AppColors.purple, size: 24.sp),
          ),
          SizedBox(width: 16.w),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(title, style: AppStyles.mont15Medium),
                SizedBox(height: 4.h),
                Text(
                  description,
                  style: AppStyles.mont12Regular.copyWith(color: Colors.grey[600]),
                ),
              ],
            ),
          ),
          Switch(
            value: value,
            onChanged: onChanged,
            activeThumbColor: AppColors.purple,
          ),
        ],
      ),
    );
  }

  Widget _buildPermissionStatus() {
    return FutureBuilder<bool>(
      future: NotificationPermissionManager.isPermissionGranted(),
      builder: (context, snapshot) {
        final isGranted = snapshot.data ?? false;
        
        return Container(
          padding: EdgeInsets.all(16.w),
          decoration: BoxDecoration(
            color: isGranted ? Colors.green.withOpacity(0.1) : Colors.red.withOpacity(0.1),
            borderRadius: BorderRadius.circular(12.r),
            border: Border.all(
              color: isGranted ? Colors.green : Colors.red,
              width: 1,
            ),
          ),
          child: Row(
            children: [
              Icon(
                isGranted ? Icons.check_circle : Icons.error,
                color: isGranted ? Colors.green : Colors.red,
                size: 24.sp,
              ),
              SizedBox(width: 12.w),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Notification Permission',
                      style: AppStyles.mont16Bold.copyWith(
                        color: isGranted ? Colors.green : Colors.red,
                      ),
                    ),
                    SizedBox(height: 4.h),
                    Text(
                      isGranted ? 'Enabled' : 'Disabled',
                      style: AppStyles.mont12Regular.copyWith(
                        color: isGranted ? Colors.green : Colors.red,
                      ),
                    ),
                  ],
                ),
              ),
              if (!isGranted)
                TextButton(
                  onPressed: _requestPermission,
                  child: Text(
                    'Enable',
                    style: AppStyles.mont12SemiBold.copyWith(color: AppColors.purple),
                  ),
                ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildSaveButton() {
    return ElevatedButton(
      onPressed: _saveSettings,
      style: ElevatedButton.styleFrom(
        backgroundColor: AppColors.purple,
        padding: EdgeInsets.symmetric(vertical: 16.h),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12.r),
        ),
      ),
      child: Text(
        'Save Settings',
        style: AppStyles.mont16Bold.copyWith(color: Colors.white),
      ),
    );
  }

  Future<void> _requestPermission() async {
    final granted = await NotificationPermissionManager.showPermissionDialog(context);
    if (granted) {
      setState(() {});
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Notifications enabled!'),
          backgroundColor: Colors.green,
        ),
      );
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Notification permission denied'),
          backgroundColor: Colors.red,
        ),
      );
    }
  }

  void _saveSettings() {
    // Save notification preferences to local storage or backend
    // This is where you would persist the user's preferences
    
    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(
        content: Text('Settings saved successfully!'),
        backgroundColor: Colors.green,
      ),
    );
    
    Navigator.pop(context);
  }
}

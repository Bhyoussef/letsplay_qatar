import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:bloc_test/bloc_test.dart';
import 'package:mockito/mockito.dart';
import 'package:hive_flutter/hive_flutter.dart';

import 'package:lets_play/main.dart';
import 'package:lets_play/features/AppStartup/cubit/startup/startup_cubit.dart';
import 'package:lets_play/features/AppStartup/cubit/utility/utility_cubit.dart';
import 'package:lets_play/features/landing/cubit/auth_cubit.dart';
import 'package:lets_play/features/profile/cubit/user_cubit.dart';

class MockStartupCubit extends MockCubit<StartupState> implements StartupCubit {}
class MockAuthCubit extends MockCubit<AuthState> implements AuthCubit {}
class MockUtilityCubit extends MockCubit<UtilityState> implements UtilityCubit {}
class MockUserCubit extends MockCubit<UserState> implements UserCubit {}

// Mock userBox for testing when Hive is not available
class MockBox extends Mock implements Box {
  final Map<String, dynamic> _data = {};
  
  @override
  dynamic get(dynamic key, {dynamic defaultValue}) => _data[key.toString()] ?? defaultValue;
  
  @override
  Future<void> put(dynamic key, dynamic value) async {
    _data[key.toString()] = value;
  }
  
  @override
  Future<void> delete(dynamic key) async {
    _data.remove(key.toString());
  }
  
  @override
  Future<int> clear() async {
    final count = _data.length;
    _data.clear();
    return count;
  }
  
  @override
  Future<void> close() async {
    // Mock close operation
  }
  
  @override
  bool get isOpen => true;
}

// Test setup for Hive
class TestSetup {
  static Future<void> setUpHive() async {
    // For unit tests, always use mock box to avoid Hive locking issues
    print('Using mock userBox for tests');
    userBox = MockBox();
  }
  
  static Future<void> tearDownHive() async {
    // Clean up mock box
    try {
      if (userBox.isOpen) {
        await userBox.clear();
        await userBox.close();
      }
    } catch (e) {
      print('Warning: Error during Hive cleanup: $e');
    }
  }
}

class TestHelpers {
  static Widget createWidgetUnderTest({
    required Widget child,
    StartupCubit? startupCubit,
    AuthCubit? authCubit,
  }) {
    return MaterialApp(
      home: MultiBlocProvider(
        providers: [
          BlocProvider<StartupCubit>.value(
            value: startupCubit ?? MockStartupCubit(),
          ),
          BlocProvider<AuthCubit>.value(
            value: authCubit ?? MockAuthCubit(),
          ),
        ],
        child: child,
      ),
    );
  }

  static void setupMockitoMocks() {
    // Setup common mock behaviors here
  }
  
  static void setupMockUserCubit(MockUserCubit mock) {
    // Note: Don't call when() here as it causes conflicts
    // Setup will be done in individual test files
  }
  
  static void setupMockUtilityCubit(MockUtilityCubit mock) {
    // Note: Don't call when() here as it causes conflicts
    // Setup will be done in individual test files
  }

  static Future<void> pumpWidgetWithMaterial(
    WidgetTester tester,
    Widget widget, {
    ThemeData? theme,
  }) async {
    await tester.pumpWidget(
      MaterialApp(
        theme: theme ?? ThemeData.light(),
        home: Scaffold(
          body: widget,
        ),
      ),
    );
  }

  static Finder findWidgetByKey(String key) {
    return find.byKey(Key(key));
  }

  static Finder findWidgetByType<T>() {
    return find.byType(T);
  }

  static Finder findWidgetByText(String text) {
    return find.text(text);
  }

  static Future<void> tapAndSettle(WidgetTester tester, Finder finder) async {
    await tester.tap(finder);
    await tester.pumpAndSettle();
  }

  static Future<void> enterTextAndSettle(
    WidgetTester tester,
    Finder finder,
    String text,
  ) async {
    await tester.enterText(finder, text);
    await tester.pumpAndSettle();
  }

  static void verifyMockCalled<T extends Mock>(T mock, {int? times}) {
    verify(mock).called(times ?? 1);
  }

  static void verifyMockNeverCalled<T extends Mock>(T mock) {
    verifyNever(mock);
  }
}

// Common test data
class TestData {
  static const String testEmail = 'test@example.com';
  static const String testPassword = 'password123';
  static const String testToken = 'test_token';
  static const String testUserId = 'test_user_id';
  static const String testUserName = 'Test User';
  
  static Map<String, dynamic> get testUserResponse => {
    'id': testUserId,
    'name': testUserName,
    'email': testEmail,
    'token': testToken,
  };

  static Map<String, dynamic> get testErrorResponse => {
    'error': 'Test error message',
    'status': 400,
  };
}

// Custom matchers for common assertions
class CustomMatchers {
  static Matcher showsLoadingIndicator() {
    return findsOneWidget;
  }

  static Matcher showsErrorMessage(String message) {
    return findsOneWidget;
  }

  static Matcher showsSuccessMessage(String message) {
    return findsOneWidget;
  }
}

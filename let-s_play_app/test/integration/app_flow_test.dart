import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:bloc_test/bloc_test.dart';
import 'package:mockito/mockito.dart';
import 'package:lets_play/main.dart';
import 'package:lets_play/features/profile/cubit/user_cubit.dart';
import '../test_helpers.dart';

class MockUserCubit extends MockCubit<UserState> implements UserCubit {
  @override
  UserState get state => const UserState(isAuthed: false);
}

void main() {
  group('App Integration Tests', () {
    late MockAuthCubit mockAuthCubit;
    late MockUserCubit mockUserCubit;

    setUp(() {
      mockAuthCubit = MockAuthCubit();
      mockUserCubit = MockUserCubit();
    });

    testWidgets('app starts with splash screen', (WidgetTester tester) async {
      await tester.pumpWidget(
        const MaterialApp(
          home: LetsPlayProvided(),
        ),
      );

      await tester.pumpAndSettle();

      expect(find.byType(CircularProgressIndicator), findsOneWidget);
    });

    testWidgets('navigates to login when not authenticated', (WidgetTester tester) async {
      when(mockUserCubit.state.isAuthed).thenReturn(false);
      
      await tester.pumpWidget(
        const MaterialApp(
          home: LetsPlayProvided(),
        ),
      );

      await tester.pumpAndSettle();

      expect(find.text('Login'), findsOneWidget);
      expect(find.text('Sign Up'), findsOneWidget);
    });

    testWidgets('navigates to home when authenticated', (WidgetTester tester) async {
      when(mockUserCubit.state.isAuthed).thenReturn(true);
      
      await tester.pumpWidget(
        const MaterialApp(
          home: LetsPlayProvided(),
        ),
      );

      await tester.pumpAndSettle();

      expect(find.text('Home'), findsOneWidget);
      expect(find.byType(BottomNavigationBar), findsOneWidget);
    });

    testWidgets('login flow works correctly', (WidgetTester tester) async {
      await tester.pumpWidget(
        const MaterialApp(
          home: LetsPlayProvided(),
        ),
      );

      await tester.pumpAndSettle();

      await tester.tap(find.text('Login'));
      await tester.pumpAndSettle();

      await tester.enterText(find.byType(TextFormField), TestData.testEmail);
      await tester.enterText(find.byType(TextFormField).at(1), TestData.testPassword);
      
      await tester.tap(find.text('Login'));
      await tester.pumpAndSettle();

      verify(mockAuthCubit.login(TestData.testEmail, TestData.testPassword)).called(1);
    });

    testWidgets('registration flow works correctly', (WidgetTester tester) async {
      await tester.pumpWidget(
        const MaterialApp(
          home: LetsPlayProvided(),
        ),
      );

      await tester.pumpAndSettle();

      await tester.tap(find.text('Sign Up'));
      await tester.pumpAndSettle();

      expect(find.text('Create Account'), findsOneWidget);
      expect(find.byType(TextFormField), findsWidgets);
    });

    testWidgets('bottom navigation works', (WidgetTester tester) async {
      when(mockUserCubit.state.isAuthed).thenReturn(true);
      
      await tester.pumpWidget(
        const MaterialApp(
          home: LetsPlayProvided(),
        ),
      );

      await tester.pumpAndSettle();

      await tester.tap(find.text('Matches'));
      await tester.pumpAndSettle();

      expect(find.text('Matches'), findsOneWidget);

      await tester.tap(find.text('Profile'));
      await tester.pumpAndSettle();

      expect(find.text('Profile'), findsOneWidget);
    });
  });
}

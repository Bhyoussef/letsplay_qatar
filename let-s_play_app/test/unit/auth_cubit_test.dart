import 'package:flutter_test/flutter_test.dart';
import 'package:mockito/mockito.dart';
import 'package:bloc_test/bloc_test.dart';

import 'package:lets_play/features/landing/cubit/auth_cubit.dart';
import '../test_helpers.dart';


void main() {
  group('AuthCubit Tests', () {
    late AuthCubit authCubit;
    late MockUserCubit mockUserCubit;

    setUpAll(() async {
      // Initialize Hive for all tests
      await TestSetup.setUpHive();
    });

    tearDownAll(() async {
      // Clean up Hive after all tests
      await TestSetup.tearDownHive();
    });

    setUp(() {
      mockUserCubit = MockUserCubit();
      // Setup proper mock behaviors
      TestHelpers.setupMockUserCubit(mockUserCubit);
      authCubit = AuthCubit(userCubit: mockUserCubit);
    });

    tearDown(() {
      authCubit.close();
    });

    test('initial state should be AuthInitial', () {
      expect(authCubit.state, equals(AuthInitial()));
    });

    group('Login Tests', () {
      blocTest<AuthCubit, AuthState>(
        'emits [AuthInitial, SuccessLoginState] when login succeeds',
        build: () => authCubit,
        act: (cubit) async {
          // Mock successful login
          when(mockUserCubit.getUserFavSports()).thenAnswer((_) async => []);
          when(mockUserCubit.getUserFavPlaygrounds()).thenAnswer((_) async => []);
          when(mockUserCubit.getUserSavedCards()).thenAnswer((_) async => []);
          when(mockUserCubit.getUserEngagementsDetails()).thenAnswer((_) async => {});
          
          await cubit.login(
            TestData.testEmail,
            TestData.testPassword,
          );
        },
        expect: () => [
          AuthInitial(),
          isA<SuccessLoginState>(),
        ],
      );

      blocTest<AuthCubit, AuthState>(
        'emits [AuthInitial, ErrorState] when login fails',
        build: () => authCubit,
        act: (cubit) async {
          await cubit.login(
            'invalid@example.com',
            'wrongpassword',
          );
        },
        expect: () => [
          AuthInitial(),
          isA<ErrorState>(),
        ],
      );
    });

    group('OTP Generation Tests', () {
      blocTest<AuthCubit, AuthState>(
        'emits [AuthInitial, SuccessSentOtpState] when OTP is generated successfully',
        build: () => authCubit,
        act: (cubit) async {
          await cubit.generateOtp(
            TestData.testEmail,
            'login',
          );
        },
        expect: () => [
          AuthInitial(),
          isA<SuccessSentOtpState>(),
        ],
      );
    });
  });
}

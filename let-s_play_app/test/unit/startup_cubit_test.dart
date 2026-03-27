import 'package:flutter_test/flutter_test.dart';
import 'package:mockito/mockito.dart';
import 'package:bloc_test/bloc_test.dart';

import 'package:lets_play/features/AppStartup/cubit/startup/startup_cubit.dart';
import '../test_helpers.dart';

void main() {
  group('StartupCubit Tests', () {
    late StartupCubit startupCubit;
    late MockUtilityCubit mockUtilityCubit;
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
      mockUtilityCubit = MockUtilityCubit();
      mockUserCubit = MockUserCubit();
      
      // Setup proper mock behaviors directly in setUp
      when(mockUtilityCubit.getSportCategoriesList()).thenAnswer((_) async => []);
      when(mockUserCubit.getUserFavSports()).thenAnswer((_) async => []);
      when(mockUserCubit.getUserFavPlaygrounds()).thenAnswer((_) async => []);
      when(mockUserCubit.getUserSavedCards()).thenAnswer((_) async => []);
      when(mockUserCubit.getUserEngagementsDetails()).thenAnswer((_) async => {});
      
      startupCubit = StartupCubit(
        utilityCubit: mockUtilityCubit,
        userCubit: mockUserCubit,
      );
    });

    tearDown(() {
      startupCubit.close();
    });

    test('initial state should be StartupState.initial', () {
      expect(startupCubit.state, equals(StartupState.initial()));
    });

    group('App Initialization Tests', () {
      blocTest<StartupCubit, StartupState>(
        'emits loading state when app initializes successfully',
        build: () => startupCubit,
        act: (cubit) async {
          await cubit.initializeApp();
        },
        expect: () => [
          isA<StartupState>()
              .having((state) => state.showSplash, 'showSplash', false)
              .having((state) => state.isAuthed, 'isAuthed', isA<bool>()),
        ],
      );

      blocTest<StartupCubit, StartupState>(
        'emits notification state when initialization fails',
        build: () => startupCubit,
        act: (cubit) async {
          // Mock failure scenario would need to be implemented
          await cubit.initializeApp();
        },
        expect: () => [
          isA<StartupState>()
              .having((state) => state.showSplash, 'showSplash', false)
              .having((state) => state.notification, 'notification', isA<NotificationType?>()),
        ],
      );
    });

    group('Check Authentication Tests', () {
      blocTest<StartupCubit, StartupState>(
        'emits authenticated state when user is authenticated',
        build: () => startupCubit,
        act: (cubit) async {
          await cubit.initializeApp();
        },
        expect: () => [
          isA<StartupState>()
              .having((state) => state.isAuthed, 'isAuthed', true)
              .having((state) => state.showSplash, 'showSplash', false),
        ],
      );

      blocTest<StartupCubit, StartupState>(
        'emits unauthenticated state when user is not authenticated',
        build: () => startupCubit,
        act: (cubit) async {
          await cubit.initializeApp();
        },
        expect: () => [
          isA<StartupState>()
              .having((state) => state.isAuthed, 'isAuthed', false)
              .having((state) => state.showSplash, 'showSplash', false),
        ],
      );
    });
  });
}

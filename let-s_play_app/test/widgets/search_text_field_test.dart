import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:lets_play/common/components/searchTextField.dart';
import '../test_helpers.dart';

void main() {
  group('SearchTextField Widget Tests', () {
    testWidgets('renders search field with correct styling', (WidgetTester tester) async {
      await TestHelpers.pumpWidgetWithMaterial(
        tester,
        const SearchTextField(
          onChanged: null,
        ),
      );

      expect(find.byType(TextFormField), findsOneWidget);
      expect(find.byType(ClipRRect), findsOneWidget);
    });

    testWidgets('calls onChanged when text is entered', (WidgetTester tester) async {
      String? capturedValue;
      
      await TestHelpers.pumpWidgetWithMaterial(
        tester,
        SearchTextField(
          onChanged: (value) => capturedValue = value,
        ),
      );

      await TestHelpers.enterTextAndSettle(
        tester,
        find.byType(TextFormField),
        'test query',
      );

      expect(capturedValue, equals('test query'));
    });

    testWidgets('has correct styling and structure', (WidgetTester tester) async {
      await TestHelpers.pumpWidgetWithMaterial(
        tester,
        const SearchTextField(
          onChanged: null,
        ),
      );

      // Find the SizedBox that is the direct child of SearchTextField
      // Test by finding the first SizedBox (which should be our main container)
      final sizedBoxFinder = find.descendant(
        of: find.byType(SearchTextField),
        matching: find.byType(SizedBox),
      ).first;
      
      final sizedBox = tester.widget<SizedBox>(sizedBoxFinder);
      expect(sizedBox.height, equals(45));
      
      // Find the ClipRRect that is a descendant of the SizedBox
      final clipRRect = tester.widget<ClipRRect>(
        find.descendant(
          of: sizedBoxFinder,
          matching: find.byType(ClipRRect),
        ),
      );

      expect(clipRRect.borderRadius, equals(BorderRadius.circular(5)));
    });

    testWidgets('can be focused and unfocused', (WidgetTester tester) async {
      final focusNode = FocusNode();
      
      await TestHelpers.pumpWidgetWithMaterial(
        tester,
        SearchTextField(
          focusNode: focusNode,
          onChanged: null,
        ),
      );

      expect(focusNode.hasFocus, isFalse);

      await tester.tap(find.byType(TextFormField));
      await tester.pump();

      expect(focusNode.hasFocus, isTrue);
      
      focusNode.dispose();
    });

    testWidgets('works with custom controller', (WidgetTester tester) async {
      final controller = TextEditingController();
      
      await TestHelpers.pumpWidgetWithMaterial(
        tester,
        SearchTextField(
          controller: controller,
          onChanged: (value) {},
        ),
      );

      final formField = tester.widget<TextFormField>(
        find.byType(TextFormField),
      );

      expect(formField.controller, equals(controller));
    });
  });
}

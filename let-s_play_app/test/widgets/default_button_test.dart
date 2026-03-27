import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:lets_play/common/components/default_button.dart';
import '../test_helpers.dart';

void main() {
  group('DefaultButton Widget Tests', () {
    testWidgets('renders button with correct text', (WidgetTester tester) async {
      const buttonText = 'Test Button';
      
      await TestHelpers.pumpWidgetWithMaterial(
        tester,
        DefaultButton(
          text: buttonText,
          onPressed: () {},
          btnColor: Colors.blue,
          textColor: Colors.white,
        ),
      );

      expect(TestHelpers.findWidgetByText(buttonText), findsOneWidget);
    });

    testWidgets('calls onPressed when tapped', (WidgetTester tester) async {
      bool wasPressed = false;
      
      await TestHelpers.pumpWidgetWithMaterial(
        tester,
        DefaultButton(
          text: 'Press Me',
          onPressed: () => wasPressed = true,
          btnColor: Colors.blue,
          textColor: Colors.white,
        ),
      );

      await TestHelpers.tapAndSettle(
        tester,
        TestHelpers.findWidgetByText('Press Me'),
      );

      expect(wasPressed, isTrue);
    });

    testWidgets('has correct styling', (WidgetTester tester) async {
      await TestHelpers.pumpWidgetWithMaterial(
        tester,
        DefaultButton(
          text: 'Styled Button',
          onPressed: () {},
          btnColor: Colors.yellow,
          textColor: Colors.black,
        ),
      );

      final button = tester.widget<TextButton>(
        find.byType(TextButton),
      );

      expect(button.style?.backgroundColor?.resolve({}), equals(Colors.yellow));
    });

    testWidgets('has correct dimensions', (WidgetTester tester) async {
      const testWidth = 200.0;
      const testHeight = 50.0;
      
      await TestHelpers.pumpWidgetWithMaterial(
        tester,
        DefaultButton(
          text: 'Sized Button',
          onPressed: () {},
          width: testWidth,
          height: testHeight,
          btnColor: Colors.green,
          textColor: Colors.white,
        ),
      );

      final sizedBox = tester.widget<SizedBox>(
        find.byType(SizedBox),
      );

      expect(sizedBox.width, equals(testWidth));
      expect(sizedBox.height, equals(testHeight));
    });
  });
}

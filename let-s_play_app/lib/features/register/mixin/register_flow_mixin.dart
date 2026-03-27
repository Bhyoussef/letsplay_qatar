import 'package:flutter/material.dart';

mixin RegisterFlowStepMixin {
  void canProceedToNextStep();
}

abstract class RegisterFlowBody extends StatefulWidget {
  final RegisterFlowStepMixin registerFlowMixin;

  const RegisterFlowBody({super.key, required this.registerFlowMixin});
}

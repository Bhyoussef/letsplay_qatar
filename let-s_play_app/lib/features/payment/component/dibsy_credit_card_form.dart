import 'package:flutter_credit_card/flutter_credit_card.dart';
import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:flutter_easyloading/flutter_easyloading.dart';
import 'package:lets_play/common/constants/app_constants.dart';
import 'package:lets_play/features/payment/cubit/payment_cubit.dart';
import 'package:lets_play/features/payment/models/payment_sequence.dart';

enum DibsyEnvironnement { test, live }

class DibsyConfig {
  static DibsyEnvironnement environnement = DibsyEnvironnement.test;
  static String publicTestKey = '';
  static String publicLiveKey = '';

  static String get env {
    switch (environnement) {
      case DibsyEnvironnement.test:
        return 'test';
      case DibsyEnvironnement.live:
        return 'live';
    }
  }

  static String get pk {
    switch (environnement) {
      case DibsyEnvironnement.test:
        return publicTestKey;
      case DibsyEnvironnement.live:
        return publicLiveKey;
    }
  }
}

void initializeDibsy({required DibsyEnvironnement env, required String pkTest, required String pkLive}) {
  DibsyConfig.environnement = env;
  DibsyConfig.publicTestKey = pkTest;
  DibsyConfig.publicLiveKey = pkLive;
}

class DibsyCreditCard extends StatefulWidget {
  const DibsyCreditCard({
    super.key,
    required this.paymentCubit,
  });
  final PaymentCubit paymentCubit;
  @override
  State<DibsyCreditCard> createState() => _DibsyCreditCardState();
}

class _DibsyCreditCardState extends State<DibsyCreditCard> {
  @override
  void initState() {
    super.initState();

    /// Must call Dibsy init
    initializeDibsy(
      env: DibsyEnvironnement.test,
      pkTest: 'pk_test_E6R2foHHxMwLyYBcH62kwZpWDdlaxDP1684I',
      pkLive: 'pk_live_Jc6fHRCWlHtbY31LM93tCRhUeuE5BVCLM4Gu',
    );
  }

  @override
  Widget build(BuildContext context) {
    return BlocProvider.value(
      value: widget.paymentCubit,
      child: const DibsyCreditCardContent(),
    );
  }
}

class DibsyCreditCardContent extends StatelessWidget {
  const DibsyCreditCardContent({
    super.key,
  });

  @override
  Widget build(BuildContext context) {
    return Theme(
        data: Theme.of(context).copyWith(
            appBarTheme: const AppBarTheme(
              iconTheme: IconThemeData(color: Colors.black),
              backgroundColor: Colors.white,
              elevation: 0,
              titleTextStyle: TextStyle(
                color: Colors.black,
                fontWeight: FontWeight.w500,
              ),
            ),
            elevatedButtonTheme: ElevatedButtonThemeData(
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.purple,
                minimumSize: const Size(double.infinity, 56),
                shape: const RoundedRectangleBorder(
                  borderRadius: BorderRadius.all(
                    Radius.circular(5),
                  ),
                ),
              ),
            )),
        child: Column(
          children: [
            CreditCardWidget(
              cardNumber: '4242424242424242',
              expiryDate: '12/25',
              cardHolderName: 'John Doe',
              cvvCode: '123',
              showBackView: false,
              onCreditCardWidgetChange: (creditCardBrand) {},
            ),
            const SizedBox(height: 20),
            ElevatedButton(
              onPressed: () {
                context.read<PaymentCubit>().creditCardTokenSucceded(
                  token: 'dummy_token', // Replace with actual token
                  sequenceType: SequenceType.oneOff
                );
                Navigator.pop(context);
                EasyLoading.dismiss();
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.purple,
                minimumSize: const Size(double.infinity, 56),
                shape: const RoundedRectangleBorder(
                  borderRadius: BorderRadius.all(
                    Radius.circular(5),
                  ),
                ),
              ),
              child: const Text('Pay Now'),
            ),
          ],
        ));
  }
}

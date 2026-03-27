import 'dart:developer';
import 'package:flutter/services.dart' show rootBundle;

import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:flutter_easyloading/flutter_easyloading.dart';
import 'package:lets_play/common/components/yellow_submit_button.dart';
import 'package:lets_play/features/payment/cubit/payment_cubit.dart';
import 'package:lets_play/features/payment/models/payment_sequence.dart';
import 'package:lets_play/routes/routes_list.dart';
import 'package:pay/pay.dart';

import '../../common/components/standard_close_appBar.dart';
import '../../common/constants/app_constants.dart';
import 'models/payment_method.dart';
import 'widgets/CouponTextField.dart';
import 'sections/PayWithSection.dart';

class MatchPaymentScreen extends StatelessWidget {
  const MatchPaymentScreen(
      {super.key, required this.amount, required this.matchId});
  final num amount;
  final int matchId;
  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (context) => PaymentCubit(),
      child: MatchPaymentContent(
        amount: amount,
        matchId: matchId,
      ),
    );
  }
}

class MatchPaymentContent extends StatefulWidget {
  const MatchPaymentContent({
    super.key,
    required this.amount,
    required this.matchId,
  });

  final num amount;
  final int matchId;

  @override
  State<MatchPaymentContent> createState() => _MatchPaymentContentState();
}

class _MatchPaymentContentState extends State<MatchPaymentContent> {
  PaymentMethod? currentMethod;
  String? selectedCardToken;
  @override
  Widget build(BuildContext context) {
    final paymentCubit = context.read<PaymentCubit>();
    return Scaffold(
      resizeToAvoidBottomInset: false,
      appBar: buildStandardCloseAppBar(context: context, title: 'Checkout'),
      bottomNavigationBar: PayButton(
          price: widget.amount,
          matchId: widget.matchId,
          currentMethod: currentMethod,
          paymentCubit: paymentCubit,
          selectedCardToken: selectedCardToken),
      body: BlocListener<PaymentCubit, PaymentState>(
        listener: (context, state) {
          if (state is PaymentLoading) {
            EasyLoading.show();
          }
          if (state is CreditCardTokenSuccess) {
            paymentCubit.paymentRequested(
                paymentMethod: PaymentMethod.creditCard,
                methodToken: state.token,
                sequenceType: state.sequenceType,
                matchId: widget.matchId);
          }
          if (state is NativePayTokenSuccess) {
            paymentCubit.paymentRequested(
                paymentMethod: state.isGoogle
                    ? PaymentMethod.googlePay
                    : PaymentMethod.applePay,
                methodToken: state.token,
                matchId: widget.matchId);
          }
          if (state is PaymentRespondedWithFailure) {
            EasyLoading.dismiss();

            EasyLoading.showError(state.message);
          }
          if (state is PaymentRespondedWithSuccess) {
            EasyLoading.dismiss();
            if (state.shouldWebview) {
              // webview
              Navigator.pushNamed(context, RouteList.webviewPaymentScreen,
                  arguments: {'checkoutUrl': state.webViewUrl!}).then((value) {
                if (value == false) {
                  EasyLoading.showError("Payment Failed, please try again...");
                }
              });
            } else {
              if (currentMethod == PaymentMethod.tokenization) {
                Navigator.pushNamed(context, RouteList.successPaymentScreen);
              } else {
                EasyLoading.showSuccess("Payment Succeeded");
              }
            }
          }
        },
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SizedBox(height: 22),
              Container(
                width: double.infinity,
                color: Colors.white,
                child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Padding(
                        padding: EdgeInsets.symmetric(horizontal: 20),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            SizedBox(height: 20),
                            Text('Do You Have a Promo Code?',
                                style: AppStyles.inter17Bold),
                            SizedBox(height: 7),
                            CouponTextField(),
                            SizedBox(height: 22),
                          ],
                        ),
                      ),
                      Container(
                        height: 1,
                        color: AppColors.backGrey,
                      ),
                      const SizedBox(height: 20),
                      const Padding(
                        padding: EdgeInsets.symmetric(horizontal: 20),
                        child: Text('Payment method',
                            style: AppStyles.inter17Bold),
                      ),
                      PayWithSection(
                        paymentMethodCallback: (method) {
                          currentMethod = method;
                          setState(() {});
                        },
                        tokenizationCardTokenCallback: (savedCardToken) {
                          selectedCardToken = savedCardToken;
                          setState(() {});
                        },
                      ),
                    ]),
              ),

              //Total
              Container(
                width: double.infinity,
                color: Colors.white,
                child: Padding(
                  padding: const EdgeInsets.all(20),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Total', style: AppStyles.inter17Bold),
                      Text(
                        'QAR ${widget.amount.toStringAsFixed(2)}',
                        style: AppStyles.inter20SemiBold
                            .copyWith(color: AppColors.purple),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class PayButton extends StatefulWidget {
  const PayButton({
    super.key,
    required this.currentMethod,
    required this.paymentCubit,
    required this.selectedCardToken,
    required this.matchId,
    required this.price,
  });

  final PaymentMethod? currentMethod;
  final PaymentCubit paymentCubit;
  final String? selectedCardToken;
  final int matchId;
  final num price;

  @override
  State<PayButton> createState() => _PayButtonState();
}

class _PayButtonState extends State<PayButton> {
  Future<PaymentConfiguration>? _googlePayConfig;
  Future<PaymentConfiguration>? _applePayConfig;

  @override
  void initState() {
    super.initState();
    _googlePayConfig = _loadGooglePayConfig();
    _applePayConfig = _loadApplePayConfig();
  }

  Future<PaymentConfiguration> _loadGooglePayConfig() async {
    final String configString = await rootBundle.loadString('assets/default_payment_profile_google_pay.json');
    return PaymentConfiguration.fromJsonString(configString);
  }

  Future<PaymentConfiguration> _loadApplePayConfig() async {
    final String configString = await rootBundle.loadString('assets/default_payment_profile_apple_pay.json');
    return PaymentConfiguration.fromJsonString(configString);
  }

    @override
  Widget build(BuildContext context) {
    final paymentItems = [
      PaymentItem(
        label: 'Total',
        amount: widget.price.toStringAsFixed(2),
        status: PaymentItemStatus.final_price,
      )
    ];
    return SizedBox(
      height: 75,
      width: 30,
      child: AnimatedSwitcher(
        duration: const Duration(milliseconds: 500),
        child: widget.currentMethod == PaymentMethod.googlePay
            ? FutureBuilder<PaymentConfiguration>(
                future: _googlePayConfig,
                builder: (context, snapshot) {
                  if (snapshot.hasData) {
                    return GooglePayButton(
                      paymentConfiguration: snapshot.data!,
                      paymentItems: paymentItems,
                      height: 75,
                      onError: (error) {
                        inspect(error);
                      },
                      childOnError: const Text('Button Error'),
                      type: GooglePayButtonType.buy,
                      margin: const EdgeInsets.only(top: 15.0),
                      onPaymentResult: (result) {
                        widget.paymentCubit.onNativePayPressed(
                            price: widget.price, provider: PayProvider.google_pay);
                      },
                      loadingIndicator: const Center(
                        child: CircularProgressIndicator(),
                      ),
                    );
                  }
                  return const Center(
                    child: CircularProgressIndicator(),
                  );
                },
              )
            : widget.currentMethod == PaymentMethod.applePay
                ? FutureBuilder<PaymentConfiguration>(
                    future: _applePayConfig,
                    builder: (context, snapshot) {
                      if (snapshot.hasData) {
                        return ApplePayButton(
                          paymentConfiguration: snapshot.data!,
                          paymentItems: paymentItems,
                          style: ApplePayButtonStyle.black,
                          type: ApplePayButtonType.buy,
                          margin: const EdgeInsets.only(top: 15.0),
                          onPaymentResult: (result) {
                            widget.paymentCubit.onNativePayPressed(
                                price: widget.price, provider: PayProvider.apple_pay);
                          },
                          loadingIndicator: const Center(
                            child: CircularProgressIndicator(),
                          ),
                        );
                      }
                      return const Center(
                        child: CircularProgressIndicator(),
                      );
                    },
                  )
                : YellowSubmitButton(
                    buttonText: 'Proceed to payment',
                    height: 75,
                    onPressed: () {
                      if (widget.currentMethod == null) {
                        EasyLoading.showError(
                            'A payment method must be selected');
                      }
                      if (widget.currentMethod == PaymentMethod.creditCard) {
                        Navigator.pushNamed(
                            context, RouteList.creditCardForm, arguments: {
                          'paymentCubit': context.read<PaymentCubit>()
                        });
                      } else if (widget.currentMethod == PaymentMethod.debitCard) {
                        widget.paymentCubit.paymentRequested(
                            matchId: widget.matchId,
                            paymentMethod: widget.currentMethod!);
                      } else if (widget.currentMethod ==
                          PaymentMethod.tokenization) {
                        widget.paymentCubit.paymentRequested(
                            matchId: widget.matchId,
                            paymentMethod: widget.currentMethod!,
                            sequenceType: SequenceType.recurring,
                            methodToken: widget.selectedCardToken);
                      } else if (widget.currentMethod == PaymentMethod.applePay) {
                        widget.paymentCubit.onNativePayPressed(
                            price: widget.price, provider: PayProvider.apple_pay);
                      }
                    },
                  ),
      ),
    );
  }
}

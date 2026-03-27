import 'package:flutter/material.dart';
import 'package:lets_play/common/components/yellow_banner/yellow_banner.dart';

class ClickableYellowBanner extends StatelessWidget {
  final String title ;
  final Function callback;

  const ClickableYellowBanner({super.key, required this.title, required this.callback});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: (){
        callback();
      },child: YellowBanner(title: title,),
    );
  }
}

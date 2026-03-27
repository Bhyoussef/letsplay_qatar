import 'package:flutter/material.dart';
import 'package:lets_play/common/components/MyNetworkImage.dart';
import 'package:lets_play/common/constants/app_constants.dart';
import 'package:lets_play/models/sport_category_model.dart';
import 'package:lets_play/routes/routes_list.dart';

class SportsPlayedList extends StatelessWidget {
  const SportsPlayedList({super.key, required this.sports});
  final List<SportCategoryModel> sports;
  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 100,
      child: ListView.builder(
          itemCount: sports.length,
          scrollDirection: Axis.horizontal,
          itemBuilder: (context, index) {
            var sport = sports[index];
            return GestureDetector(
              onTap: () {
                 Navigator.pushNamed(context, RouteList.sportFieldsScreen);
              },
              child: Container(
                margin: index == 0
                    ? const EdgeInsets.only(right: 16, left: 30)
                    : const EdgeInsets.only(right: 16),
                width: 60,
                decoration: const BoxDecoration(borderRadius: BorderRadius.all(Radius.circular(8))),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Container(
                      width: 50,
                      height: 50,
                      decoration: BoxDecoration(
                        color: AppColors.purple.withOpacity(0.1),
                        borderRadius: BorderRadius.circular(25),
                      ),
                      child: ClipOval(
                        child: MyNetworkImage(picPath: sport.icon, height: 50),
                      ),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      sport.nameEn!.toUpperCase(),
                      style: AppStyles.mont10Medium.withColor(Colors.black),
                      textAlign: TextAlign.center,
                    ),
                  ],
                ),
              ),
            );
          }),
    );
  }
}

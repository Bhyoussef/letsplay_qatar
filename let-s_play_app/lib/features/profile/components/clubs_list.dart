import 'package:flutter/material.dart';
import 'package:lets_play/common/components/MyNetworkImage.dart';
import 'package:lets_play/common/constants/app_constants.dart';
import 'package:lets_play/common/constants/assets_images.dart';
import 'package:lets_play/models/server/playground_model.dart';

class ClubsLIst extends StatelessWidget {
  const ClubsLIst({super.key, required this.clubs});
  final List<PlaygroundModel> clubs;
  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 140,
      child: ListView.builder(
          itemCount: clubs.length,
          scrollDirection: Axis.horizontal,
          itemBuilder: (context, index) {
            return GestureDetector(
              onTap: () {},
              child: Container(
                margin: index == 0
                    ? const EdgeInsets.only(right: 16, left: 30)
                    : const EdgeInsets.only(right: 16),
                width: 100,
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.start,
                  children: [
                    Container(
                      width: 80,
                      height: 80,
                      decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(color: AppColors.purple.withOpacity(0.3), width: 1),
                      ),
                      child: ClipRRect(
                        borderRadius: BorderRadius.circular(12),
                        child: MyNetworkImage(
                          picPath: clubs[index].image,
                          fallBackAssetPath: Assets.fieldImage,
                          height: 80,
                          width: 80,
                        ),
                      ),
                    ),
                    const SizedBox(
                      height: 8,
                    ),
                    Text(
                      'Doha Sports Park',
                      style: AppStyles.inter11w500.withColor(Colors.black),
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

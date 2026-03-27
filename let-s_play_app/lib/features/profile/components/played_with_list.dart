import 'package:flutter/material.dart';
import 'package:lets_play/common/components/MyNetworkImage.dart';
import 'package:lets_play/common/constants/app_constants.dart';
import 'package:lets_play/common/constants/assets_images.dart';
import 'package:lets_play/features/pick_teams/models/player_model.dart';

class PlayedWithList extends StatelessWidget {
  const PlayedWithList({super.key, required this.frequentPlayers});
  final List<PlayerModel> frequentPlayers;
  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 90,
      child: ListView.builder(
          itemCount: frequentPlayers.length,
          scrollDirection: Axis.horizontal,
          itemBuilder: (context, index) {
            return GestureDetector(
              onTap: () {},
              child: Container(
                margin: index == 0
                    ? const EdgeInsets.only(right: 16, left: 30)
                    : const EdgeInsets.only(right: 16),
                width: 60,
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Container(
                      width: 50,
                      height: 50,
                      decoration: BoxDecoration(
                        shape: BoxShape.circle,
                        border: Border.all(color: AppColors.purple, width: 2),
                      ),
                      child: ClipOval(
                        child: MyNetworkImage(
                          picPath: frequentPlayers[index].avatar,
                          fallBackAssetPath: Assets.emoji,
                          height: 46,
                          width: 46,
                        ),
                      ),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      _getFirstName(frequentPlayers[index].firstName),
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

  String _getFirstName(String fullName) {
    // Extract first name or truncate if too long
    List<String> names = fullName.split(' ');
    String firstName = names.isNotEmpty ? names[0] : fullName;
    return firstName.length > 8 ? firstName.substring(0, 8) : firstName;
  }
}

import 'package:flutter/material.dart';
import 'package:lets_play/common/constants/app_constants.dart';
import 'package:lets_play/common/extensions/dateTime_extensions.dart';
import 'package:lets_play/models/server/match_model.dart';
import 'package:lets_play/routes/routes_list.dart';

class PlayedMatchesList extends StatelessWidget {
  const PlayedMatchesList({super.key, required this.matches});
  final List<MatchModel> matches;
  @override
  Widget build(BuildContext context) {
    return SizedBox(
        height: 120,
        child: ListView.builder(
            itemCount: matches.length,
            scrollDirection: Axis.horizontal,
            itemBuilder: (context, index) {
              final match = matches[index];
              // return const SizedBox.shrink();
              return GestureDetector(
                onTap: () {
                  Navigator.pushNamed(context, RouteList.matchDetailsScreen,
                      arguments: {'matchId': match.id});
                },
                child: Container(
                  margin: index == 0
                      ? const EdgeInsets.only(right: 12, left: 20)
                      : const EdgeInsets.only(right: 12),
                  width: 290,
                  decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: const BorderRadius.all(Radius.circular(8)),
                      border: Border.all(color: AppColors.purple, width: 1)),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Sport type and date/time
                      Padding(
                        padding: const EdgeInsets.all(16),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              match.sportCat?.nameEn?.toUpperCase() ?? 'PADEL',
                              style: AppStyles.inter13Bold.withColor(Colors.black),
                            ),
                            const SizedBox(height: 4),
                            Text(
                              '${match.startDate!.toDayWeekdayMonthAbrDayFormatted()} | ${match.startDate!.toDefaultTimeHMFormatted()}',
                              style: AppStyles.inter11w500.withColor(Colors.grey[600]!),
                            ),
                          ],
                        ),
                      ),
                      // Score section
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                        decoration: BoxDecoration(
                          color: AppColors.purple.withOpacity(0.1),
                          borderRadius: const BorderRadius.only(
                            bottomLeft: Radius.circular(8),
                            bottomRight: Radius.circular(8),
                          ),
                        ),
                        child: Row(
                          children: [
                            // Team 1
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    'Mahmoud... Fisal',
                                    style: AppStyles.inter12Bold.withColor(Colors.black),
                                    overflow: TextOverflow.ellipsis,
                                  ),
                                  const SizedBox(height: 4),
                                  Row(
                                    children: [
                                      _scoreBox('6', true),
                                      const SizedBox(width: 4),
                                      _scoreBox('4', false),
                                      const SizedBox(width: 4),
                                      _scoreBox('6', true),
                                    ],
                                  ),
                                ],
                              ),
                            ),
                            // VS
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8),
                              child: Text(
                                'VS',
                                style: AppStyles.inter10w500.withColor(AppColors.purple),
                              ),
                            ),
                            // Team 2
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.end,
                                children: [
                                  Text(
                                    'Zein Rashed',
                                    style: AppStyles.inter12Bold.withColor(Colors.black),
                                    overflow: TextOverflow.ellipsis,
                                  ),
                                  const SizedBox(height: 4),
                                  Row(
                                    mainAxisAlignment: MainAxisAlignment.end,
                                    children: [
                                      _scoreBox('3', false),
                                      const SizedBox(width: 4),
                                      _scoreBox('6', true),
                                      const SizedBox(width: 4),
                                      _scoreBox('2', false),
                                    ],
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              );
            }));
  }

  Widget _scoreBox(String score, bool isWin) {
    return Container(
      width: 24,
      height: 24,
      decoration: BoxDecoration(
        color: isWin ? AppColors.purple : Colors.transparent,
        border: Border.all(color: AppColors.purple, width: 1),
        borderRadius: BorderRadius.circular(4),
      ),
      child: Center(
        child: Text(
          score,
          style: AppStyles.inter12Bold.withColor(
            isWin ? Colors.white : AppColors.purple,
          ),
        ),
      ),
    );
  }

  Widget paddelFilledField(String letter, String name) {
    return Column(
      children: [
        Container(
            height: 30,
            width: 30,
            margin: const EdgeInsets.symmetric(horizontal: 16),
            decoration: BoxDecoration(
                borderRadius: const BorderRadius.all(Radius.circular(15)), color: AppColors.purple),
            child: Center(
              child: Text(letter, style: AppStyles.inter15w500.withColor(Colors.white)),
            )),
        const SizedBox(
          height: 4,
        ),
        Text(name, style: AppStyles.mont12SemiBold.withColor(Colors.black))
      ],
    );
  }
}

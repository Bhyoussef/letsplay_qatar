import 'package:flutter/material.dart';
import 'package:lets_play/common/components/MyNetworkImage.dart';
import 'package:lets_play/common/constants/app_constants.dart';
import 'package:lets_play/common/extensions/dateTime_extensions.dart';
import 'package:lets_play/common/extensions/string_extensions.dart';
import 'package:lets_play/models/server/match_model.dart';
import 'package:lets_play/routes/routes_list.dart';

class PublicMatchCardWidget extends StatelessWidget {
  const PublicMatchCardWidget({
    super.key,
    required this.match,
  });

  final MatchModel match;

  @override
  Widget build(BuildContext context) {
    final filledSpots = match.position.where((player) => player != null).length;
    final totalSpots = match.position.length;
    final availableSpots = totalSpots - filledSpots;

    return GestureDetector(
      onTap: () {
        Navigator.pushNamed(context, RouteList.matchDetailsScreen,
            arguments: {'matchId': match.id});
      },
      child: Container(
        margin: const EdgeInsets.symmetric(vertical: 10),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(12),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.1),
              blurRadius: 4,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Header with sport type and status
            Padding(
              padding: const EdgeInsets.all(12),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Row(
                    children: [
                      Container(
                        height: 32,
                        width: 32,
                        decoration: BoxDecoration(
                          color: const Color(0xFFD9EAFF),
                          borderRadius: BorderRadius.circular(16),
                        ),
                        child: Padding(
                          padding: const EdgeInsets.all(6.0),
                          child: ClipOval(
                            child:
                                MyNetworkImage(picPath: match.sportCat!.icon!),
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Text(
                        match.sportCat!.nameEn!.toUpperCase(),
                        style: AppStyles.inter17w500.withColor(Colors.black),
                      ),
                    ],
                  ),
                  Container(
                    padding:
                        const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                    decoration: BoxDecoration(
                      color: AppColors.yellow,
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: Text(
                      'Court Booked',
                      style: AppStyles.inter12w500.withColor(Colors.black),
                    ),
                  ),
                ],
              ),
            ),

            // Players section
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 12),
              child: Row(
                children: [
                  // Show first player or placeholder
                  Container(
                    width: 40,
                    height: 40,
                    decoration: BoxDecoration(
                      color: Colors.grey[300],
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child:
                        filledSpots > 0 && match.position.first?.avatar != null
                            ? ClipOval(
                                child: MyNetworkImage(
                                    picPath: match.position.first!.avatar!),
                              )
                            : const Icon(Icons.person,
                                size: 20, color: Colors.grey),
                  ),
                  const SizedBox(width: 8),

                  // Player count and available spots
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          filledSpots > 0 &&
                                  match.position.first?.firstName != null
                              ? '${match.position.first!.firstName} ${match.position.first!.lastName}'
                              : '$filledSpots Players',
                          style: AppStyles.inter13w500.withColor(Colors.black),
                        ),
                        const SizedBox(height: 4),
                        Row(
                          children: [
                            if (filledSpots > 0) ...[
                              _buildSpotIndicator('$filledSpots', 'Joined'),
                              const SizedBox(width: 8),
                            ],
                            _buildSpotIndicator('$availableSpots', 'Available'),
                            const SizedBox(width: 8),
                            _buildSpotIndicator('$totalSpots', 'Total'),
                          ],
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 12),

            // Date, time, and location
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 12),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    '${match.startDate!.toDayWeekdayMonthAbrDayFormatted()} | ${match.startDate!.toDefaultTimeHMFormatted()}',
                    style: AppStyles.inter13Bold.withColor(Colors.black),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    '${match.fromUserDistance!.toInt()}km - ${match.pgNameEn!.capitalize}',
                    style: AppStyles.inter13w500.withColor(AppColors.purple),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 12),

            // Price and duration button
            Container(
              width: double.infinity,
              padding: const EdgeInsets.symmetric(vertical: 12),
              decoration: BoxDecoration(
                color: AppColors.yellow,
                borderRadius: const BorderRadius.only(
                  bottomLeft: Radius.circular(12),
                  bottomRight: Radius.circular(12),
                ),
              ),
              child: Center(
                child: Text(
                  'QAR ${match.price} - ${match.duration} min',
                  style: AppStyles.inter18Bold.withColor(Colors.black),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSpotIndicator(String number, String label) {
    return Row(
      children: [
        Container(
          width: 20,
          height: 20,
          decoration: BoxDecoration(
            color: AppColors.purple,
            borderRadius: BorderRadius.circular(10),
          ),
          child: Center(
            child: Text(
              number,
              style: const TextStyle(
                color: Colors.white,
                fontSize: 10,
                fontWeight: FontWeight.bold,
              ),
            ),
          ),
        ),
        const SizedBox(width: 4),
        Text(
          label,
          style: AppStyles.inter11w500.withColor(Colors.grey[600]!),
        ),
      ],
    );
  }
}

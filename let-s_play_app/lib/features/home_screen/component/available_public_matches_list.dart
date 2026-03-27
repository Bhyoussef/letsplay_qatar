import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:lets_play/common/constants/app_constants.dart';
import 'package:lets_play/common/extensions/dateTime_extensions.dart';
import 'package:lets_play/common/extensions/string_extensions.dart';
import 'package:lets_play/features/home_screen/cubit/home_cubit.dart';
import 'package:lets_play/routes/routes_list.dart';

class AvailablePublicMatchesList extends StatelessWidget {
  const AvailablePublicMatchesList({super.key});

  @override
  Widget build(BuildContext context) {
    return BlocBuilder<HomeCubit, HomeState>(
      builder: (context, state) {
        final matches = state.availableMatches ?? [];
        print('🎯 Available matches count: ${matches.length}');

        if (matches.isEmpty) {
          return const SizedBox(
            height: 200,
            child: Center(
              child: Text('No available matches'),
            ),
          );
        }

        return SizedBox(
          height: 400,
          child: ListView.builder(
            itemCount: matches.length,
            scrollDirection: Axis.horizontal,
            itemBuilder: (context, index) {
              final match = matches[index];
              print('🎯 Building match card: ${match.id}');

              return GestureDetector(
                onTap: () {
                  Navigator.pushNamed(context, RouteList.matchDetailsScreen,
                      arguments: {'matchId': match.id});
                },
                child: Container(
                  margin: index == 0
                      ? const EdgeInsets.only(right: 12, left: 20)
                      : const EdgeInsets.only(right: 12),
                  width: 320,
                  decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: const BorderRadius.all(Radius.circular(12)),
                      border: Border.all(color: AppColors.grey, width: 1),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withOpacity(0.1),
                          blurRadius: 8,
                          offset: const Offset(0, 2),
                        ),
                      ]),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Header Section with Sport and Status
                      Padding(
                        padding: const EdgeInsets.all(16),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Row(
                                  children: [
                                    Container(
                                      height: 32,
                                      width: 32,
                                      decoration: const BoxDecoration(
                                          color: Color(0xFFF3F5F7),
                                          borderRadius: BorderRadius.all(
                                              Radius.circular(16))),
                                      child: Padding(
                                        padding: const EdgeInsets.all(6.0),
                                        child: ClipOval(
                                          child: Image.asset(
                                            _getSportIconPath(match
                                                    .sportCat?.nameEn
                                                    ?.toLowerCase() ??
                                                ''),
                                            width: 20,
                                            height: 20,
                                            errorBuilder:
                                                (context, error, stackTrace) {
                                              return Icon(Icons.sports_tennis,
                                                  size: 16,
                                                  color: AppColors.purple);
                                            },
                                          ),
                                        ),
                                      ),
                                    ),
                                    const SizedBox(width: 8),
                                    Text(
                                        match.sportCat?.nameEn?.toUpperCase() ??
                                            'SPORT',
                                        style: AppStyles.inter13Bold
                                            .withColor(Colors.black)),
                                  ],
                                ),
                                Container(
                                  padding: const EdgeInsets.symmetric(
                                      horizontal: 12, vertical: 6),
                                  decoration: BoxDecoration(
                                    color: AppColors.yellow,
                                    borderRadius: BorderRadius.circular(16),
                                  ),
                                  child: Text(
                                    'Court Booked',
                                    style: AppStyles.inter11w500
                                        .withColor(Colors.black),
                                  ),
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),

                      // Players Section
                      Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 16),
                        child: _buildPlayersSection(match),
                      ),

                      const SizedBox(height: 12),

                      // Date and Time
                      Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 16),
                        child: Text(
                            '${match.startDate?.toDayWeekdayMonthAbrDayFormatted() ?? 'Tuesday 13'} | ${match.startDate?.toDefaultTimeHMFormatted() ?? '07:30 PM'}',
                            style:
                                AppStyles.inter14w500.withColor(Colors.black)),
                      ),

                      const SizedBox(height: 8),

                      // Location
                      Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 16),
                        child: Text(
                            '${match.fromUserDistance?.toInt() ?? 6}km - ${match.pgNameEn?.capitalize ?? 'Padel Qatar Aspire Zone'}',
                            style: AppStyles.inter13w500
                                .withColor(AppColors.purple)),
                      ),

                      const SizedBox(height: 12),

                      // Price and Duration Bar
                      Container(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 16, vertical: 12),
                        decoration: BoxDecoration(
                            color: AppColors.yellow,
                            borderRadius: const BorderRadius.only(
                                bottomRight: Radius.circular(12),
                                bottomLeft: Radius.circular(12))),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Text(
                              'QAR ${match.price?.toString() ?? '65'}',
                              style:
                                  AppStyles.inter15Bold.withColor(Colors.black),
                            ),
                            const SizedBox(width: 8),
                            Text(
                              '- ${match.duration ?? 90} min',
                              style:
                                  AppStyles.inter13w500.withColor(Colors.black),
                            ),
                          ],
                        ),
                      )
                    ],
                  ),
                ),
              );
            },
          ),
        );
      },
    );
  }

  Widget _buildPlayersSection(dynamic match) {
    if (match.sportCat?.nameEn?.toLowerCase() == 'football') {
      return Row(
        children: [
          // Stacked avatars for football
          SizedBox(
            width: 60,
            height: 40,
            child: Stack(
              children: List.generate(4, (index) {
                return Positioned(
                  left: (index * 10).toDouble(),
                  child: Container(
                    height: 32,
                    width: 32,
                    decoration: BoxDecoration(
                      color: Colors.grey[300],
                      borderRadius: BorderRadius.circular(16),
                      border: Border.all(color: Colors.white, width: 2),
                      image: const DecorationImage(
                        image: AssetImage('assets/images/player_avatar.png'),
                        fit: BoxFit.cover,
                      ),
                    ),
                  ),
                );
              }),
            ),
          ),
          const SizedBox(width: 8),
          // "4 Players" text
          Text(
            '4 Players',
            style: AppStyles.inter13w500.withColor(Colors.black),
          ),
          const Spacer(),
          // Available slots with numbers
          ...List.generate(
              2,
              (index) => Padding(
                    padding: const EdgeInsets.only(left: 8),
                    child: Column(
                      children: [
                        Container(
                          height: 32,
                          width: 32,
                          decoration: BoxDecoration(
                            border:
                                Border.all(color: AppColors.purple, width: 1),
                            borderRadius: BorderRadius.circular(16),
                          ),
                          child: Center(
                            child: Text(
                              (index == 0 ? '1' : '5').toString(),
                              style: AppStyles.inter13w500
                                  .withColor(AppColors.purple),
                            ),
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          'Available',
                          style: AppStyles.inter9w300.withColor(Colors.black),
                        ),
                      ],
                    ),
                  )),
        ],
      );
    } else {
      // Padel style (and other sports)
      return Row(
        children: [
          // Single player with avatar
          Column(
            children: [
              Container(
                height: 40,
                width: 40,
                decoration: BoxDecoration(
                  color: Colors.grey[300],
                  borderRadius: BorderRadius.circular(20),
                  image: const DecorationImage(
                    image: AssetImage('assets/images/player_avatar.png'),
                    fit: BoxFit.cover,
                  ),
                ),
              ),
              const SizedBox(height: 4),
              Text(
                'Ahmed Yousef',
                style: AppStyles.inter9w300.withColor(Colors.black),
              ),
            ],
          ),
          const SizedBox(width: 16),
          // Available slots with + icon
          ...List.generate(
              3,
              (index) => Padding(
                    padding: const EdgeInsets.only(left: 8),
                    child: Column(
                      children: [
                        Container(
                          height: 40,
                          width: 40,
                          decoration: BoxDecoration(
                            border:
                                Border.all(color: AppColors.purple, width: 1),
                            borderRadius: BorderRadius.circular(20),
                          ),
                          child: Icon(
                            Icons.add,
                            color: AppColors.purple,
                            size: 20,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          'Available',
                          style: AppStyles.inter9w300.withColor(Colors.black),
                        ),
                      ],
                    ),
                  )),
        ],
      );
    }
  }

  String _getSportIconPath(String sportName) {
    final Map<String, String> sportIcons = {
      'football': 'assets/images/football.png',
      'basketball': 'assets/images/basketball.png',
      'tennis': 'assets/images/tennis.png',
      'volleyball': 'assets/images/volleyball.png',
      'swimming':
          'assets/images/badminton.png', // Use badminton as fallback for swimming
      'squash': 'assets/images/squash.png',
      'padel': 'assets/images/padel.png',
    };

    return sportIcons[sportName] ??
        'assets/images/football.png'; // Default fallback
  }
}

import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:lets_play/features/Loading/loading_screen.dart';
import 'package:lets_play/features/my_booking_screen/cubit/pending_booking_cubit.dart';
import 'package:percent_indicator/linear_percent_indicator.dart';

import '../../../common/constants/app_constants.dart';
import '../../../models/mainStatus.dart';
import '../../../routes/routes_list.dart';
import '../../../services/date_time_service.dart';
import '../../../services/kiwi_container.dart';
import '../components/map_image.dart';

class PendingBooking extends StatelessWidget {
  const PendingBooking({super.key});

  @override
  Widget build(BuildContext context) {
    // TODO: Implement build
    return BlocBuilder<PendingBookingCubit, PendingBookingState>(
        builder: (context, state) {
          if (state.mainStatus == MainStatus.loaded) {
            return ListView.builder(
              padding: const EdgeInsets.only(bottom: 32),
              itemCount: state.pendingMatches?.length,
              scrollDirection: Axis.vertical,
              shrinkWrap: true,
              itemBuilder: (context, index) {
                final booking = state.pendingMatches?[index];
                return GestureDetector(
                  onTap: () {
                    Navigator.pushNamed(context, RouteList.matchDetailsScreen, arguments: {
                      "matchId" : booking?.id
                    });
                  },
                  child: Container(
                    margin: const EdgeInsets.only(top: 12),
                    padding: const EdgeInsets.all(20),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(12),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.grey.withOpacity(0.1),
                          spreadRadius: 1,
                          blurRadius: 4,
                          offset: const Offset(0, 2),
                        ),
                      ],
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    "${container.resolve<DateTimeService>().formatDate("${booking?.startDate}", "EEEE dd MMM HH:mm")} - ${container.resolve<DateTimeService>().formatDate("${booking?.endDate}", "HH:mm")}",
                                    style: AppStyles.sf17Bold,
                                  ),
                                  const SizedBox(height: 8),
                                  Text(
                                    "${booking?.enName}",
                                    style: AppStyles.sf14W500,
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    "${booking?.category.enName}",
                                    style: AppStyles.sf14W500,
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    "Padel In Aspire",
                                    style: AppStyles.sf14W500.withColor(AppColors.greyText),
                                  ),
                                ],
                              ),
                            ),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                              decoration: BoxDecoration(
                                color: AppColors.yellow,
                                borderRadius: BorderRadius.circular(10),
                              ),
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Text(
                                    "${booking?.duration ?? 90}",
                                    style: AppStyles.sf15Bold,
                                  ),
                                  const Text(
                                    "min",
                                    style: AppStyles.inter12Bold,
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 16),
                        const Divider(height: 1),
                        const SizedBox(height: 16),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Expanded(
                              child: Row(
                                children: [
                                  Expanded(
                                    child: LinearPercentIndicator(
                                      padding: EdgeInsets.zero,
                                      animation: false,
                                      lineHeight: 8.0,
                                      animationDuration: 2000,
                                      percent: (booking?.count ?? 0) / (booking?.maxPlayer ?? 1),
                                      barRadius: const Radius.circular(4),
                                      progressColor: AppColors.yellow,
                                      backgroundColor: AppColors.purple.withOpacity(0.3),
                                    ),
                                  ),
                                  const SizedBox(width: 12),
                                  Text(
                                    '${booking?.count ?? 0}/${booking?.maxPlayer ?? 0} Payed',
                                    style: AppStyles.inter15Bold.withColor(AppColors.purple),
                                  ),
                                ],
                              ),
                            ),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                              decoration: BoxDecoration(
                                color: AppColors.purple.withOpacity(0.1),
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(
                                    Icons.access_time,
                                    color: AppColors.purple,
                                    size: 16,
                                  ),
                                  const SizedBox(width: 4),
                                  Text(
                                    booking?.expirationTime ?? '48:22',
                                    style: AppStyles.inter13Bold.withColor(AppColors.purple),
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 16),
                        MapImage(latitude: booking?.latitude ?? 0.0, longitude: booking?.longitude ?? 0.0),
                      ],
                    ),
                  ),
                );
              },
            );
          }
          return const LoadingScreen();
        });
  }

}

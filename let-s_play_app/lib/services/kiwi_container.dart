import 'package:kiwi/kiwi.dart';
import 'package:lets_play/services/date_time_service.dart';
import 'package:pusher_channels_flutter/pusher_channels_flutter.dart';

KiwiContainer container = KiwiContainer();

void setupKiwiContainer() {
  container.registerSingleton((KiwiContainer container) => DateTimeService());
  container.registerSingleton(
      (KiwiContainer container) => PusherChannelsFlutter.getInstance());
}

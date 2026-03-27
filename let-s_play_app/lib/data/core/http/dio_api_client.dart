import 'package:dio/dio.dart';
import 'package:pretty_dio_logger/pretty_dio_logger.dart';
import 'package:lets_play/common/constants/storage_contants.dart';
import 'package:lets_play/main.dart';
import 'api_constants.dart';

class DioClient {
  static final DioClient _singleton = DioClient._internal();
  late Dio instance;

  factory DioClient() {
    return _singleton;
  }

  DioClient._internal() {
    BaseOptions options = BaseOptions(
      baseUrl: ApiConstants.baseUrl,
      connectTimeout: const Duration(seconds: 30),
      receiveTimeout: const Duration(seconds: 30),
    );

    instance = Dio();
    instance.options = options;
    instance.interceptors.add(PrettyDioLogger());
    instance.interceptors.add(InterceptorsWrapper(
      onRequest: (RequestOptions options,
          RequestInterceptorHandler requestInterceptorHandler) async {
        final token = userBox.get(StorageConstants.userToken);
        options.headers['Accept'] = 'application/json';
        options.headers['Content-Type'] = 'application/json';
        if (token != null) {
          options.headers['Authorization'] = 'Bearer $token';
        }
        return requestInterceptorHandler.next(options);
      },
      onResponse: (Response response,
          ResponseInterceptorHandler responseInterceptorHandler) {
        return responseInterceptorHandler.next(response);
      },
      onError:
          (DioException e, ErrorInterceptorHandler errorInterceptorHandler) async {
        return errorInterceptorHandler.next(e);
      },
    ));
  }
}

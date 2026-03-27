import 'package:dartz/dartz.dart';
import 'package:dio/dio.dart';
import '../../main.dart';
import '../core/errors/failures.dart';
import '../../features/search_screen/models/search_model.dart';

class SearchService {
  static Future<Either<Failure, SearchModel>> search({
    required String searchTerm,
  }) async {
    try {
      Response response = await myDio.instance.post('search', data: {
        "search": searchTerm,
      });
      
      if (response.statusCode == 200) {
        final searchModel = SearchModel.fromJson(response.data);
        return Right(searchModel);
      } else {
        return Left(ServerFailure());
      }
    } catch (e) {
      return Left(ServerFailure());
    }
  }
}

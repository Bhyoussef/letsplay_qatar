import 'package:bloc/bloc.dart';
import 'package:dartz/dartz.dart';
import 'package:equatable/equatable.dart';
import 'package:lets_play/features/search_screen/models/search_model.dart';
import 'package:lets_play/data/core/errors/failures.dart';
import 'package:lets_play/data/services/search_service.dart';
import '../../../models/mainStatus.dart';

part 'search_state.dart';

class SearchCubit extends Cubit<SearchState> {
  SearchCubit() : super(SearchState.initial());

  Future<void> getSearchResults(String value) async {
    emit(state.copyWith(mainStatus: MainStatus.loading));
    
    final Either<Failure, SearchModel> response = await SearchService.search(
      searchTerm: value
    );

    emit(response.fold(
      (Failure failure) => state.copyWith(mainStatus: MainStatus.failure),
      (SearchModel searchResults) => state.copyWith(
        searchResults: searchResults,
        mainStatus: MainStatus.loaded
      )
    ));
  }
}

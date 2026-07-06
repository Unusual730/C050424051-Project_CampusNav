import '../models/navigation_route_model.dart';
import '../models/change_log_model.dart';
import '../services/api_service.dart';
import '../../core/constants/api_constants.dart';

class NavigationRepository {
  final ApiService _api;

  NavigationRepository(this._api);

  Future<List<StartPointModel>> getStartPoints() async {
    final data = await _api.get(ApiConstants.navigationStartPoints);
    final list = data['data'] as List<dynamic>? ?? [];
    return list.map((s) => StartPointModel.fromJson(s)).toList();
  }

  Future<NavigationRouteModel> getRoute({
    required String fromNode,
    required int toRoom,
  }) async {
    final data = await _api.get(ApiConstants.navigationRoute, queryParams: {
      'from_node': fromNode,
      'to_room': toRoom.toString(),
    });
    // Backend returns route fields at top level (not nested under 'data')
    return NavigationRouteModel.fromJson(data);
  }

  Future<List<ChangeLogModel>> getChangeLogs({int page = 1}) async {
    final data = await _api.get(ApiConstants.adminChangeLogs,
        queryParams: {'page': page.toString()});
    final raw = data['data'] as Map<String, dynamic>?;
    final list = raw?['data'] as List<dynamic>? ?? [];
    return list.map((c) => ChangeLogModel.fromJson(c)).toList();
  }
}

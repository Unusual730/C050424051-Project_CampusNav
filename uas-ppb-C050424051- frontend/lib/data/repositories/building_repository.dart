import '../models/building_model.dart';
import '../models/floor_model.dart';
import '../services/api_service.dart';
import '../../core/constants/api_constants.dart';

class BuildingRepository {
  final ApiService _api;

  BuildingRepository(this._api);

  Future<List<BuildingModel>> getBuildings() async {
    final data = await _api.get(ApiConstants.buildings);
    final list = data['data'] as List<dynamic>? ?? [];
    return list.map((b) => BuildingModel.fromJson(b)).toList();
  }

  Future<List<FloorModel>> getBuildingFloors(int buildingId) async {
    final data = await _api.get(ApiConstants.buildingFloors(buildingId));
    final list = data['data'] as List<dynamic>? ?? [];
    return list.map((f) => FloorModel.fromJson(f)).toList();
  }

  Future<FloorModel> getFloorById(int floorId) async {
    final data = await _api.get(ApiConstants.floorById(floorId));
    return FloorModel.fromJson(data['data'] as Map<String, dynamic>);
  }
}

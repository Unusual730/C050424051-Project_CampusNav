import '../models/room_model.dart';
import '../models/schedule_model.dart';
import '../services/api_service.dart';
import '../../core/constants/api_constants.dart';

class RoomRepository {
  final ApiService _api;

  RoomRepository(this._api);

  // GET /api/rooms/search → { "success": true, "data": [...], "meta": {...} }
  // NOTE: 'data' is a direct List, NOT a paginated Map.
  Future<List<RoomModel>> searchRooms({
    String? q,
    String? gedung,
    String? lantai,
    String? tipe,
    String? kapasitas,
    String? status,
    int page = 1,
  }) async {
    final data = await _api.get(ApiConstants.roomsSearch, queryParams: {
      if (q != null && q.isNotEmpty) 'q': q,
      if (gedung != null && gedung.isNotEmpty) 'gedung': gedung,
      if (lantai != null && lantai.isNotEmpty) 'lantai': lantai,
      if (tipe != null && tipe.isNotEmpty) 'tipe': tipe,
      if (kapasitas != null && kapasitas.isNotEmpty) 'kapasitas': kapasitas,
      if (status != null && status.isNotEmpty) 'status': status,
      'page': page.toString(),
    });
    final list = data['data'] as List<dynamic>? ?? [];
    return list.map((r) => RoomModel.fromJson(r as Map<String, dynamic>)).toList();
  }

  Future<RoomModel> getRoomDetail(int id) async {
    final data = await _api.get(ApiConstants.roomDetail(id));
    return RoomModel.fromJson(data['data'] as Map<String, dynamic>);
  }

  Future<Map<String, dynamic>> getRoomStatus(int id) async {
    return _api.get(ApiConstants.roomStatus(id));
  }

  Future<List<ScheduleModel>> getRoomSchedule(int id, {String? hari}) async {
    final params = <String, dynamic>{};
    if (hari != null) params['hari'] = hari;
    final data = await _api.get(ApiConstants.roomSchedule(id),
        queryParams: params);
    final list = data['data'] as List<dynamic>? ?? [];
    return list.map((s) => ScheduleModel.fromJson(s as Map<String, dynamic>)).toList();
  }

  // GET /api/admin/rooms → { "data": { "data": [...], ...laravel paginator... } }
  // NOTE: admin endpoint uses Laravel paginator, so data is nested one level deeper.
  Future<List<RoomModel>> getAdminRooms({String? gedung, String? status}) async {
    final params = <String, dynamic>{};
    if (gedung != null && gedung.isNotEmpty) params['gedung'] = gedung;
    if (status != null && status.isNotEmpty) params['status'] = status;
    final data = await _api.get(ApiConstants.adminRooms, queryParams: params);
    final paginated = data['data'] as Map<String, dynamic>?;
    final list = paginated?['data'] as List<dynamic>? ?? [];
    return list.map((r) => RoomModel.fromJson(r as Map<String, dynamic>)).toList();
  }

  Future<RoomModel> createRoom(Map<String, dynamic> body) async {
    final data = await _api.post(ApiConstants.adminRooms, body);
    return RoomModel.fromJson(data['data'] as Map<String, dynamic>);
  }

  Future<RoomModel> updateRoom(int id, Map<String, dynamic> body) async {
    final data = await _api.put(ApiConstants.adminRoomById(id), body);
    return RoomModel.fromJson(data['data'] as Map<String, dynamic>);
  }

  Future<void> deleteRoom(int id) async {
    await _api.delete(ApiConstants.adminRoomById(id));
  }

  Future<void> updateRoomStatus(int id, String status, {String? alasan}) async {
    final body = <String, dynamic>{'status': status};
    if (alasan != null) body['alasan_status'] = alasan;
    await _api.patch(ApiConstants.adminRoomStatus(id), body);
  }

  Future<ScheduleModel> createSchedule(Map<String, dynamic> body) async {
    final data = await _api.post(ApiConstants.adminSchedules, body);
    return ScheduleModel.fromJson(data['data'] as Map<String, dynamic>);
  }

  Future<ScheduleModel> updateSchedule(int id, Map<String, dynamic> body) async {
    final data = await _api.put(ApiConstants.adminScheduleById(id), body);
    return ScheduleModel.fromJson(data['data'] as Map<String, dynamic>);
  }

  Future<void> deleteSchedule(int id) async {
    await _api.delete(ApiConstants.adminScheduleById(id));
  }
}

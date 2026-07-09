class ApiConstants {
  // ======================================================
  // GANTI BASE URL SESUAI SITUASI:
  //
  // [A] Android Emulator:
  //     'http://10.0.2.2:8000/api'
  //
  // [B] Device fisik via hotspot HP:
  //     Cek IP laptop: cmd → ipconfig → Wi-Fi → IPv4 Address
  //     Sekarang aktif: 10.82.103.149 (IP laptop di jaringan saat ini)
  //
  // [C] Chrome/web (dijalankan di laptop yang sama dengan server):
  //     'http://127.0.0.1:8000/api'  ← dipakai sekarang, tidak berubah
  //     walau ganti jaringan, karena Chrome & server ada di mesin yang sama.
  //
  // Jalankan server: php artisan serve --host=0.0.0.0 --port=8000
  // ======================================================
  static const String baseUrl = 'http://127.0.0.1:8000/api';

  // Buildings & Floors
  static const String buildings = '/buildings';
  static String buildingFloors(int id) => '/buildings/$id/floors';
  static String floorById(int id) => '/floors/$id';

  // Rooms
  static const String roomsSearch = '/rooms/search';
  static String roomDetail(int id) => '/rooms/$id';
  static String roomStatus(int id) => '/rooms/$id/status';
  static String roomSchedule(int id) => '/rooms/$id/schedule';

  // Navigation
  static const String navigationStartPoints = '/navigation/start-points';
  static const String navigationRoute = '/navigation/route';

  // Admin Auth
  static const String adminLogin = '/admin/login';
  static const String adminLogout = '/admin/logout';
  static const String adminMe = '/admin/me';

  // Admin Rooms
  static const String adminRooms = '/admin/rooms';
  static String adminRoomById(int id) => '/admin/rooms/$id';
  static String adminRoomStatus(int id) => '/admin/rooms/$id/status';
  static String adminFloorUploadDenah(int floorId) =>
      '/admin/floors/$floorId/upload-denah';

  // Admin Schedules
  static const String adminSchedules = '/admin/schedules';
  static String adminScheduleById(int id) => '/admin/schedules/$id';

  // Admin Change Logs
  static const String adminChangeLogs = '/admin/change-logs';
}

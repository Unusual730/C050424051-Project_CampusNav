import 'facility_model.dart';

class RoomModel {
  final int id;
  final int floorId;
  final String kodeRuangan;
  final String nama;
  final String tipe;
  final int kapasitas;
  final String status;
  final String? alasanStatus;
  final String? warnaBadge;
  final double? posisiX;
  final double? posisiY;
  final String? foto;
  final List<FacilityModel> facilities;

  // Joined from floor & building
  final String? namaGedung;
  final String? kodeGedung;
  final int? nomorLantai;
  final String? labelLantai;
  final int? buildingId;

  RoomModel({
    required this.id,
    required this.floorId,
    required this.kodeRuangan,
    required this.nama,
    required this.tipe,
    required this.kapasitas,
    required this.status,
    this.alasanStatus,
    this.warnaBadge,
    this.posisiX,
    this.posisiY,
    this.foto,
    this.facilities = const [],
    this.namaGedung,
    this.kodeGedung,
    this.nomorLantai,
    this.labelLantai,
    this.buildingId,
  });

  factory RoomModel.fromJson(Map<String, dynamic> json) {
    final floorJson = json['floor'] as Map<String, dynamic>?;

    // Search API returns 'gedung' as separate top-level key.
    // Detail & admin API returns building nested inside floor as 'building'.
    final gedungJson = (json['gedung'] as Map<String, dynamic>?) ??
        (floorJson?['building'] as Map<String, dynamic>?);

    // Search API returns 'fasilitas' as List<String> (max 5 items).
    // Detail & admin API returns 'facilities' as List<{id, room_id, nama_fasilitas}>.
    List<FacilityModel> facilities = [];
    final facilitiesRaw = json['facilities'] as List<dynamic>?;
    final fasilitasRaw = json['fasilitas'] as List<dynamic>?;
    if (facilitiesRaw != null) {
      facilities = facilitiesRaw
          .map((f) => FacilityModel.fromJson(f as Map<String, dynamic>))
          .toList();
    } else if (fasilitasRaw != null) {
      facilities = fasilitasRaw
          .map((f) => FacilityModel(id: 0, roomId: json['id'], namaFasilitas: f.toString()))
          .toList();
    }

    return RoomModel(
      id: json['id'],
      floorId: json['floor_id'] ?? floorJson?['id'] ?? 0,
      kodeRuangan: json['kode_ruangan'] ?? '',
      nama: json['nama'] ?? '',
      tipe: json['tipe'] ?? '',
      kapasitas: (json['kapasitas'] as num?)?.toInt() ?? 0,
      status: json['status'] ?? 'tersedia',
      alasanStatus: json['alasan_status'] as String?,
      warnaBadge: json['warna_badge'] as String?,
      posisiX: (json['posisi_x'] as num?)?.toDouble(),
      posisiY: (json['posisi_y'] as num?)?.toDouble(),
      foto: json['foto'] as String?,
      facilities: facilities,
      namaGedung: gedungJson?['nama'] as String?,
      kodeGedung: gedungJson?['kode'] as String?,
      buildingId: gedungJson?['id'] as int?,
      nomorLantai: floorJson?['nomor_lantai'] as int?,
      labelLantai: floorJson?['label'] as String?,
    );
  }
}

class BuildingModel {
  final int id;
  final String kode;
  final String nama;
  final int jumlahLantai;
  final String? deskripsi;
  final String? foto;
  final int totalRooms;
  final double? latitude;
  final double? longitude;

  BuildingModel({
    required this.id,
    required this.kode,
    required this.nama,
    required this.jumlahLantai,
    this.deskripsi,
    this.foto,
    this.totalRooms = 0,
    this.latitude,
    this.longitude,
  });

  bool get hasCoordinates => latitude != null && longitude != null;

  factory BuildingModel.fromJson(Map<String, dynamic> json) {
    final floorsJson = json['floors'] as List<dynamic>? ?? [];
    final totalRooms = floorsJson.fold<int>(
      0,
      (sum, f) => sum + ((f['rooms_count'] as int?) ?? 0),
    );

    return BuildingModel(
      id: json['id'],
      kode: json['kode'] ?? '',
      nama: json['nama'] ?? '',
      jumlahLantai: json['jumlah_lantai'] ?? 1,
      deskripsi: json['deskripsi'] as String?,
      foto: json['foto'] as String?,
      totalRooms: totalRooms,
      latitude: json['latitude'] == null ? null : double.tryParse(json['latitude'].toString()),
      longitude: json['longitude'] == null ? null : double.tryParse(json['longitude'].toString()),
    );
  }

  Map<String, dynamic> toJson() => {
        'id': id,
        'kode': kode,
        'nama': nama,
        'jumlah_lantai': jumlahLantai,
        'deskripsi': deskripsi,
        'foto': foto,
      };
}

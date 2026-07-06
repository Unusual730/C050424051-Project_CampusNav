class FacilityModel {
  final int id;
  final int roomId;
  final String namaFasilitas;

  FacilityModel({
    required this.id,
    required this.roomId,
    required this.namaFasilitas,
  });

  factory FacilityModel.fromJson(Map<String, dynamic> json) {
    return FacilityModel(
      id: json['id'],
      roomId: json['room_id'],
      namaFasilitas: json['nama_fasilitas'] ?? '',
    );
  }
}

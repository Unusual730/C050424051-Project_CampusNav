class ScheduleModel {
  final int id;
  final int roomId;
  final String hari;
  final String jamMulai;
  final String jamSelesai;
  final String namaKegiatan;
  final String namaPengguna;
  final String tipe;
  final String? tanggal;

  ScheduleModel({
    required this.id,
    required this.roomId,
    required this.hari,
    required this.jamMulai,
    required this.jamSelesai,
    required this.namaKegiatan,
    required this.namaPengguna,
    required this.tipe,
    this.tanggal,
  });

  factory ScheduleModel.fromJson(Map<String, dynamic> json) {
    return ScheduleModel(
      id: json['id'],
      roomId: json['room_id'],
      hari: json['hari'] ?? '',
      jamMulai: json['jam_mulai'] ?? '',
      jamSelesai: json['jam_selesai'] ?? '',
      namaKegiatan: json['nama_kegiatan'] ?? '',
      namaPengguna: json['nama_pengguna'] ?? '',
      tipe: json['tipe'] ?? 'rutin',
      tanggal: json['tanggal'],
    );
  }

  Map<String, dynamic> toJson() => {
        'room_id': roomId,
        'hari': hari,
        'jam_mulai': jamMulai,
        'jam_selesai': jamSelesai,
        'nama_kegiatan': namaKegiatan,
        'nama_pengguna': namaPengguna,
        'tipe': tipe,
        'tanggal': tanggal,
      };
}

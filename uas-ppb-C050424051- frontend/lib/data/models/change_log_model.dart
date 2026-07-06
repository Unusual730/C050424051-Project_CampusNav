class ChangeLogModel {
  final int id;
  final int adminId;
  final String tabel;
  final int recordId;
  final String aksi;
  final Map<String, dynamic>? dataLama;
  final Map<String, dynamic>? dataBaru;
  final String createdAt;
  final String? adminUsername;

  ChangeLogModel({
    required this.id,
    required this.adminId,
    required this.tabel,
    required this.recordId,
    required this.aksi,
    this.dataLama,
    this.dataBaru,
    required this.createdAt,
    this.adminUsername,
  });

  factory ChangeLogModel.fromJson(Map<String, dynamic> json) {
    return ChangeLogModel(
      id: json['id'],
      adminId: json['admin_id'],
      tabel: json['tabel'] ?? '',
      recordId: json['record_id'],
      aksi: json['aksi'] ?? '',
      dataLama: json['data_lama'] as Map<String, dynamic>?,
      dataBaru: json['data_baru'] as Map<String, dynamic>?,
      createdAt: json['created_at'] ?? '',
      adminUsername: json['admin']?['username'],
    );
  }

  String get aksiLabel {
    switch (aksi) {
      case 'tambah':
        return 'Tambah';
      case 'ubah':
        return 'Ubah';
      case 'hapus':
        return 'Hapus';
      default:
        return aksi;
    }
  }
}

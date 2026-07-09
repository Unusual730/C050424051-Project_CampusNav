class ChangeLogModel {
  final int id;
  final int? adminId;
  final String tabel;
  final String recordId;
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
      id: json['id'] is int ? json['id'] : int.parse(json['id'].toString()),
      adminId: json['admin_id'] == null
          ? null
          : int.parse(json['admin_id'].toString()),
      tabel: json['tabel'] ?? '',
      recordId: json['record_id']?.toString() ?? '',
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

class FloorModel {
  final int id;
  final int buildingId;
  final int nomorLantai;
  final String? label;
  final String? denahSvg;
  final String? denahImage;
  final int? roomsCount;

  FloorModel({
    required this.id,
    required this.buildingId,
    required this.nomorLantai,
    this.label,
    this.denahSvg,
    this.denahImage,
    this.roomsCount,
  });

  String get displayLabel => label?.isNotEmpty == true ? label! : 'Lantai $nomorLantai';

  factory FloorModel.fromJson(Map<String, dynamic> json) {
    return FloorModel(
      id: json['id'],
      buildingId: json['building_id'] ?? 0,
      nomorLantai: json['nomor_lantai'] ?? 1,
      label: json['label'] as String?,
      denahSvg: json['denah_svg'] as String?,
      denahImage: json['denah_image'] as String?,
      roomsCount: json['rooms_count'] as int?,
    );
  }

  Map<String, dynamic> toJson() => {
        'id': id,
        'building_id': buildingId,
        'nomor_lantai': nomorLantai,
        'label': label,
        'denah_svg': denahSvg,
        'denah_image': denahImage,
      };
}

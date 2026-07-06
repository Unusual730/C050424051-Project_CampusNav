class RouteCoordinateModel {
  final String nodeId;
  final double x;
  final double y;
  final int floorId;
  final String tipe;
  final String label;

  RouteCoordinateModel({
    required this.nodeId,
    required this.x,
    required this.y,
    required this.floorId,
    required this.tipe,
    required this.label,
  });

  factory RouteCoordinateModel.fromJson(Map<String, dynamic> json) {
    return RouteCoordinateModel(
      nodeId: json['node_id'] ?? '',
      x: (json['x'] as num?)?.toDouble() ?? 0,
      y: (json['y'] as num?)?.toDouble() ?? 0,
      floorId: (json['floor_id'] as num?)?.toInt() ?? 0,
      tipe: json['tipe'] ?? '',
      label: json['label'] ?? '',
    );
  }
}

class NavigationRouteModel {
  final List<String> pathNodes;
  final List<String> instruksi;
  final List<RouteCoordinateModel> koordinat;
  final double totalJarak;
  final bool lintasGedung;

  NavigationRouteModel({
    required this.pathNodes,
    required this.instruksi,
    required this.koordinat,
    required this.totalJarak,
    required this.lintasGedung,
  });

  factory NavigationRouteModel.fromJson(Map<String, dynamic> json) {
    final pathNodes =
        (json['path_nodes'] as List<dynamic>?)?.cast<String>() ?? [];
    final instruksi =
        (json['instruksi'] as List<dynamic>?)?.cast<String>() ?? [];
    final koordinatRaw = json['koordinat'] as List<dynamic>? ?? [];
    final koordinat =
        koordinatRaw.map((k) => RouteCoordinateModel.fromJson(k)).toList();

    return NavigationRouteModel(
      pathNodes: pathNodes,
      instruksi: instruksi,
      koordinat: koordinat,
      totalJarak: (json['total_jarak'] as num?)?.toDouble() ?? 0,
      lintasGedung: json['lintas_gedung'] == true,
    );
  }
}

class StartPointModel {
  final String nodeId;
  final String label;
  final String tipe;

  StartPointModel({
    required this.nodeId,
    required this.label,
    required this.tipe,
  });

  factory StartPointModel.fromJson(Map<String, dynamic> json) {
    return StartPointModel(
      nodeId: json['node_id'] ?? '',
      label: json['label'] ?? '',
      tipe: json['tipe'] ?? '',
    );
  }
}

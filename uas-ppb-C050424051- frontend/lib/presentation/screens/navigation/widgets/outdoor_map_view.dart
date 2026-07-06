import 'package:flutter/material.dart';
import 'package:flutter_map/flutter_map.dart';
import 'package:latlong2/latlong.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../core/constants/app_colors.dart';
import '../../../../data/models/building_model.dart';
import '../../../../data/repositories/building_repository.dart';
import '../../../../data/services/api_service.dart';

class OutdoorMapView extends StatefulWidget {
  final bool lintasGedung;
  final String? targetGedungKode;

  const OutdoorMapView({
    super.key,
    this.lintasGedung = false,
    this.targetGedungKode,
  });

  @override
  State<OutdoorMapView> createState() => _OutdoorMapViewState();
}

class _OutdoorMapViewState extends State<OutdoorMapView> {
  final _repo = BuildingRepository(ApiService());
  List<BuildingModel> _buildings = [];
  bool _loading = true;

  static const _campusCenter = LatLng(-3.2960088, 114.5824033);

  // Marker colors by building type
  static const _colorBiru  = Color(0xFF1565C0); // Jurusan / Kantor
  static const _colorMerah = Color(0xFFF44336); // Bengkel / Lab
  static const _colorHijau = Color(0xFF4CAF50); // Fasilitas Umum

  // Merah = Bengkel / Lab / Workshop
  static const _bengkelLab   = {'C', 'I', 'J', 'L', 'M', 'O', 'P', 'T', 'V'};
  // Hijau = Fasilitas Umum (GSG, UPT)
  static const _fasilitasUmum = {'Q', 'S'};

  Color _markerColor(String kode) {
    if (_bengkelLab.contains(kode))    return _colorMerah;
    if (_fasilitasUmum.contains(kode)) return _colorHijau;
    return _colorBiru;
  }

  String _typeLabel(String kode) {
    if (_bengkelLab.contains(kode))    return 'Bengkel / Lab / Workshop';
    if (_fasilitasUmum.contains(kode)) return 'Fasilitas Umum';
    return 'Jurusan / Kantor';
  }

  @override
  void initState() {
    super.initState();
    _loadBuildings();
  }

  Future<void> _loadBuildings() async {
    try {
      final buildings = await _repo.getBuildings();
      if (mounted) setState(() { _buildings = buildings; _loading = false; });
    } catch (_) {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _openGoogleMaps(double lat, double lng) async {
    final url = Uri.parse(
      'https://www.google.com/maps/dir/?api=1&destination=$lat,$lng',
    );
    if (await canLaunchUrl(url)) {
      await launchUrl(url, mode: LaunchMode.externalApplication);
    }
  }

  void _showBuildingPopup(BuildingModel building) {
    final color    = _markerColor(building.kode);
    final isTarget = building.kode == widget.targetGedungKode;

    showModalBottomSheet(
      context: context,
      backgroundColor: Colors.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (_) => Padding(
        padding: const EdgeInsets.fromLTRB(20, 8, 20, 28),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Handle
            Center(
              child: Container(
                width: 40, height: 4,
                margin: const EdgeInsets.only(bottom: 16),
                decoration: BoxDecoration(
                  color: Colors.grey.shade300,
                  borderRadius: BorderRadius.circular(2),
                ),
              ),
            ),
            // Header
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
                  decoration: BoxDecoration(
                    color: color,
                    borderRadius: BorderRadius.circular(12),
                    boxShadow: [
                      BoxShadow(color: color.withAlpha(80), blurRadius: 8, offset: const Offset(0, 3)),
                    ],
                  ),
                  child: Text(
                    building.kode,
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 22,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        building.nama,
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 14,
                          color: AppColors.textPrimary,
                        ),
                        maxLines: 3,
                        overflow: TextOverflow.ellipsis,
                      ),
                      const SizedBox(height: 6),
                      Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                            decoration: BoxDecoration(
                              color: color.withAlpha(20),
                              borderRadius: BorderRadius.circular(8),
                            ),
                            child: Text(
                              _typeLabel(building.kode),
                              style: TextStyle(color: color, fontSize: 11, fontWeight: FontWeight.w600),
                            ),
                          ),
                          if (isTarget) ...[
                            const SizedBox(width: 6),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                              decoration: BoxDecoration(
                                color: Colors.red.shade50,
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: const Text(
                                'Tujuan',
                                style: TextStyle(color: Colors.red, fontSize: 11, fontWeight: FontWeight.bold),
                              ),
                            ),
                          ],
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 10),
            Row(
              children: [
                const Icon(Icons.layers_rounded, size: 15, color: AppColors.textSecondary),
                const SizedBox(width: 5),
                Text(
                  '${building.jumlahLantai} Lantai',
                  style: const TextStyle(color: AppColors.textSecondary, fontSize: 13),
                ),
                if (building.totalRooms > 0) ...[
                  const SizedBox(width: 12),
                  const Icon(Icons.meeting_room_rounded, size: 15, color: AppColors.textSecondary),
                  const SizedBox(width: 5),
                  Text(
                    '${building.totalRooms} Ruangan',
                    style: const TextStyle(color: AppColors.textSecondary, fontSize: 13),
                  ),
                ],
              ],
            ),
            const SizedBox(height: 20),
            // Tombol Google Maps
            if (building.hasCoordinates)
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.directions_rounded),
                  label: const Text('Buka di Google Maps'),
                  onPressed: () {
                    Navigator.pop(context);
                    _openGoogleMaps(building.latitude!, building.longitude!);
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _colorBiru,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 14),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                ),
              ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final validBuildings = _buildings.where((b) => b.hasCoordinates).toList();

    // Target building info for polyline
    final targetBuilding = widget.targetGedungKode != null
        ? validBuildings.where((b) => b.kode == widget.targetGedungKode).firstOrNull
        : null;

    final markers = <Marker>[
      // POLIBAN label marker di pusat kampus
      const Marker(
        point: _campusCenter,
        width: 110,
        height: 40,
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text(
              'POLIBAN',
              style: TextStyle(
                fontSize: 11,
                fontWeight: FontWeight.bold,
                color: _colorBiru,
                shadows: [Shadow(color: Colors.white, blurRadius: 4)],
              ),
            ),
            Icon(Icons.school_rounded, color: _colorBiru, size: 18),
          ],
        ),
      ),

      // Dynamic markers dari API
      ...validBuildings.map((b) {
        final isTarget = b.kode == widget.targetGedungKode;
        final color = isTarget ? Colors.red : _markerColor(b.kode);
        return Marker(
          point: LatLng(b.latitude!, b.longitude!),
          width: 60,
          height: 50,
          child: GestureDetector(
            onTap: () => _showBuildingPopup(b),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 3),
                  decoration: BoxDecoration(
                    color: color,
                    borderRadius: BorderRadius.circular(10),
                    boxShadow: [
                      BoxShadow(
                        color: color.withAlpha(100),
                        blurRadius: 4,
                        offset: const Offset(0, 2),
                      ),
                    ],
                  ),
                  child: Text(
                    b.kode,
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 11,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
                Icon(
                  isTarget ? Icons.location_pin : Icons.business_rounded,
                  color: color,
                  size: 20,
                ),
              ],
            ),
          ),
        );
      }),
    ];

    return Stack(
      children: [
        FlutterMap(
          options: const MapOptions(
            initialCenter: _campusCenter,
            initialZoom: 17.5,
            minZoom: 15.0,
            maxZoom: 19.0,
          ),
          children: [
            TileLayer(
              urlTemplate: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
              userAgentPackageName: 'com.campusnav.poliban',
            ),
            // Polyline ke gedung tujuan (jika lintas gedung)
            if (widget.lintasGedung && targetBuilding != null)
              PolylineLayer(
                polylines: [
                  Polyline(
                    points: [
                      _campusCenter,
                      LatLng(targetBuilding.latitude!, targetBuilding.longitude!),
                    ],
                    color: Colors.blue,
                    strokeWidth: 4,
                  ),
                ],
              ),
            MarkerLayer(markers: markers),
          ],
        ),

        // Loading overlay (kecil di pojok kanan atas)
        if (_loading)
          const Positioned(
            top: 50,
            right: 12,
            child: Card(
              child: Padding(
                padding: EdgeInsets.all(8),
                child: SizedBox(
                  width: 18,
                  height: 18,
                  child: CircularProgressIndicator(strokeWidth: 2),
                ),
              ),
            ),
          ),

        // Info chip di atas peta
        Positioned(
          top: 8, left: 0, right: 0,
          child: Center(
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 7),
              decoration: BoxDecoration(
                color: Colors.white.withAlpha(235),
                borderRadius: BorderRadius.circular(20),
                boxShadow: const [BoxShadow(color: Colors.black12, blurRadius: 6)],
              ),
              child: Text(
                targetBuilding != null
                    ? 'Tujuan: ${targetBuilding.nama}'
                    : 'Peta Kampus POLIBAN Banjarmasin',
                style: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w600,
                  color: _colorBiru,
                ),
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
              ),
            ),
          ),
        ),

        // Legenda warna marker
        Positioned(
          bottom: 28, left: 10,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            mainAxisSize: MainAxisSize.min,
            children: const [
              _LegendItem(color: _colorBiru,  label: 'Jurusan / Kantor'),
              SizedBox(height: 4),
              _LegendItem(color: _colorMerah, label: 'Bengkel / Lab'),
              SizedBox(height: 4),
              _LegendItem(color: _colorHijau, label: 'Fasilitas Umum'),
            ],
          ),
        ),

        // Atribusi OSM
        const Positioned(
          bottom: 4, left: 4,
          child: Text(
            '© OpenStreetMap contributors',
            style: TextStyle(fontSize: 9, color: Colors.black54),
          ),
        ),
      ],
    );
  }
}

// ── Legend item ───────────────────────────────────────────────────────────────
class _LegendItem extends StatelessWidget {
  final Color color;
  final String label;

  const _LegendItem({required this.color, required this.label});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        color: Colors.white.withAlpha(220),
        borderRadius: BorderRadius.circular(8),
        boxShadow: const [BoxShadow(color: Colors.black12, blurRadius: 2)],
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 10, height: 10,
            decoration: BoxDecoration(color: color, shape: BoxShape.circle),
          ),
          const SizedBox(width: 5),
          Text(label, style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w500)),
        ],
      ),
    );
  }
}

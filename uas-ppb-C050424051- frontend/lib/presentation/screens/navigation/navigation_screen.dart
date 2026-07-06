import 'package:flutter/material.dart';
import '../../../core/constants/app_colors.dart';
import '../../../data/models/navigation_route_model.dart';
import '../../../data/models/floor_model.dart';
import '../../../data/repositories/navigation_repository.dart';
import '../../../data/repositories/building_repository.dart';
import '../../../data/services/api_service.dart';
import '../../widgets/loading_widget.dart';
import 'widgets/svg_floor_map.dart';
import 'widgets/route_instruction.dart';
import 'widgets/outdoor_map_view.dart';

class NavigationScreen extends StatefulWidget {
  final int toRoomId;
  final String roomName;
  final String gedungKode;

  const NavigationScreen({
    super.key,
    required this.toRoomId,
    this.roomName = '',
    this.gedungKode = '',
  });

  @override
  State<NavigationScreen> createState() => _NavigationScreenState();
}

class _NavigationScreenState extends State<NavigationScreen> {
  final _navRepo = NavigationRepository(ApiService());
  final _buildingRepo = BuildingRepository(ApiService());

  List<StartPointModel> _startPoints = [];
  StartPointModel? _selectedStart;
  NavigationRouteModel? _route;
  List<FloorModel> _floors = [];
  int? _selectedFloorId;

  bool _loadingStart = true;
  bool _loadingRoute = false;
  String? _error;

  // Map mode: true = outdoor (OpenStreetMap), false = indoor (SVG floor plan)
  bool _showOutdoor = true;

  @override
  void initState() {
    super.initState();
    _loadStartPoints();
  }

  Future<void> _loadStartPoints() async {
    try {
      final points = await _navRepo.getStartPoints();
      if (mounted) {
        setState(() {
          _startPoints = points;
          if (points.isNotEmpty) _selectedStart = points.first;
          _loadingStart = false;
        });
        if (widget.toRoomId > 0 && points.isNotEmpty) {
          _calculateRoute();
        }
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = e.toString();
          _loadingStart = false;
        });
      }
    }
  }

  Future<void> _calculateRoute() async {
    if (_selectedStart == null || widget.toRoomId == 0) return;
    setState(() {
      _loadingRoute = true;
      _error = null;
    });
    try {
      final route = await _navRepo.getRoute(
        fromNode: _selectedStart!.nodeId,
        toRoom: widget.toRoomId,
      );

      // Load SVG floor data for each unique floor in the route
      final floorIds = route.koordinat
          .map((c) => c.floorId)
          .where((id) => id > 0)
          .toSet();
      final floors = <FloorModel>[];
      for (final fid in floorIds) {
        try {
          floors.add(await _buildingRepo.getFloorById(fid));
        } catch (_) {}
      }

      if (mounted) {
        setState(() {
          _route = route;
          _floors = floors;
          _selectedFloorId = route.koordinat.isNotEmpty
              ? route.koordinat.first.floorId
              : null;
          _loadingRoute = false;
          // Jika rute tidak lintas gedung, langsung tampilkan denah indoor
          if (!route.lintasGedung) _showOutdoor = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = e.toString();
          _loadingRoute = false;
        });
      }
    }
  }

  Widget _buildStartSelector() {
    return Container(
      color: Colors.white,
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
      child: Row(
        children: [
          const Icon(Icons.my_location, color: AppColors.primary, size: 20),
          const SizedBox(width: 8),
          const Text('Dari:', style: TextStyle(fontWeight: FontWeight.w500)),
          const SizedBox(width: 8),
          Expanded(
            child: _startPoints.isEmpty
                ? const Text('Tidak ada titik awal',
                    style: TextStyle(color: AppColors.textSecondary))
                : DropdownButton<StartPointModel>(
                    value: _selectedStart,
                    isExpanded: true,
                    underline: const SizedBox(),
                    items: _startPoints.map((p) {
                      return DropdownMenuItem(
                        value: p,
                        child: Text(p.label,
                            style: const TextStyle(fontSize: 14)),
                      );
                    }).toList(),
                    onChanged: (p) {
                      setState(() => _selectedStart = p);
                      if (widget.toRoomId > 0) _calculateRoute();
                    },
                  ),
          ),
          if (widget.toRoomId > 0) ...[
            const SizedBox(width: 8),
            ElevatedButton(
              onPressed: _loadingRoute ? null : _calculateRoute,
              style: ElevatedButton.styleFrom(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                minimumSize: Size.zero,
              ),
              child: const Text('Cari Rute', style: TextStyle(fontSize: 13)),
            ),
          ],
        ],
      ),
    );
  }

  Widget _buildMapToggle() {
    return Container(
      decoration: BoxDecoration(
        color: Colors.grey.shade100,
        border: Border(
          bottom: BorderSide(color: Colors.grey.shade300),
        ),
      ),
      child: Row(
        children: [
          _ToggleTab(
            label: 'Peta Luar',
            icon: Icons.map_outlined,
            selected: _showOutdoor,
            onTap: () => setState(() => _showOutdoor = true),
          ),
          _ToggleTab(
            label: 'Denah Gedung',
            icon: Icons.business_outlined,
            selected: !_showOutdoor,
            onTap: () => setState(() => _showOutdoor = false),
          ),
        ],
      ),
    );
  }

  Widget _buildOutdoorMap() {
    return OutdoorMapView(
      lintasGedung: _route?.lintasGedung ?? false,
      targetGedungKode: widget.gedungKode.isNotEmpty ? widget.gedungKode : null,
    );
  }

  Widget _buildIndoorMap() {
    if (_route == null) {
      return const Center(
        child: Padding(
          padding: EdgeInsets.all(24),
          child: Text(
            'Denah akan muncul setelah rute dihitung.',
            textAlign: TextAlign.center,
            style: TextStyle(color: AppColors.textSecondary),
          ),
        ),
      );
    }
    if (_floors.isEmpty) {
      return const Center(
        child: Text(
          'Denah lantai tidak tersedia.',
          style: TextStyle(color: AppColors.textSecondary),
        ),
      );
    }
    return Column(
      children: [
        // Floor tabs (if multi-floor route)
        if (_floors.length > 1)
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
            child: Row(
              children: _floors.map((f) {
                final selected = _selectedFloorId == f.id;
                return Padding(
                  padding: const EdgeInsets.only(right: 8),
                  child: ChoiceChip(
                    label: Text(f.displayLabel),
                    selected: selected,
                    selectedColor: AppColors.primary,
                    labelStyle: TextStyle(
                      color: selected ? Colors.white : AppColors.textPrimary,
                    ),
                    onSelected: (_) =>
                        setState(() => _selectedFloorId = f.id),
                  ),
                );
              }).toList(),
            ),
          ),
        // SVG floor map
        Expanded(
          child: Builder(builder: (_) {
            final floor = _floors.firstWhere(
              (f) => f.id == _selectedFloorId,
              orElse: () => _floors.first,
            );
            final svg = floor.denahSvg;
            if (svg == null || svg.isEmpty) {
              return const Center(
                child: Text(
                  'Denah lantai ini belum tersedia.',
                  style: TextStyle(color: AppColors.textSecondary),
                ),
              );
            }
            return Container(
              color: Colors.grey.shade100,
              child: SvgFloorMap(
                svgContent: svg,
                routeCoords: _route!.koordinat,
                currentFloorId: _selectedFloorId!,
              ),
            );
          }),
        ),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    final hasRoute = _route != null && !_loadingRoute && _error == null;

    return Scaffold(
      appBar: AppBar(
        title: Text(
          widget.roomName.isEmpty ? 'Navigasi' : 'Rute ke ${widget.roomName}',
        ),
      ),
      body: Column(
        children: [
          _buildStartSelector(),
          const Divider(height: 1),

          if (_loadingStart) ...[
            const Expanded(child: CenteredLoading()),
          ] else if (widget.toRoomId == 0) ...[
            // Tidak ada tujuan — tampilkan peta kampus saja
            Expanded(child: _buildOutdoorMap()),
          ] else ...[
            // Ada tujuan — tampilkan toggle + map + instruksi
            _buildMapToggle(),
            Expanded(
              flex: 2,
              child: _loadingRoute
                  ? const CenteredLoading()
                  : _error != null
                      ? ErrorWidget2(
                          message: _error!,
                          onRetry: _calculateRoute,
                        )
                      : _showOutdoor
                          ? _buildOutdoorMap()
                          : _buildIndoorMap(),
            ),
            if (hasRoute)
              Expanded(
                flex: 3,
                child: SingleChildScrollView(
                  child: RouteInstruction(
                    instruksi: _route!.instruksi,
                    lintasGedung: _route!.lintasGedung,
                    totalJarak: _route!.totalJarak,
                  ),
                ),
              )
            else if (!_loadingRoute && _error == null)
              // Belum ada rute: tampilkan panduan
              Container(
                padding: const EdgeInsets.all(16),
                child: Row(
                  children: [
                    const Icon(Icons.info_outline,
                        color: AppColors.primary, size: 18),
                    const SizedBox(width: 8),
                    const Expanded(
                      child: Text(
                        'Pilih titik awal lalu tekan "Cari Rute".',
                        style:
                            TextStyle(color: AppColors.textSecondary, fontSize: 13),
                      ),
                    ),
                  ],
                ),
              ),
          ],
        ],
      ),
    );
  }
}

class _ToggleTab extends StatelessWidget {
  final String label;
  final IconData icon;
  final bool selected;
  final VoidCallback onTap;

  const _ToggleTab({
    required this.label,
    required this.icon,
    required this.selected,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: GestureDetector(
        onTap: onTap,
        child: Container(
          padding: const EdgeInsets.symmetric(vertical: 10),
          decoration: BoxDecoration(
            color: selected ? AppColors.primary : Colors.transparent,
            border: selected
                ? null
                : Border(
                    bottom: BorderSide(
                      color: Colors.grey.shade300,
                      width: 2,
                    ),
                  ),
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(
                icon,
                size: 16,
                color: selected ? Colors.white : AppColors.textSecondary,
              ),
              const SizedBox(width: 6),
              Text(
                label,
                style: TextStyle(
                  fontSize: 13,
                  fontWeight: FontWeight.w600,
                  color: selected ? Colors.white : AppColors.textSecondary,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

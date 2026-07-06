import 'dart:async';
import 'package:flutter/material.dart';
import '../../../core/constants/app_colors.dart';
import '../../../data/models/building_model.dart';
import '../../../data/models/room_model.dart';
import '../../../data/repositories/building_repository.dart';
import '../../../data/repositories/room_repository.dart';
import '../../../data/services/api_service.dart';
import '../../widgets/room_card.dart';
import '../../widgets/loading_widget.dart';

class SearchScreen extends StatefulWidget {
  final String initialQuery;
  final String initialGedung;

  const SearchScreen({
    super.key,
    this.initialQuery = '',
    this.initialGedung = '',
  });

  @override
  State<SearchScreen> createState() => _SearchScreenState();
}

class _SearchScreenState extends State<SearchScreen> {
  final _roomRepo = RoomRepository(ApiService());
  final _buildingRepo = BuildingRepository(ApiService());
  final _searchController = TextEditingController();
  Timer? _debounce;

  List<RoomModel> _rooms = [];
  List<BuildingModel> _buildings = [];
  bool _loading = false;

  // Active filters
  String? _filterGedung;
  String? _filterLantai;
  String? _filterTipe;
  String? _filterStatus;

  static const _tipeOptions = [
    'kelas', 'lab', 'aula', 'kantor', 'toilet', 'mushola', 'lainnya'
  ];
  static const _statusOptions = [
    'tersedia', 'digunakan', 'pemeliharaan'
  ];

  @override
  void initState() {
    super.initState();
    _searchController.text = widget.initialQuery;
    if (widget.initialGedung.isNotEmpty) _filterGedung = widget.initialGedung;
    _buildingRepo.getBuildings().then((list) {
      if (mounted) setState(() => _buildings = list);
    }).catchError((_) {});
    // Auto-search on open
    _doSearch();
  }

  @override
  void dispose() {
    _debounce?.cancel();
    _searchController.dispose();
    super.dispose();
  }

  void _onQueryChanged(String _) {
    _debounce?.cancel();
    _debounce = Timer(const Duration(milliseconds: 500), _doSearch);
  }

  Future<void> _doSearch() async {
    setState(() => _loading = true);
    try {
      final results = await _roomRepo.searchRooms(
        q: _searchController.text.trim(),
        gedung: _filterGedung,
        lantai: _filterLantai,
        tipe: _filterTipe,
        status: _filterStatus,
      );
      if (mounted) setState(() { _rooms = results; _loading = false; });
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(e.toString()),
            backgroundColor: Colors.red.shade700,
            behavior: SnackBarBehavior.floating,
          ),
        );
      }
    }
  }

  void _openFilter() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (_) => _FilterSheet(
        gedung: _filterGedung,
        lantai: _filterLantai,
        tipe: _filterTipe,
        status: _filterStatus,
        buildings: _buildings,
        tipeOptions: _tipeOptions,
        statusOptions: _statusOptions,
        onApply: (g, l, t, s) {
          setState(() {
            _filterGedung = g;
            _filterLantai = l;
            _filterTipe = t;
            _filterStatus = s;
          });
          _doSearch();
        },
        onReset: () {
          setState(() {
            _filterGedung = null;
            _filterLantai = null;
            _filterTipe = null;
            _filterStatus = null;
          });
          _doSearch();
        },
      ),
    );
  }

  int get _activeFilterCount => [
    _filterGedung,
    _filterLantai,
    _filterTipe,
    _filterStatus,
  ].where((f) => f != null).length;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: const Text('Cari Ruangan'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
        elevation: 0,
        bottom: PreferredSize(
          preferredSize: const Size.fromHeight(68),
          child: Container(
            color: AppColors.primary,
            padding: const EdgeInsets.fromLTRB(16, 0, 16, 12),
            child: Row(
              children: [
                Expanded(
                  child: Container(
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: TextField(
                      controller: _searchController,
                      onChanged: _onQueryChanged,
                      onSubmitted: (_) => _doSearch(),
                      decoration: const InputDecoration(
                        hintText: 'Nama atau kode ruangan...',
                        prefixIcon:
                            Icon(Icons.search, color: AppColors.textSecondary),
                        border: InputBorder.none,
                        contentPadding:
                            EdgeInsets.symmetric(horizontal: 12, vertical: 14),
                      ),
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                // Filter button with badge
                Stack(
                  clipBehavior: Clip.none,
                  children: [
                    IconButton(
                      onPressed: _openFilter,
                      icon: const Icon(Icons.tune_rounded, color: Colors.white),
                      style: IconButton.styleFrom(
                        backgroundColor: Colors.white.withAlpha(30),
                        shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(10)),
                      ),
                    ),
                    if (_activeFilterCount > 0)
                      Positioned(
                        right: 4,
                        top: 4,
                        child: Container(
                          width: 16,
                          height: 16,
                          decoration: const BoxDecoration(
                            color: Colors.orange,
                            shape: BoxShape.circle,
                          ),
                          child: Center(
                            child: Text(
                              '$_activeFilterCount',
                              style: const TextStyle(
                                  color: Colors.white, fontSize: 10),
                            ),
                          ),
                        ),
                      ),
                  ],
                ),
              ],
            ),
          ),
        ),
      ),
      body: Column(
        children: [
          // Active filter chips
          if (_activeFilterCount > 0)
            Container(
              color: Colors.white,
              padding:
                  const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
              child: SingleChildScrollView(
                scrollDirection: Axis.horizontal,
                child: Row(
                  children: [
                    if (_filterGedung != null)
                      _FilterChip(label: 'Gedung: $_filterGedung',
                          onRemove: () {
                        setState(() => _filterGedung = null);
                        _doSearch();
                      }),
                    if (_filterLantai != null)
                      _FilterChip(label: 'Lantai $_filterLantai',
                          onRemove: () {
                        setState(() => _filterLantai = null);
                        _doSearch();
                      }),
                    if (_filterTipe != null)
                      _FilterChip(label: 'Tipe: $_filterTipe',
                          onRemove: () {
                        setState(() => _filterTipe = null);
                        _doSearch();
                      }),
                    if (_filterStatus != null)
                      _FilterChip(label: 'Status: $_filterStatus',
                          onRemove: () {
                        setState(() => _filterStatus = null);
                        _doSearch();
                      }),
                  ],
                ),
              ),
            ),
          // Results count
          if (!_loading && _rooms.isNotEmpty)
            Container(
              color: Colors.white,
              padding:
                  const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
              child: Row(
                children: [
                  Text(
                    '${_rooms.length} ruangan ditemukan',
                    style: const TextStyle(
                        color: AppColors.textSecondary, fontSize: 12),
                  ),
                ],
              ),
            ),
          const Divider(height: 1),
          // Content
          Expanded(
            child: _loading
                ? const LoadingList(count: 5)
                : _rooms.isEmpty
                    ? const _EmptyResult()
                    : ListView.builder(
                        padding: const EdgeInsets.all(16),
                        itemCount: _rooms.length,
                        itemBuilder: (_, i) => RoomCard(room: _rooms[i]),
                      ),
          ),
        ],
      ),
    );
  }
}

// ── Active filter chip ─────────────────────────────────────────────────────
class _FilterChip extends StatelessWidget {
  final String label;
  final VoidCallback onRemove;
  const _FilterChip({required this.label, required this.onRemove});

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(right: 8),
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: AppColors.secondary,
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Text(label,
              style:
                  const TextStyle(color: AppColors.primary, fontSize: 12)),
          const SizedBox(width: 4),
          GestureDetector(
            onTap: onRemove,
            child: const Icon(Icons.close,
                size: 14, color: AppColors.primary),
          ),
        ],
      ),
    );
  }
}

// ── Empty state ────────────────────────────────────────────────────────────
class _EmptyResult extends StatelessWidget {
  const _EmptyResult();

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(Icons.search_off_rounded,
              size: 72, color: Colors.grey.shade300),
          const SizedBox(height: 16),
          const Text(
            'Tidak ada ruangan ditemukan',
            style: TextStyle(
                color: AppColors.textPrimary,
                fontSize: 16,
                fontWeight: FontWeight.w500),
          ),
          const SizedBox(height: 8),
          const Text(
            'Coba ubah kata kunci atau hapus filter',
            style: TextStyle(color: AppColors.textSecondary, fontSize: 13),
          ),
        ],
      ),
    );
  }
}

// ── Filter bottom sheet ────────────────────────────────────────────────────
class _FilterSheet extends StatefulWidget {
  final String? gedung;
  final String? lantai;
  final String? tipe;
  final String? status;
  final List<BuildingModel> buildings;
  final List<String> tipeOptions;
  final List<String> statusOptions;
  final Function(String?, String?, String?, String?) onApply;
  final VoidCallback onReset;

  const _FilterSheet({
    this.gedung,
    this.lantai,
    this.tipe,
    this.status,
    required this.buildings,
    required this.tipeOptions,
    required this.statusOptions,
    required this.onApply,
    required this.onReset,
  });

  @override
  State<_FilterSheet> createState() => _FilterSheetState();
}

class _FilterSheetState extends State<_FilterSheet> {
  String? _gedung;
  String? _lantai;
  String? _tipe;
  String? _status;

  @override
  void initState() {
    super.initState();
    _gedung = widget.gedung;
    _lantai = widget.lantai;
    _tipe = widget.tipe;
    _status = widget.status;
  }

  static const _tipeLabels = {
    'kelas': 'Kelas',
    'lab': 'Laboratorium',
    'aula': 'Aula',
    'kantor': 'Kantor',
    'toilet': 'Toilet',
    'mushola': 'Mushola',
    'lainnya': 'Lainnya',
  };

  static const _statusLabels = {
    'tersedia': 'Tersedia',
    'digunakan': 'Digunakan',
    'pemeliharaan': 'Pemeliharaan',
  };

  static const _statusColors = {
    'tersedia': AppColors.statusTersedia,
    'digunakan': AppColors.statusDigunakan,
    'pemeliharaan': AppColors.statusPemeliharaan,
  };

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      padding: EdgeInsets.only(
        bottom: MediaQuery.of(context).viewInsets.bottom + 20,
        left: 20,
        right: 20,
        top: 8,
      ),
      child: SingleChildScrollView(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisSize: MainAxisSize.min,
          children: [
            // Handle
            Center(
              child: Container(
                width: 40,
                height: 4,
                margin: const EdgeInsets.only(bottom: 16),
                decoration: BoxDecoration(
                  color: Colors.grey.shade300,
                  borderRadius: BorderRadius.circular(2),
                ),
              ),
            ),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Filter Pencarian',
                    style: TextStyle(
                        fontSize: 18, fontWeight: FontWeight.bold)),
                TextButton(
                  onPressed: () {
                    Navigator.pop(context);
                    widget.onReset();
                  },
                  child: const Text('Reset Semua'),
                ),
              ],
            ),
            const SizedBox(height: 16),
            // Gedung dropdown
            const Text('Gedung',
                style: TextStyle(
                    fontWeight: FontWeight.w600, fontSize: 14)),
            const SizedBox(height: 8),
            DropdownButtonFormField<String>(
              isExpanded: true,
              initialValue: _gedung,
              decoration: InputDecoration(
                hintText: 'Semua gedung',
                prefixIcon:
                    const Icon(Icons.business, color: AppColors.primary),
                border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(10)),
                contentPadding: const EdgeInsets.symmetric(
                    horizontal: 12, vertical: 12),
              ),
              items: [
                const DropdownMenuItem(
                  value: null,
                  child: Text('Semua Gedung', overflow: TextOverflow.ellipsis),
                ),
                ...widget.buildings.map((b) => DropdownMenuItem(
                      value: b.kode,
                      child: Text(
                        '${b.kode} — ${b.nama}',
                        overflow: TextOverflow.ellipsis,
                      ),
                    )),
              ],
              onChanged: (v) => setState(() => _gedung = v),
            ),
            const SizedBox(height: 16),
            // Lantai
            const Text('Lantai',
                style: TextStyle(
                    fontWeight: FontWeight.w600, fontSize: 14)),
            const SizedBox(height: 8),
            Wrap(
              spacing: 8,
              children: ['1', '2', '3'].map((l) {
                final sel = _lantai == l;
                return ChoiceChip(
                  label: Text('Lantai $l'),
                  selected: sel,
                  selectedColor: AppColors.primary,
                  labelStyle:
                      TextStyle(color: sel ? Colors.white : AppColors.textPrimary),
                  onSelected: (_) => setState(() => _lantai = sel ? null : l),
                );
              }).toList(),
            ),
            const SizedBox(height: 16),
            // Tipe
            const Text('Tipe Ruangan',
                style: TextStyle(
                    fontWeight: FontWeight.w600, fontSize: 14)),
            const SizedBox(height: 8),
            Wrap(
              spacing: 8,
              runSpacing: 8,
              children: widget.tipeOptions.map((t) {
                final sel = _tipe == t;
                return ChoiceChip(
                  label: Text(_tipeLabels[t] ?? t),
                  selected: sel,
                  selectedColor: AppColors.primary,
                  labelStyle:
                      TextStyle(color: sel ? Colors.white : AppColors.textPrimary),
                  onSelected: (_) => setState(() => _tipe = sel ? null : t),
                );
              }).toList(),
            ),
            const SizedBox(height: 16),
            // Status
            const Text('Status',
                style: TextStyle(
                    fontWeight: FontWeight.w600, fontSize: 14)),
            const SizedBox(height: 8),
            Wrap(
              spacing: 8,
              children: widget.statusOptions.map((s) {
                final sel = _status == s;
                final color = _statusColors[s] ?? Colors.grey;
                return ChoiceChip(
                  label: Text(_statusLabels[s] ?? s),
                  selected: sel,
                  selectedColor: color,
                  labelStyle:
                      TextStyle(color: sel ? Colors.white : AppColors.textPrimary),
                  onSelected: (_) => setState(() => _status = sel ? null : s),
                );
              }).toList(),
            ),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () {
                  Navigator.pop(context);
                  widget.onApply(_gedung, _lantai, _tipe, _status);
                },
                style: ElevatedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(vertical: 14),
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12)),
                ),
                child: const Text('Terapkan Filter',
                    style: TextStyle(fontSize: 16)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

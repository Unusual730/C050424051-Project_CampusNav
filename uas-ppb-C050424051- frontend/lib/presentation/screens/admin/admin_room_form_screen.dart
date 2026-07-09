import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import '../../../core/constants/app_colors.dart';
import '../../../data/models/building_model.dart';
import '../../../data/models/floor_model.dart';
import '../../../data/repositories/room_repository.dart';
import '../../../data/repositories/building_repository.dart';
import '../../../data/services/api_service.dart';
import '../../../data/services/auth_service.dart';
import '../../widgets/loading_widget.dart';

class AdminRoomFormScreen extends StatefulWidget {
  final int? roomId;

  const AdminRoomFormScreen({super.key, this.roomId});

  @override
  State<AdminRoomFormScreen> createState() => _AdminRoomFormScreenState();
}

class _AdminRoomFormScreenState extends State<AdminRoomFormScreen> {
  final _formKey = GlobalKey<FormState>();
  final _authService = AuthService();
  RoomRepository? _roomRepo;
  BuildingRepository? _buildingRepo;

  final _kodeCtrl = TextEditingController();
  final _namaCtrl = TextEditingController();
  final _kapasitasCtrl = TextEditingController();
  final _fasilitasCtrl = TextEditingController();

  List<BuildingModel> _buildings = [];
  List<FloorModel> _floors = [];
  BuildingModel? _selectedBuilding;
  FloorModel? _selectedFloor;
  String _selectedTipe = 'kelas';

  List<String> _fasilitas = [];
  bool _loading = true;
  bool _saving = false;

  final List<String> _tipeList = [
    'kelas', 'laboratorium', 'kantor', 'aula', 'toilet', 'mushola'
  ];

  bool get isEdit => widget.roomId != null;

  @override
  void initState() {
    super.initState();
    _init();
  }

  Future<void> _init() async {
    final token = await _authService.getToken();
    _roomRepo = RoomRepository(ApiService(token: token));
    _buildingRepo = BuildingRepository(ApiService(token: token));

    final buildings = await _buildingRepo!.getBuildings();
    if (mounted) setState(() => _buildings = buildings);

    if (isEdit) {
      final room = await _roomRepo!.getRoomDetail(widget.roomId!);
      _kodeCtrl.text = room.kodeRuangan;
      _namaCtrl.text = room.nama;
      _kapasitasCtrl.text = room.kapasitas.toString();
      _selectedTipe = room.tipe;
      _fasilitas = room.facilities.map((f) => f.namaFasilitas).toList();

      // Select matching building
      if (room.buildingId != null) {
        final b = buildings.firstWhere((b) => b.id == room.buildingId,
            orElse: () => buildings.first);
        _selectedBuilding = b;
        final floors = await _buildingRepo!.getBuildingFloors(b.id);
        _floors = floors;
        if (room.floorId != 0) {
          final f = floors.firstWhere((f) => f.id == room.floorId,
              orElse: () => floors.first);
          _selectedFloor = f;
        }
      }
    } else if (buildings.isNotEmpty) {
      _selectedBuilding = buildings.first;
      final floors =
          await _buildingRepo!.getBuildingFloors(buildings.first.id);
      _floors = floors;
      if (floors.isNotEmpty) _selectedFloor = floors.first;
    }

    if (mounted) setState(() => _loading = false);
  }

  Future<void> _loadFloors(BuildingModel building) async {
    setState(() => _floors = []);
    final floors = await _buildingRepo!.getBuildingFloors(building.id);
    if (mounted) {
      setState(() {
        _floors = floors;
        _selectedFloor = floors.isNotEmpty ? floors.first : null;
      });
    }
  }

  void _addFasilitas() {
    final text = _fasilitasCtrl.text.trim();
    if (text.isEmpty) return;
    setState(() {
      _fasilitas.add(text);
      _fasilitasCtrl.clear();
    });
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;
    if (_selectedFloor == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Pilih lantai terlebih dahulu')),
      );
      return;
    }
    setState(() => _saving = true);
    try {
      final body = {
        'floor_id': _selectedFloor!.id,
        'kode_ruangan': _kodeCtrl.text.trim(),
        'nama': _namaCtrl.text.trim(),
        'tipe': _selectedTipe,
        'kapasitas': int.tryParse(_kapasitasCtrl.text) ?? 0,
        'fasilitas': _fasilitas,
      };
      if (isEdit) {
        await _roomRepo!.updateRoom(widget.roomId!, body);
      } else {
        await _roomRepo!.createRoom(body);
      }
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
              content: Text(isEdit
                  ? 'Ruangan berhasil diperbarui'
                  : 'Ruangan berhasil ditambahkan')),
        );
        context.pop();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString()), backgroundColor: Colors.red),
        );
      }
    } finally {
      if (mounted) setState(() => _saving = false);
    }
  }

  @override
  void dispose() {
    _kodeCtrl.dispose();
    _namaCtrl.dispose();
    _kapasitasCtrl.dispose();
    _fasilitasCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(isEdit ? 'Edit Ruangan' : 'Tambah Ruangan'),
      ),
      body: _loading
          ? const CenteredLoading()
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Form(
                key: _formKey,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    TextFormField(
                      controller: _kodeCtrl,
                      decoration: const InputDecoration(
                        labelText: 'Kode Ruangan *',
                        hintText: 'Contoh: GDA-101',
                      ),
                      validator: (v) =>
                          v == null || v.isEmpty ? 'Wajib diisi' : null,
                    ),
                    const SizedBox(height: 12),
                    TextFormField(
                      controller: _namaCtrl,
                      decoration: const InputDecoration(
                        labelText: 'Nama Ruangan *',
                        hintText: 'Contoh: Ruang Kelas A',
                      ),
                      validator: (v) =>
                          v == null || v.isEmpty ? 'Wajib diisi' : null,
                    ),
                    const SizedBox(height: 12),
                    // ignore: deprecated_member_use
                    DropdownButtonFormField<BuildingModel>(
                      // ignore: deprecated_member_use
                      value: _selectedBuilding,
                      isExpanded: true,
                      decoration:
                          const InputDecoration(labelText: 'Gedung *'),
                      items: _buildings
                          .map((b) => DropdownMenuItem(
                              value: b,
                              child: Text(
                                '${b.kode} - ${b.nama}',
                                overflow: TextOverflow.ellipsis,
                              )))
                          .toList(),
                      onChanged: (b) {
                        setState(() => _selectedBuilding = b);
                        if (b != null) _loadFloors(b);
                      },
                    ),
                    const SizedBox(height: 12),
                    // ignore: deprecated_member_use
                    DropdownButtonFormField<FloorModel>(
                      // ignore: deprecated_member_use
                      value: _selectedFloor,
                      isExpanded: true,
                      decoration:
                          const InputDecoration(labelText: 'Lantai *'),
                      items: _floors
                          .map((f) => DropdownMenuItem(
                              value: f,
                              child: Text(
                                f.displayLabel,
                                overflow: TextOverflow.ellipsis,
                              )))
                          .toList(),
                      onChanged: (f) => setState(() => _selectedFloor = f),
                    ),
                    const SizedBox(height: 12),
                    // ignore: deprecated_member_use
                    DropdownButtonFormField<String>(
                      // ignore: deprecated_member_use
                      value: _selectedTipe,
                      isExpanded: true,
                      decoration:
                          const InputDecoration(labelText: 'Tipe *'),
                      items: _tipeList
                          .map((t) => DropdownMenuItem(
                              value: t,
                              child: Text(
                                t[0].toUpperCase() + t.substring(1),
                                overflow: TextOverflow.ellipsis,
                              )))
                          .toList(),
                      onChanged: (t) => setState(() => _selectedTipe = t!),
                    ),
                    const SizedBox(height: 12),
                    TextFormField(
                      controller: _kapasitasCtrl,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(
                        labelText: 'Kapasitas (orang) *',
                        hintText: 'Contoh: 40',
                      ),
                      validator: (v) =>
                          v == null || v.isEmpty ? 'Wajib diisi' : null,
                    ),
                    const SizedBox(height: 16),
                    const Text('Fasilitas',
                        style: TextStyle(fontWeight: FontWeight.w500)),
                    const SizedBox(height: 8),
                    if (_fasilitas.isNotEmpty)
                      Wrap(
                        spacing: 8,
                        runSpacing: 8,
                        children: _fasilitas.map((f) {
                          return Chip(
                            label: Text(f),
                            onDeleted: () =>
                                setState(() => _fasilitas.remove(f)),
                          );
                        }).toList(),
                      ),
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        Expanded(
                          child: TextField(
                            controller: _fasilitasCtrl,
                            decoration: const InputDecoration(
                              hintText: 'Tambah fasilitas (misal: Proyektor)',
                            ),
                            onSubmitted: (_) => _addFasilitas(),
                          ),
                        ),
                        const SizedBox(width: 8),
                        IconButton(
                          onPressed: _addFasilitas,
                          icon: const Icon(Icons.add_circle,
                              color: AppColors.primary),
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),
                    SizedBox(
                      width: double.infinity,
                      child: ElevatedButton(
                        onPressed: _saving ? null : _save,
                        child: _saving
                            ? const SizedBox(
                                height: 20,
                                width: 20,
                                child: CircularProgressIndicator(
                                    strokeWidth: 2, color: Colors.white),
                              )
                            : Text(isEdit ? 'Simpan Perubahan' : 'Tambah Ruangan'),
                      ),
                    ),
                  ],
                ),
              ),
            ),
    );
  }
}

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:go_router/go_router.dart';
import '../../../core/constants/app_colors.dart';
import '../../../core/utils/helpers.dart';
import '../../../data/models/room_model.dart';
import '../../../data/repositories/room_repository.dart';
import '../../../data/services/api_service.dart';
import '../../widgets/loading_widget.dart';

class RoomDetailScreen extends StatefulWidget {
  final int roomId;
  const RoomDetailScreen({super.key, required this.roomId});

  @override
  State<RoomDetailScreen> createState() => _RoomDetailScreenState();
}

class _RoomDetailScreenState extends State<RoomDetailScreen> {
  final _repo = RoomRepository(ApiService());
  RoomModel? _room;
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() { _loading = true; _error = null; });
    try {
      final room = await _repo.getRoomDetail(widget.roomId);
      if (mounted) setState(() { _room = room; _loading = false; });
    } catch (e) {
      if (mounted) setState(() { _error = e.toString(); _loading = false; });
    }
  }

  void _share() {
    if (_room == null) return;
    final text =
        'Ruangan ${_room!.kodeRuangan} — ${_room!.nama}\n'
        'Gedung: ${_room!.namaGedung ?? '-'} | Lantai: ${_room!.nomorLantai ?? '-'}\n'
        'Status: ${statusLabel(_room!.status)}\n'
        'Cek di CampusNav POLIBAN!';
    Clipboard.setData(ClipboardData(text: text));
    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(
        content: Text('Info ruangan disalin ke clipboard'),
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      body: _loading
          ? const _LoadingBody()
          : _error != null
              ? _ErrorBody(error: _error!, onRetry: _load)
              : _room == null
                  ? const _ErrorBody(error: 'Data tidak ditemukan')
                  : _RoomBody(
                      room: _room!,
                      onShare: _share,
                    ),
    );
  }
}

// ── Loading ───────────────────────────────────────────────────────────────────
class _LoadingBody extends StatelessWidget {
  const _LoadingBody();

  @override
  Widget build(BuildContext context) {
    return const Scaffold(
      body: CenteredLoading(),
    );
  }
}

// ── Error ─────────────────────────────────────────────────────────────────────
class _ErrorBody extends StatelessWidget {
  final String error;
  final VoidCallback? onRetry;
  const _ErrorBody({required this.error, this.onRetry});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Detail Ruangan')),
      body: ErrorWidget2(message: error, onRetry: onRetry),
    );
  }
}

// ── Main body ─────────────────────────────────────────────────────────────────
class _RoomBody extends StatelessWidget {
  final RoomModel room;
  final VoidCallback onShare;
  const _RoomBody({required this.room, required this.onShare});

  Color get _statusColor => statusColor(room.status);

  IconData _tipeIcon(String tipe) {
    switch (tipe) {
      case 'kelas':       return Icons.school_rounded;
      case 'lab':         return Icons.science_rounded;
      case 'aula':        return Icons.groups_rounded;
      case 'kantor':      return Icons.corporate_fare_rounded;
      case 'toilet':      return Icons.wc_rounded;
      case 'mushola':     return Icons.mosque_rounded;
      default:            return Icons.meeting_room_rounded;
    }
  }

  @override
  Widget build(BuildContext context) {
    return CustomScrollView(
      slivers: [
        // ── Hero Header ────────────────────────────────────────────────────
        SliverAppBar(
          expandedHeight: 244,
          pinned: true,
          backgroundColor: _statusColor,
          iconTheme: const IconThemeData(color: Colors.white),
          actions: [
            IconButton(
              icon: const Icon(Icons.share_rounded, color: Colors.white),
              onPressed: onShare,
            ),
          ],
          flexibleSpace: FlexibleSpaceBar(
            background: Container(
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                  colors: [
                    _statusColor,
                    _statusColor.withAlpha(200),
                  ],
                ),
              ),
              child: SafeArea(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(20, 16, 20, 24),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const SizedBox(height: 48), // space for app bar
                      // Icon
                      Container(
                        padding: const EdgeInsets.all(14),
                        decoration: BoxDecoration(
                          color: Colors.white.withAlpha(40),
                          borderRadius: BorderRadius.circular(16),
                        ),
                        child: Icon(
                          _tipeIcon(room.tipe),
                          color: Colors.white,
                          size: 36,
                        ),
                      ),
                      const SizedBox(height: 12),
                      Text(
                        room.kodeRuangan,
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 24,
                          fontWeight: FontWeight.bold,
                          letterSpacing: -0.3,
                        ),
                      ),
                      Text(
                        room.nama,
                        style: TextStyle(
                          color: Colors.white.withAlpha(220),
                          fontSize: 14,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
          ),
        ),

        // ── Content ────────────────────────────────────────────────────────
        SliverToBoxAdapter(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // ── Status card ──
                _StatusCard(room: room),
                const SizedBox(height: 12),

                // ── Info card ──
                _InfoCard(room: room),
                const SizedBox(height: 12),

                // ── Facilities ──
                if (room.facilities.isNotEmpty) ...[
                  _FacilitiesCard(room: room),
                  const SizedBox(height: 12),
                ],

                // ── Action buttons ──
                const SizedBox(height: 8),
                _ActionButtons(room: room, onShare: onShare),
                const SizedBox(height: 24),
              ],
            ),
          ),
        ),
      ],
    );
  }
}

// ── Status card ───────────────────────────────────────────────────────────────
class _StatusCard extends StatelessWidget {
  final RoomModel room;
  const _StatusCard({required this.room});

  @override
  Widget build(BuildContext context) {
    final color = statusColor(room.status);
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: color.withAlpha(15),
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: color.withAlpha(60)),
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(
              color: color.withAlpha(30),
              shape: BoxShape.circle,
            ),
            child: Icon(
              room.status == 'tersedia'
                  ? Icons.check_circle_rounded
                  : room.status == 'digunakan'
                      ? Icons.person_rounded
                      : Icons.build_rounded,
              color: color,
              size: 22,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  statusLabel(room.status),
                  style: TextStyle(
                    color: color,
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                  ),
                ),
                if (room.alasanStatus != null &&
                    room.alasanStatus!.isNotEmpty)
                  Text(
                    room.alasanStatus!,
                    style: TextStyle(color: color.withAlpha(180), fontSize: 13),
                  )
                else
                  Text(
                    room.status == 'tersedia'
                        ? 'Ruangan siap digunakan'
                        : room.status == 'digunakan'
                            ? 'Sedang ada kegiatan'
                            : 'Tidak dapat digunakan sementara',
                    style: TextStyle(
                        color: color.withAlpha(180), fontSize: 13),
                  ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

// ── Info card ─────────────────────────────────────────────────────────────────
class _InfoCard extends StatelessWidget {
  final RoomModel room;
  const _InfoCard({required this.room});

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(color: Colors.black.withAlpha(10), blurRadius: 6),
        ],
      ),
      child: Column(
        children: [
          _Row(icon: Icons.business_rounded, label: 'Gedung',
              value: room.namaGedung ?? '-'),
          _Divider(),
          _Row(icon: Icons.layers_rounded, label: 'Lantai',
              value: room.labelLantai?.isNotEmpty == true
                  ? room.labelLantai!
                  : 'Lantai ${room.nomorLantai ?? '-'}'),
          _Divider(),
          _Row(icon: Icons.category_rounded, label: 'Tipe',
              value: tipeLabel(room.tipe)),
          _Divider(),
          _Row(icon: Icons.people_rounded, label: 'Kapasitas',
              value: '${room.kapasitas} orang', isLast: true),
        ],
      ),
    );
  }
}

class _Row extends StatelessWidget {
  final IconData icon;
  final String label;
  final String value;
  final bool isLast;
  const _Row({required this.icon, required this.label, required this.value, this.isLast = false});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
      child: Row(
        children: [
          Icon(icon, color: AppColors.primary, size: 20),
          const SizedBox(width: 12),
          Text(label,
              style: const TextStyle(
                  color: AppColors.textSecondary, fontSize: 14)),
          Expanded(
            child: Text(
              value,
              style: const TextStyle(
                  color: AppColors.textPrimary,
                  fontWeight: FontWeight.w600,
                  fontSize: 14),
              overflow: TextOverflow.ellipsis,
              textAlign: TextAlign.end,
              maxLines: 1,
            ),
          ),
        ],
      ),
    );
  }
}

class _Divider extends StatelessWidget {
  @override
  Widget build(BuildContext context) =>
      const Divider(height: 1, indent: 48, endIndent: 16);
}

// ── Facilities card ───────────────────────────────────────────────────────────
class _FacilitiesCard extends StatelessWidget {
  final RoomModel room;
  const _FacilitiesCard({required this.room});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(color: Colors.black.withAlpha(10), blurRadius: 6),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              const Icon(Icons.check_circle_outline_rounded,
                  color: AppColors.primary, size: 20),
              const SizedBox(width: 8),
              const Text('Fasilitas',
                  style: TextStyle(
                      fontWeight: FontWeight.bold, fontSize: 15)),
            ],
          ),
          const SizedBox(height: 12),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: room.facilities
                .map((f) => Container(
                      padding: const EdgeInsets.symmetric(
                          horizontal: 12, vertical: 6),
                      decoration: BoxDecoration(
                        color: AppColors.secondary,
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: Text(f.namaFasilitas,
                          style: const TextStyle(
                              color: AppColors.primary,
                              fontSize: 13,
                              fontWeight: FontWeight.w500)),
                    ))
                .toList(),
          ),
        ],
      ),
    );
  }
}

// ── Action buttons ────────────────────────────────────────────────────────────
class _ActionButtons extends StatelessWidget {
  final RoomModel room;
  final VoidCallback onShare;
  const _ActionButtons({required this.room, required this.onShare});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        SizedBox(
          width: double.infinity,
          child: ElevatedButton.icon(
            icon: const Icon(Icons.map_rounded),
            label: const Text('Lihat Rute ke Gedung',
                style: TextStyle(fontSize: 15)),
            onPressed: () => context.push(
              '/navigation?to_room=0'
              '&room_name=${Uri.encodeComponent('Gedung ${room.kodeGedung ?? ''}')}'
              '&gedung=${Uri.encodeComponent(room.kodeGedung ?? '')}',
            ),
            style: ElevatedButton.styleFrom(
              padding: const EdgeInsets.symmetric(vertical: 16),
              shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(14)),
            ),
          ),
        ),
        const SizedBox(height: 10),
        Row(
          children: [
            Expanded(
              child: OutlinedButton.icon(
                icon: const Icon(Icons.calendar_month_rounded),
                label: const Text('Jadwal Pemakaian'),
                onPressed: () => context.push(
                  '/schedule/${room.id}'
                  '?room_name=${Uri.encodeComponent(room.kodeRuangan)}',
                ),
                style: OutlinedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(vertical: 14),
                  side: const BorderSide(color: AppColors.primary),
                  foregroundColor: AppColors.primary,
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(14)),
                ),
              ),
            ),
            const SizedBox(width: 10),
            OutlinedButton.icon(
              icon: const Icon(Icons.share_rounded),
              label: const Text('Bagikan'),
              onPressed: onShare,
              style: OutlinedButton.styleFrom(
                padding: const EdgeInsets.symmetric(
                    vertical: 14, horizontal: 16),
                side: const BorderSide(color: AppColors.primary),
                foregroundColor: AppColors.primary,
                shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(14)),
              ),
            ),
          ],
        ),
      ],
    );
  }
}

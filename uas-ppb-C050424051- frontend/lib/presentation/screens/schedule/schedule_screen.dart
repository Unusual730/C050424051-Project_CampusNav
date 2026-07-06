import 'package:flutter/material.dart';
import '../../../core/constants/app_colors.dart';
import '../../../core/utils/helpers.dart';
import '../../../data/models/schedule_model.dart';
import '../../../data/repositories/room_repository.dart';
import '../../../data/services/api_service.dart';
import '../../widgets/loading_widget.dart';

class ScheduleScreen extends StatefulWidget {
  final int roomId;
  final String roomName;

  const ScheduleScreen({
    super.key,
    required this.roomId,
    this.roomName = '',
  });

  @override
  State<ScheduleScreen> createState() => _ScheduleScreenState();
}

class _ScheduleScreenState extends State<ScheduleScreen> {
  final _repo = RoomRepository(ApiService());
  final _hariList = [
    'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'
  ];

  List<ScheduleModel> _schedules = [];
  bool _loading = true;
  String? _error;
  late String _selectedHari;

  @override
  void initState() {
    super.initState();
    _selectedHari = todayHari();
    _load();
  }

  Future<void> _load() async {
    setState(() { _loading = true; _error = null; });
    try {
      final data = await _repo.getRoomSchedule(
          widget.roomId, hari: _selectedHari);
      if (mounted) setState(() { _schedules = data; _loading = false; });
    } catch (e) {
      if (mounted) setState(() { _error = e.toString(); _loading = false; });
    }
  }

  int get _totalMenitTerpakai {
    return _schedules.fold(0, (sum, s) {
      final mulai = _parseTime(s.jamMulai);
      final selesai = _parseTime(s.jamSelesai);
      return sum + selesai.difference(mulai).inMinutes;
    });
  }

  DateTime _parseTime(String hhmm) {
    final parts = hhmm.split(':');
    final now = DateTime.now();
    return DateTime(now.year, now.month, now.day,
        int.tryParse(parts[0]) ?? 0, int.tryParse(parts[1]) ?? 0);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: Text(widget.roomName.isEmpty
            ? 'Jadwal Ruangan'
            : 'Jadwal ${widget.roomName}'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
        elevation: 0,
      ),
      body: Column(
        children: [
          // ── Day selector ──────────────────────────────────────────────
          Container(
            color: AppColors.primary,
            padding: const EdgeInsets.only(bottom: 12),
            child: SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 12),
              child: Row(
                children: _hariList.map((h) {
                  final selected = _selectedHari == h;
                  final isToday = h == todayHari();
                  return Padding(
                    padding: const EdgeInsets.only(right: 8),
                    child: GestureDetector(
                      onTap: () {
                        setState(() => _selectedHari = h);
                        _load();
                      },
                      child: Container(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 16, vertical: 8),
                        decoration: BoxDecoration(
                          color: selected
                              ? Colors.white
                              : Colors.white.withAlpha(25),
                          borderRadius: BorderRadius.circular(20),
                          border: isToday && !selected
                              ? Border.all(
                                  color: Colors.white.withAlpha(120))
                              : null,
                        ),
                        child: Text(
                          hariLabel(h).substring(0, 3).toUpperCase(),
                          style: TextStyle(
                            color: selected
                                ? AppColors.primary
                                : Colors.white,
                            fontWeight: FontWeight.bold,
                            fontSize: 13,
                          ),
                        ),
                      ),
                    ),
                  );
                }).toList(),
              ),
            ),
          ),

          // ── Summary bar ───────────────────────────────────────────────
          if (!_loading && _error == null)
            Container(
              color: Colors.white,
              padding: const EdgeInsets.symmetric(
                  horizontal: 16, vertical: 12),
              child: Row(
                children: [
                  _SummaryBadge(
                    icon: Icons.event_note_rounded,
                    label: '${_schedules.length} jadwal',
                    color: AppColors.primary,
                  ),
                  const SizedBox(width: 12),
                  if (_schedules.isNotEmpty) ...[
                    _SummaryBadge(
                      icon: Icons.access_time_rounded,
                      label: '${(_totalMenitTerpakai / 60).toStringAsFixed(1)} jam terpakai',
                      color: AppColors.statusDigunakan,
                    ),
                  ] else ...[
                    _SummaryBadge(
                      icon: Icons.check_circle_rounded,
                      label: 'Bebas seharian',
                      color: AppColors.statusTersedia,
                    ),
                  ],
                ],
              ),
            ),

          const Divider(height: 1),

          // ── Content ───────────────────────────────────────────────────
          Expanded(
            child: _loading
                ? const CenteredLoading()
                : _error != null
                    ? ErrorWidget2(message: _error!, onRetry: _load)
                    : _schedules.isEmpty
                        ? _EmptyDay(hari: hariLabel(_selectedHari))
                        : _TimelineView(schedules: _schedules),
          ),
        ],
      ),
    );
  }
}

// ── Summary badge ──────────────────────────────────────────────────────────────
class _SummaryBadge extends StatelessWidget {
  final IconData icon;
  final String label;
  final Color color;
  const _SummaryBadge(
      {required this.icon, required this.label, required this.color});

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(icon, size: 16, color: color),
        const SizedBox(width: 4),
        Text(label,
            style: TextStyle(
                color: color,
                fontSize: 13,
                fontWeight: FontWeight.w600)),
      ],
    );
  }
}

// ── Empty state ────────────────────────────────────────────────────────────────
class _EmptyDay extends StatelessWidget {
  final String hari;
  const _EmptyDay({required this.hari});

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            padding: const EdgeInsets.all(24),
            decoration: BoxDecoration(
              color: AppColors.statusTersedia.withAlpha(20),
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.event_available_rounded,
                size: 56, color: AppColors.statusTersedia),
          ),
          const SizedBox(height: 20),
          Text(
            'Tidak ada jadwal hari $hari',
            style: const TextStyle(
                color: AppColors.textPrimary,
                fontSize: 16,
                fontWeight: FontWeight.w600),
          ),
          const SizedBox(height: 8),
          const Text(
            'Ruangan tersedia sepanjang hari ini',
            style: TextStyle(
                color: AppColors.statusTersedia,
                fontWeight: FontWeight.w500,
                fontSize: 13),
          ),
        ],
      ),
    );
  }
}

// ── Timeline view ──────────────────────────────────────────────────────────────
class _TimelineView extends StatelessWidget {
  final List<ScheduleModel> schedules;
  const _TimelineView({required this.schedules});

  @override
  Widget build(BuildContext context) {
    final sorted = List<ScheduleModel>.from(schedules)
      ..sort((a, b) => a.jamMulai.compareTo(b.jamMulai));

    return ListView.builder(
      padding: const EdgeInsets.fromLTRB(16, 16, 16, 24),
      itemCount: sorted.length,
      itemBuilder: (_, i) {
        final s = sorted[i];
        final isLast = i == sorted.length - 1;
        return _TimelineItem(schedule: s, isLast: isLast);
      },
    );
  }
}

// ── Timeline item ──────────────────────────────────────────────────────────────
class _TimelineItem extends StatelessWidget {
  final ScheduleModel schedule;
  final bool isLast;
  const _TimelineItem({required this.schedule, required this.isLast});

  @override
  Widget build(BuildContext context) {
    return IntrinsicHeight(
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Time axis
          SizedBox(
            width: 60,
            child: Column(
              children: [
                Text(
                  formatTime(schedule.jamMulai),
                  style: const TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.bold,
                    color: AppColors.primary,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  formatTime(schedule.jamSelesai),
                  style: const TextStyle(
                      fontSize: 11, color: AppColors.textSecondary),
                ),
              ],
            ),
          ),
          // Dot + line
          Column(
            children: [
              Container(
                width: 14,
                height: 14,
                margin: const EdgeInsets.only(top: 2),
                decoration: const BoxDecoration(
                  color: AppColors.statusDigunakan,
                  shape: BoxShape.circle,
                ),
              ),
              if (!isLast)
                Expanded(
                  child: Container(
                    width: 2,
                    color: Colors.grey.shade200,
                  ),
                ),
            ],
          ),
          const SizedBox(width: 12),
          // Card
          Expanded(
            child: Padding(
              padding: const EdgeInsets.only(bottom: 16),
              child: Container(
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                        color: Colors.black.withAlpha(10), blurRadius: 6),
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Expanded(
                          child: Text(
                            schedule.namaKegiatan,
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 14,
                              color: AppColors.textPrimary,
                            ),
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(
                              horizontal: 8, vertical: 3),
                          decoration: BoxDecoration(
                            color: schedule.tipe == 'rutin'
                                ? AppColors.secondary
                                : Colors.purple.shade50,
                            borderRadius: BorderRadius.circular(8),
                          ),
                          child: Text(
                            schedule.tipe == 'rutin' ? 'Rutin' : 'Sekali',
                            style: TextStyle(
                              fontSize: 11,
                              fontWeight: FontWeight.w600,
                              color: schedule.tipe == 'rutin'
                                  ? AppColors.primary
                                  : Colors.purple.shade700,
                            ),
                          ),
                        ),
                      ],
                    ),
                    if (schedule.namaPengguna.isNotEmpty) ...[
                      const SizedBox(height: 6),
                      Row(
                        children: [
                          const Icon(Icons.person_rounded,
                              size: 14, color: AppColors.textSecondary),
                          const SizedBox(width: 4),
                          Text(
                            schedule.namaPengguna,
                            style: const TextStyle(
                                fontSize: 12,
                                color: AppColors.textSecondary),
                          ),
                        ],
                      ),
                    ],
                    if (schedule.tanggal != null) ...[
                      const SizedBox(height: 4),
                      Row(
                        children: [
                          const Icon(Icons.calendar_today_rounded,
                              size: 13, color: AppColors.textSecondary),
                          const SizedBox(width: 4),
                          Text(
                            formatDate(schedule.tanggal),
                            style: const TextStyle(
                                fontSize: 12,
                                color: AppColors.textSecondary),
                          ),
                        ],
                      ),
                    ],
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import '../../../core/constants/app_colors.dart';
import '../../../data/models/building_model.dart';
import '../../../data/repositories/building_repository.dart';
import '../../../data/services/api_service.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  final _searchController = TextEditingController();
  final _repo = BuildingRepository(ApiService());
  List<BuildingModel> _buildings = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _loadBuildings();
  }

  Future<void> _loadBuildings() async {
    setState(() { _loading = true; _error = null; });
    try {
      final data = await _repo.getBuildings();
      if (mounted) setState(() { _buildings = data; _loading = false; });
    } catch (e) {
      if (mounted) setState(() { _error = e.toString(); _loading = false; });
    }
  }

  void _search() {
    final q = _searchController.text.trim();
    context.push('/search?q=${Uri.encodeComponent(q)}');
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      body: RefreshIndicator(
        onRefresh: _loadBuildings,
        child: CustomScrollView(
          physics: const AlwaysScrollableScrollPhysics(),
          slivers: [
            // ── Header ─────────────────────────────────────────────
            SliverToBoxAdapter(
              child: Container(
                decoration: const BoxDecoration(
                  gradient: LinearGradient(
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                    colors: [AppColors.primary, Color(0xFF1976D2)],
                  ),
                ),
                child: SafeArea(
                  bottom: false,
                  child: Padding(
                    padding: const EdgeInsets.fromLTRB(16, 2, 16, 10),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        // Topbar
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.center,
                          children: [
                            const Expanded(
                              child: Row(
                                crossAxisAlignment: CrossAxisAlignment.baseline,
                                textBaseline: TextBaseline.alphabetic,
                                children: [
                                  Text(
                                    'CampusNav',
                                    style: TextStyle(
                                      color: Colors.white,
                                      fontSize: 20,
                                      fontWeight: FontWeight.bold,
                                      letterSpacing: -0.5,
                                    ),
                                  ),
                                  SizedBox(width: 6),
                                  Text(
                                    'POLIBAN',
                                    style: TextStyle(
                                      color: Colors.white60,
                                      fontSize: 11,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                            GestureDetector(
                              onTap: () => context.push('/admin/login'),
                              child: Container(
                                padding: const EdgeInsets.symmetric(
                                    horizontal: 10, vertical: 5),
                                decoration: BoxDecoration(
                                  color: Colors.white.withAlpha(30),
                                  borderRadius: BorderRadius.circular(20),
                                  border: Border.all(
                                      color: Colors.white.withAlpha(60)),
                                ),
                                child: const Row(
                                  mainAxisSize: MainAxisSize.min,
                                  children: [
                                    Icon(Icons.admin_panel_settings,
                                        color: Colors.white70, size: 14),
                                    SizedBox(width: 4),
                                    Text('Admin',
                                        style: TextStyle(
                                            color: Colors.white70,
                                            fontSize: 11)),
                                  ],
                                ),
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 8),
                        // Search bar
                        Container(
                          decoration: BoxDecoration(
                            color: Colors.white,
                            borderRadius: BorderRadius.circular(14),
                            boxShadow: [
                              BoxShadow(
                                color: Colors.black.withAlpha(25),
                                blurRadius: 8,
                                offset: const Offset(0, 2),
                              ),
                            ],
                          ),
                          child: TextField(
                            controller: _searchController,
                            onSubmitted: (_) => _search(),
                            decoration: InputDecoration(
                              hintText: 'Cari ruangan, gedung...',
                              hintStyle: const TextStyle(
                                  color: AppColors.textSecondary, fontSize: 15),
                              prefixIcon: const Icon(Icons.search,
                                  color: AppColors.primary),
                              suffixIcon: IconButton(
                                icon: const Icon(Icons.arrow_forward_rounded,
                                    color: AppColors.primary),
                                onPressed: _search,
                              ),
                              border: InputBorder.none,
                              contentPadding: const EdgeInsets.symmetric(
                                  horizontal: 16, vertical: 16),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              ),
            ),

            // ── Body ───────────────────────────────────────────────
            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // ── Gedung Kampus ──
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text(
                          'Gedung Kampus',
                          style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                            color: AppColors.textPrimary,
                          ),
                        ),
                        if (_buildings.isNotEmpty)
                          TextButton(
                            onPressed: () => context.push('/search'),
                            style: TextButton.styleFrom(
                              padding: EdgeInsets.zero,
                              minimumSize: Size.zero,
                            ),
                            child: const Text('Lihat Semua',
                                style: TextStyle(
                                    color: AppColors.primary, fontSize: 13)),
                          ),
                      ],
                    ),
                    const SizedBox(height: 12),

                    if (_loading)
                      _BuildingShimmer()
                    else if (_error != null)
                      _ErrorCard(message: _error!, onRetry: _loadBuildings)
                    else if (_buildings.isEmpty)
                      const _EmptyBuildings()
                    else
                      SizedBox(
                        height: 178,
                        child: ListView.builder(
                          scrollDirection: Axis.horizontal,
                          itemCount: _buildings.length,
                          itemBuilder: (_, i) =>
                              _BuildingCard(building: _buildings[i]),
                        ),
                      ),

                    const SizedBox(height: 28),

                    // ── Fitur Utama ──
                    const Text(
                      'Fitur Utama',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                        color: AppColors.textPrimary,
                      ),
                    ),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Expanded(
                          child: _FeatureCard(
                            icon: Icons.search_rounded,
                            label: 'Cari Ruangan',
                            subtitle: 'Cari berdasarkan kode, tipe, atau fasilitas',
                            color: AppColors.primary,
                            onTap: () => context.push('/search'),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: _FeatureCard(
                            icon: Icons.map_rounded,
                            label: 'Navigasi',
                            subtitle: 'Temukan rute ke ruangan tujuanmu',
                            color: const Color(0xFF00897B),
                            onTap: () =>
                                context.push('/navigation?to_room=0'),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 28),

                    // ── Quick Search by Building ──
                    if (_buildings.isNotEmpty) ...[
                      const Text(
                        'Cari per Gedung',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: AppColors.textPrimary,
                        ),
                      ),
                      const SizedBox(height: 12),
                      Wrap(
                        spacing: 10,
                        runSpacing: 10,
                        children: _buildings.map((b) {
                          return ActionChip(
                            avatar: const Icon(Icons.business,
                                size: 16, color: AppColors.primary),
                            label: Text(b.kode),
                            backgroundColor: AppColors.secondary,
                            labelStyle: const TextStyle(
                              color: AppColors.primary,
                              fontWeight: FontWeight.w600,
                            ),
                            onPressed: () => context.push(
                              '/search?gedung=${Uri.encodeComponent(b.kode)}',
                            ),
                          );
                        }).toList(),
                      ),
                    ],

                    const SizedBox(height: 20),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// ── Building shimmer placeholder ──────────────────────────────────────────────
class _BuildingShimmer extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 178,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        itemCount: 3,
        itemBuilder: (_, i) => Container(
          width: 150,
          margin: const EdgeInsets.only(right: 12),
          decoration: BoxDecoration(
            color: Colors.grey.shade200,
            borderRadius: BorderRadius.circular(16),
          ),
        ),
      ),
    );
  }
}

// ── Error card ────────────────────────────────────────────────────────────────
class _ErrorCard extends StatelessWidget {
  final String message;
  final VoidCallback onRetry;
  const _ErrorCard({required this.message, required this.onRetry});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.red.shade50,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: Colors.red.shade200),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Row(
            children: [
              Icon(Icons.wifi_off_rounded,
                  color: Colors.red.shade600, size: 20),
              const SizedBox(width: 10),
              Expanded(
                child: Text(
                  'Tidak bisa terhubung ke server.\n$message',
                  style: TextStyle(
                      color: Colors.red.shade700, fontSize: 13),
                ),
              ),
            ],
          ),
          const SizedBox(height: 8),
          TextButton.icon(
            onPressed: onRetry,
            icon: const Icon(Icons.refresh),
            label: const Text('Coba Lagi'),
          ),
        ],
      ),
    );
  }
}

// ── Empty state ───────────────────────────────────────────────────────────────
class _EmptyBuildings extends StatelessWidget {
  const _EmptyBuildings();

  @override
  Widget build(BuildContext context) {
    return const Center(
      child: Padding(
        padding: EdgeInsets.symmetric(vertical: 24),
        child: Text(
          'Tidak ada gedung ditemukan.\nTarik ke bawah untuk muat ulang.',
          textAlign: TextAlign.center,
          style: TextStyle(color: AppColors.textSecondary),
        ),
      ),
    );
  }
}

// ── Building card (horizontal scroll) ────────────────────────────────────────
class _BuildingCard extends StatelessWidget {
  final BuildingModel building;
  const _BuildingCard({required this.building});

  static const _gradients = [
    [Color(0xFF1565C0), Color(0xFF1976D2)],
    [Color(0xFF00695C), Color(0xFF00897B)],
    [Color(0xFF6A1B9A), Color(0xFF8E24AA)],
    [Color(0xFFE65100), Color(0xFFEF6C00)],
  ];

  @override
  Widget build(BuildContext context) {
    final idx = building.id % _gradients.length;
    final colors = _gradients[idx];

    return GestureDetector(
      onTap: () => context.push(
        '/search?gedung=${Uri.encodeComponent(building.kode)}',
      ),
      child: Container(
        width: 150,
        margin: const EdgeInsets.only(right: 12),
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
            colors: colors,
          ),
          borderRadius: BorderRadius.circular(16),
          boxShadow: [
            BoxShadow(
              color: colors[0].withAlpha(80),
              blurRadius: 8,
              offset: const Offset(0, 4),
            ),
          ],
        ),
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              padding: const EdgeInsets.all(10),
              decoration: BoxDecoration(
                color: Colors.white.withAlpha(40),
                borderRadius: BorderRadius.circular(12),
              ),
              child: const Icon(Icons.business_rounded,
                  color: Colors.white, size: 28),
            ),
            const Spacer(),
            Text(
              building.kode,
              style: const TextStyle(
                color: Colors.white,
                fontWeight: FontWeight.bold,
                fontSize: 18,
                letterSpacing: -0.3,
              ),
            ),
            const SizedBox(height: 2),
            Text(
              building.nama,
              style: TextStyle(
                color: Colors.white.withAlpha(210),
                fontSize: 11,
              ),
              maxLines: 2,
              overflow: TextOverflow.ellipsis,
            ),
            const SizedBox(height: 8),
            Row(
              children: [
                const Icon(Icons.layers, color: Colors.white70, size: 13),
                const SizedBox(width: 4),
                Text(
                  '${building.jumlahLantai} Lantai',
                  style: const TextStyle(color: Colors.white70, fontSize: 12),
                ),
                if (building.totalRooms > 0) ...[
                  const SizedBox(width: 8),
                  const Icon(Icons.meeting_room, color: Colors.white70, size: 13),
                  const SizedBox(width: 4),
                  Text(
                    '${building.totalRooms}',
                    style:
                        const TextStyle(color: Colors.white70, fontSize: 12),
                  ),
                ],
              ],
            ),
          ],
        ),
      ),
    );
  }
}

// ── Feature card ──────────────────────────────────────────────────────────────
class _FeatureCard extends StatelessWidget {
  final IconData icon;
  final String label;
  final String subtitle;
  final Color color;
  final VoidCallback onTap;

  const _FeatureCard({
    required this.icon,
    required this.label,
    required this.subtitle,
    required this.color,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.all(18),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(16),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withAlpha(13),
              blurRadius: 8,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              padding: const EdgeInsets.all(10),
              decoration: BoxDecoration(
                color: color.withAlpha(20),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Icon(icon, color: color, size: 28),
            ),
            const SizedBox(height: 12),
            Text(
              label,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                color: AppColors.textPrimary,
                fontSize: 14,
              ),
            ),
            const SizedBox(height: 4),
            Text(
              subtitle,
              style: const TextStyle(
                color: AppColors.textSecondary,
                fontSize: 11,
              ),
              maxLines: 2,
              overflow: TextOverflow.ellipsis,
            ),
          ],
        ),
      ),
    );
  }
}

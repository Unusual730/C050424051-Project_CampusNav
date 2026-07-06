import 'package:flutter/material.dart';
import '../../../core/constants/app_colors.dart';
import '../../../core/utils/helpers.dart';
import '../../../data/models/change_log_model.dart';
import '../../../data/repositories/navigation_repository.dart';
import '../../../data/services/api_service.dart';
import '../../../data/services/auth_service.dart';
import '../../widgets/loading_widget.dart';

class AdminChangeLogScreen extends StatefulWidget {
  const AdminChangeLogScreen({super.key});

  @override
  State<AdminChangeLogScreen> createState() => _AdminChangeLogScreenState();
}

class _AdminChangeLogScreenState extends State<AdminChangeLogScreen> {
  final _authService = AuthService();
  NavigationRepository? _repo;
  List<ChangeLogModel> _logs = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _init();
  }

  Future<void> _init() async {
    final token = await _authService.getToken();
    _repo = NavigationRepository(ApiService(token: token));
    _load();
  }

  Future<void> _load() async {
    setState(() { _loading = true; _error = null; });
    try {
      final logs = await _repo!.getChangeLogs();
      if (mounted) setState(() { _logs = logs; _loading = false; });
    } catch (e) {
      if (mounted) setState(() { _error = e.toString(); _loading = false; });
    }
  }

  Color _aksiColor(String aksi) {
    switch (aksi) {
      case 'tambah':
        return AppColors.statusTersedia;
      case 'ubah':
        return Colors.blue;
      case 'hapus':
        return AppColors.statusDigunakan;
      default:
        return Colors.grey;
    }
  }

  IconData _aksiIcon(String aksi) {
    switch (aksi) {
      case 'tambah':
        return Icons.add_circle;
      case 'ubah':
        return Icons.edit;
      case 'hapus':
        return Icons.delete;
      default:
        return Icons.info;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Riwayat Perubahan'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _load,
          ),
        ],
      ),
      body: _loading
          ? const LoadingList()
          : _error != null
              ? ErrorWidget2(message: _error!, onRetry: _load)
              : _logs.isEmpty
                  ? const Center(child: Text('Belum ada riwayat perubahan'))
                  : ListView.builder(
                      padding: const EdgeInsets.all(16),
                      itemCount: _logs.length,
                      itemBuilder: (_, i) {
                        final log = _logs[i];
                        final aksiColor = _aksiColor(log.aksi);
                        return Card(
                          margin: const EdgeInsets.only(bottom: 12),
                          child: Padding(
                            padding: const EdgeInsets.all(14),
                            child: Row(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Container(
                                  padding: const EdgeInsets.all(8),
                                  decoration: BoxDecoration(
                                    color: aksiColor.withAlpha(25),
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                  child: Icon(
                                    _aksiIcon(log.aksi),
                                    color: aksiColor,
                                    size: 20,
                                  ),
                                ),
                                const SizedBox(width: 12),
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Row(
                                        children: [
                                          Container(
                                            padding:
                                                const EdgeInsets.symmetric(
                                                    horizontal: 8,
                                                    vertical: 2),
                                            decoration: BoxDecoration(
                                              color:
                                                  aksiColor.withAlpha(25),
                                              borderRadius:
                                                  BorderRadius.circular(10),
                                            ),
                                            child: Text(
                                              log.aksiLabel.toUpperCase(),
                                              style: TextStyle(
                                                color: aksiColor,
                                                fontSize: 11,
                                                fontWeight: FontWeight.bold,
                                              ),
                                            ),
                                          ),
                                          const SizedBox(width: 8),
                                          Expanded(
                                            child: Text(
                                              log.tabel,
                                              style: const TextStyle(
                                                fontWeight: FontWeight.w600,
                                                color: AppColors.textPrimary,
                                              ),
                                              overflow: TextOverflow.ellipsis,
                                            ),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(height: 4),
                                      Text(
                                        'ID Record: ${log.recordId}',
                                        style: const TextStyle(
                                          fontSize: 13,
                                          color: AppColors.textSecondary,
                                        ),
                                      ),
                                      if (log.adminUsername != null) ...[
                                        const SizedBox(height: 2),
                                        Row(
                                          children: [
                                            const Icon(Icons.person,
                                                size: 12,
                                                color:
                                                    AppColors.textSecondary),
                                            const SizedBox(width: 4),
                                            Text(
                                              log.adminUsername!,
                                              style: const TextStyle(
                                                fontSize: 12,
                                                color:
                                                    AppColors.textSecondary,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ],
                                      const SizedBox(height: 4),
                                      Row(
                                        children: [
                                          const Icon(Icons.access_time,
                                              size: 12,
                                              color:
                                                  AppColors.textSecondary),
                                          const SizedBox(width: 4),
                                          Text(
                                            formatDate(log.createdAt),
                                            style: const TextStyle(
                                              fontSize: 12,
                                              color: AppColors.textSecondary,
                                            ),
                                          ),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ),
                        );
                      },
                    ),
    );
  }
}

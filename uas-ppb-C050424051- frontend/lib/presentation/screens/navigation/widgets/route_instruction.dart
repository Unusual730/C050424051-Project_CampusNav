import 'package:flutter/material.dart';
import '../../../../core/constants/app_colors.dart';

class RouteInstruction extends StatelessWidget {
  final List<String> instruksi;
  final bool lintasGedung;
  final double totalJarak;

  const RouteInstruction({
    super.key,
    required this.instruksi,
    required this.lintasGedung,
    required this.totalJarak,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
          child: Row(
            children: [
              const Icon(Icons.directions_walk,
                  color: AppColors.primary, size: 20),
              const SizedBox(width: 8),
              const Text(
                'Panduan Navigasi',
                style: TextStyle(
                  fontWeight: FontWeight.bold,
                  fontSize: 16,
                  color: AppColors.textPrimary,
                ),
              ),
              const Spacer(),
              Container(
                padding:
                    const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                decoration: BoxDecoration(
                  color: AppColors.secondary,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Text(
                  '±${totalJarak.toStringAsFixed(0)} m',
                  style: const TextStyle(
                    color: AppColors.primary,
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ),
            ],
          ),
        ),
        if (lintasGedung) ...[
          Container(
            margin: const EdgeInsets.symmetric(horizontal: 16),
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: Colors.orange.shade50,
              borderRadius: BorderRadius.circular(10),
              border: Border.all(color: Colors.orange.shade200),
            ),
            child: Row(
              children: const [
                Icon(Icons.swap_horiz, color: Colors.orange, size: 20),
                SizedBox(width: 8),
                Expanded(
                  child: Text(
                    'Rute ini melewati dua gedung berbeda. Ikuti panduan keluar gedung.',
                    style: TextStyle(color: Colors.orange, fontSize: 13),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 8),
        ],
        ListView.separated(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
          itemCount: instruksi.length,
          separatorBuilder: (context, index) => const SizedBox(height: 4),
          itemBuilder: (context, i) => _InstructionStep(
            step: i + 1,
            text: instruksi[i],
            isLast: i == instruksi.length - 1,
          ),
        ),
      ],
    );
  }
}

class _InstructionStep extends StatelessWidget {
  final int step;
  final String text;
  final bool isLast;

  const _InstructionStep({
    required this.step,
    required this.text,
    this.isLast = false,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Column(
          children: [
            Container(
              width: 28,
              height: 28,
              decoration: BoxDecoration(
                color: isLast ? Colors.red : AppColors.primary,
                shape: BoxShape.circle,
              ),
              child: Center(
                child: isLast
                    ? const Icon(Icons.place,
                        color: Colors.white, size: 16)
                    : Text(
                        '$step',
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 12,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
              ),
            ),
            if (!isLast)
              Container(
                width: 2,
                height: 24,
                color: AppColors.divider,
              ),
          ],
        ),
        const SizedBox(width: 12),
        Expanded(
          child: Padding(
            padding: const EdgeInsets.only(top: 4),
            child: Text(
              text,
              style: TextStyle(
                fontSize: 14,
                color: isLast
                    ? Colors.red.shade700
                    : AppColors.textPrimary,
                fontWeight:
                    isLast ? FontWeight.w600 : FontWeight.normal,
              ),
            ),
          ),
        ),
      ],
    );
  }
}

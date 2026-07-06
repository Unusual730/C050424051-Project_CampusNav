import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../constants/app_colors.dart';

String formatDate(String? dateStr) {
  if (dateStr == null) return '-';
  try {
    final date = DateTime.parse(dateStr);
    return DateFormat('dd MMM yyyy', 'id_ID').format(date);
  } catch (_) {
    return dateStr;
  }
}

String formatTime(String? timeStr) {
  if (timeStr == null) return '-';
  // time is HH:mm:ss, return HH:mm
  if (timeStr.length >= 5) return timeStr.substring(0, 5);
  return timeStr;
}

Color statusColor(String status) {
  switch (status) {
    case 'tersedia':
      return AppColors.statusTersedia;
    case 'digunakan':
      return AppColors.statusDigunakan;
    case 'pemeliharaan':
      return AppColors.statusPemeliharaan;
    default:
      return Colors.grey;
  }
}

String statusLabel(String status) {
  switch (status) {
    case 'tersedia':
      return 'Tersedia';
    case 'digunakan':
      return 'Digunakan';
    case 'pemeliharaan':
      return 'Pemeliharaan';
    default:
      return status;
  }
}

String tipeLabel(String tipe) {
  switch (tipe) {
    case 'kelas':
      return 'Kelas';
    case 'laboratorium':
      return 'Laboratorium';
    case 'kantor':
      return 'Kantor';
    case 'aula':
      return 'Aula';
    case 'toilet':
      return 'Toilet';
    case 'mushola':
      return 'Mushola';
    default:
      return tipe;
  }
}

String hariLabel(String hari) {
  switch (hari) {
    case 'senin':
      return 'Senin';
    case 'selasa':
      return 'Selasa';
    case 'rabu':
      return 'Rabu';
    case 'kamis':
      return 'Kamis';
    case 'jumat':
      return "Jum'at";
    case 'sabtu':
      return 'Sabtu';
    case 'minggu':
      return 'Minggu';
    default:
      return hari;
  }
}

String todayHari() {
  final days = [
    'minggu',
    'senin',
    'selasa',
    'rabu',
    'kamis',
    'jumat',
    'sabtu'
  ];
  return days[DateTime.now().weekday % 7];
}

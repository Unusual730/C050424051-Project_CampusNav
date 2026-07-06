# Catatan Troubleshooting: Masalah Koneksi Aplikasi Mobile ke Backend

**Proyek**: CampusNav (Sistem Informasi Lokasi Ruangan & Navigasi Kampus POLIBAN)
**Komponen**: Backend Laravel (`uas-ppb-C050424051-backend`) & Frontend Flutter (`campusnav_fe`)

---

## 1. Gejala yang Muncul

Saat aplikasi mobile (Flutter) dijalankan — baik di HP fisik maupun di Chrome (Flutter Web) — muncul error:

```
Tidak bisa terhubung ke server.
TimeoutException after 0:00:15.000000: Future not completed
```

Error ini muncul di halaman Beranda (gagal memuat daftar gedung) dan menyebar ke semua fitur lain yang butuh data dari backend (pencarian ruangan, navigasi, dsb).

---

## 2. Analisis Akar Masalah

Ditemukan **dua penyebab berbeda** yang sama-sama menghasilkan gejala di atas:

### a. Server backend belum/tidak berjalan
Server Laravel (`php artisan serve`) sempat tidak aktif — tidak ada proses PHP yang listen di port 8000 sama sekali. Aplikasi otomatis timeout karena tidak ada yang merespons di alamat manapun.

### b. Alamat IP backend berubah-ubah, tapi di-hardcode di kode frontend
Base URL API di frontend disimpan sebagai konstanta tetap:

```dart
// lib/core/constants/api_constants.dart
static const String baseUrl = 'http://<IP-LAPTOP>:8000/api';
```

Nilai `<IP-LAPTOP>` ini adalah alamat IPv4 laptop developer di jaringan Wi-Fi/hotspot tertentu — didapat dari DHCP dan **berubah setiap kali laptop berpindah/bergabung ke jaringan yang berbeda** (mis. ganti hotspot HP, ganti Wi-Fi kampus, dsb). Dalam proses debugging ini, IP laptop tercatat berubah tiga kali dalam beberapa jam (`10.254.76.149` → `10.82.103.149` → `10.10.1.56`), sementara kode frontend tidak otomatis mengikuti perubahan tersebut — sehingga aplikasi mencoba menghubungi alamat lama yang sudah tidak valid.

### c. Kasus khusus: testing lewat Chrome (Flutter Web)
Saat aplikasi dijalankan sebagai **Flutter Web di Chrome pada laptop yang sama dengan server**, memakai IP LAN sebenarnya tidak diperlukan — dan tetap rawan gagal kalau IP LAN berubah. Solusi yang lebih stabil untuk skenario ini adalah memakai `http://127.0.0.1:8000/api` (localhost), karena Chrome dan server Laravel berjalan di mesin yang sama sehingga alamat ini tidak terpengaruh oleh perubahan jaringan Wi-Fi sama sekali.

Sempat dicek juga kemungkinan masalah **CORS** (karena browser menerapkan kebijakan CORS, sedangkan aplikasi mobile fisik tidak) — namun `config/cors.php` di backend sudah dikonfigurasi `allowed_origins => ['*']`, sehingga CORS bukan penyebab masalah di kasus ini.

---

## 3. Langkah Penyelesaian

1. **Memastikan server backend menyala** dan listen di semua interface (bukan cuma `127.0.0.1`), supaya bisa diakses dari HP fisik lewat jaringan lokal:
   ```
   php artisan serve --host=0.0.0.0 --port=8000
   ```
2. **Mengecek IP aktif laptop** setiap kali jaringan berganti:
   ```
   ipconfig   →   lihat bagian "Wireless LAN adapter Wi-Fi" → IPv4 Address
   ```
3. **Menyesuaikan `baseUrl`** di `lib/core/constants/api_constants.dart` sesuai skenario testing:
   - Device fisik via hotspot/Wi-Fi → pakai IP LAN laptop hasil `ipconfig` (mis. `http://10.10.1.56:8000/api`).
   - Chrome/Flutter Web di laptop yang sama dengan server → pakai `http://127.0.0.1:8000/api`.
   - Android Emulator → pakai `http://10.0.2.2:8000/api` (alias bawaan emulator ke localhost host).
4. **Full restart aplikasi** (bukan sekadar hot reload) setelah mengubah nilai `baseUrl`, karena nilai tersebut adalah `const` yang di-*compile* — hot reload biasa tidak selalu memuat ulang nilainya, sedangkan hot restart (`Shift+R`) atau `flutter run` ulang akan menjaminnya.

---

## 4. Kenapa Ini Terjadi (Konteks Pembelajaran)

Setup ini adalah pola umum saat development mobile app yang mengonsumsi backend lokal (belum di-deploy ke server publik/cloud): frontend butuh tahu alamat IP backend secara eksplisit, dan alamat itu **tidak statis** kalau backend hanya dijalankan di laptop developer melalui jaringan Wi-Fi/hotspot yang berubah-ubah (beda dengan alamat domain/production yang tetap). Ini murni konsekuensi dari environment development lokal, bukan bug pada logika aplikasi.

---


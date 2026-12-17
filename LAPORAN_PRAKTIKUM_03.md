# LAPORAN PRAKTIKUM 3

## PEMROGRAMAN WEB BERBASIS FRAMEWORK

**Nama Praktikum:** Pengembangan Sistem Pelaporan Cerdas Banjir dan Kerusakan Lingkungan  
**Framework:** Laravel 12  
**Nama:** [TULIS NAMA]  
**NIM:** [TULIS NIM]  
**Kelas:** [TULIS KELAS]  
**Dosen Pengampu:** [TULIS NAMA DOSEN]  
**Tanggal:** 17 Desember 2026

---

## 1. Pendahuluan

### 1.1 Latar Belakang

Pelaporan kejadian bencana dan kerusakan lingkungan oleh masyarakat membutuhkan kanal informasi yang mudah digunakan serta terintegrasi dengan instansi penanganan. Sistem ini dikembangkan sebagai aplikasi web berbasis Laravel untuk menyediakan layanan pelaporan banjir, laporan warga, pemantauan CCTV, dan daftar instansi terkait.

### 1.2 Tujuan Praktikum

Tujuan praktikum ini adalah:

1. Mengimplementasikan aplikasi web dengan Laravel.
2. Membuat route, controller, view, dan layout.
3. Membuat form pelaporan dengan validasi server-side.
4. Menampilkan data laporan banjir beserta status tingkat bahaya.
5. Menguji aplikasi menggunakan perintah Laravel dan PHPUnit.

---

## 2. Lingkungan Praktikum

| Komponen | Keterangan |
|---|---|
| Bahasa Pemrograman | PHP 8.3.37 |
| Framework | Laravel 12 |
| Sistem Operasi | Microsoft Windows |
| Basis Data | SQLite |
| Server Pengembangan | Laravel Artisan Serve |
| Template Engine | Blade |
| Pengujian | PHPUnit melalui `php artisan test` |

---

## 3. Analisis dan Perancangan Sistem

### 3.1 Gambaran Sistem

Aplikasi bernama **Smart Reporting & LaporBanjir** memiliki beberapa fungsi utama:

- Menampilkan beranda Smart Reporting.
- Memasukkan laporan banjir oleh masyarakat.
- Memvalidasi nama pelapor, lokasi, dan tinggi genangan.
- Menampilkan konfirmasi setelah laporan dikirim.
- Menampilkan daftar laporan banjir beserta status Waspada, Siaga, atau Awas.
- Menampilkan laporan warga.
- Menampilkan daftar kamera pemantauan CCTV.
- Menampilkan informasi instansi terkait.

### 3.2 Alur Pelaporan Banjir

1. Pengguna membuka halaman form pelaporan.
2. Pengguna mengisi nama, lokasi kejadian, dan tinggi genangan.
3. Server memvalidasi data melalui `FloodReportController::store()`.
4. Jika valid, aplikasi mengarahkan pengguna ke halaman konfirmasi.
5. Data pelaporan ditampilkan pada halaman konfirmasi.
6. Pengguna dapat membuka daftar laporan banjir.

---

## 4. Implementasi

### 4.1 Routing

Routing aplikasi didefinisikan pada `routes/web.php`. Aplikasi memiliki sembilan route untuk beranda, pelaporan banjir, daftar laporan, laporan warga, CCTV, dan instansi.

| Metode | URL | Fungsi | Nama Route |
|---|---|---|---|
| GET | `/` | Beranda Smart Reporting | `home` |
| GET | `/lapor-banjir` | Menampilkan form | `flood.create` |
| POST | `/lapor-banjir` | Memproses laporan | `flood.store` |
| GET | `/laporan-banjir` | Daftar laporan banjir | `flood.index` |
| GET | `/laporan-banjir/konfirmasi` | Konfirmasi laporan | `flood.confirmation` |
| GET | `/smart-reporting` | Beranda Smart Reporting | `smart.home` |
| GET | `/smart-reporting/laporan-warga` | Laporan warga | `smart.reports` |
| GET | `/smart-reporting/pemantauan-cctv` | Pemantauan CCTV | `smart.cctv` |
| GET | `/smart-reporting/instansi` | Informasi instansi | `smart.institutions` |

### 4.2 Controller

Kontroler utama terletak pada `app/Http/Controllers/FloodReportController.php`.

Metode yang digunakan antara lain:

- `create()` menampilkan form pelaporan.
- `store()` melakukan validasi dan menyimpan data sementara pada session.
- `confirmation()` menampilkan hasil pelaporan.
- `index()` menampilkan daftar laporan banjir.
- `smartHome()` menampilkan beranda dan laporan terbaru.
- `communityReports()` menampilkan laporan warga.
- `cctv()` menampilkan daftar kamera aktif.
- `institutions()` menampilkan daftar instansi.

### 4.3 Validasi Form

Pada metode `store()`, Laravel digunakan untuk memvalidasi input dengan ketentuan berikut:

- `nama`: wajib diisi, bertipe string, dan maksimal 100 karakter.
- `lokasi`: wajib diisi, bertipe string, dan maksimal 150 karakter.
- `tinggi`: wajib diisi, bertipe integer, dan minimal bernilai 0.

Input yang tidak valid akan dikembalikan ke form beserta pesan kesalahan.

### 4.4 Status Ketinggian Air

Status pada kartu laporan ditentukan berdasarkan tinggi genangan:

- Tinggi kurang dari 30 cm: **Waspada**
- Tinggi 30 sampai 70 cm: **Siaga**
- Tinggi lebih dari 70 cm: **Awas**

### 4.5 Tampilan

Tampilan aplikasi dibangun menggunakan Blade dan ditempatkan dalam layout bersama pada `resources/views/layouts/app.blade.php`. Layout menyediakan navigasi utama, area konten, dan bagian footer.

View utama meliputi:

- `flood/create.blade.php`
- `flood/confirmation.blade.php`
- `flood/index.blade.php`
- `smart/home.blade.php`
- `smart/reports.blade.php`
- `smart/cctv.blade.php`
- `smart/institutions.blade.php`

---

## 5. Hasil Pengujian

### 5.1 Pengujian Route

Perintah berikut dijalankan untuk memverifikasi routing aplikasi:

```text
php artisan route:list --except-vendor
```

Hasilnya menampilkan sembilan route yang berhasil dibaca oleh Laravel.

### 5.2 Pengujian Otomatis

Perintah pengujian dijalankan:

```text
php artisan test
```

Hasil pengujian:

- Jumlah test: 2
- Test lulus: 2
- Assertions: 2
- Status: **Passed**

### 5.3 Pengujian Respons Beranda

Pengujian HTTP pada halaman beranda menghasilkan:

```text
StatusCode: 200
StatusDescription: OK
```

Hal ini menunjukkan aplikasi dapat melayani halaman utama dengan benar.

---

## 6. Bukti Implementasi

Lampirkan tangkapan layar berikut pada laporan cetak:

1. Halaman beranda.
2. Form pelaporan banjir.
3. Pesan validasi atau halaman konfirmasi.
4. Daftar laporan banjir.
5. Halaman laporan warga.
6. Halaman pemantauan CCTV.
7. Halaman daftar instansi.
8. Hasil `php artisan route:list --except-vendor`.
9. Hasil `php artisan test`.

---

## 7. Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Perintah `composer` belum dikenali pada Windows | Mengunduh dan memasang Composer melalui installer resmi dalam bentuk `composer.phar`. |
| Laravel Boost belum terpasang | Menjalankan `composer require laravel/boost --dev` dan melanjutkan proses package discovery. |
| Beberapa halaman perlu dipastikan melalui server lokal | Menjalankan `php artisan serve --host=127.0.0.1 --port=8000` dan menguji URL menggunakan curl atau browser. |

---

## 8. Kesimpulan

Praktikum berhasil membuat aplikasi web **Smart Reporting & LaporBanjir** berbasis Laravel. Aplikasi memiliki navigasi antarhalaman, form pelaporan banjir, validasi server-side, halaman konfirmasi, daftar laporan dengan status ketinggian air, laporan warga, pemantauan CCTV, dan informasi instansi terkait. Routing aplikasi terdaftar dengan lengkap dan pengujian PHPUnit melalui `php artisan test` berhasil dijalankan.

---

## 9. Saran

Pengembangan selanjutnya dapat mencakup penyimpanan data ke database, autentikasi pengguna, unggah foto lokasi, integrasi peta, API, notifikasi instansi, dashboard admin, dan pengujian fitur store serta validasi form secara otomatis.

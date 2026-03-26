# Aplikasi SAKIP - Sistem Akuntabilitas Kinerja Instansi Pemerintah

## Deskripsi
Aplikasi berbasis web untuk mendukung implementasi Peraturan Menteri PANRB Nomor 88 Tahun 2021 tentang Evaluasi Akuntabilitas Kinerja Instansi Pemerintah.

## Teknologi
- **Framework**: CodeIgniter 3
- **Database**: MySQL
- **Arsitektur**: MVC
- **UI**: Bootstrap 5 / AdminLTE
- **Autentikasi**: Role-based access control (RBAC)

## Modul Utama
1. **Perencanaan Kinerja** - Input Renstra, Perjanjian Kinerja (PK), Indikator Kinerja (IKU & IKK)
2. **Pengukuran Kinerja** - Input realisasi triwulan, perhitungan capaian
3. **Pelaporan Kinerja** - Generate LKjIP dalam format PDF
4. **Evaluasi dan Monitoring** - Penilaian evaluasi internal sesuai komponen PermenPANRB 88/2021

## User Roles
- **Admin Kabupaten**: Mengelola seluruh OPD, melihat rekap nilai SAKIP
- **Admin OPD**: Mengelola data kinerja OPD masing-masing
- **Evaluator Inspektorat**: Melakukan evaluasi dan penilaian

## Fitur Utama
- Multi OPD
- Multi tahun anggaran
- Input Renstra dan Perjanjian Kinerja
- Input Indikator Kinerja (IKU & IKK)
- Input realisasi triwulan
- Perhitungan otomatis persentase capaian
- Generate laporan LKjIP PDF
- Dashboard dengan indikator capaian kinerja
- Rekap nilai SAKIP seluruh OPD

## Struktur Database
Lihat file `database/sakip_schema.sql` untuk skema lengkap.

## Instalasi
1. Clone repository ini
2. Import database dari `database/sakip_schema.sql`
3. Konfigurasi `application/config/database.php`
4. Konfigurasi `application/config/config.php`
5. Akses aplikasi melalui browser

## Lisensi
Untuk penggunaan Pemerintah Daerah

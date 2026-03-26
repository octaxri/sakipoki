# DOKUMENTASI APLIKASI SAKIP
## Berdasarkan PermenPANRB Nomor 88 Tahun 2021

---

## 1. STRUKTUR DATABASE (ERD)

### 1.1 Entity Relationship Diagram

```
┌─────────────────┐       ┌──────────────────┐       ┌─────────────────┐
│      ROLE       │       │   TAHUN_ANGGARAN │       │       OPD       │
├─────────────────┤       ├──────────────────┤       ├─────────────────┤
│ id (PK)         │       │ id (PK)          │       │ id (PK)         │
│ nama_role       │       │ tahun            │       │ kode_opd        │
│ kode_role       │       │ status_active    │       │ nama_opd        │
│ deskripsi       │       │ tanggal_mulai    │       │ alamat          │
│ created_at      │       │ tanggal_selesai  │       │ telepon         │
│ updated_at      │       │ created_at       │       │ email           │
└────────┬────────┘       │ updated_at       │       │ kepala_opd      │
         │                └──────────────────┘       │ nip_kepala      │
         │                                           │ status_active   │
         │                                           │ created_at      │
         │                                           │ updated_at      │
         │                                           └────────┬────────┘
         │                                                    │
         ▼                                                    ▼
┌─────────────────┐                              ┌─────────────────────┐
│    PENGGUNA     │◄─────────────────────────────│      RENSTRA        │
├─────────────────┤                              ├─────────────────────┤
│ id (PK)         │                              │ id (PK)             │
│ username        │                              │ id_opd (FK)         │
│ password        │                              │ id_tahun_anggaran   │
│ nama_lengkap    │                              │ nomor_renstra       │
│ email           │                              │ tanggal_penetapan   │
│ nip             │                              │ periode_mulai       │
│ id_role (FK)    │                              │ periode_selesai     │
│ id_opd (FK)     │                              │ visi                │
│ is_active       │                              │ misi                │
│ last_login      │                              │ status_validasi     │
│ created_at      │                              │ validated_by (FK)   │
│ updated_at      │                              │ validated_at        │
└─────────────────┘                              │ notes_validation    │
                                                 │ created_at          │
                                                 │ updated_at          │
                                                 └──────────┬──────────┘
                                                            │
                    ┌───────────────────────────────────────┼───────────────────────────────────────┐
                    │                                       │                                       │
                    ▼                                       ▼                                       ▼
        ┌───────────────────────┐           ┌───────────────────────┐           ┌───────────────────────┐
        │   RENSTRA_SASARAN     │           │    RENSTRA_TUJUAN     │           │     RENSTRA_MISI      │
        ├───────────────────────┤           ├───────────────────────┤           ├───────────────────────┤
        │ id (PK)               │           │ id (PK)               │           │ id (PK)               │
        │ id_renstra (FK)       │           │ id_sasaran (FK)       │           │ id_renstra (FK)       │
        │ urutan                │           │ urutan                │           │ urutan                │
        │ kode_sasaran          │           │ kode_tujuan           │           │ kode_misi             │
        │ sasaran               │           │ tujuan                │           │ misi                  │
        │ created_at            │           │ created_at            │           │ created_at            │
        │ updated_at            │           │ updated_at            │           │ updated_at            │
        └───────────────────────┘           └───────────────────────┘           └───────────────────────┘

                                                 ┌─────────────────────┐
                                                 │ PERJANJIAN_KINERJA  │
                                                 ├─────────────────────┤
                                                 │ id (PK)             │
                                                 │ id_renstra (FK)     │
                                                 │ id_tahun_anggaran   │
                                                 │ nomor_pk            │
                                                 │ tanggal_ttd         │
                                                 │ tahun_kinerja       │
                                                 │ status_validasi     │
                                                 │ validated_by (FK)   │
                                                 │ validated_at        │
                                                 │ notes_validation    │
                                                 │ created_at          │
                                                 │ updated_at          │
                                                 └──────────┬──────────┘
                                                            │
                                                            ▼
                                                 ┌─────────────────────┐
                                                 │  INDIKATOR_KINERJA  │
                                                 ├─────────────────────┤
                                                 │ id (PK)             │
                                                 │ id_perjanjian_kinerja│
                                                 │ jenis_indikator     │
                                                 │ kode_indikator      │
                                                 │ nama_indikator      │
                                                 │ definisi_operasional│
                                                 │ metode_pengukuran   │
                                                 │ satuan              │
                                                 │ target_kinerja      │
                                                 │ realisasi_kinerja   │
                                                 │ bobot               │
                                                 │ sumber_data         │
                                                 │ penanggung_jawab    │
                                                 │ baseline            │
                                                 │ formula_perhitungan │
                                                 │ keterangan          │
                                                 │ created_at          │
                                                 │ updated_at          │
                                                 └──────────┬──────────┘
                                                            │
                                                            ▼
                                                 ┌─────────────────────┐
                                                 │  REALISASI_KINERJA  │
                                                 ├─────────────────────┤
                                                 │ id (PK)             │
                                                 │ id_indikator_kinerja│
                                                 │ id_tahun_anggaran   │
                                                 │ triwulan            │
                                                 │ target_triwulan     │
                                                 │ realisasi_triwulan  │
                                                 │ capaian_persen      │
                                                 │ catatan             │
                                                 │ bukti_dukung        │
                                                 │ created_by (FK)     │
                                                 │ created_at          │
                                                 │ updated_at          │
                                                 └─────────────────────┘

                                                 ┌─────────────────────┐
                                                 │    LAPORAN_LKJIP    │
                                                 ├─────────────────────┤
                                                 │ id (PK)             │
                                                 │ id_opd (FK)         │
                                                 │ id_tahun_anggaran   │
                                                 │ nomor_laporan       │
                                                 │ tanggal_laporan     │
                                                 │ jenis_laporan       │
                                                 │ file_path           │
                                                 │ status_validasi     │
                                                 │ validated_by (FK)   │
                                                 │ validated_at        │
                                                 │ notes_validation    │
                                                 │ created_by (FK)     │
                                                 │ created_at          │
                                                 │ updated_at          │
                                                 └─────────────────────┘

                                                 ┌─────────────────────┐
                                                 │ EVALUASI_KOMPONEN   │
                                                 ├─────────────────────┤
                                                 │ id (PK)             │
                                                 │ kode_komponen       │
                                                 │ nama_komponen       │
                                                 │ deskripsi           │
                                                 │ bobot_max           │
                                                 │ urutan              │
                                                 │ kategori            │
                                                 │ is_active           │
                                                 │ created_at          │
                                                 │ updated_at          │
                                                 └──────────┬──────────┘
                                                            │
                                                            ▼
                                                 ┌─────────────────────┐
                                                 │    EVALUASI_NILAI   │
                                                 ├─────────────────────┤
                                                 │ id (PK)             │
                                                 │ id_opd (FK)         │
                                                 │ id_tahun_anggaran   │
                                                 │ id_komponen (FK)    │
                                                 │ nilai_capaian       │
                                                 │ nilai_tertimbang    │
                                                 │ bukti_dukung        │
                                                 │ catatan_evaluator   │
                                                 │ status_verifikasi   │
                                                 │ verified_by (FK)    │
                                                 │ verified_at         │
                                                 │ created_by (FK)     │
                                                 │ created_at          │
                                                 │ updated_at          │
                                                 └─────────────────────┘
```

### 1.2 Relasi Tabel

| Tabel | Relasi | Keterangan |
|-------|--------|------------|
| pengguna → role | Many-to-One | Setiap user memiliki satu role |
| pengguna → opd | Many-to-One | User terkait dengan satu OPD (opsional untuk admin kab) |
| renstra → opd | Many-to-One | Renstra milik satu OPD |
| renstra → tahun_anggaran | Many-to-One | Renstra untuk satu tahun anggaran |
| renstra_sasaran → renstra | Many-to-One | Sasaran bagian dari Renstra |
| renstra_tujuan → renstra_sasaran | Many-to-One | Tujuan bagian dari Sasaran |
| renstra_misi → renstra | Many-to-One | Misi bagian dari Renstra |
| perjanjian_kinerja → renstra | Many-to-One | PK turunan dari Renstra |
| indikator_kinerja → perjanjian_kinerja | Many-to-One | Indikator bagian dari PK |
| realisasi_kinerja → indikator_kinerja | Many-to-One | Realisasi dari Indikator |
| laporan_lkjip → opd | Many-to-One | Laporan milik OPD |
| evaluasi_nilai → opd | Many-to-One | Nilai evaluasi untuk OPD |
| evaluasi_nilai → evaluasi_komponen | Many-to-One | Nilai per komponen |

### 1.3 Komponen Evaluasi (PermenPANRB 88/2021)

| Kode | Komponen | Bobot | Kategori |
|------|----------|-------|----------|
| C1 | Perencanaan Kinerja | 25% | Perencanaan |
| C2 | Pengukuran Kinerja | 25% | Pengukuran |
| C3 | Pelaporan Kinerja | 25% | Pelaporan |
| C4 | Monitoring & Evaluasi | 15% | Monitoring |
| C5 | Capaian Kinerja | 10% | Pengukuran |

**Total: 100%**

### 1.4 Predikat Nilai SAKIP

| Nilai | Predikat | Keterangan |
|-------|----------|------------|
| ≥ 90 | AA | Sangat Baik |
| 80 - 89 | A | Baik |
| 70 - 79 | B | Cukup Baik |
| 60 - 69 | C | Sedang |
| 50 - 59 | D | Kurang |
| < 50 | E | Sangat Kurang |

---

## 2. STRUKTUR FOLDER CODEIGNITER 3

```
sakip_app/
├── application/
│   ├── config/
│   │   ├── config.php              # Konfigurasi utama CI3
│   │   ├── database.php            # Konfigurasi database
│   │   ├── routes.php              # Routing aplikasi
│   │   └── constants.php           # Constants aplikasi
│   ├── controllers/
│   │   ├── index.html
│   │   ├── Auth.php                # Autentikasi & Login
│   │   ├── Dashboard.php           # Dashboard utama
│   │   ├── admin/
│   │   │   ├── Pengguna.php        # CRUD Pengguna
│   │   │   ├── Opd.php             # CRUD OPD
│   │   │   ├── TahunAnggaran.php   # CRUD Tahun Anggaran
│   │   │   └── RekapNilai.php      # Rekap nilai SAKIP
│   │   ├── opd/
│   │   │   ├── Renstra.php         # Modul Perencanaan - Renstra
│   │   │   ├── PerjanjianKinerja.php # Modul Perencanaan - PK
│   │   │   ├── IndikatorKinerja.php # Modul Perencanaan - IKU/IKK
│   │   │   ├── Realisasi.php       # Modul Pengukuran - Realisasi
│   │   │   ├── Laporan.php         # Modul Pelaporan - LKjIP
│   │   │   └── Evaluasi.php        # Modul Evaluasi - Input nilai
│   │   └── evaluator/
│   │       ├── ValidasiRenstra.php # Validasi Renstra
│   │       ├── ValidasiPK.php      # Validasi PK
│   │       ├── Penilaian.php       # Input nilai evaluasi
│   │       └── Verifikasi.php      # Verifikasi nilai
│   ├── models/
│   │   ├── index.html
│   │   ├── Auth_model.php          # Model autentikasi
│   │   ├── Dashboard_model.php     # Model dashboard
│   │   ├── Renstra_model.php       # Model Renstra
│   │   ├── PerjanjianKinerja_model.php # Model PK
│   │   ├── IndikatorKinerja_model.php # Model IKU/IKK
│   │   ├── Realisasi_model.php     # Model Realisasi
│   │   ├── Laporan_model.php       # Model LKjIP
│   │   ├── Evaluasi_model.php      # Model Evaluasi
│   │   ├── Opd_model.php           # Model OPD
│   │   └── Pengguna_model.php      # Model Pengguna
│   ├── views/
│   │   ├── index.html
│   │   ├── layouts/
│   │   │   ├── header.php          # Header template
│   │   │   ├── sidebar.php         # Sidebar menu
│   │   │   ├── footer.php          # Footer template
│   │   │   └── main.php            # Main layout wrapper
│   │   ├── auth/
│   │   │   └── login.php           # Halaman login
│   │   ├── dashboard/
│   │   │   └── index.php           # Dashboard view
│   │   ├── admin/
│   │   │   ├── pengguna/
│   │   │   │   ├── index.php       # List pengguna
│   │   │   │   ├── create.php      # Form tambah pengguna
│   │   │   │   ├── edit.php        # Form edit pengguna
│   │   │   │   └── detail.php      # Detail pengguna
│   │   │   ├── opd/
│   │   │   │   ├── index.php       # List OPD
│   │   │   │   ├── create.php      # Form tambah OPD
│   │   │   │   ├── edit.php        # Form edit OPD
│   │   │   │   └── detail.php      # Detail OPD
│   │   │   └── rekap/
│   │   │       └── index.php       # Rekap nilai SAKIP
│   │   ├── opd/
│   │   │   ├── renstra/
│   │   │   │   ├── index.php       # List Renstra
│   │   │   │   ├── create.php      # Form tambah Renstra
│   │   │   │   ├── edit.php        # Form edit Renstra
│   │   │   │   ├── detail.php      # Detail Renstra
│   │   │   │   └── _form.php       # Partial form Renstra
│   │   │   ├── perjanjian_kinerja/
│   │   │   │   ├── index.php       # List PK
│   │   │   │   ├── create.php      # Form tambah PK
│   │   │   │   ├── edit.php        # Form edit PK
│   │   │   │   └── detail.php      # Detail PK
│   │   │   ├── indikator_kinerja/
│   │   │   │   ├── index.php       # List IKU/IKK
│   │   │   │   ├── create.php      # Form tambah IK
│   │   │   │   ├── edit.php        # Form edit IK
│   │   │   │   └── detail.php      # Detail IK
│   │   │   ├── realisasi/
│   │   │   │   ├── index.php       # List Realisasi
│   │   │   │   ├── create.php      # Form input realisasi
│   │   │   │   └── edit.php        # Form edit realisasi
│   │   │   ├── laporan/
│   │   │   │   ├── index.php       # List LKjIP
│   │   │   │   ├── create.php      # Generate LKjIP
│   │   │   │   └── preview.php     # Preview LKjIP
│   │   │   └── evaluasi/
│   │   │       ├── index.php       # Self evaluation
│   │   │       └── form_nilai.php  # Form input nilai
│   │   └── evaluator/
│   │       ├── validasi/
│   │       │   ├── renstra.php     # Validasi Renstra
│   │       │   └── pk.php          # Validasi PK
│   │       └── penilaian/
│   │           ├── index.php       # List OPD untuk dinilai
│   │           ├── form_nilai.php  # Form penilaian
│   │           └── verifikasi.php  # Verifikasi nilai
│   ├── helpers/
│   │   ├── sakip_helper.php        # Helper functions SAKIP
│   │   └── format_helper.php       # Format helper (rupiah, tanggal)
│   ├── libraries/
│   │   ├── Pdf_generator.php       # Library generate PDF
│   │   └── Excel_export.php        # Library export Excel
│   └── cache/                      # Cache directory
│
├── assets/
│   ├── css/
│   │   ├── adminlte.min.css        # AdminLTE CSS
│   │   ├── bootstrap.min.css       # Bootstrap 5 CSS
│   │   ├── fontawesome.min.css     # Font Awesome icons
│   │   └── custom.css              # Custom styles
│   ├── js/
│   │   ├── jquery.min.js           # jQuery
│   │   ├── bootstrap.bundle.min.js # Bootstrap 5 JS
│   │   ├── adminlte.min.js         # AdminLTE JS
│   │   └── custom.js               # Custom JavaScript
│   ├── img/
│   │   └── logo.png                # Logo Pemkab
│   └── fonts/                      # Custom fonts
│
├── database/
│   ├── sakip_schema.sql            # Database schema lengkap
│   ├── seed_data.sql               # Seed data awal
│   └── migrations/                 # Migration files
│
├── system/                         # CodeIgniter 3 core
│   └── ...
│
├── vendor/                         # Third party libraries
│   ├── tcpdf/                      # PDF generation
│   └── phpoffice/                  # Excel export
│
├── .htaccess                       # Apache rewrite rules
├── index.php                       # Entry point
└── README.md                       # Dokumentasi
```

---

## 3. HAK AKSES USER (ROLE-BASED ACCESS CONTROL)

### 3.1 Level Akses

#### **Admin Kabupaten** (role_id = 1)
- ✅ Mengelola data master (OPD, Tahun Anggaran, Pengguna)
- ✅ Melihat dashboard seluruh OPD
- ✅ Melihat rekap nilai SAKIP semua OPD
- ✅ Melakukan validasi akhir Renstra dan PK
- ✅ Export laporan konsolidasi kabupaten
- ❌ Tidak dapat input data kinerja OPD tertentu

#### **Admin OPD** (role_id = 2)
- ✅ Mengelola Renstra OPD sendiri
- ✅ Mengelola Perjanjian Kinerja OPD sendiri
- ✅ Input IKU dan IKK OPD sendiri
- ✅ Input realisasi triwulan OPD sendiri
- ✅ Generate LKjIP OPD sendiri
- ✅ Input self-evaluation OPD sendiri
- ❌ Tidak dapat akses data OPD lain
- ❌ Tidak dapat melakukan validasi/penilaian

#### **Evaluator Inspektorat** (role_id = 3)
- ✅ Melihat data semua OPD
- ✅ Melakukan validasi Renstra
- ✅ Melakukan validasi PK
- ✅ Input nilai evaluasi per komponen
- ✅ Verifikasi nilai self-evaluation
- ✅ Melihat rekap nilai SAKIP
- ❌ Tidak dapat input data kinerja OPD
- ❌ Tidak dapat mengubah data yang sudah divalidasi

### 3.2 Matriks Hak Akses

| Menu/Fitur | Admin Kab | Admin OPD | Evaluator |
|------------|-----------|-----------|-----------|
| Dashboard | ✅ Semua OPD | ✅ OPD Sendiri | ✅ Semua OPD |
| Master OPD | ✅ CRUD | ❌ | ❌ |
| Master Pengguna | ✅ CRUD | ❌ | ❌ |
| Master Tahun Anggaran | ✅ CRUD | ❌ | ❌ |
| Renstra | ❌ | ✅ CRUD (OPD sendiri) | ✅ Validasi |
| Perjanjian Kinerja | ❌ | ✅ CRUD (OPD sendiri) | ✅ Validasi |
| Indikator Kinerja | ❌ | ✅ CRUD (OPD sendiri) | ✅ View |
| Realisasi Triwulan | ❌ | ✅ CRUD (OPD sendiri) | ✅ View |
| Laporan LKjIP | ✅ View All | ✅ Generate (Sendiri) | ✅ View All |
| Self-Evaluation | ❌ | ✅ Input (Sendiri) | ✅ Verifikasi |
| Penilaian Evaluasi | ❌ | ❌ | ✅ Input Nilai |
| Rekap Nilai SAKIP | ✅ All | ✅ Sendiri | ✅ All |

---

## 4. CONTOH IMPLEMENTASI LENGKAP
### **MODUL PERENCANAAN KINERJA**

Modul ini mencakup implementasi lengkap untuk:
- Renstra (Rencana Strategis)
- Perjanjian Kinerja (PK)
- Indikator Kinerja (IKU & IKK)

Implementasi lengkap tersedia di file-file berikut:
- `application/models/Renstra_model.php`
- `application/controllers/opd/Renstra.php`
- `application/views/opd/renstra/index.php`
- `application/views/opd/renstra/create.php`
- `application/views/opd/renstra/edit.php`
- `application/views/opd/renstra/detail.php`

---

## 5. FITUR UNGGULAN

### 5.1 Perhitungan Otomatis
- Capaian persentase dihitung otomatis dari realisasi/target
- Nilai tertimbang dihitung berdasarkan bobot komponen
- Predikat SAKIP ditentukan otomatis

### 5.2 Multi Tahun Anggaran
- Mendukung pengelolaan data multi-tahun
- Tahun aktif dapat dikonfigurasi
- Data historis tetap tersimpan

### 5.3 Workflow Validasi
- Draft → Submitted → Validated/Rejected
- Notifikasi pada setiap perubahan status
- Catatan validasi untuk feedback

### 5.4 Generate PDF
- Template LKjIP sesuai format PermenPANRB
- Export Renstra dan PK
- Lampiran bukti dukung

### 5.5 Dashboard Interaktif
- Grafik capaian kinerja per OPD
- Progress input realisasi triwulan
- Ranking OPD berdasarkan nilai SAKIP
- Alert untuk tenggat waktu

---

## 6. KEAMANAN

### 6.1 Authentication
- Password hashing dengan bcrypt
- Session-based authentication
- Auto logout setelah timeout

### 6.2 Authorization
- Role-based access control (RBAC)
- Middleware untuk proteksi route
- Validasi kepemilikan data OPD

### 6.3 Data Protection
- SQL injection prevention (prepared statements)
- XSS protection (output escaping)
- CSRF token pada form

---

## 7. TEKNOLOGI PENDUKUNG

| Komponen | Teknologi | Versi |
|----------|-----------|-------|
| Framework | CodeIgniter | 3.1.x |
| Database | MySQL | 5.7+/8.0 |
| Frontend | Bootstrap | 5.x |
| UI Template | AdminLTE | 3.x |
| Icons | Font Awesome | 6.x |
| PDF Engine | TCPDF | 6.x |
| Charts | Chart.js | 4.x |
| jQuery | jQuery | 3.x |

---

## 8. INSTALASI DAN KONFIGURASI

### 8.1 Requirement Server
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache/Nginx dengan mod_rewrite
- Extension: mysqli, gd, mbstring, xml

### 8.2 Langkah Instalasi
1. Upload source code ke server
2. Import database dari `database/sakip_schema.sql`
3. Konfigurasi `application/config/database.php`
4. Konfigurasi `application/config/config.php`
5. Set permission folder `application/cache` dan `application/logs`
6. Akses aplikasi melalui browser
7. Login dengan default: admin / admin123

### 8.3 Konfigurasi Database
```php
// application/config/database.php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'sakip_db',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8mb4',
    'dbcollat' => 'utf8mb4_unicode_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);
```

---

## 9. DOKUMENTASI API (Opsional)

Jika diperlukan integrasi dengan sistem lain, tersedia endpoint API:
- GET `/api/opd` - List OPD
- GET `/api/kinerja/{tahun}` - Data kinerja per tahun
- POST `/api/realisasi` - Input realisasi
- GET `/api/rekap-nilai` - Rekap nilai SAKIP

---

## 10. TROUBLESHOOTING

### Error: Access Denied
- Pastikan user memiliki role yang sesuai
- Cek konfigurasi hak akses di controller

### Error: Database Connection Failed
- Periksa kredensial di `database.php`
- Pastikan MySQL service berjalan
- Cek nama database sudah di-create

### Error: PDF Generation Failed
- Pastikan library TCPDF terinstall
- Cek permission folder tmp
- Verifikasi font tersedia

---

## 11. SUPPORT & MAINTENANCE

Untuk bantuan teknis dan maintenance:
- Email: support@pemda.go.id
- Telepon: 021-XXXXXXX
- Dokumentasi lengkap tersedia di wiki internal

---

**© 2024 Pemerintah Kabupaten - Sistem SAKIP**
*Dibangun sesuai PermenPANRB Nomor 88 Tahun 2021*

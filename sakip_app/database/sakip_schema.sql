-- ============================================
-- SAKIP Database Schema
-- Berdasarkan PermenPANRB Nomor 88 Tahun 2021
-- ============================================

-- Drop tables jika sudah ada
DROP TABLE IF EXISTS evaluasi_nilai;
DROP TABLE IF EXISTS evaluasi_komponen;
DROP TABLE IF EXISTS laporan_lkjip;
DROP TABLE IF EXISTS realisasi_kinerja;
DROP TABLE IF EXISTS indikator_kinerja;
DROP TABLE IF EXISTS perjanjian_kinerja;
DROP TABLE IF EXISTS renstra_misi;
DROP TABLE IF EXISTS renstra_tujuan;
DROP TABLE IF EXISTS renstra_sasaran;
DROP TABLE IF EXISTS renstra;
DROP TABLE IF EXISTS pengguna;
DROP TABLE IF EXISTS opd;
DROP TABLE IF EXISTS tahun_anggaran;
DROP TABLE IF EXISTS role;

-- ============================================
-- Tabel Master
-- ============================================

-- Tabel Role (Level Akses)
CREATE TABLE role (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_role VARCHAR(50) NOT NULL,
    kode_role VARCHAR(20) NOT NULL UNIQUE,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Tahun Anggaran
CREATE TABLE tahun_anggaran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tahun INT NOT NULL UNIQUE,
    status_active BOOLEAN DEFAULT FALSE,
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel OPD (Organisasi Perangkat Daerah)
CREATE TABLE opd (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_opd VARCHAR(20) NOT NULL UNIQUE,
    nama_opd VARCHAR(200) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    kepala_opd VARCHAR(200),
    nip_kepala VARCHAR(30),
    id_kecamatan INT DEFAULT NULL,
    status_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabel Pengguna (Users)
-- ============================================

CREATE TABLE pengguna (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(200) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    nip VARCHAR(30),
    id_role INT NOT NULL,
    id_opd INT DEFAULT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_role) REFERENCES role(id) ON DELETE CASCADE,
    FOREIGN KEY (id_opd) REFERENCES opd(id) ON DELETE SET NULL,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (id_role),
    INDEX idx_opd (id_opd)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Modul Perencanaan Kinerja
-- ============================================

-- Tabel Renstra (Rencana Strategis)
CREATE TABLE renstra (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_opd INT NOT NULL,
    id_tahun_anggaran INT NOT NULL,
    nomor_renstra VARCHAR(50),
    tanggal_penetapan DATE,
    periode_mulai INT NOT NULL,
    periode_selesai INT NOT NULL,
    visi TEXT,
    misi TEXT,
    status_validasi ENUM('draft', 'submitted', 'validated', 'rejected') DEFAULT 'draft',
    validated_by INT DEFAULT NULL,
    validated_at TIMESTAMP NULL,
    notes_validation TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_opd) REFERENCES opd(id) ON DELETE CASCADE,
    FOREIGN KEY (id_tahun_anggaran) REFERENCES tahun_anggaran(id) ON DELETE CASCADE,
    FOREIGN KEY (validated_by) REFERENCES pengguna(id) ON DELETE SET NULL,
    INDEX idx_opd_tahun (id_opd, id_tahun_anggaran),
    UNIQUE KEY unique_renstra_opd_tahun (id_opd, id_tahun_anggaran)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Sasaran Strategis Renstra
CREATE TABLE renstra_sasaran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_renstra INT NOT NULL,
    urutan INT NOT NULL,
    kode_sasaran VARCHAR(20) NOT NULL,
    sasaran TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_renstra) REFERENCES renstra(id) ON DELETE CASCADE,
    INDEX idx_renstra (id_renstra)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Tujuan Renstra
CREATE TABLE renstra_tujuan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_sasaran INT NOT NULL,
    urutan INT NOT NULL,
    kode_tujuan VARCHAR(20) NOT NULL,
    tujuan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_sasaran) REFERENCES renstra_sasaran(id) ON DELETE CASCADE,
    INDEX idx_sasaran (id_sasaran)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Misi Renstra
CREATE TABLE renstra_misi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_renstra INT NOT NULL,
    urutan INT NOT NULL,
    kode_misi VARCHAR(20) NOT NULL,
    misi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_renstra) REFERENCES renstra(id) ON DELETE CASCADE,
    INDEX idx_renstra (id_renstra)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Perjanjian Kinerja (PK)
CREATE TABLE perjanjian_kinerja (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_renstra INT NOT NULL,
    id_tahun_anggaran INT NOT NULL,
    nomor_pk VARCHAR(50),
    tanggal_penandatanganan DATE,
    tahun_kinerja INT NOT NULL,
    status_validasi ENUM('draft', 'submitted', 'validated', 'rejected') DEFAULT 'draft',
    validated_by INT DEFAULT NULL,
    validated_at TIMESTAMP NULL,
    notes_validation TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_renstra) REFERENCES renstra(id) ON DELETE CASCADE,
    FOREIGN KEY (id_tahun_anggaran) REFERENCES tahun_anggaran(id) ON DELETE CASCADE,
    FOREIGN KEY (validated_by) REFERENCES pengguna(id) ON DELETE SET NULL,
    INDEX idx_renstra (id_renstra),
    INDEX idx_tahun (id_tahun_anggaran),
    UNIQUE KEY unique_pk_renstra_tahun (id_renstra, id_tahun_anggaran)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Indikator Kinerja (IKU & IKK)
CREATE TABLE indikator_kinerja (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_perjanjian_kinerja INT NOT NULL,
    jenis_indikator ENUM('IKU', 'IKK') NOT NULL,
    kode_indikator VARCHAR(30) NOT NULL,
    nama_indikator TEXT NOT NULL,
    definisi_operasional TEXT,
    metode_pengukuran VARCHAR(200),
    satuan VARCHAR(50) NOT NULL,
    target_kinerja DECIMAL(15,2) NOT NULL,
    realisasi_kinerja DECIMAL(15,2) DEFAULT 0,
    bobot DECIMAL(5,2) DEFAULT 0,
    sumber_data VARCHAR(200),
    penanggung_jawab VARCHAR(200),
    baseline DECIMAL(15,2) DEFAULT 0,
    formula_perhitungan TEXT,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_perjanjian_kinerja) REFERENCES perjanjian_kinerja(id) ON DELETE CASCADE,
    INDEX idx_pk (id_perjanjian_kinerja),
    INDEX idx_jenis (jenis_indikator)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Modul Pengukuran Kinerja
-- ============================================

-- Tabel Realisasi Kinerja (Triwulan)
CREATE TABLE realisasi_kinerja (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_indikator_kinerja INT NOT NULL,
    id_tahun_anggaran INT NOT NULL,
    triwulan ENUM('1', '2', '3', '4') NOT NULL,
    target_triwulan DECIMAL(15,2) NOT NULL,
    realisasi_triwulan DECIMAL(15,2) NOT NULL,
    capaian_persen DECIMAL(5,2) GENERATED ALWAYS AS (
        CASE 
            WHEN target_triwulan = 0 THEN 0
            ELSE ((realisasi_triwulan / target_triwulan) * 100)
        END
    ) STORED,
    catatan TEXT,
    bukti_dukung VARCHAR(255),
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_indikator_kinerja) REFERENCES indikator_kinerja(id) ON DELETE CASCADE,
    FOREIGN KEY (id_tahun_anggaran) REFERENCES tahun_anggaran(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES pengguna(id) ON DELETE SET NULL,
    INDEX idx_indikator (id_indikator_kinerja),
    INDEX idx_tahun_tri (id_tahun_anggaran, triwulan),
    UNIQUE KEY unique_realisasi_indikator_tri (id_indikator_kinerja, id_tahun_anggaran, triwulan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Modul Pelaporan Kinerja
-- ============================================

-- Tabel Laporan LKjIP
CREATE TABLE laporan_lkjip (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_opd INT NOT NULL,
    id_tahun_anggaran INT NOT NULL,
    nomor_laporan VARCHAR(50),
    tanggal_laporan DATE,
    jenis_laporan ENUM('LKjIP', 'RLA', 'Ringkasan') DEFAULT 'LKjIP',
    file_path VARCHAR(255),
    status_validasi ENUM('draft', 'submitted', 'validated', 'rejected') DEFAULT 'draft',
    validated_by INT DEFAULT NULL,
    validated_at TIMESTAMP NULL,
    notes_validation TEXT,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_opd) REFERENCES opd(id) ON DELETE CASCADE,
    FOREIGN KEY (id_tahun_anggaran) REFERENCES tahun_anggaran(id) ON DELETE CASCADE,
    FOREIGN KEY (validated_by) REFERENCES pengguna(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES pengguna(id) ON DELETE SET NULL,
    INDEX idx_opd_tahun (id_opd, id_tahun_anggaran)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Modul Evaluasi dan Monitoring
-- ============================================

-- Tabel Komponen Evaluasi (Sesuai PermenPANRB 88/2021)
CREATE TABLE evaluasi_komponen (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_komponen VARCHAR(20) NOT NULL UNIQUE,
    nama_komponen VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    bobot_max DECIMAL(5,2) NOT NULL,
    urutan INT NOT NULL,
    kategori ENUM('Perencanaan', 'Pengukuran', 'Pelaporan', 'Monitoring') NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Nilai Evaluasi
CREATE TABLE evaluasi_nilai (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_opd INT NOT NULL,
    id_tahun_anggaran INT NOT NULL,
    id_komponen INT NOT NULL,
    nilai_capaian DECIMAL(5,2) NOT NULL,
    nilai_tertimbang DECIMAL(5,2) NOT NULL,
    bukti_dukung TEXT,
    catatan_evaluator TEXT,
    status_verifikasi ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    verified_by INT DEFAULT NULL,
    verified_at TIMESTAMP NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_opd) REFERENCES opd(id) ON DELETE CASCADE,
    FOREIGN KEY (id_tahun_anggaran) REFERENCES tahun_anggaran(id) ON DELETE CASCADE,
    FOREIGN KEY (id_komponen) REFERENCES evaluasi_komponen(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES pengguna(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES pengguna(id) ON DELETE SET NULL,
    INDEX idx_opd_tahun (id_opd, id_tahun_anggaran),
    INDEX idx_komponen (id_komponen),
    UNIQUE KEY unique_evaluasi_opd_tahun_komponen (id_opd, id_tahun_anggaran, id_komponen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Data Awal (Seed Data)
-- ============================================

-- Insert Roles
INSERT INTO role (nama_role, kode_role, deskripsi) VALUES
('Admin Kabupaten', 'admin_kab', 'Administrator tingkat kabupaten dengan akses penuh ke semua OPD'),
('Admin OPD', 'admin_opd', 'Administrator tingkat OPD dengan akses terbatas pada OPD masing-masing'),
('Evaluator', 'evaluator', 'Evaluator dari Inspektorat untuk melakukan penilaian'),
('User Biasa', 'user', 'User biasa dengan akses terbatas untuk input data');

-- Insert Tahun Anggaran
INSERT INTO tahun_anggaran (tahun, status_active, tanggal_mulai, tanggal_selesai) VALUES
(2024, TRUE, '2024-01-01', '2024-12-31'),
(2025, FALSE, '2025-01-01', '2025-12-31'),
(2026, FALSE, '2026-01-01', '2026-12-31');

-- Insert Komponen Evaluasi (Sesuai PermenPANRB 88/2021)
INSERT INTO evaluasi_komponen (kode_komponen, nama_komponen, deskripsi, bobot_max, urutan, kategori) VALUES
('C1', 'Perencanaan Kinerja', 'Penilaian terhadap kualitas perencanaan kinerja (Renstra dan PK)', 25.00, 1, 'Perencanaan'),
('C2', 'Pengukuran Kinerja', 'Penilaian terhadap sistem pengukuran kinerja dan realisasi', 25.00, 2, 'Pengukuran'),
('C3', 'Pelaporan Kinerja', 'Penilaian terhadap kualitas laporan kinerja (LKjIP)', 25.00, 3, 'Pelaporan'),
('C4', 'Monitoring dan Evaluasi', 'Penilaian terhadap pelaksanaan monev internal', 15.00, 4, 'Monitoring'),
('C5', 'Capaian Kinerja', 'Penilaian berdasarkan capaian indikator kinerja utama', 10.00, 5, 'Pengukuran');

-- Insert Contoh OPD
INSERT INTO opd (kode_opd, nama_opd, alamat, telepon, email, kepala_opd, nip_kepala) VALUES
('DINKES', 'Dinas Kesehatan', 'Jl. Kesehatan No. 1', '021-1234567', 'dinkes@pemda.go.id', 'Dr. Sehat Selalu', '197001012000011001'),
('DISDIK', 'Dinas Pendidikan', 'Jl. Pendidikan No. 2', '021-2345678', 'disdik@pemda.go.id', 'Dr. Cerdas Bangsa', '197102022001021002'),
('BAPPEDA', 'Badan Perencanaan Pembangunan Daerah', 'Jl. Perencanaan No. 3', '021-3456789', 'bappeda@pemda.go.id', 'Ir. Rencana Matang', '197203032002031003');

-- Insert Contoh User Admin Kabupaten (password: admin123)
INSERT INTO pengguna (username, password, nama_lengkap, email, nip, id_role, id_opd, is_active) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Kabupaten', 'admin@pemda.go.id', '198001012010011001', 1, NULL, TRUE);

-- ============================================
-- Views untuk Dashboard dan Reporting
-- ============================================

-- View Rekap Nilai SAKIP per OPD
CREATE OR REPLACE VIEW v_rekap_nilai_sakip AS
SELECT 
    o.id AS id_opd,
    o.kode_opd,
    o.nama_opd,
    ta.tahun,
    en.id_tahun_anggaran,
    SUM(en.nilai_tertimbang) AS total_nilai,
    COUNT(DISTINCT en.id_komponen) AS jumlah_komponen,
    CASE 
        WHEN SUM(en.nilai_tertimbang) >= 90 THEN 'AA'
        WHEN SUM(en.nilai_tertimbang) >= 80 THEN 'A'
        WHEN SUM(en.nilai_tertimbang) >= 70 THEN 'B'
        WHEN SUM(en.nilai_tertimbang) >= 60 THEN 'C'
        WHEN SUM(en.nilai_tertimbang) >= 50 THEN 'D'
        ELSE 'E'
    END AS predikat,
    MAX(en.updated_at) AS terakhir_update
FROM opd o
LEFT JOIN evaluasi_nilai en ON o.id = en.id_opd
LEFT JOIN tahun_anggaran ta ON en.id_tahun_anggaran = ta.id
GROUP BY o.id, o.kode_opd, o.nama_opd, ta.tahun, en.id_tahun_anggaran
ORDER BY total_nilai DESC;

-- View Capaian Kinerja per Indikator
CREATE OR REPLACE VIEW v_capaian_kinerja AS
SELECT 
    ik.id AS id_indikator,
    ik.kode_indikator,
    ik.nama_indikator,
    ik.jenis_indikator,
    ik.satuan,
    ik.target_kinerja,
    SUM(rk.realisasi_triwulan) AS total_realisasi,
    SUM(rk.target_triwulan) AS total_target,
    CASE 
        WHEN SUM(rk.target_triwulan) = 0 THEN 0
        ELSE ((SUM(rk.realisasi_triwulan) / SUM(rk.target_triwulan)) * 100)
    END AS capaian_persen_total,
    pk.tahun_kinerja,
    r.nama_opd
FROM indikator_kinerja ik
JOIN perjanjian_kinerja pk ON ik.id_perjanjian_kinerja = pk.id
JOIN renstra r ON pk.id_renstra = r.id
LEFT JOIN realisasi_kinerja rk ON ik.id = rk.id_indikator_kinerja
GROUP BY ik.id, ik.kode_indikator, ik.nama_indikator, ik.jenis_indikator, 
         ik.satuan, ik.target_kinerja, pk.tahun_kinerja, r.nama_opd;

-- ============================================
-- Indexes untuk Optimasi
-- ============================================

CREATE INDEX idx_evaluasi_nilai ON evaluasi_nilai(id_opd, id_tahun_anggaran);
CREATE INDEX idx_renstra_opd ON renstra(id_opd, id_tahun_anggaran);
CREATE INDEX idx_pk_tahun ON perjanjian_kinerja(id_tahun_anggaran);
CREATE INDEX idx_realisasi_tri ON realisasi_kinerja(triwulan, id_tahun_anggaran);

-- ============================================
-- Trigger untuk Update Otomatis
-- ============================================

DELIMITER //

-- Trigger untuk update status validasi Renstra
CREATE TRIGGER trg_update_renstra_status
BEFORE UPDATE ON renstra
FOR EACH ROW
BEGIN
    IF NEW.status_validasi = 'validated' AND OLD.status_validasi != 'validated' THEN
        SET NEW.validated_at = NOW();
    END IF;
END//

-- Trigger untuk update status validasi PK
CREATE TRIGGER trg_update_pk_status
BEFORE UPDATE ON perjanjian_kinerja
FOR EACH ROW
BEGIN
    IF NEW.status_validasi = 'validated' AND OLD.status_validasi != 'validated' THEN
        SET NEW.validated_at = NOW();
    END IF;
END//

DELIMITER ;

-- ============================================
-- Stored Procedure untuk Kalkulasi Nilai
-- ============================================

DELIMITER //

-- Procedure untuk menghitung nilai akhir SAKIP
CREATE PROCEDURE sp_hitung_nilai_sakip(
    IN p_id_opd INT,
    IN p_id_tahun_anggaran INT,
    OUT p_total_nilai DECIMAL(5,2),
    OUT p_predikat VARCHAR(2)
)
BEGIN
    DECLARE v_total DECIMAL(5,2);
    
    SELECT COALESCE(SUM(nilai_tertimbang), 0)
    INTO v_total
    FROM evaluasi_nilai
    WHERE id_opd = p_id_opd 
    AND id_tahun_anggaran = p_id_tahun_anggaran;
    
    SET p_total_nilai = v_total;
    
    IF v_total >= 90 THEN
        SET p_predikat = 'AA';
    ELSEIF v_total >= 80 THEN
        SET p_predikat = 'A';
    ELSEIF v_total >= 70 THEN
        SET p_predikat = 'B';
    ELSEIF v_total >= 60 THEN
        SET p_predikat = 'C';
    ELSEIF v_total >= 50 THEN
        SET p_predikat = 'D';
    ELSE
        SET p_predikat = 'E';
    END IF;
END//

DELIMITER ;

-- ============================================
-- End of Schema
-- ============================================

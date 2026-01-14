# Struktur Database SIPHAMA
## Sistem Informasi Penanggulangan Hama Tanaman (OPT)

> **Versi 2.0** - Disempurnakan berdasarkan analisis lengkap 13 sheet Excel dengan 2.275+ data serangan OPT

---

## 📋 Daftar Isi
1. [Pengantar](#pengantar)
2. [Tabel Master Data](#tabel-master-data)
3. [Tabel Data Pengamatan](#tabel-data-pengamatan)
4. [Tabel Pengendalian](#tabel-pengendalian)
5. [Tabel Data Historis](#tabel-data-historis)
6. [Tabel Dokumentasi](#tabel-dokumentasi)
7. [Tabel Pengguna & Sistem](#tabel-pengguna--sistem)
8. [Relasi Antar Tabel](#relasi-antar-tabel)
9. [Views & Stored Procedures](#views--stored-procedures)
10. [Indeks & Optimasi](#indeks--optimasi)

---

## Pengantar

SIPHAMA adalah sistem untuk mencatat dan mengelola data serangan **OPT (Organisme Pengganggu Tanaman)** pada komoditas tanaman pangan di Jawa Tengah.

### Sumber Data
- **13 Sheet Excel** dengan format berbeda per wilayah
- **JATENG**: Ringkasan seluruh provinsi (331 data)
- **Per Kabupaten**: BMS, TMG, SOLO, PML, PATI, SMG (1.944 data)
- **Total**: ~2.275 data serangan OPT periode TB 2 September 2025

### Fitur Utama
✅ Tracking serangan OPT dengan 4 tingkat keparahan (Ringan, Sedang, Berat, PUSO)  
✅ Monitoring pengendalian (Pestisida Kimia/Hayati, Eradikasi, Cara Lain)  
✅ Data historis dan analisis fluktuasi  
✅ Multi-format data per wilayah  
✅ Dokumentasi foto/file pendukung  
✅ Laporan berkala dan dashboard monitoring  

---

## Tabel Master Data

### 1. `provinces` - Provinsi
```sql
CREATE TABLE provinces (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(10) UNIQUE NOT NULL COMMENT 'Kode provinsi (33)',
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 2. `regencies` - Kabupaten/Kota
```sql
CREATE TABLE regencies (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    province_id BIGINT UNSIGNED NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL COMMENT 'Kode kabupaten (3301-3329, 3371-3376)',
    name VARCHAR(100) NOT NULL,
    short_name VARCHAR(20) COMMENT 'Nama pendek (BMS, TMG, SOLO, dll)',
    type ENUM('kabupaten', 'kota') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (province_id) REFERENCES provinces(id) ON DELETE CASCADE,
    INDEX idx_province (province_id),
    INDEX idx_short_name (short_name)
);
```

**Data Awal:**
```sql
INSERT INTO regencies (province_id, code, name, short_name, type) VALUES
(1, '3301', 'Cilacap', 'CLP', 'kabupaten'),
(1, '3302', 'Banyumas', 'BMS', 'kabupaten'),
(1, '3326', 'Temanggung', 'TMG', 'kabupaten'),
(1, '3313', 'Pemalang', 'PML', 'kabupaten'),
(1, '3318', 'Pati', 'PATI', 'kabupaten'),
(1, '3374', 'Semarang', 'SMG', 'kota'),
(1, '3372', 'Surakarta', 'SOLO', 'kota');
```

### 3. `districts` - Kecamatan
```sql
CREATE TABLE districts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    regency_id BIGINT UNSIGNED NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (regency_id) REFERENCES regencies(id) ON DELETE CASCADE,
    INDEX idx_regency (regency_id)
);
```

### 4. `villages` - Kelurahan/Desa
```sql
CREATE TABLE villages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    district_id BIGINT UNSIGNED NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (district_id) REFERENCES districts(id) ON DELETE CASCADE,
    INDEX idx_district (district_id)
);
```

### 5. `commodities` - Komoditas Tanaman
```sql
CREATE TABLE commodities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(10) UNIQUE NOT NULL COMMENT 'Kode komoditas (01=Padi, 02=Jagung, dll)',
    name VARCHAR(100) NOT NULL,
    category ENUM('tanaman_pangan', 'hortikultura', 'perkebunan') NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_code (code),
    INDEX idx_category (category)
);
```

### 6. `varieties` - Varietas Tanaman
```sql
CREATE TABLE varieties (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    commodity_id BIGINT UNSIGNED NOT NULL,
    code VARCHAR(20) UNIQUE,
    name VARCHAR(100) NOT NULL COMMENT 'Cakrabuana, IR64, Ciherang, dll',
    description TEXT,
    planting_age_min INT COMMENT 'Umur tanam minimal (hari)',
    planting_age_max INT COMMENT 'Umur tanam maksimal (hari)',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (commodity_id) REFERENCES commodities(id) ON DELETE CASCADE,
    INDEX idx_commodity (commodity_id),
    INDEX idx_name (name)
);
```

### 7. `pest_types` - Jenis OPT
```sql
CREATE TABLE pest_types (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) UNIQUE NOT NULL COMMENT 'Kode OPT (0101=PBP, 0102=WBC, dll)',
    name VARCHAR(100) NOT NULL COMMENT 'Nama OPT',
    full_name VARCHAR(200) COMMENT 'Nama lengkap',
    scientific_name VARCHAR(200) COMMENT 'Nama ilmiah',
    category ENUM('hama', 'penyakit', 'gulma') NOT NULL,
    description TEXT,
    control_method TEXT COMMENT 'Metode pengendalian yang direkomendasikan',
    threshold_level DECIMAL(5, 2) COMMENT 'Ambang ekonomi (%)',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_code (code),
    INDEX idx_category (category)
);
```

**Data Awal:**
```sql
INSERT INTO pest_types (code, name, full_name, scientific_name, category) VALUES
('0101', 'PBP', 'Penggerek Batang Padi', 'Scirpophaga incertulas', 'hama'),
('0102', 'WBC', 'Wereng Batang Coklat', 'Nilaparvata lugens', 'hama'),
('0104', 'Tikus', 'Tikus Sawah', 'Rattus argentiventer', 'hama'),
('0106', 'HPP', 'Hama Putih Palsu', 'Cnaphalocrosis medinalis', 'hama'),
('0107', 'Walang Sangit', 'Walang Sangit', 'Leptocorisa oratorius', 'hama'),
('0111', 'Blas', 'Penyakit Blas', 'Pyricularia oryzae', 'penyakit'),
('0114', 'HDB', 'Hawar Daun Bakteri', 'Xanthomonas oryzae', 'penyakit');
```

### 8. `pesticides` - Pestisida
```sql
CREATE TABLE pesticides (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE,
    name VARCHAR(200) NOT NULL,
    type ENUM('kimia', 'hayati', 'organik') NOT NULL,
    active_ingredient TEXT COMMENT 'Bahan aktif',
    target_pest TEXT COMMENT 'OPT target',
    dosage VARCHAR(100) COMMENT 'Dosis anjuran',
    application_method TEXT COMMENT 'Cara aplikasi',
    safety_period INT COMMENT 'Masa tunggu panen (hari)',
    is_registered BOOLEAN DEFAULT TRUE COMMENT 'Terdaftar di Kementan',
    registration_number VARCHAR(100) COMMENT 'Nomor registrasi',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_type (type),
    INDEX idx_name (name)
);
```

---

## Tabel Data Pengamatan

### 9. `observation_periods` - Periode Pengamatan
```sql
CREATE TABLE observation_periods (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) UNIQUE NOT NULL COMMENT 'TB2-2025-SEP',
    name VARCHAR(100) NOT NULL COMMENT 'TB 2 (16-30 September 2025)',
    season ENUM('MT1', 'MT2', 'MT3', 'TB1', 'TB2', 'TB3') NOT NULL COMMENT 'Musim tanam',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    year INT NOT NULL,
    period_number INT COMMENT 'Nomor periode dalam tahun (1-24 untuk TB)',
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_season_year (season, year),
    INDEX idx_dates (start_date, end_date),
    INDEX idx_active (is_active)
);
```

### 10. `planting_areas` - Area Tanam
```sql
CREATE TABLE planting_areas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    observation_period_id BIGINT UNSIGNED NOT NULL,
    regency_id BIGINT UNSIGNED NOT NULL,
    district_id BIGINT UNSIGNED,
    village_id BIGINT UNSIGNED,
    commodity_id BIGINT UNSIGNED NOT NULL,
    variety_id BIGINT UNSIGNED,
    variety_text VARCHAR(200) COMMENT 'Varietas dalam format teks (multiple)',
    
    -- Data Lahan
    total_area DECIMAL(10, 2) NOT NULL COMMENT 'Luas total (Ha)',
    planting_age_min INT COMMENT 'Umur tanaman minimal (hari)',
    planting_age_max INT COMMENT 'Umur tanaman maksimal (hari)',
    planting_age_text VARCHAR(50) COMMENT 'Umur tanaman format teks (7-110)',
    
    -- Koordinat
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    
    -- Metadata
    data_source ENUM('jateng', 'kabupaten', 'manual') DEFAULT 'manual',
    source_sheet VARCHAR(50) COMMENT 'Nama sheet sumber (BMS, TMG, dll)',
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (observation_period_id) REFERENCES observation_periods(id) ON DELETE CASCADE,
    FOREIGN KEY (regency_id) REFERENCES regencies(id),
    FOREIGN KEY (district_id) REFERENCES districts(id),
    FOREIGN KEY (village_id) REFERENCES villages(id),
    FOREIGN KEY (commodity_id) REFERENCES commodities(id),
    FOREIGN KEY (variety_id) REFERENCES varieties(id),
    
    INDEX idx_period_regency (observation_period_id, regency_id),
    INDEX idx_commodity (commodity_id),
    INDEX idx_source (data_source, source_sheet)
);
```

### 11. `pest_attacks` - Serangan OPT
```sql
CREATE TABLE pest_attacks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    planting_area_id BIGINT UNSIGNED NOT NULL,
    pest_type_id BIGINT UNSIGNED NOT NULL,
    observation_period_id BIGINT UNSIGNED NOT NULL,
    observation_date DATE NOT NULL,
    
    -- SISA SERANGAN (dari periode sebelumnya)
    remaining_light DECIMAL(10, 2) DEFAULT 0 COMMENT 'Sisa serangan ringan (Ha)',
    remaining_moderate DECIMAL(10, 2) DEFAULT 0 COMMENT 'Sisa serangan sedang (Ha)',
    remaining_severe DECIMAL(10, 2) DEFAULT 0 COMMENT 'Sisa serangan berat (Ha)',
    remaining_puso DECIMAL(10, 2) DEFAULT 0 COMMENT 'Sisa PUSO (Ha)',
    remaining_total DECIMAL(10, 2) GENERATED ALWAYS AS (
        remaining_light + remaining_moderate + remaining_severe + remaining_puso
    ) STORED,
    
    -- TAMBAH SERANGAN (serangan baru periode ini)
    new_light DECIMAL(10, 2) DEFAULT 0 COMMENT 'Tambah serangan ringan (Ha)',
    new_moderate DECIMAL(10, 2) DEFAULT 0 COMMENT 'Tambah serangan sedang (Ha)',
    new_severe DECIMAL(10, 2) DEFAULT 0 COMMENT 'Tambah serangan berat (Ha)',
    new_puso DECIMAL(10, 2) DEFAULT 0 COMMENT 'Tambah PUSO (Ha)',
    new_total DECIMAL(10, 2) GENERATED ALWAYS AS (
        new_light + new_moderate + new_severe + new_puso
    ) STORED,
    
    -- KEADAAN SERANGAN (total saat ini)
    current_light DECIMAL(10, 2) GENERATED ALWAYS AS (
        remaining_light + new_light
    ) STORED,
    current_moderate DECIMAL(10, 2) GENERATED ALWAYS AS (
        remaining_moderate + new_moderate
    ) STORED,
    current_severe DECIMAL(10, 2) GENERATED ALWAYS AS (
        remaining_severe + new_severe
    ) STORED,
    current_puso DECIMAL(10, 2) GENERATED ALWAYS AS (
        remaining_puso + new_puso
    ) STORED,
    current_total DECIMAL(10, 2) GENERATED ALWAYS AS (
        current_light + current_moderate + current_severe + current_puso
    ) STORED,
    
    -- Data Tambahan
    controlled_area DECIMAL(10, 2) DEFAULT 0 COMMENT 'Luas terkendali (Ha)',
    harvested_area DECIMAL(10, 2) DEFAULT 0 COMMENT 'Luas panen (Ha)',
    alert_area DECIMAL(10, 2) DEFAULT 0 COMMENT 'Luas waspada (Ha)',
    
    -- Status
    severity_level ENUM('ringan', 'sedang', 'berat', 'puso', 'waspada') COMMENT 'Tingkat keparahan dominan',
    is_controlled BOOLEAN DEFAULT FALSE,
    
    -- Metadata
    data_source ENUM('jateng', 'kabupaten', 'manual') DEFAULT 'manual',
    source_sheet VARCHAR(50),
    source_row_number INT COMMENT 'Nomor baris di Excel',
    
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (planting_area_id) REFERENCES planting_areas(id) ON DELETE CASCADE,
    FOREIGN KEY (pest_type_id) REFERENCES pest_types(id),
    FOREIGN KEY (observation_period_id) REFERENCES observation_periods(id),
    
    INDEX idx_period_date (observation_period_id, observation_date),
    INDEX idx_severity (severity_level),
    INDEX idx_planting_pest (planting_area_id, pest_type_id),
    INDEX idx_source (data_source, source_sheet),
    
    -- Constraint: luas serangan tidak boleh melebihi luas tanam
    CONSTRAINT chk_attack_area CHECK (current_total >= 0)
);
```

---

## Tabel Pengendalian

### 12. `pest_controls` - Pengendalian OPT
```sql
CREATE TABLE pest_controls (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pest_attack_id BIGINT UNSIGNED NOT NULL,
    control_date DATE NOT NULL,
    
    -- PENGENDALIAN - Pestisida
    pesticide_chemical_area DECIMAL(10, 2) DEFAULT 0 COMMENT 'Luas pengendalian pestisida kimia (Ha)',
    pesticide_biological_area DECIMAL(10, 2) DEFAULT 0 COMMENT 'Luas pengendalian pestisida hayati (Ha)',
    
    -- PENGENDALIAN - Eradikasi
    eradication_area DECIMAL(10, 2) DEFAULT 0 COMMENT 'Luas eradikasi (Ha)',
    
    -- PENGENDALIAN - Cara Lain
    other_method_area DECIMAL(10, 2) DEFAULT 0 COMMENT 'Luas cara lain (Ha)',
    
    -- Total Pengendalian
    total_control_area DECIMAL(10, 2) GENERATED ALWAYS AS (
        pesticide_chemical_area + pesticide_biological_area + 
        eradication_area + other_method_area
    ) STORED,
    
    -- Detail Metode
    control_method_description TEXT COMMENT 'Deskripsi detail metode pengendalian',
    eradication_method VARCHAR(200) COMMENT 'Metode eradikasi (cabut, bakar, dll)',
    other_method VARCHAR(200) COMMENT 'Metode cara lain',
    
    -- Biaya
    cost DECIMAL(15, 2) COMMENT 'Biaya pengendalian (Rp)',
    
    -- Efektivitas
    effectiveness ENUM('sangat_efektif', 'efektif', 'kurang_efektif', 'tidak_efektif'),
    effectiveness_percentage DECIMAL(5, 2) COMMENT 'Persentase efektivitas (%)',
    
    -- Metadata
    data_source ENUM('jateng', 'kabupaten', 'manual') DEFAULT 'manual',
    
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (pest_attack_id) REFERENCES pest_attacks(id) ON DELETE CASCADE,
    
    INDEX idx_control_date (control_date),
    INDEX idx_effectiveness (effectiveness),
    
    CONSTRAINT chk_control_area CHECK (total_control_area >= 0)
);
```

### 13. `control_pesticides` - Detail Pestisida yang Digunakan
```sql
CREATE TABLE control_pesticides (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pest_control_id BIGINT UNSIGNED NOT NULL,
    pesticide_id BIGINT UNSIGNED NOT NULL,
    pesticide_type ENUM('kimia', 'hayati') NOT NULL,
    
    quantity DECIMAL(10, 2) NOT NULL COMMENT 'Jumlah pestisida',
    unit VARCHAR(20) NOT NULL COMMENT 'Satuan (liter, kg, ml, dll)',
    dosage VARCHAR(100) COMMENT 'Dosis per hektar',
    application_method VARCHAR(200) COMMENT 'Cara aplikasi (semprot, tabur, dll)',
    application_frequency INT COMMENT 'Frekuensi aplikasi',
    
    cost DECIMAL(15, 2) COMMENT 'Biaya pestisida (Rp)',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (pest_control_id) REFERENCES pest_controls(id) ON DELETE CASCADE,
    FOREIGN KEY (pesticide_id) REFERENCES pesticides(id),
    
    INDEX idx_type (pesticide_type)
);
```

---

## Tabel Data Historis

### 14. `attack_history` - Riwayat Serangan (untuk Analisis Fluktuasi)
```sql
CREATE TABLE attack_history (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pest_attack_id BIGINT UNSIGNED NOT NULL COMMENT 'Serangan periode saat ini',
    previous_period_id BIGINT UNSIGNED COMMENT 'Periode sebelumnya',
    
    -- Data Periode Sebelumnya (LKS TB LALU)
    previous_light DECIMAL(10, 2) DEFAULT 0,
    previous_moderate DECIMAL(10, 2) DEFAULT 0,
    previous_severe DECIMAL(10, 2) DEFAULT 0,
    previous_puso DECIMAL(10, 2) DEFAULT 0,
    previous_total DECIMAL(10, 2) GENERATED ALWAYS AS (
        previous_light + previous_moderate + previous_severe + previous_puso
    ) STORED,
    
    -- Fluktuasi
    fluctuation ENUM('naik', 'turun', 'tetap', 'baru') COMMENT 'Tren serangan',
    fluctuation_percentage DECIMAL(10, 2) COMMENT 'Persentase perubahan (%)',
    fluctuation_area DECIMAL(10, 2) COMMENT 'Selisih luas (Ha)',
    
    -- Kondisi Serangan TB Lalu
    previous_condition ENUM('ringan', 'sedang', 'berat', 'puso', 'tidak_ada') COMMENT 'Kondisi periode sebelumnya',
    
    -- Analisis
    is_outbreak BOOLEAN DEFAULT FALSE COMMENT 'Apakah terjadi ledakan populasi',
    outbreak_threshold DECIMAL(5, 2) COMMENT 'Threshold outbreak (%)',
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (pest_attack_id) REFERENCES pest_attacks(id) ON DELETE CASCADE,
    FOREIGN KEY (previous_period_id) REFERENCES observation_periods(id),
    
    INDEX idx_fluctuation (fluctuation),
    INDEX idx_outbreak (is_outbreak)
);
```

### 15. `seasonal_patterns` - Pola Musiman OPT
```sql
CREATE TABLE seasonal_patterns (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pest_type_id BIGINT UNSIGNED NOT NULL,
    regency_id BIGINT UNSIGNED,
    commodity_id BIGINT UNSIGNED NOT NULL,
    
    season ENUM('MT1', 'MT2', 'MT3', 'TB1', 'TB2', 'TB3') NOT NULL,
    year INT NOT NULL,
    
    -- Statistik
    avg_attack_area DECIMAL(10, 2) COMMENT 'Rata-rata luas serangan (Ha)',
    max_attack_area DECIMAL(10, 2) COMMENT 'Luas serangan maksimal (Ha)',
    min_attack_area DECIMAL(10, 2) COMMENT 'Luas serangan minimal (Ha)',
    total_attack_count INT COMMENT 'Jumlah kejadian serangan',
    
    -- Tingkat Keparahan Dominan
    dominant_severity ENUM('ringan', 'sedang', 'berat', 'puso'),
    
    -- Prediksi
    is_high_risk_season BOOLEAN DEFAULT FALSE COMMENT 'Musim berisiko tinggi',
    risk_level ENUM('rendah', 'sedang', 'tinggi', 'sangat_tinggi'),
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (pest_type_id) REFERENCES pest_types(id),
    FOREIGN KEY (regency_id) REFERENCES regencies(id),
    FOREIGN KEY (commodity_id) REFERENCES commodities(id),
    
    UNIQUE KEY uk_pattern (pest_type_id, regency_id, commodity_id, season, year),
    INDEX idx_season_year (season, year),
    INDEX idx_risk (is_high_risk_season, risk_level)
);
```

---

## Tabel Dokumentasi

### 16. `attack_documents` - Dokumentasi Serangan
```sql
CREATE TABLE attack_documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pest_attack_id BIGINT UNSIGNED NOT NULL,
    
    document_type ENUM('foto', 'video', 'pdf', 'excel', 'lainnya') NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL COMMENT 'Path file di storage',
    file_size BIGINT COMMENT 'Ukuran file (bytes)',
    mime_type VARCHAR(100),
    
    title VARCHAR(200),
    description TEXT,
    
    -- Metadata Foto
    taken_at TIMESTAMP NULL COMMENT 'Waktu pengambilan foto',
    latitude DECIMAL(10, 8) COMMENT 'Koordinat foto',
    longitude DECIMAL(11, 8),
    
    uploaded_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (pest_attack_id) REFERENCES pest_attacks(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id),
    
    INDEX idx_document_type (document_type),
    INDEX idx_pest_attack (pest_attack_id)
);
```

### 17. `control_documents` - Dokumentasi Pengendalian
```sql
CREATE TABLE control_documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pest_control_id BIGINT UNSIGNED NOT NULL,
    
    document_type ENUM('foto', 'video', 'pdf', 'excel', 'lainnya') NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size BIGINT,
    mime_type VARCHAR(100),
    
    title VARCHAR(200),
    description TEXT COMMENT 'Keterangan kegiatan pengendalian',
    
    taken_at TIMESTAMP NULL,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    
    uploaded_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (pest_control_id) REFERENCES pest_controls(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id),
    
    INDEX idx_document_type (document_type),
    INDEX idx_pest_control (pest_control_id)
);
```

---

## Tabel Pengguna & Sistem

### 18. `users` - Pengguna Sistem
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    
    -- Informasi Pribadi
    full_name VARCHAR(200) NOT NULL,
    nip VARCHAR(50) COMMENT 'NIP untuk pegawai',
    phone VARCHAR(20),
    
    -- Role & Akses
    role ENUM('admin', 'bptphp', 'dinas_provinsi', 'dinas_kabkota', 'ppl', 'viewer') NOT NULL,
    
    -- Wilayah Kerja
    province_id BIGINT UNSIGNED,
    regency_id BIGINT UNSIGNED,
    district_id BIGINT UNSIGNED,
    
    -- Permissions
    can_input_data BOOLEAN DEFAULT TRUE,
    can_approve_data BOOLEAN DEFAULT FALSE,
    can_export_data BOOLEAN DEFAULT TRUE,
    can_delete_data BOOLEAN DEFAULT FALSE,
    
    -- Status
    is_active BOOLEAN DEFAULT TRUE,
    last_login_at TIMESTAMP NULL,
    
    -- Token
    remember_token VARCHAR(100),
    email_verified_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (province_id) REFERENCES provinces(id),
    FOREIGN KEY (regency_id) REFERENCES regencies(id),
    FOREIGN KEY (district_id) REFERENCES districts(id),
    
    INDEX idx_username (username),
    INDEX idx_role (role),
    INDEX idx_active (is_active)
);
```

### 19. `activity_logs` - Log Aktivitas
```sql
CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    action VARCHAR(100) NOT NULL COMMENT 'create, update, delete, view, export, import',
    model_type VARCHAR(100) COMMENT 'Nama tabel/model',
    model_id BIGINT UNSIGNED COMMENT 'ID record',
    
    description TEXT,
    old_values JSON COMMENT 'Nilai sebelum perubahan',
    new_values JSON COMMENT 'Nilai setelah perubahan',
    
    ip_address VARCHAR(45),
    user_agent TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at),
    INDEX idx_model (model_type, model_id),
    INDEX idx_action (action)
);
```

### 20. `reports` - Laporan
```sql
CREATE TABLE reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    observation_period_id BIGINT UNSIGNED NOT NULL,
    regency_id BIGINT UNSIGNED,
    
    report_type ENUM('harian', 'mingguan', 'bulanan', 'musiman', 'tahunan', 'khusus') NOT NULL,
    report_code VARCHAR(50) UNIQUE COMMENT 'Kode laporan',
    report_date DATE NOT NULL,
    title VARCHAR(200) NOT NULL,
    
    -- File Laporan
    file_path VARCHAR(255) COMMENT 'Path file laporan',
    file_type VARCHAR(20) COMMENT 'pdf, xlsx, docx',
    file_size BIGINT,
    
    -- Ringkasan
    summary TEXT COMMENT 'Ringkasan laporan',
    total_attack_area DECIMAL(10, 2) COMMENT 'Total luas serangan (Ha)',
    total_control_area DECIMAL(10, 2) COMMENT 'Total luas pengendalian (Ha)',
    
    -- Status
    status ENUM('draft', 'submitted', 'approved', 'rejected', 'published') DEFAULT 'draft',
    submitted_at TIMESTAMP NULL,
    approved_at TIMESTAMP NULL,
    approved_by BIGINT UNSIGNED,
    rejection_reason TEXT,
    
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (observation_period_id) REFERENCES observation_periods(id),
    FOREIGN KEY (regency_id) REFERENCES regencies(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id),
    
    INDEX idx_period_regency (observation_period_id, regency_id),
    INDEX idx_status (status),
    INDEX idx_report_date (report_date),
    INDEX idx_type (report_type)
);
```

### 21. `data_imports` - Log Import Data
```sql
CREATE TABLE data_imports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    observation_period_id BIGINT UNSIGNED,
    
    import_type ENUM('excel', 'csv', 'api', 'manual') NOT NULL,
    source_file VARCHAR(255) COMMENT 'Nama file sumber',
    source_sheet VARCHAR(50) COMMENT 'Nama sheet (untuk Excel)',
    file_path VARCHAR(500) COMMENT 'Path file yang diimport',
    
    -- Statistik Import
    total_rows INT COMMENT 'Total baris diproses',
    success_rows INT COMMENT 'Baris berhasil',
    failed_rows INT COMMENT 'Baris gagal',
    error_log TEXT COMMENT 'Log error',
    
    -- Status
    status ENUM('processing', 'completed', 'failed', 'partial') DEFAULT 'processing',
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    
    imported_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (observation_period_id) REFERENCES observation_periods(id),
    FOREIGN KEY (imported_by) REFERENCES users(id),
    
    INDEX idx_status (status),
    INDEX idx_period (observation_period_id),
    INDEX idx_created_at (created_at)
);
```

---

## Relasi Antar Tabel

### Diagram ERD

```mermaid
erDiagram
    provinces ||--o{ regencies : contains
    regencies ||--o{ districts : contains
    districts ||--o{ villages : contains
    
    commodities ||--o{ varieties : has
    commodities ||--o{ planting_areas : planted
    varieties ||--o{ planting_areas : uses
    
    observation_periods ||--o{ planting_areas : monitors
    observation_periods ||--o{ pest_attacks : records
    observation_periods ||--o{ reports : generates
    observation_periods ||--o{ data_imports : imports
    
    regencies ||--o{ planting_areas : located_in
    districts ||--o{ planting_areas : located_in
    villages ||--o{ planting_areas : located_in
    
    planting_areas ||--o{ pest_attacks : suffers
    pest_types ||--o{ pest_attacks : causes
    
    pest_attacks ||--o{ pest_controls : controlled_by
    pest_attacks ||--o{ attack_history : tracks
    pest_attacks ||--o{ attack_documents : documents
    
    pest_controls ||--o{ control_pesticides : uses
    pest_controls ||--o{ control_documents : documents
    pesticides ||--o{ control_pesticides : applied
    
    pest_types ||--o{ seasonal_patterns : analyzed
    regencies ||--o{ seasonal_patterns : in_region
    commodities ||--o{ seasonal_patterns : on_crop
    
    users }o--|| provinces : manages
    users }o--|| regencies : manages
    users }o--|| districts : manages
    users ||--o{ activity_logs : performs
    users ||--o{ reports : creates
    users ||--o{ data_imports : imports
    
    regencies ||--o{ reports : from
```

---

## Views & Stored Procedures

### View 1: Ringkasan Serangan per Kabupaten
```sql
CREATE VIEW v_attack_summary_by_regency AS
SELECT 
    op.code as period_code,
    op.name as period_name,
    r.code as regency_code,
    r.name as regency_name,
    c.name as commodity_name,
    pt.code as pest_code,
    pt.name as pest_name,
    
    -- Sisa Serangan
    SUM(pa.remaining_light) as sisa_ringan,
    SUM(pa.remaining_moderate) as sisa_sedang,
    SUM(pa.remaining_severe) as sisa_berat,
    SUM(pa.remaining_puso) as sisa_puso,
    SUM(pa.remaining_total) as sisa_total,
    
    -- Tambah Serangan
    SUM(pa.new_light) as tambah_ringan,
    SUM(pa.new_moderate) as tambah_sedang,
    SUM(pa.new_severe) as tambah_berat,
    SUM(pa.new_puso) as tambah_puso,
    SUM(pa.new_total) as tambah_total,
    
    -- Keadaan Serangan
    SUM(pa.current_light) as keadaan_ringan,
    SUM(pa.current_moderate) as keadaan_sedang,
    SUM(pa.current_severe) as keadaan_berat,
    SUM(pa.current_puso) as keadaan_puso,
    SUM(pa.current_total) as keadaan_total,
    
    -- Pengendalian & Lainnya
    SUM(pa.controlled_area) as luas_terkendali,
    SUM(pa.harvested_area) as luas_panen,
    SUM(pa.alert_area) as luas_waspada,
    
    COUNT(pa.id) as jumlah_kejadian
FROM pest_attacks pa
JOIN planting_areas pla ON pa.planting_area_id = pla.id
JOIN observation_periods op ON pa.observation_period_id = op.id
JOIN regencies r ON pla.regency_id = r.id
JOIN commodities c ON pla.commodity_id = c.id
JOIN pest_types pt ON pa.pest_type_id = pt.id
GROUP BY op.id, r.id, c.id, pt.id
ORDER BY op.start_date DESC, keadaan_total DESC;
```

### View 2: Detail Pengendalian
```sql
CREATE VIEW v_control_detail AS
SELECT 
    r.name as kabupaten,
    c.name as komoditas,
    pt.name as jenis_opt,
    pa.observation_date as tanggal_pengamatan,
    pa.current_total as luas_serangan,
    
    -- Pengendalian
    pc.pesticide_chemical_area as pestisida_kimia,
    pc.pesticide_biological_area as pestisida_hayati,
    pc.eradication_area as eradikasi,
    pc.other_method_area as cara_lain,
    pc.total_control_area as total_pengendalian,
    
    pc.effectiveness as efektivitas,
    pc.cost as biaya,
    
    -- Pestisida yang digunakan
    GROUP_CONCAT(
        CONCAT(p.name, ' (', cp.quantity, ' ', cp.unit, ')')
        SEPARATOR ', '
    ) as pestisida_digunakan
    
FROM pest_controls pc
JOIN pest_attacks pa ON pc.pest_attack_id = pa.id
JOIN planting_areas pla ON pa.planting_area_id = pla.id
JOIN regencies r ON pla.regency_id = r.id
JOIN commodities c ON pla.commodity_id = c.id
JOIN pest_types pt ON pa.pest_type_id = pt.id
LEFT JOIN control_pesticides cp ON pc.id = cp.pest_control_id
LEFT JOIN pesticides p ON cp.pesticide_id = p.id
GROUP BY pc.id
ORDER BY pa.observation_date DESC;
```

### View 3: Analisis Fluktuasi
```sql
CREATE VIEW v_fluctuation_analysis AS
SELECT 
    op.name as periode,
    r.name as kabupaten,
    pt.name as jenis_opt,
    
    ah.previous_total as serangan_periode_lalu,
    pa.current_total as serangan_periode_ini,
    ah.fluctuation as fluktuasi,
    ah.fluctuation_percentage as persentase_perubahan,
    ah.fluctuation_area as selisih_luas,
    ah.is_outbreak as ledakan_populasi,
    
    CASE 
        WHEN ah.fluctuation = 'naik' AND ah.fluctuation_percentage > 50 THEN 'KRITIS'
        WHEN ah.fluctuation = 'naik' AND ah.fluctuation_percentage > 25 THEN 'WASPADA'
        WHEN ah.fluctuation = 'turun' THEN 'TERKENDALI'
        ELSE 'STABIL'
    END as status_alert
    
FROM attack_history ah
JOIN pest_attacks pa ON ah.pest_attack_id = pa.id
JOIN observation_periods op ON pa.observation_period_id = op.id
JOIN planting_areas pla ON pa.planting_area_id = pla.id
JOIN regencies r ON pla.regency_id = r.id
JOIN pest_types pt ON pa.pest_type_id = pt.id
ORDER BY ah.fluctuation_percentage DESC;
```

### Stored Procedure: Hitung Fluktuasi Otomatis
```sql
DELIMITER $$

CREATE PROCEDURE sp_calculate_fluctuation(
    IN p_current_attack_id BIGINT,
    IN p_previous_period_id BIGINT
)
BEGIN
    DECLARE v_current_total DECIMAL(10,2);
    DECLARE v_previous_total DECIMAL(10,2);
    DECLARE v_fluctuation ENUM('naik', 'turun', 'tetap', 'baru');
    DECLARE v_percentage DECIMAL(10,2);
    DECLARE v_area_diff DECIMAL(10,2);
    
    -- Ambil data serangan saat ini
    SELECT current_total INTO v_current_total
    FROM pest_attacks
    WHERE id = p_current_attack_id;
    
    -- Ambil data serangan periode sebelumnya
    SELECT COALESCE(SUM(current_total), 0) INTO v_previous_total
    FROM pest_attacks pa
    JOIN planting_areas pla1 ON pa.planting_area_id = pla1.id
    WHERE pa.observation_period_id = p_previous_period_id
    AND pla1.regency_id = (
        SELECT pla2.regency_id 
        FROM pest_attacks pa2
        JOIN planting_areas pla2 ON pa2.planting_area_id = pla2.id
        WHERE pa2.id = p_current_attack_id
    )
    AND pa.pest_type_id = (
        SELECT pest_type_id 
        FROM pest_attacks 
        WHERE id = p_current_attack_id
    );
    
    -- Hitung fluktuasi
    SET v_area_diff = v_current_total - v_previous_total;
    
    IF v_previous_total = 0 THEN
        SET v_fluctuation = 'baru';
        SET v_percentage = 100;
    ELSEIF v_current_total > v_previous_total THEN
        SET v_fluctuation = 'naik';
        SET v_percentage = ((v_current_total - v_previous_total) / v_previous_total) * 100;
    ELSEIF v_current_total < v_previous_total THEN
        SET v_fluctuation = 'turun';
        SET v_percentage = ((v_previous_total - v_current_total) / v_previous_total) * 100;
    ELSE
        SET v_fluctuation = 'tetap';
        SET v_percentage = 0;
    END IF;
    
    -- Insert/Update attack_history
    INSERT INTO attack_history (
        pest_attack_id,
        previous_period_id,
        previous_total,
        fluctuation,
        fluctuation_percentage,
        fluctuation_area,
        is_outbreak
    ) VALUES (
        p_current_attack_id,
        p_previous_period_id,
        v_previous_total,
        v_fluctuation,
        v_percentage,
        v_area_diff,
        (v_fluctuation = 'naik' AND v_percentage > 50)
    )
    ON DUPLICATE KEY UPDATE
        previous_total = v_previous_total,
        fluctuation = v_fluctuation,
        fluctuation_percentage = v_percentage,
        fluctuation_area = v_area_diff,
        is_outbreak = (v_fluctuation = 'naik' AND v_percentage > 50);
        
END$$

DELIMITER ;
```

---

## Indeks & Optimasi

### Indeks Komposit untuk Query Kompleks
```sql
-- Pencarian serangan berdasarkan wilayah, periode, dan OPT
CREATE INDEX idx_attack_search ON pest_attacks(
    observation_period_id, 
    pest_type_id, 
    severity_level
) WHERE current_total > 0;

-- Pencarian area tanam
CREATE INDEX idx_planting_search ON planting_areas(
    observation_period_id,
    regency_id,
    commodity_id
);

-- Laporan dan statistik
CREATE INDEX idx_reporting ON pest_attacks(
    observation_date,
    observation_period_id,
    data_source
);

-- Pengendalian efektif
CREATE INDEX idx_control_effectiveness ON pest_controls(
    control_date,
    effectiveness
) WHERE total_control_area > 0;

-- Fluktuasi kritis
CREATE INDEX idx_critical_fluctuation ON attack_history(
    fluctuation,
    is_outbreak
) WHERE fluctuation_percentage > 25;
```

### Partitioning (untuk Data Besar)
```sql
-- Partisi tabel pest_attacks berdasarkan tahun
ALTER TABLE pest_attacks
PARTITION BY RANGE (YEAR(observation_date)) (
    PARTITION p2023 VALUES LESS THAN (2024),
    PARTITION p2024 VALUES LESS THAN (2025),
    PARTITION p2025 VALUES LESS THAN (2026),
    PARTITION p2026 VALUES LESS THAN (2027),
    PARTITION p_future VALUES LESS THAN MAXVALUE
);
```

### Trigger untuk Validasi Data
```sql
DELIMITER $$

-- Trigger: Validasi luas serangan tidak melebihi luas tanam
CREATE TRIGGER trg_validate_attack_area
BEFORE INSERT ON pest_attacks
FOR EACH ROW
BEGIN
    DECLARE v_total_area DECIMAL(10,2);
    
    SELECT total_area INTO v_total_area
    FROM planting_areas
    WHERE id = NEW.planting_area_id;
    
    IF NEW.current_total > v_total_area THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Luas serangan tidak boleh melebihi luas tanam';
    END IF;
END$$

-- Trigger: Auto-calculate severity level
CREATE TRIGGER trg_calculate_severity
BEFORE INSERT ON pest_attacks
FOR EACH ROW
BEGIN
    IF NEW.current_puso > 0 THEN
        SET NEW.severity_level = 'puso';
    ELSEIF NEW.current_severe > 0 THEN
        SET NEW.severity_level = 'berat';
    ELSEIF NEW.current_moderate > 0 THEN
        SET NEW.severity_level = 'sedang';
    ELSEIF NEW.current_light > 0 THEN
        SET NEW.severity_level = 'ringan';
    ELSEIF NEW.alert_area > 0 THEN
        SET NEW.severity_level = 'waspada';
    END IF;
END$$

DELIMITER ;
```

---

## 🔐 Catatan Keamanan

1. **Role-Based Access Control (RBAC)**
   - Admin: Full access
   - BPTPHP: Akses seluruh provinsi
   - Dinas Provinsi: Akses data provinsi
   - Dinas Kabkota: Akses data kabupaten
   - PPL: Input data lapangan
   - Viewer: Read-only

2. **Audit Trail Lengkap**
   - Semua perubahan tercatat di `activity_logs`
   - Tracking old_values dan new_values (JSON)
   - IP address dan user agent

3. **Data Validation**
   - Trigger untuk validasi luas
   - Constraint checks
   - Foreign key integrity

4. **Backup & Recovery**
   - Daily backup
   - Point-in-time recovery
   - Retention 2 tahun

---

## 📝 Catatan Implementasi Laravel

### 1. Migration Files
```bash
# Master Data
php artisan make:migration create_provinces_table
php artisan make:migration create_regencies_table
php artisan make:migration create_districts_table
php artisan make:migration create_villages_table
php artisan make:migration create_commodities_table
php artisan make:migration create_varieties_table
php artisan make:migration create_pest_types_table
php artisan make:migration create_pesticides_table

# Pengamatan
php artisan make:migration create_observation_periods_table
php artisan make:migration create_planting_areas_table
php artisan make:migration create_pest_attacks_table

# Pengendalian
php artisan make:migration create_pest_controls_table
php artisan make:migration create_control_pesticides_table

# Historis
php artisan make:migration create_attack_history_table
php artisan make:migration create_seasonal_patterns_table

# Dokumentasi
php artisan make:migration create_attack_documents_table
php artisan make:migration create_control_documents_table

# Sistem
php artisan make:migration create_users_table
php artisan make:migration create_activity_logs_table
php artisan make:migration create_reports_table
php artisan make:migration create_data_imports_table
```

### 2. Model Relationships
```php
// Model: PestAttack
class PestAttack extends Model
{
    protected $casts = [
        'observation_date' => 'date',
        'is_controlled' => 'boolean',
    ];
    
    public function plantingArea() {
        return $this->belongsTo(PlantingArea::class);
    }
    
    public function pestType() {
        return $this->belongsTo(PestType::class);
    }
    
    public function observationPeriod() {
        return $this->belongsTo(ObservationPeriod::class);
    }
    
    public function controls() {
        return $this->hasMany(PestControl::class);
    }
    
    public function history() {
        return $this->hasOne(AttackHistory::class);
    }
    
    public function documents() {
        return $this->hasMany(AttackDocument::class);
    }
}
```

### 3. Seeder
```php
// DatabaseSeeder.php
public function run()
{
    $this->call([
        ProvinceSeeder::class,
        RegencySeeder::class,
        CommoditySeeder::class,
        PestTypeSeeder::class,
        UserSeeder::class,
    ]);
}
```

### 4. Import Excel
```php
use Maatwebsite\Excel\Facades\Excel;

// Import dari sheet JATENG
Excel::import(
    new PestAttackImport('JATENG'), 
    'JATENG TB 2 SEPTEMBER 2025.xlsx'
);

// Import dari sheet per kabupaten
foreach (['BMS', 'TMG', 'SOLO', 'PML', 'PATI', 'SMG'] as $sheet) {
    Excel::import(
        new PestAttackImport($sheet), 
        'JATENG TB 2 SEPTEMBER 2025.xlsx'
    );
}
```

---

## 🎯 Kesimpulan

Struktur database SIPHAMA v2.0 ini dirancang untuk:

✅ **Menampung data dari 13 sheet Excel** dengan format berbeda  
✅ **Tracking lengkap serangan OPT** (Sisa, Tambah, Keadaan)  
✅ **Detail pengendalian** (Pestisida Kimia/Hayati, Eradikasi, Cara Lain)  
✅ **Analisis historis dan fluktuasi** untuk prediksi  
✅ **Dokumentasi foto/file** pendukung  
✅ **Multi-level access control** sesuai role  
✅ **Audit trail lengkap** untuk keamanan data  
✅ **Scalable** untuk data multi-tahun dan multi-wilayah  
✅ **Views dan stored procedures** untuk reporting  

Database ini siap diimplementasikan dengan **Laravel + MySQL/PostgreSQL** dan mendukung import data dari Excel dengan berbagai format.

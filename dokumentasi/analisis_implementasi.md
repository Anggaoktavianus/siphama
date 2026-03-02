# Analisis Implementasi Alur Persetujuan Berjenjang (Multi-Level Approval)

Dokumen ini berisi analisis teknis dan rencana implementasi untuk fitur persetujuan berjenjang pada input data Serangan (PestAttack) dan Pengendalian (PestControl).

## 1. Aktor dan Peran (Roles)

Berdasarkan data system, berikut adalah aktor yang terlibat dalam alur ini:

1.  **Penyuluh** (`penyuluh`): Input data awal.
2.  **Admin Kecamatan** (`admin_kecamatan`): Verifikasi tingkat pertama.
3.  **Admin Kabupaten/Kota** (`admin_kabkota`): Verifikasi tingkat kedua.
4.  **Admin Lab Karisidenan** (`admin_karisidenan`): Verifikasi tingkat ketiga.
5.  **Admin Provinsi** (`admin_provinsi`): Verifikasi final.

## 2. Alur Kerja (Workflow)

Data akan mengalir secara linear dari bawah ke atas dengan status sebagai berikut:

| Tahap | Aktor | Aksi | Status Awal | Status Jika Diterima | Status Jika Revisi/Tolak |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Input** | Penyuluh | Input Data | - | `submitted` | - |
| **Level 1** | Admin Kecamatan | Cek & Approval | `submitted` | `approved_district` | `revision` / `rejected` |
| **Level 2** | Admin Kab/Kota | Cek & Approval | `approved_district` | `approved_regency` | `revision` / `rejected` |
| **Level 3** | Admin Karisidenan | Cek & Approval | `approved_regency` | `approved_lab` | `revision` / `rejected` |
| **Final** | Admin Provinsi | Cek & Approval | `approved_lab` | `approved` | `revision` / `rejected` |

*Catatan: Jika status `revision`, data dikembalikan ke Penyuluh (atau level penginput) untuk diperbaiki. Setelah diperbaiki dan disimpan ulang, status kembali ke `submitted` untuk mengulang proses approval.*

## 3. Implementasi Edit Data

Sesuai kebutuhan: *"Jika status belum diterima atau revisi bisa edit"*.

*   **Penyuluh**: Dapat mengedit data selama status **BUKAN** `approved` (Final).
    *   *Saran Pertimbangan*: Idealnya data dikunci jika sudah disetujui level tertentu agar tidak berubah diam-diam. Namun, jika kebijakannya "bisa edit selama belum final", maka setiap edit harus mereset status kembali ke `submitted` agar diperiksa ulang dari awal.
*   **Admin**: Dapat mengedit pada tahap review mereka atau jika status belum final.

## 4. Perubahan Database (Schema)

Diperlukan penambahan kolom pada tabel `pest_attacks` dan `pest_controls`:
- [x] 1.  `status`: `ENUM` atau `VARCHAR` (Default: `submitted`).
    *   Values: `submitted`, `approved_district`, `approved_regency`, `approved_lab`, `approved_province` (optional), `approved`, `revision`, `rejected`.
- [x] 2.  `rejection_note`: `TEXT` (Nullable) - Menyimpan alasan revisi/penolakan terakhir.
- [x] 3.  `approved_by_district`: `BIGINT` (Nullable) - User ID Admin Kecamatan.
- [x] 4.  `approved_by_regency`: `BIGINT` (Nullable) - User ID Admin Kab/Kota.
- [x] 5.  `approved_by_lab`: `BIGINT` (Nullable) - User ID Admin Karisidenan.
- [x] 6.  `approved_by_province`: `BIGINT` (Nullable) - User ID Admin Provinsi.
- [x] 7.  `approved_at`: `TIMESTAMP` (Nullable) - Waktu approval final.

## 5. Rencana Implementasi Fitur

### A. Backend (Laravel)
- [x] 1.  **Migration**: Menambahkan kolom status dan log approval ke tabel.
- [x] 2.  **Model**:
    *   Update `fillable`.
    *   Buat `Scope` atau Helper untuk memfilter data berdasarkan status dan role user (misal: Admin Kecamatan hanya perlu melihat yang `submitted` atau `approved_district` di wilayahnya).
- [x] 3.  **Controller**:
    *   Update `store`/`update`: Set default status `submitted`. Jika diedit saat status `revision`, ubah kembali ke `submitted`.
    *   Fitur `approve`/`reject`: Method baru untuk mengubah status berdasarkan level user login.
- [x] 4.  **Authorization (Policy)**:
    *   Pastikan user hanya bisa approve sesuai levelnya.
    *   Pastikan user hanya bisa melihat data yang sudah sampai di levelnya (misal: Admin Provinsi tidak perlu melihat data yang masih di level kecamatan, kecuali untuk monitoring).

### B. Frontend (Blade Views)
- [x] 1.  **Tabel Index**:
    *   Menampilkan Badge Status (Warna-warni sesuai progress).
    *   Filter berdasarkan Status.
- [x] 2.  **Halaman Detail/Edit**:
    *   Tombol Aksi Approval (Terima, Revisi, Tolak) yang hanya muncul bagi Admin yang berwenang.
    *   Form Input Alasan (jika Revisi/Tolak).
    *   Disable Form Input jika user tidak berhak mengedit (misal sudah final).
- [ ] 3.  **Dashboard**:
    *   Widget "Perlu Persetujuan" untuk notifikasi admin bahwa ada data masuk.

## 6. Skenario Pengujian
1.  Penyuluh input data -> Status `submitted`.
2.  Admin Kecamatan login -> Lihat data -> Klik "Terima" -> Status `approved_district`.
3.  Admin Kab/Kota login -> Lihat data -> Klik "Terima" -> Status `approved_regency`.
4.  Admin Karisidenan login -> Lihat data -> Klik "Terima" -> Status `approved_lab`.
5.  Admin Provinsi login -> Lihat data -> Klik "Terima" -> Status `approved`.
6.  Cek revisi: Admin (level manapun) klik "Revisi" + Alasan -> Status `revision`.
7.  Penyuluh login -> Lihat status revisi + alasan -> Edit data -> Simpan -> Status kembali `submitted`.

# SIPHAMA Mobile - Panduan Pengembang & Pengguna

Selamat datang di dokumentasi aplikasi mobile SIPHAMA (Sistem Informasi Pengendalian Hama). Aplikasi ini dibangun menggunakan React Native (Expo) dan terhubung dengan backend Laravel.

## Prasyarat
Sebelum memulai, pastikan Anda memiliki:
- **Node.js** (Versi LTS disarankan, minimal v18+)
- **npm** atau **yarn**
- **Expo Go** di HP Android/iOS Anda (untuk testing fisik)
- **Android Studio / Xcode** (jika menggunakan emulator/simulator)

## Instalasi & Setup

1. **Clone Repository** (jika belum):
   ```bash
   git clone <repository-url>
   cd SIPHAMA/mobile_app
   ```

2. **Instal Dependensi**:
   ```bash
   npm install
   ```
   *Jika mengalami masalah izin (EACCES), gunakan:*
   ```bash
   sudo chown -R $USER:$(id -g) ~/.npm
   npm install
   ```

3. **Konfigurasi API**:
   Buka file `services/api.ts` dan sesuaikan `baseURL` dengan IP Address server Laravel Anda.
   - **Emulator Android**: `http://10.0.2.2:8000/api`
   - **iOS Simulator**: `http://localhost:8000/api`
   - **HP Fisik**: Ganti dengan IP LAN laptop Anda (misal `http://192.168.1.10:8000/api`). Pastikan laptop dan HP di jaringan Wi-Fi yang sama.

4. **Jalankan Aplikasi**:
   ```bash
   npx expo start
   ```
   - Scan QR Code dengan aplikasi Expo Go (Android/iOS).
   - Tekan `a` untuk membuka di Android Emulator.
   - Tekan `i` untuk membuka di iOS Simulator.

## Fitur Utama

### 1. Autentikasi
- **Login**: User (Penyuluh) masuk menggunakan email dan password yang terdaftar di sistem SIPHAMA.
- **Auto-Login**: Token disimpan di penyimpanan lokal, sehingga user tidak perlu login berulang kali.
- **Logout**: Tombol logout tersedia di pojok kanan atas Dashboard.

### 2. Dashboard
- Menampilkan informasi user (Nama, Peran, Wilayah Tugas).
- Menu navgiasi cepat ke fitur pelaporan.
- Meringkas status terkini (placeholder).

### 3. Pelaporan Serangan OPT
- **Input Laporan**: Formulir untuk melaporkan serangan OPT baru. Data hamparan dan jenis OPT diambil dari server.
- **Riwayat Serangan**: Daftar laporan serangan yang pernah dibuat, lengkap dengan status dan tingkat keparahan.

### 4. Pelaporan Pengendalian OPT
- **Input Pengendalian**: Formulir untuk melaporkan tindak pengendalian terhadap serangan yang ada.
- **Riwayat Pengendalian**: Daftar kegiatan pengendalian yang telah dilakukan.

## Struktur Proyek

- **app/**: Kode utama aplikasi (Layar & Navigasi berbasis Expo Router).
  - `(tabs)/`: Layar yang menggunakan navigasi tab bawah (Dashboard, Serangan, Pengendalian).
  - `_layout.tsx`: Layout utama dan konfigurasi navigasi.
  - `index.tsx`: Layar Login.
- **components/**: Komponen UI yang dapat digunakan kembali.
- **context/**: State management (AuthContext).
- **services/**: Logika komunikasi dengan API backend.
- **assets/**: Gambar, font, dan aset statis lainnya.

## Troubleshooting

- **Masalah Network Error**:
  - Pastikan server Laravel berjalan (`php artisan serve --host=0.0.0.0`).
  - Pastikan IP Address di `api.ts` benar dan dapat diakses dari HP/Emulator.
  - Cek firewall laptop Anda.

- **Masalah "Unix User" pada npm**:
  - Jalankan `sudo chown -R $USER:$(id -g) ~/.npm`.

---
*Dibuat oleh Tim Pengembang SIPHAMA*

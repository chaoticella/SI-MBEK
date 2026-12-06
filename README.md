# SI-MBEK
**Sistem Informasi Manajemen & Pencatatan yang Berfokus pada Peternakan Kambing Berbasis Website**

SI-MBEK adalah aplikasi web berbasis Laravel yang dirancang untuk mendigitalisasi pencatatan operasional harian, pemantauan kesehatan ternak, manajemen perkawinan, hingga pelaporan populasi pada peternakan kambing (studi kasus: **Peternakan Diono**, Mojokerto).

---

## Fitur Utama

### 1. Manajemen Pengguna & Hak Akses (*Role-Based Access Control*)
Sistem membagi otorisasi secara ketat antara dua peran utama:
- **Pemilik (`pemilik`)**:
  - Akses penuh terhadap **Dashboard Eksekutif** & **Laporan Bulanan**.
  - Mengelola data pengguna (`user`), data kandang (`kandang`), dan data master kambing (`kambing`).
  - Memantau (*read-only*) riwayat kondisi fisik, penyakit, serta aktivitas perkawinan ternak.
- **Pegawai (`pegawai`)**:
  - Melakukan pencatatan operasional harian: input & pembaruan data kambing (tanpa hak hapus), pencatatan kondisi fisik rutin, rekam medis/penyakit, serta pencatatan perkawinan dan kelahiran (*litter size*).
  - Melihat daftar dan kapasitas blok kandang.

### 2. Manajemen Kandang & Data Master Kambing
- Pengelolaan blok kandang berdasarkan kategori (`Jantan`, `Betina/Indukan`, `Anakan`) beserta batas kapasitas maksimalnya.
- Pendataan individu kambing (`jenis_ras`, `jenis_kelamin`, `tanggal_lahir`, `status_ternak`: *Pejantan*, *Indukan*, *Anakan*, dan `status_aktif`).
- Validasi otomatis untuk mencegah inkonsistensi jenis kelamin dengan status ternak maupun penempatan blok kandang.

### 3. Pencatatan Perkawinan & Reproduksi
- Pencatatan jadwal kawin antara `Pejantan` dan `Indukan` betina yang tervalidasi.
- Pelacakan tanggal melahirkan serta jumlah anak lahir (`litter_size`) yang terintegrasi langsung dengan statistik populasi di dashboard.

### 4. Rekam Medis & Pemantauan Kondisi Fisik
- **Kondisi Fisik**: Pencatatan berkala berat badan, suhu tubuh, nafsu makan, *Body Condition Score* (BCS), dan skor *FAMACHA*.
- **Riwayat Penyakit**: Dokumentasi tanggal sakit, gejala klinis, jenis obat/vaksin yang diberikan, hingga status kesembuhan atau kematian ternak.

### 5. Dashboard Analitik & Laporan Bulanan
- Visualisasi ringkasan populasi kambing aktif, angka kelahiran, distribusi kandang, serta **Grafik Tingkat Kesembuhan** ternak.
- Rekapitulasi laporan bulanan untuk evaluasi performa peternakan.

---

## Teknologi yang Digunakan

- **Backend**: PHP 8.2+, Laravel Framework
- **Frontend**: Blade Templating, Tailwind CSS / Bootstrap, JavaScript
- **Database**: MySQL / MariaDB
- **Asset Bundler**: Vite

---

## Struktur Skema Database (ERD)

Aplikasi ini dibangun di atas 6 tabel relasional utama:
1. `user` — Menyimpan kredensial, peran (`pemilik` / `pegawai`), dan status aktif akun.
2. `kandang` — Menyimpan data blok kandang, kategori peruntukan, dan kapasitas maksimal.
3. `kambing` — Menyimpan identitas ternak, ras, jenis kelamin, tanggal lahir, status ternak, dan relasi kandang.
4. `perkawinan` — Menyimpan riwayat perkawinan (`id_pejantan`, `id_betina`), tanggal kawin, tanggal melahirkan, dan `litter_size`.
5. `kondisi_fisik` — Menyimpan log pemeriksaan fisik berkala setiap kambing oleh pegawai.
6. `penyakit` — Menyimpan riwayat keluhan sakit, pengobatan/vaksinasi, serta tanggal sembuh atau kematian.

---

## Panduan Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal:

### 1. Clone Repositori
```bash
git clone https://github.com/chaoticella/SI-MBEK.git
cd SI-MBEK
```

### 2. Instal Dependensi Backend & Frontend
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
```bash
cp .env.example .env
php artisan key:generate
```
Buka file `.env` dan sesuaikan konfigurasi database lokal Anda (misalnya menggunakan Laragon atau XAMPP):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simbek
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi Database & Data Dummy (Seeder)
Jalankan perintah berikut untuk membuat tabel sekaligus mengisi data awal yang saling berelasi:
```bash
php artisan migrate:fresh --seed
```

### 5. Jalankan Server Pengembangan
Jalankan Vite untuk mengompilasi aset CSS/JS dan nyalakan server Laravel:
```bash
npm run dev
```
*(Buka tab terminal baru, lalu jalankan)*:
```bash
php artisan serve
```
Akses aplikasi melalui browser di `[http://127.0.0.1:8000](http://127.0.0.1:8000)`.

---

## Akun Pengujian (Default Seeder)

Gunakan akun berikut untuk menguji perbedaan hak akses setelah menjalankan `--seed`:

| Nama | Email | Password | Role |
| :--- | :--- | :--- | :--- |
| **Hendra Wijaya** | `hendra.pemilik@gmail.com` | `password123` | `pemilik` |
| **Dimas Saputra** | `dimas.pegawai@gmail.com` | `password123` | `pegawai` |
| **Nadia Putri** | `nadia.pegawai@gmail.com` | `password123` | `pegawai` |

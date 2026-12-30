<div align="center">

# 🍲 POSBUL — Warung Pagi

### Katalog menu & pemesanan warung via WhatsApp, lengkap dengan panel admin.

Aplikasi Laravel untuk warung makan: pelanggan melihat menu hari ini, memilih porsi atau nominal bebas, lalu mengirim pesanan langsung ke WhatsApp. Pemilik warung mengelola menu, foto, ketersediaan harian, dan pengaturan warung dari satu halaman admin.

[![PHP](https://img.shields.io/badge/PHP-%5E8.1-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-%5E10.10-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](#-lisensi)

</div>

---

## ✨ Sekilas Tentang

**POSBUL (Warung Pagi)** adalah aplikasi web ringan untuk warung sarapan yang ingin punya katalog menu online tanpa ribet dan tanpa biaya marketplace. Tidak perlu aplikasi mobile, tidak perlu login pelanggan, dan tidak perlu payment gateway — pesanan tetap masuk ke WhatsApp pemilik warung dengan format yang rapi.

Cocok untuk:
- Warung bubur, sayur matang, gorengan, lauk, dan makanan rumahan
- Usaha kuliner yang menerima **diantar** maupun **ambil sendiri**
- Pemilik warung yang ingin mengatur menu dan stok harian sendiri

---

## 🚀 Fitur Utama

### 🛒 Untuk Pelanggan
- **Katalog menu interaktif** dikelompokkan per kategori (Bubur, Sayur Matang, Gorengan, Lauk)
- **Pencarian & filter kategori** secara instan tanpa reload halaman
- **Status warung otomatis** — buka/tutup berdasarkan jam operasional (WIB)
- **Dua jenis harga:**
  - *Harga Pas* — contoh: Rp 10.000 / porsi
  - *Beli Berapa Pun* — contoh: minimal beli Rp 3.000, pelanggan bebas menentukan nominal
- **Detail menu** dengan foto, deskripsi, favorit, dan stepper jumlah/nominal
- **Keranjang pesanan** tersimpan di `sessionStorage` sehingga tidak hilang saat refresh
- **Checkout via WhatsApp** — pesanan otomatis terformat rapi: daftar menu, total, nama, alamat, catatan
- **Lokasi GPS otomatis** — tombol "Gunakan lokasi saya" mengisi alamat via reverse geocoding dan melampirkan link Google Maps
- **Tampilan mobile-first & responsif** dengan bottom navigation dan offcanvas cart
- **Pengumuman warung** dan info pengantaran yang dapat diubah dari admin

### 🔐 Untuk Admin
- **Login praktis dengan passkey** (tanpa username) + opsi "Ingat saya di HP ini" 30 hari
- **Rate limit login** (6 percobaan/menit) dan proteksi CSRF di semua form
- **Dashboard statistik menu** — total menu, tersedia, kosong
- **Toggle ketersediaan harian** per menu langsung dari daftar (AJAX, tanpa reload)
- **Tombol "Kosongkan Semua" & "Semua Tersedia"** untuk reset menu tiap pagi
- **CRUD menu lengkap** — nama, kategori, jenis harga, harga, satuan, deskripsi, urutan tampil, favorit
- **Upload foto menu** dari HP/desktop: validasi gambar, otomatis dikecilkan max 1000px, koreksi orientasi EXIF, dan konversi JPEG
- **Validasi nama menu unik** untuk mencegah data ganda
- **Halaman pengaturan warung** — nama, slogan, pengumuman, jam buka/tutup, nomor WhatsApp (auto-format 08xx/62xx), alamat, link Google Maps, info pengantaran
- **Modal konfirmasi konsisten** untuk aksi hapus/kosongkan menu

---

## 🧱 Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | PHP 8.1+, Laravel 10 |
| Database | MySQL / MariaDB |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons, JavaScript vanilla |
| Font | Google Fonts (Fredoka & Nunito) |
| Upload gambar | GD Extension + EXIF |
| Geocoding | OpenStreetMap Nominatim (reverse geocoding) |
| Testing | PHPUnit 10 |

> Catatan: project ini **tidak membutuhkan build Vite/npm** untuk berjalan. CSS dan JavaScript publik berada di `public/css` dan `public/js`. Bootstrap, ikon, dan font dimuat melalui CDN sehingga koneksi internet diperlukan di sisi browser.

---

## 📋 Kebutuhan Sistem

- **PHP** >= 8.1 dengan ekstensi: `pdo_mysql`, `gd`, `exif`, `fileinfo`, `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`
- **Composer** 2.x
- **MySQL** atau **MariaDB**
- Web server: Laragon (disarankan di Windows), Apache, Nginx, atau `php artisan serve`
- Browser modern (Chrome, Safari, Firefox, Edge)

---

## ⚡ Instalasi

### 1. Clone repositori

```bash
git clone https://github.com/username/posbul.git
cd posbul
```

### 2. Install dependency PHP

```bash
composer install
```

### 3. Siapkan environment

```bash
cp .env.example .env
php artisan key:generate
```

Di Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Sesuaikan bagian database dan admin di `.env`:

```dotenv
APP_NAME=POSBUL
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warung-ku
DB_USERNAME=root
DB_PASSWORD=

ADMIN_PASSKEY=55700
WARUNG_WA=6281234567890
```

> Passkey admin proyek ini adalah **55700**. Untuk aplikasi yang di-hosting publik, simpan `.env` tetap rahasia dan pertimbangkan mengganti passkey dengan kombinasi yang lebih kuat.

### 4. Buat database

Buat database MySQL/MariaDB sesuai `DB_DATABASE` (contoh: `warung-ku`).

### 5. Migrasi & data awal

```bash
php artisan migrate --force
php artisan db:seed --class=MenuSeeder
```

- `migrate` membuat tabel `menus`, `settings`, dan tabel pendukung Laravel.
- `MenuSeeder` menambahkan menu contoh yang **belum ada**; menu yang sudah diubah admin tidak ditimpa, jadi aman dijalankan ulang.

### 6. Pastikan folder upload dapat ditulis

Aplikasi menyimpan foto menu di `public/uploads/menus`. Pastikan folder tersebut ada dan dapat ditulis oleh web server.

```bash
# Linux/macOS
mkdir -p public/uploads/menus
chmod -R 775 public/uploads
```

### 7. Jalankan aplikasi

```bash
php artisan serve
```

Buka:
- Pelanggan: `http://127.0.0.1:8000`
- Admin: `http://127.0.0.1:8000/admin`
- Login admin: `http://127.0.0.1:8000/admin/masuk`

Jika memakai Laragon, arahkan virtual host ke folder `public` atau akses melalui `http://nama-project.test`.

---

## 🖥️ Cara Penggunaan

### Alur Pelanggan
1. Buka halaman utama, lihat daftar menu yang tersedia hari ini.
2. Cari menu atau pilih kategori.
3. Tekan tombol **+** atau ketuk foto menu untuk membuka detail.
4. Untuk menu *Beli Berapa Pun*, isi nominal atau pilih chip nominal yang tersedia.
5. Buka keranjang, isi nama, pilih **Diantar** atau **Ambil Sendiri**, isi alamat/catatan.
6. Tekan **Kirim Pesanan via WhatsApp** — pesanan diteruskan ke nomor warung dalam format rapi.

### Alur Admin
1. Buka `/admin/masuk`, masukkan passkey `55700`.
2. Di halaman **Menu**:
   - Nyalakan/matikan switch **Tersedia hari ini** per menu.
   - Gunakan **Kosongkan Semua** setiap pagi, lalu aktifkan menu yang tersedia.
   - Gunakan **Tambah** untuk menambah menu baru dan unggah foto.
   - Edit/hapus menu melalui tombol pada tiap item.
3. Di halaman **Pengaturan**, ubah identitas warung, jam buka, nomor WhatsApp, alamat, link Google Maps, pengumuman, dan info pengantaran.
4. Tekan **Keluar** setelah selesai.

---

## 🧪 Testing

```bash
php artisan test
```

Test feature mencakup login admin, validasi nama menu unik, CRUD + toggle menu, dan pengosongan pengaturan. Test menggunakan `DatabaseTransactions` sehingga perubahan data di-rollback setelah setiap test (database tetap harus sudah dimigrasi).

---

## 🗂️ Struktur Project Penting

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   └── Admin/
│   │       ├── AdminAuthController.php
│   │       ├── MenuController.php
│   │       └── SettingController.php
│   └── Middleware/AdminPasskey.php
├── Models/
│   ├── Menu.php
│   └── Setting.php
└── Support/IdMessages.php

config/warung.php          # Kategori, satuan, default pengaturan, passkey
database/
├── migrations/            # Struktur menus, settings, users, dll.
└── seeders/MenuSeeder.php # Contoh 13 menu awal

public/
├── css/warung.css         # Style halaman pelanggan
├── css/admin.css          # Style halaman admin
├── js/warung.js           # Keranjang, filter, modal, GPS, checkout WhatsApp
└── uploads/menus/         # Foto menu yang diunggah admin

resources/views/
├── home.blade.php         # Halaman katalog & checkout
├── layouts/app.blade.php  # Layout pelanggan
├── layouts/admin.blade.php# Layout admin + modal konfirmasi
└── admin/
    ├── login.blade.php
    ├── settings.blade.php
    └── menus/{index,form}.blade.php

routes/web.php             # Route pelanggan & admin
```

---

## 🛣️ Ringkasan Route

| Method | URL | Keterangan |
|---|---|---|
| GET | `/` | Halaman katalog menu pelanggan |
| GET | `/admin/masuk` | Form login passkey |
| POST | `/admin/masuk` | Proses login (throttle 6/menit) |
| GET | `/admin` | Daftar & statistik menu (admin) |
| GET | `/admin/menu/tambah` | Form tambah menu |
| POST | `/admin/menu` | Simpan menu baru |
| GET | `/admin/menu/{menu}/edit` | Form edit menu |
| PUT | `/admin/menu/{menu}` | Update menu |
| DELETE | `/admin/menu/{menu}` | Hapus menu |
| POST | `/admin/menu/{menu}/toggle` | Toggle ketersediaan via AJAX |
| POST | `/admin/menu-massal` | Semua tersedia / semua kosong |
| GET | `/admin/pengaturan` | Form pengaturan warung |
| PUT | `/admin/pengaturan` | Simpan pengaturan |
| POST | `/admin/keluar` | Logout admin |

---

## 🔒 Catatan Keamanan

- Semua form admin dilindungi **CSRF token**.
- Login admin dibatasi **throttle 6 percobaan per menit**.
- Perbandingan passkey menggunakan `hash_equals` (timing-safe).
- Nama file foto diacak dan disimpan di `public/uploads/menus`; tipe file dibatasi JPG/PNG/WebP maksimal 6 MB.
- Query database menggunakan Eloquent/Query Builder (bindings), bukan interpolasi SQL.
- Untuk produksi: gunakan HTTPS, set `APP_ENV=production`, `APP_DEBUG=false`, dan jaga kerahasiaan `.env`.
- Tombol "Ingat saya" menyimpan cookie terenkripsi HMAC yang otomatis tidak berlaku jika `ADMIN_PASSKEY` berubah.

---

## ⚠️ Batasan Saat Ini

- Pemesanan **tidak disimpan di database** — pesanan dikirim melalui WhatsApp dan diproses manual oleh pemilik warung.
- Belum ada modul pembayaran online, status pembayaran, ongkos kirim otomatis, atau riwayat pesanan pelanggan.
- Foto menu disimpan langsung di filesystem `public/uploads/menus` (bukan object storage).
- Tampilan membutuhkan koneksi internet untuk CDN Bootstrap, ikon, dan Google Fonts.
- Reverse geocoding GPS memakai layanan publik Nominatim; jika gagal, alamat dapat diisi manual.

---

## 🤝 Kontribusi

Kontribusi, saran fitur, dan laporan bug sangat welcome:
1. Fork repositori ini.
2. Buat branch baru (`git checkout -b fitur/nama-fitur`).
3. Commit perubahan (`git commit -m "Tambah fitur ..."`).
4. Push dan buka Pull Request.

Untuk laporan bug, sertakan langkah reproduksi, hasil yang diharapkan, dan hasil aktual.

---

## 📄 Lisensi

Project ini dirilis di bawah lisensi **MIT**. Laravel adalah framework open-source berlisensi MIT.

<div align="center">

**Dibuat untuk warung lokal — sarapan hangat, pesanan rapi, pemilik warung senang. 🍲🇮🇩**

</div>

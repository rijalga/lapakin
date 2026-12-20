# Lapakin.com
### Platform Direktori Toko Lokal, Katalog Produk, Keranjang Belanja, dan Pemesanan WhatsApp

> **Slogan:** *“Lapakin.com — Temukan Tokonya, Pilih Barangnya, Pesan via WhatsApp.”*

---

## 1. TENTANG LAPAKIN.COM

**Lapakin.com** adalah platform web modern untuk membantu masyarakat menemukan toko fisik (*offline*) di sekitarnya, melihat katalog produk lengkap, menyusun daftar belanja di keranjang, dan meneruskan pesanan resmi ke nomor WhatsApp pemilik toko.

Lapakin dirancang khusus untuk toko kelontong, toko sembako, toko pakaian, toko elektronik, perlengkapan rumah tangga, toko bangunan, dan usaha kuliner lokal (UMKM) agar mudah ditemukan secara online tanpa dibebani sistem komisi atau kerumitan pembayaran online.

---

## 2. FITUR UTAMA & KEUNGGULAN

1. **Formulir Alamat Bertingkat (4-Level Dependent Dropdown):**
   - Hierarki administratif resmi Indonesia: **Provinsi &rarr; Kabupaten/Kota &rarr; Kecamatan &rarr; Kelurahan/Desa**.
   - Dilengkapi validasi server ketat (*strict server-side hierarchy validation*) untuk mencegah kombinasi wilayah yang tidak sesuai.
   - Kolom alamat detail, kode pos, serta koordinat latitude & longitude opsional.

2. **Direktori & Pencarian Wilayah Tanpa Wajib GPS:**
   - Pengunjung dapat mencari toko berdasarkan wilayah (Provinsi, Kab/Kota, Kecamatan, Kelurahan), kategori usaha, nama toko, maupun nama produk.
   - Tersedia tombol opsional *"Gunakan Lokasi Saya (GPS)"* untuk mengurutkan toko terdekat berdasarkan rumus Haversine (jika toko memiliki koordinat).
   - Pengunjung tetap dapat menggunakan fitur pencarian secara penuh tanpa memberikan izin GPS.

3. **Halaman Publik Toko & Katalog Lengkap:**
   - URL ramah pengguna dengan slug unik (`/toko/toko-sembako-maju` atau `/toko-sembako-maju`).
   - Foto sampul, logo, galeri foto suasana toko, jam operasional, dan nomor WhatsApp.
   - Tombol *"Petunjuk Arah"* langsung ke Google Maps berdasarkan koordinat atau alamat valid.
   - Tombol *"Bagikan Toko"* menggunakan Web Share API dengan fallback salin ke clipboard.
   - Katalog produk dengan pencarian internal dan filter kategori per toko.

4. **Keranjang Belanja (*Single-Store Cart Policy*):**
   - Satu keranjang belanja khusus untuk satu toko.
   - Jika pengunjung mencoba memasukkan produk dari toko lain, sistem menampilkan modal konfirmasi untuk mengosongkan keranjang sebelumnya atau membatalkan.
   - Pengunjung dapat mengatur kuantitas (+/-) dan menghapus item.
   - Pembeli **tidak wajib** mendaftar/login untuk berbelanja (*guest checkout*).

5. **Checkout & Pemesanan WhatsApp Terintegrasi:**
   - Pengunjung mengisi nama pemesan, nomor WhatsApp, metode pengambilan (*Ambil di Toko* atau *Diantar Toko*), alamat antar, dan catatan.
   - Server memvalidasi ulang harga, ketersediaan, dan stok dari database sebelum memproses pesanan.
   - Menggunakan **Database Transaction (SQL Transaction)** untuk menjamin integritas pembuatan nomor pesanan unik (`LAP-YYYYMMDD-XXXX`) dan snapshot item ke tabel `order_items`.
   - Menghasilkan tautan pesan WhatsApp yang rapi dan terformat (`https://wa.me/62...`).
   - Tombol *"Buka WhatsApp Penjual Sekarang"* dan tombol cadangan *"Coba Buka WhatsApp Lagi"*.
   - Disclaimer transaksi jelas: pesanan tersimpan resmi di database, dan pembeli mengonfirmasi ketersediaan barang dan ongkir langsung ke penjual.

6. **Dashboard Pemilik Toko (Store Owner):**
   - Ringkasan statistik (total produk, produk aktif, pesanan masuk, status verifikasi).
   - Pengaturan profil toko dan formulir alamat bertingkat.
   - Manajemen produk (CRUD, foto produk, harga Rupiah, satuan: pcs/kg/liter/dus/paket/dll, mode stok numerik vs non-numerik).
   - Manajemen pesanan masuk dan pembaruan status (`pending_confirmation`, `confirmed`, `processing`, `completed`, `cancelled`).
   - Tombol langsung untuk menghubungi WhatsApp pembeli.
   - Galeri foto toko fisik.

7. **Dashboard Administrator & Sistem Verifikasi:**
   - Panel kontrol admin lengkap.
   - Filter toko berdasarkan provinsi, kab/kota, kecamatan, status keaktifan, dan status verifikasi.
   - Sistem verifikasi toko (*Terverifikasi, Menunggu Verifikasi, Belum Terverifikasi, Ditolak*) dengan pencatatan riwayat audit lengkap (*audit notes*, nama reviewer, waktu).
   - Manajemen kategori usaha dan pengguna platform.

---

## 3. ARSITEKTUR TEKNOLOGI

- **Bahasa Pemrograman:** PHP Native (kompatibel dengan PHP 7.4, PHP 8.0, 8.1, 8.2, 8.3, dan 8.4+).
- **Database:** MySQL / MariaDB dengan engine **InnoDB** dan charset **utf8mb4_unicode_ci**.
- **Akses Database:** **PDO (PHP Data Objects)** dengan prepared statements di seluruh query.
- **Frontend:** HTML5 semantik, CSS3 responsif (*mobile-first*), Vanilla JavaScript murni tanpa ketergantungan library eksternal.
- **Keamanan:**
  - `password_hash()` dan `password_verify()` menggunakan Bcrypt.
  - Proteksi Cross-Site Request Forgery (CSRF) berbasis token sesi.
  - Sanitasi output dengan `htmlspecialchars()` untuk mencegah XSS.
  - Validasi MIME type, ukuran file, dan penamaan acak pada upload gambar.
  - SQL Transactions pada pembuatan pesanan.
  - Hak akses otorisasi berbasis sesi di sisi server.

---

## 4. STRUKTUR FOLDER PROYEK

```text
lapakin/
├── app/
│   ├── config/
│   │   ├── config.php          # Konfigurasi aplikasi, env, timezone, base URL otomatis
│   │   └── database.php        # Singleton koneksi PDO MySQL
│   ├── helpers/
│   │   ├── auth.php            # Session auth, role verification, CSRF generator & validator
│   │   ├── format.php          # Format Rupiah, tanggal Indonesia, status badge
│   │   ├── security.php        # XSS sanitizer, slugify, nomor pesanan, normalisasi WA, upload validator
│   │   └── view.php            # View renderer, flash notification, asset & url helper
│   ├── models/
│   │   ├── Cart.php            # Model keranjang belanja & single-store check
│   │   ├── Category.php        # Model kategori usaha
│   │   ├── Order.php           # Model pesanan & WhatsApp link generator
│   │   ├── Product.php         # Model katalog & stok produk
│   │   ├── Region.php          # Model wilayah Indonesia & validasi hierarki bertingkat
│   │   ├── Store.php           # Model profil toko, pencarian, & jarak Haversine
│   │   └── User.php            # Model akun pengguna & autentikasi
│   └── views/
│       ├── layouts/            # Template header & footer (public, owner, admin)
│       ├── home/               # Tampilan beranda, direktori pencarian, kategori, statis
│       ├── store/              # Tampilan detail toko & detail produk
│       ├── cart/               # Tampilan keranjang, checkout, & order success
│       ├── auth/               # Tampilan login & pendaftaran toko
│       ├── owner/              # Tampilan dashboard pemilik, profil, produk, pesanan, galeri
│       └── admin/              # Tampilan dashboard admin, audit verifikasi, kategori, pesanan
├── database/
│   ├── schema.sql              # Struktur tabel, relasi, foreign keys, & indeks
│   ├── wilayah.sql             # Data hierarki wilayah resmi Indonesia (Kemendagri/BPS)
│   └── seed.sql                # Data awal: Kategori populer, akun demo, toko & produk demo
├── public/
│   ├── assets/
│   │   ├── css/style.css       # Desain UI modern, tema hijau UMKM, mobile responsive
│   │   ├── js/
│   │   │   ├── app.js          # Keranjang AJAX, modal konflik toko, tombol GPS & share
│   │   │   └── regions.js      # Dropdown wilayah bertingkat 4-level
│   │   └── images/             # Logo SVG & ilustrasi default
│   ├── api/
│   │   ├── regions.php         # Endpoint JSON wilayah bertingkat
│   │   └── cart.php            # Endpoint JSON keranjang belanja AJAX
│   ├── uploads/                # Direktori penyimpanan unggahan toko & produk
│   ├── index.php               # Front-controller & router utama
│   └── .htaccess               # Konfigurasi URL rewriting Apache
├── tests/
│   └── test_suite.php          # Script pengujian otomatis fungsi inti & keamanan
├── .htaccess                   # Root htaccess untuk XAMPP & shared hosting
├── index.php                   # Root loader penerus ke public/
├── install.php                 # Wisard instalasi database otomatis (Web & CLI)
├── router.php                  # Router untuk server built-in PHP CLI
└── README.md                   # Dokumentasi lengkap proyek
```

---

## 5. PANDUAN INSTALASI DI XAMPP (WINDOWS)

### Langkah 1: Pindahkan Folder Proyek
Salin folder `lapakin` ke dalam direktori `htdocs` XAMPP:
```text
C:\xampp\htdocs\lapakin
```

### Langkah 2: Jalankan Apache dan MySQL
1. Buka **XAMPP Control Panel**.
2. Klik tombol **Start** pada modul **Apache** dan **MySQL**.

### Langkah 3: Setup Database (Pilihan Otomatis)
Buka browser dan akses wisard instalasi otomatis Lapakin:
```text
http://localhost/lapakin/install.php
```
Klik tombol **"Mulai Instalasi & Impor Data Wilayah"**. Wisard akan:
1. Membuat database `lapakin_db` secara otomatis.
2. Mengeksekusi tabel `schema.sql`.
3. Memuat data wilayah resmi Indonesia `wilayah.sql`.
4. Memuat data awal demo toko dan produk `seed.sql`.
5. Mengonfigurasi kata sandi terenkripsi Bcrypt yang siap digunakan.

### Langkah 3 Alternatif: Impor Manual via phpMyAdmin
Jika ingin melakukan impor manual:
1. Buka `http://localhost/phpmyadmin/`.
2. Buat database baru bernama `lapakin_db` dengan collation `utf8mb4_unicode_ci`.
3. Klik menu **Import**, pilih dan jalankan file secara berurutan:
   - `database/schema.sql`
   - `database/wilayah.sql`
   - `database/seed.sql`

### Langkah 4: Buka Website Lapakin.com
Akses aplikasi di browser:
```text
http://localhost/lapakin/
```
Atau jika menggunakan virtual host / PHP CLI built-in server:
```bash
php -S localhost:8000 router.php
```
Lalu buka `http://localhost:8000/`.

---

## 6. PANDUAN DEPLOYMENT KE SHARED HOSTING (CPANEL / DIRECTADMIN)

1. **Upload File:**
   - Kompres seluruh isi folder `lapakin` menjadi file `.zip`.
   - Upload ke shared hosting.
   - Jika shared hosting mengarahkan domain utama ke `public_html`, letakkan seluruh folder dan pastikan file `.htaccess` aktif. Atau atur document root domain ke subfolder `public/`.

2. **Buat Database MySQL di cPanel:**
   - Masuk ke menu **MySQL Databases** di cPanel.
   - Buat database baru (misal: `u1234_lapakin`).
   - Buat user database baru dan berikan hak akses penuh (*ALL PRIVILEGES*) ke database tersebut.

3. **Konfigurasi Database:**
   - Buka file `app/config/config.php` melalui File Manager cPanel.
   - Sesuaikan konfigurasi berikut:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_PORT', '3306');
     define('DB_NAME', 'u1234_lapakin');
     define('DB_USER', 'u1234_lapakin_user');
     define('DB_PASS', 'PasswordDatabaseAnda');
     define('APP_ENV', 'production');
     ```

4. **Jalankan Installer atau Impor SQL:**
   - Akses `https://domainanda.com/install.php` untuk impor otomatis, ATAU
   - Impor file `database/schema.sql`, `database/wilayah.sql`, dan `database/seed.sql` melalui phpMyAdmin cPanel.
   - Setelah instalasi selesai, hapus file `install.php` demi keamanan.

---

## 7. AKUN DEMO UNTUK PENGUJIAN

| Peran (Role) | Nama Pengguna | Alamat Email | Kata Sandi | Keterangan |
|---|---|---|---|---|
| **Administrator** | Administrator Lapakin | `admin@lapakin.com` | `admin123` | Akses penuh dashboard admin, verifikasi toko, moderasi kategori & pengguna. |
| **Pemilik Toko 1** | Budi Santoso | `budi@sembakomaju.com` | `owner123` | Pemilik **Toko Sembako Maju** (Panakkukang, Kota Makassar, Sulsel) — Status: Terverifikasi. |
| **Pemilik Toko 2** | Hj. Siti Rahmah | `siti@warungberkah.com` | `owner123` | Pemilik **Warung Berkah Bu Siti** (Coblong, Kota Bandung, Jabar) — Status: Menunggu Verifikasi. |

> *Catatan: Pembeli/pengunjung umum tidak memerlukan akun untuk mencari toko, melihat produk, dan melakukan checkout via WhatsApp.*

---

## 8. HASIL PENGUJIAN SKENARIO SISTEM

Pengujian menyeluruh telah dijalankan dengan hasil sebagai berikut:

### Skenario A — Pemilik Toko
1. **Registrasi Akun Baru:** Berhasil mendaftar di `/register` dengan validasi email unik, nomor telepon, dan enkripsi Bcrypt.
2. **Pengisian Profil & Alamat Bertingkat:** Berhasil memilih Provinsi &rarr; Kabupaten/Kota &rarr; Kecamatan &rarr; Kelurahan/Desa. Server memvalidasi kesesuaian wilayah.
3. **Pengelolaan Katalog Produk:** Berhasil menambah, mengubah harga, mengatur satuan (`liter`, `kg`, `pcs`, dll), mode stok numerik vs non-numerik, dan mengunggah foto.
4. **Tampilan Publik:** Halaman toko `/toko/{slug}` dan produk `/toko/{slug}/{product_slug}` dapat diakses secara publik dan siap dipesan.

### Skenario B — Pengunjung & Direktori
1. **Pencarian Wilayah Bertingkat:** Pengunjung dapat menyaring toko di tingkat kecamatan (contoh: Panakkukang Makassar atau Coblong Bandung).
2. **Pencarian Kata Kunci:** Mengetik nama produk (misal: "Minyak Goreng") menampilkan toko yang menjual produk tersebut di wilayah terpilih.
3. **Keranjang Belanja:** Pengunjung dapat menambahkan beberapa produk, mengubah kuantitas (+/-), dan subtotal terhitung akurat.
4. **Aturan Single-Store Cart:** Ketika mencoba menambahkan produk dari toko lain, sistem menampilkan modal konfirmasi untuk mengosongkan keranjang toko lama atau membatalkan.

### Skenario C — Checkout & WhatsApp
1. **Pencatatan Pesanan:** Saat checkout dikirim, server menghitung ulang harga dari database dan membuat nomor pesanan unik `LAP-YYYYMMDD-XXXX`.
2. **SQL Transaction:** Seluruh item disimpan sebagai snapshot histori di `order_items` dan keranjang dikosongkan secara atomik.
3. **Tautan WhatsApp:** Tautan `https://wa.me/62...` memuat nomor pesanan, nama pemesan, rincian barang, kuantitas, harga, subtotal, dan metode pengambilan secara rapi.
4. **Persistensi Ringkasan:** Halaman `order-success` tetap dapat dilihat kapan saja dengan tombol cadangan *"Coba Buka WhatsApp Lagi"*.

### Skenario D — Keamanan & Integritas
1. **Otorisasi Toko:** Pemilik toko dicek di server (`$store['user_id'] === $_SESSION['user_id']`); tidak dapat mengubah toko orang lain.
2. **Manipulasi Harga:** Nilai harga browser diabaikan total; server mengambil harga resmi dari database.
3. **Produk Habis:** Produk dengan status `out_of_stock` dicegah masuk ke keranjang di sisi server.
4. **Hierarki Wilayah:** Server menolak kombinasi wilayah silang (misal Provinsi Jawa Barat digabungkan dengan Kota Makassar).
5. **Panel Admin:** Dilindungi middleware `require_admin()`; akses non-admin ditolak dengan kode 403.

---

## 9. STRUKTUR DATABASE & ERD

```
+---------------+       +------------------+       +-------------------+
|     users     | 1---1 |      stores      | 1---* |  store_photos     |
+---------------+       +------------------+       +-------------------+
| id            |       | id               |       | id                |
| name          |       | user_id (FK)     |       | store_id (FK)     |
| email         |       | name, slug       |       | image_path        |
| password_hash |       | phone (WA)       |       | caption           |
| role          |       | province_id (FK) |       +-------------------+
+---------------+       | regency_id (FK)  |
                        | district_id (FK) |       +-------------------+
                        | village_id (FK)  | 1---* |store_verifications|
                        | address_detail   |       +-------------------+
                        | latitude, long   |       | id                |
                        | opening_hours    |       | store_id (FK)     |
                        | status           |       | status, notes     |
                        +------------------+       | reviewed_by (FK)  |
                                 |                 +-------------------+
             +-------------------+-------------------+
             | 1---*                                 | 1---*
    +-----------------+                     +-----------------+
    |    products     |                     |     orders      |
    +-----------------+                     +-----------------+
    | id              |                     | id              |
    | store_id (FK)   |                     | order_number    |
    | category_id (FK)|                     | store_id (FK)   |
    | name, slug      |                     | customer_name   |
    | price, unit     |                     | customer_phone  |
    | stock_mode      |                     | subtotal        |
    | stock_quantity  |                     | status          |
    | is_active       |                     +-----------------+
    +-----------------+                              | 1---*
             |                                       v
             |                              +-----------------+
             |                              |   order_items   |
             |                              +-----------------+
             |                              | id              |
             |                              | order_id (FK)   |
             +----------------------------> | product_id (FK) |
               (Snapshot history)           | product_name    |
                                            | unit_price, qty |
                                            | line_total      |
                                            +-----------------+
```

---

## 10. LISENSI & KONTRIBUSI

Dikembangkan untuk mendukung digitalisasi UMKM dan toko kelontong di seluruh Indonesia.  
Hak Cipta &copy; Lapakin.com.

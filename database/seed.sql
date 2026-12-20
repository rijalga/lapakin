-- =====================================================================
-- LAPAKIN.COM SEED DATA
-- Data Awal: Kategori Usaha, Akun Demo, Toko Demo, & Produk Demo
-- =====================================================================

-- ---------------------------------------------------------------------
-- 1. KATEGORI USAHA POPULER
-- ---------------------------------------------------------------------
INSERT INTO categories (id, name, slug, icon, description, is_popular) VALUES
(1, 'Kelontong & Sembako', 'kelontong-sembako', 'shopping-basket', 'Kebutuhan pokok sehari-hari, beras, minyak, gula, dan bahan dapur.', 1),
(2, 'Kuliner & Makanan', 'kuliner-makanan', 'utensils', 'Makanan siap saji, aneka jajanan pasar, katering, dan warung makan.', 1),
(3, 'Pakaian & Fashion', 'pakaian-fashion', 'shirt', 'Busana pria, wanita, anak-anak, busana muslim, dan aksesoris fashion.', 1),
(4, 'Elektronik & Gadget', 'elektronik-gadget', 'plug', 'Peralatan elektronik rumah, aksesoris handphone, kabel, dan lampu.', 1),
(5, 'Toko Bangunan & Perkakas', 'toko-bangunan', 'hammer', 'Bahan material bangunan, cat, semen, paku, dan perkakas tukang.', 1),
(6, 'Perlengkapan Rumah Tangga', 'perlengkapan-rumah', 'couch', 'Peralatan masak, perabot plastik, sapu, ember, dan perlengkapan kebersihan.', 1),
(7, 'Apotek & Kesehatan', 'apotek-kesehatan', 'heart-pulse', 'Obat-obatan umum, vitamin, suplemen herbal, dan alat kesehatan keluarga.', 1),
(8, 'Pertanian & Peternakan', 'pertanian-peternakan', 'wheat-awn', 'Pakan ternak, bibit tanaman, pupuk, dan perlengkapan berkebun.', 0),
(9, 'Otomotif & Bengkel', 'otomotif-bengkel', 'wrench', 'Suku cadang motor/mobil, oli mesin, dan aksesoris kendaraan.', 0),
(10, 'Jasa & Lainnya', 'jasa-lainnya', 'briefcase', 'Fotokopi, percetakan, jahit pakaian, laundry, dan aneka usaha lainnya.', 0)
ON DUPLICATE KEY UPDATE name = VALUES(name), icon = VALUES(icon), is_popular = VALUES(is_popular);

-- ---------------------------------------------------------------------
-- 2. AKUN PENGGUNA DEMO
-- Password default: 'admin123' untuk admin, 'owner123' untuk pemilik toko
-- Hash Bcrypt standar
-- ---------------------------------------------------------------------
INSERT INTO users (id, name, email, password_hash, phone, role) VALUES
(1, 'Administrator Lapakin', 'admin@lapakin.com', '$2y$10$8sKvZvZVvQ1oG4Y3W8y9Iekl76a9cQG6qMvNq1sP2sW3eR4tY5u6i', '081234567890', 'admin'),
(2, 'Budi Santoso', 'budi@sembakomaju.com', '$2y$10$8sKvZvZVvQ1oG4Y3W8y9Iekl76a9cQG6qMvNq1sP2sW3eR4tY5u6i', '081298765432', 'owner'),
(3, 'Hj. Siti Rahmah', 'siti@warungberkah.com', '$2y$10$8sKvZvZVvQ1oG4Y3W8y9Iekl76a9cQG6qMvNq1sP2sW3eR4tY5u6i', '085211223344', 'owner')
ON DUPLICATE KEY UPDATE name = VALUES(name), role = VALUES(role);

-- ---------------------------------------------------------------------
-- 3. TOKO DEMO
-- Toko 1: Toko Sembako Maju di Panakkukang, Makassar (Terverifikasi)
-- Toko 2: Warung Berkah Bu Siti di Coblong, Bandung (Menunggu Verifikasi)
-- ---------------------------------------------------------------------
INSERT INTO stores (
    id, user_id, name, slug, description, phone,
    province_id, regency_id, district_id, village_id, postal_code,
    address_detail, latitude, longitude, opening_hours, logo, cover_image, status
) VALUES
(
    1, 2, 'Toko Sembako Maju', 'toko-sembako-maju',
    'Menyediakan aneka sembako murah, beras pilihan, minyak goreng, gula pasir, telur segar, dan kebutuhan harian keluarga. Melayani pesan antar untuk wilayah Panakkukang dan sekitarnya.',
    '081298765432',
    '73', '7371', '737110', '7371101001', '90231',
    'Jl. Toddopuli Raya No. 18, dekat Pasar Segar Panakkukang',
    -5.15582300, 119.44421100,
    'Senin - Sabtu: 07:00 - 21:00 WITA\nMinggu: 08:00 - 18:00 WITA',
    NULL, NULL, 'active'
),
(
    2, 3, 'Warung Berkah Bu Siti', 'warung-berkah-bu-siti',
    'Spesialis masakan rumahan khas Sunda dan kue tradisional basah. Menerima pesanan nasi kotak, tumpeng mini, dan aneka snack untuk rapat atau hajatan.',
    '085211223344',
    '32', '3273', '327301', '3273011001', '40135',
    'Jl. Ir. H. Juanda No. 120, Dago Bawah, samping minimarket',
    -6.88721100, 107.61453200,
    'Senin - Minggu: 06:30 - 20:00 WIB',
    NULL, NULL, 'active'
)
ON DUPLICATE KEY UPDATE name = VALUES(name), phone = VALUES(phone);

-- Hubungkan Toko dengan Kategori Usaha
INSERT INTO store_categories (store_id, category_id) VALUES
(1, 1), -- Toko Sembako Maju -> Kelontong & Sembako
(2, 2)  -- Warung Berkah Bu Siti -> Kuliner & Makanan
ON DUPLICATE KEY UPDATE category_id = VALUES(category_id);

-- ---------------------------------------------------------------------
-- 4. STATUS VERIFIKASI AWAL
-- ---------------------------------------------------------------------
INSERT INTO store_verifications (id, store_id, status, notes, reviewed_by, created_at) VALUES
(1, 1, 'verified', 'Data alamat dan nomor WhatsApp toko telah diperiksa dan sesuai.', 1, CURRENT_TIMESTAMP),
(2, 2, 'pending', 'Menunggu konfirmasi foto fisik toko dan kelengkapan jam operasional.', NULL, CURRENT_TIMESTAMP)
ON DUPLICATE KEY UPDATE status = VALUES(status), notes = VALUES(notes);

-- ---------------------------------------------------------------------
-- 5. KATEGORI PRODUK INTERNAL TOKO
-- ---------------------------------------------------------------------
INSERT INTO product_categories (id, store_id, name, slug) VALUES
(1, 1, 'Bahan Pokok', 'bahan-pokok'),
(2, 1, 'Bumbu Dapur', 'bumbu-dapur'),
(3, 1, 'Minuman Kemasan', 'minuman-kemasan'),
(4, 2, 'Menu Nasi Kotak', 'menu-nasi-kotak'),
(5, 2, 'Kue Tradisional', 'kue-tradisional')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- ---------------------------------------------------------------------
-- 6. PRODUK KATALOG DEMO
-- ---------------------------------------------------------------------
INSERT INTO products (
    id, store_id, category_id, name, slug, description,
    price, unit, stock_mode, stock_quantity, availability_status, image_path, is_active
) VALUES
-- Produk Toko Sembako Maju
(
    1, 1, 1, 'Minyak Goreng Sawit 1 Liter', 'minyak-goreng-1-liter',
    'Minyak goreng kelapa sawit higienis kemasan pouch 1 liter, jernih dan tidak mudah beku.',
    18000.00, 'liter', 'managed', 45, 'available', NULL, 1
),
(
    2, 1, 1, 'Beras Premium Ramos 5 kg', 'beras-premium-ramos-5-kg',
    'Beras pulen tanpa pemutih dan tanpa pengawet. Cocok untuk konsumsi harian keluarga.',
    75000.00, 'karung', 'managed', 20, 'available', NULL, 1
),
(
    3, 1, 1, 'Gula Pasir Kristal Putih 1 kg', 'gula-pasir-kristal-putih-1-kg',
    'Gula tebu murni manis alami, butiran kristal putih bersih.',
    17500.00, 'kg', 'managed', 30, 'available', NULL, 1
),
(
    4, 1, 1, 'Telur Ayam Ras Segar 1 Tray (30 Butir)', 'telur-ayam-ras-segar-1-tray',
    'Telur ayam ras pilihan langsung dari peternakan, cangkang tebal dan segar.',
    55000.00, 'rak/tray', 'managed', 15, 'available', NULL, 1
),
(
    5, 1, 2, 'Bawang Merah Brebes Pilihan 500 gram', 'bawang-merah-brebes-500-gram',
    'Bawang merah segar kering simpan, aroma sedap dan bersih.',
    22000.00, 'bungkus', 'unmanaged', 0, 'available', NULL, 1
),
(
    6, 1, 3, 'Kopi Bubuk Arabika Toraja 250 gram', 'kopi-bubuk-arabika-toraja-250-gram',
    'Kopi bubuk asli Toraja dengan aroma khas rempah dan tingkat sangrai medium.',
    38000.00, 'bungkus', 'unmanaged', 0, 'available', NULL, 1
),

-- Produk Warung Berkah Bu Siti
(
    7, 2, 4, 'Paket Nasi Kotak Ayam Bakar Madu', 'paket-nasi-kotak-ayam-bakar-madu',
    'Nasi putih pulen, ayam bakar madu empuk, sambal terasi khas sunda, lalapan, tahu & tempe goreng.',
    28000.00, 'porsi', 'unmanaged', 0, 'available', NULL, 1
),
(
    8, 2, 4, 'Paket Nasi Liwet Komplit Solo', 'paket-nasi-liwet-komplit-solo',
    'Nasi gurih liwet dengan suwiran ayam opor lembut, labu siam pedas, areh santan, dan telur pindang.',
    30000.00, 'porsi', 'unmanaged', 0, 'available', NULL, 1
),
(
    9, 2, 5, 'Kue Lemper Bakar Ayam Gurih (Isi 5 pcs)', 'kue-lemper-bakar-ayam-gurih',
    'Ketan pulen wangi daun pisang bakar dengan isian daging ayam suwir manis gurih.',
    20000.00, 'mika', 'managed', 25, 'available', NULL, 1
),
(
    10, 2, 5, 'Pastel Rogout Ayam Sayur Renyah (Isi 5 pcs)', 'pastel-rogout-ayam-sayur',
    'Kulit pastel renyah berlapis dengan isian sayur wortel, buncis, kentang, dan daging ayam lembut.',
    22500.00, 'mika', 'managed', 18, 'available', NULL, 1
)
ON DUPLICATE KEY UPDATE name = VALUES(name), price = VALUES(price);

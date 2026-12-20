-- =====================================================================
-- LAPAKIN.COM WILAYAH INDONESIA DATA
-- Kode Wilayah Resmi Kemendagri / BPS
-- Hierarki: Provinsi -> Kabupaten/Kota -> Kecamatan -> Kelurahan/Desa
-- =====================================================================

-- ---------------------------------------------------------------------
-- 1. PROVINSI (PROVINCES)
-- ---------------------------------------------------------------------
INSERT INTO provinces (id, name) VALUES
('11', 'Aceh'),
('12', 'Sumatera Utara'),
('13', 'Sumatera Barat'),
('14', 'Riau'),
('31', 'DKI Jakarta'),
('32', 'Jawa Barat'),
('33', 'Jawa Tengah'),
('34', 'DI Yogyakarta'),
('35', 'Jawa Timur'),
('36', 'Banten'),
('51', 'Bali'),
('73', 'Sulawesi Selatan')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- ---------------------------------------------------------------------
-- 2. KABUPATEN / KOTA (REGENCIES)
-- ---------------------------------------------------------------------
INSERT INTO regencies (id, province_id, name, type) VALUES
-- DKI Jakarta
('3171', '31', 'Kota Jakarta Selatan', 'Kota'),
('3172', '31', 'Kota Jakarta Timur', 'Kota'),
('3173', '31', 'Kota Jakarta Pusat', 'Kota'),
('3174', '31', 'Kota Jakarta Barat', 'Kota'),
('3175', '31', 'Kota Jakarta Utara', 'Kota'),

-- Jawa Barat
('3273', '32', 'Kota Bandung', 'Kota'),
('3204', '32', 'Kabupaten Bandung', 'Kabupaten'),
('3275', '32', 'Kota Bekasi', 'Kota'),
('3271', '32', 'Kota Bogor', 'Kota'),
('3276', '32', 'Kota Depok', 'Kota'),

-- Jawa Tengah
('3374', '33', 'Kota Semarang', 'Kota'),
('3372', '33', 'Kota Surakarta (Solo)', 'Kota'),

-- DI Yogyakarta
('3471', '34', 'Kota Yogyakarta', 'Kota'),
('3404', '34', 'Kabupaten Sleman', 'Kabupaten'),
('3402', '34', 'Kabupaten Bantul', 'Kabupaten'),

-- Jawa Timur
('3578', '35', 'Kota Surabaya', 'Kota'),
('3573', '35', 'Kota Malang', 'Kota'),
('3515', '35', 'Kabupaten Sidoarjo', 'Kabupaten'),

-- Bali
('5171', '51', 'Kota Denpasar', 'Kota'),
('5103', '51', 'Kabupaten Badung', 'Kabupaten'),

-- Sulawesi Selatan
('7371', '73', 'Kota Makassar', 'Kota'),
('7306', '73', 'Kabupaten Gowa', 'Kabupaten'),
('7308', '73', 'Kabupaten Bone', 'Kabupaten'),
('7372', '73', 'Kota Parepare', 'Kota'),
('7373', '73', 'Kota Palopo', 'Kota')
ON DUPLICATE KEY UPDATE name = VALUES(name), type = VALUES(type);

-- ---------------------------------------------------------------------
-- 3. KECAMATAN (DISTRICTS)
-- ---------------------------------------------------------------------
INSERT INTO districts (id, regency_id, name) VALUES
-- Kota Makassar (7371)
('737110', '7371', 'Panakkukang'),
('737107', '7371', 'Tamalate'),
('737104', '7371', 'Ujung Pandang'),
('737111', '7371', 'Rappocini'),
('737112', '7371', 'Biringkanaya'),
('737101', '7371', 'Mariso'),
('737102', '7371', 'Mamajang'),
('737103', '7371', 'Makassar'),

-- Kab. Gowa (7306)
('730601', '7306', 'Somba Opu'),
('730602', '7306', 'Pallangga'),

-- Kota Bandung (3273)
('327301', '3273', 'Coblong'),
('327302', '3273', 'Sukajadi'),
('327303', '3273', 'Cicendo'),
('327304', '3273', 'Lengkong'),
('327305', '3273', 'Sumur Bandung'),

-- Kota Jakarta Selatan (3171)
('317101', '3171', 'Kebayoran Baru'),
('317102', '3171', 'Cilandak'),
('317103', '3171', 'Tebet'),
('317104', '3171', 'Pasar Minggu'),
('317105', '3171', 'Mampang Prapatan'),

-- Kota Surabaya (3578)
('357801', '3578', 'Wonokromo'),
('357802', '3578', 'Tegalsari'),
('357803', '3578', 'Gubeng'),
('357804', '3578', 'Rungkut'),

-- Kota Denpasar (5171)
('517101', '5171', 'Denpasar Selatan'),
('517102', '5171', 'Denpasar Barat'),
('517103', '5171', 'Denpasar Utara'),
('517104', '5171', 'Denpasar Timur'),

-- Kota Yogyakarta (3471)
('347101', '3471', 'Gondokusuman'),
('347102', '3471', 'Umbulharjo'),
('347103', '3471', 'Danurejan')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- ---------------------------------------------------------------------
-- 4. KELURAHAN / DESA (VILLAGES)
-- ---------------------------------------------------------------------
INSERT INTO villages (id, district_id, name, postal_code) VALUES
-- Makassar -> Panakkukang (737110)
('7371101001', '737110', 'Karampuang', '90231'),
('7371101002', '737110', 'Masale', '90231'),
('7371101003', '737110', 'Tamamaung', '90231'),
('7371101004', '737110', 'Pandang', '90231'),
('7371101005', '737110', 'Paropo', '90233'),
('7371101006', '737110', 'Sinrijawa', '90231'),

-- Makassar -> Tamalate (737107)
('7371071001', '737107', 'Pa\'baeng-Baeng', '90221'),
('7371071002', '737107', 'Jongaya', '90223'),
('7371071003', '737107', 'Maccini Sombala', '90224'),
('7371071004', '737107', 'Tanjung Merdeka', '90225'),

-- Makassar -> Rappocini (737111)
('7371111001', '737111', 'Banta-Bantaeng', '90222'),
('7371111002', '737111', 'Tidung', '90222'),
('7371111003', '737111', 'Kassi-Kassi', '90222'),
('7371111004', '737111', 'Minasa Upa', '90221'),

-- Kab. Gowa -> Somba Opu (730601)
('7306011001', '730601', 'Sungguminasa', '92111'),
('7306011002', '730601', 'Bonto-Bontoa', '92111'),

-- Bandung -> Coblong (327301)
('3273011001', '327301', 'Dago', '40135'),
('3273011002', '327301', 'Lebak Siliwangi', '40132'),
('3273011003', '327301', 'Sekeloa', '40134'),
('3273011004', '327301', 'Sadang Serang', '40133'),

-- Bandung -> Sukajadi (327302)
('3273021001', '327302', 'Pasteur', '40161'),
('3273021002', '327302', 'Cipedes', '40162'),
('3273021003', '327302', 'Sukagalih', '40163'),

-- Jakarta Selatan -> Kebayoran Baru (317101)
('3171011001', '317101', 'Senayan', '12190'),
('3171011002', '317101', 'Melawai', '12160'),
('3171011003', '317101', 'Gandaria Utara', '12140'),
('3171011004', '317101', 'Gunung', '12120'),

-- Jakarta Selatan -> Tebet (317103)
('3171031001', '317103', 'Tebet Barat', '12810'),
('3171031002', '317103', 'Tebet Timur', '12820'),
('3171031003', '317103', 'Menteng Dalam', '12870'),

-- Surabaya -> Wonokromo (357801)
('3578011001', '357801', 'Darmo', '60241'),
('3578011002', '357801', 'Sawunggaling', '60242'),
('3578011003', '357801', 'Wonokromo', '60243'),

-- Denpasar -> Denpasar Selatan (517101)
('5171011001', '517101', 'Sanur', '80228'),
('5171011002', '517101', 'Renon', '80226'),
('5171011003', '517101', 'Sidakarya', '80224')
ON DUPLICATE KEY UPDATE name = VALUES(name), postal_code = VALUES(postal_code);

-- =====================================================================
-- MIGRASI: Tambah kolom zona pengiriman ke tabel stores
-- Jalankan di phpMyAdmin: Database lapakin_db
-- =====================================================================

ALTER TABLE stores
    ADD COLUMN shipping_free_enabled   TINYINT(1)     NOT NULL DEFAULT 1 COMMENT 'Aktifkan Free Ongkir'         AFTER cover_image,
    ADD COLUMN shipping_zone_a_enabled TINYINT(1)     NOT NULL DEFAULT 0 COMMENT 'Aktifkan Zona A (kecamatan)'  AFTER shipping_free_enabled,
    ADD COLUMN shipping_zone_a_price   DECIMAL(10,2)  NOT NULL DEFAULT 0 COMMENT 'Harga flat Zona A'            AFTER shipping_zone_a_enabled,
    ADD COLUMN shipping_zone_b_enabled TINYINT(1)     NOT NULL DEFAULT 0 COMMENT 'Aktifkan Zona B (kabupaten)'  AFTER shipping_zone_a_price,
    ADD COLUMN shipping_zone_b_price   DECIMAL(10,2)  NOT NULL DEFAULT 0 COMMENT 'Harga flat Zona B'            AFTER shipping_zone_b_enabled,
    ADD COLUMN shipping_pickup_enabled TINYINT(1)     NOT NULL DEFAULT 1 COMMENT 'Aktifkan Ambil Sendiri'       AFTER shipping_zone_b_price;

-- Update seed data (toko sembako maju) sebagai contoh
UPDATE stores SET
    shipping_free_enabled   = 1,
    shipping_zone_a_enabled = 1,
    shipping_zone_a_price   = 5000,
    shipping_zone_b_enabled = 1,
    shipping_zone_b_price   = 12000,
    shipping_pickup_enabled = 1
WHERE slug = 'toko-sembako-maju';

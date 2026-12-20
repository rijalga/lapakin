-- =====================================================================
-- LAPAKIN.COM DATABASE SCHEMA
-- Platform Direktori Toko Lokal, Katalog Produk, Keranjang & Pemesanan WA
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS carts;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS product_categories;
DROP TABLE IF EXISTS store_verifications;
DROP TABLE IF EXISTS store_photos;
DROP TABLE IF EXISTS store_categories;
DROP TABLE IF EXISTS stores;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS villages;
DROP TABLE IF EXISTS districts;
DROP TABLE IF EXISTS regencies;
DROP TABLE IF EXISTS provinces;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- 1. TABEL PENGGUNA (USERS)
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    role ENUM('admin', 'owner') NOT NULL DEFAULT 'owner',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_role (role),
    INDEX idx_user_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. TABEL DATA WILAYAH INDONESIA
-- ---------------------------------------------------------------------
CREATE TABLE provinces (
    id VARCHAR(10) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    INDEX idx_province_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE regencies (
    id VARCHAR(10) PRIMARY KEY,
    province_id VARCHAR(10) NOT NULL,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(20) NOT NULL DEFAULT 'Kabupaten',
    INDEX idx_regency_province (province_id),
    INDEX idx_regency_name (name),
    CONSTRAINT fk_regencies_province FOREIGN KEY (province_id) 
        REFERENCES provinces(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE districts (
    id VARCHAR(10) PRIMARY KEY,
    regency_id VARCHAR(10) NOT NULL,
    name VARCHAR(100) NOT NULL,
    INDEX idx_district_regency (regency_id),
    INDEX idx_district_name (name),
    CONSTRAINT fk_districts_regency FOREIGN KEY (regency_id) 
        REFERENCES regencies(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE villages (
    id VARCHAR(15) PRIMARY KEY,
    district_id VARCHAR(10) NOT NULL,
    name VARCHAR(100) NOT NULL,
    postal_code VARCHAR(10) NULL,
    INDEX idx_village_district (district_id),
    INDEX idx_village_name (name),
    CONSTRAINT fk_villages_district FOREIGN KEY (district_id) 
        REFERENCES districts(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. TABEL KATEGORI USAHA (STORE CATEGORIES)
-- ---------------------------------------------------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    icon VARCHAR(60) NOT NULL DEFAULT 'store',
    description TEXT NULL,
    is_popular TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_cat_slug (slug),
    INDEX idx_cat_popular (is_popular)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. TABEL TOKO (STORES)
-- ---------------------------------------------------------------------
CREATE TABLE stores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT NULL,
    phone VARCHAR(30) NOT NULL,
    province_id VARCHAR(10) NOT NULL,
    regency_id VARCHAR(10) NOT NULL,
    district_id VARCHAR(10) NOT NULL,
    village_id VARCHAR(15) NULL,
    postal_code VARCHAR(10) NULL,
    address_detail TEXT NOT NULL,
    latitude DECIMAL(10, 8) NULL,
    longitude DECIMAL(11, 8) NULL,
    opening_hours TEXT NULL,
    logo VARCHAR(255) NULL,
    cover_image VARCHAR(255) NULL,
    status ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_store_user (user_id),
    INDEX idx_store_slug (slug),
    INDEX idx_store_province (province_id),
    INDEX idx_store_regency (regency_id),
    INDEX idx_store_district (district_id),
    INDEX idx_store_village (village_id),
    INDEX idx_store_status (status),
    CONSTRAINT fk_stores_user FOREIGN KEY (user_id) 
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_stores_province FOREIGN KEY (province_id) 
        REFERENCES provinces(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_stores_regency FOREIGN KEY (regency_id) 
        REFERENCES regencies(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_stores_district FOREIGN KEY (district_id) 
        REFERENCES districts(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_stores_village FOREIGN KEY (village_id) 
        REFERENCES villages(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. PENGHUBUNG TOKO DENGAN KATEGORI USAHA (MANY-TO-MANY)
-- ---------------------------------------------------------------------
CREATE TABLE store_categories (
    store_id INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (store_id, category_id),
    CONSTRAINT fk_sc_store FOREIGN KEY (store_id) 
        REFERENCES stores(id) ON DELETE CASCADE,
    CONSTRAINT fk_sc_category FOREIGN KEY (category_id) 
        REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. GALERI FOTO TOKO (STORE PHOTOS)
-- ---------------------------------------------------------------------
CREATE TABLE store_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    store_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_sp_store (store_id),
    CONSTRAINT fk_sp_store FOREIGN KEY (store_id) 
        REFERENCES stores(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. RIWAYAT DAN STATUS VERIFIKASI TOKO
-- ---------------------------------------------------------------------
CREATE TABLE store_verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    store_id INT NOT NULL,
    status ENUM('unverified', 'pending', 'verified', 'rejected') NOT NULL DEFAULT 'unverified',
    notes TEXT NULL,
    reviewed_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_sv_store (store_id),
    INDEX idx_sv_status (status),
    CONSTRAINT fk_sv_store FOREIGN KEY (store_id) 
        REFERENCES stores(id) ON DELETE CASCADE,
    CONSTRAINT fk_sv_reviewer FOREIGN KEY (reviewed_by) 
        REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. KATEGORI PRODUK TOKO (INTERNAL STORE PRODUCT CATEGORIES)
-- ---------------------------------------------------------------------
CREATE TABLE product_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    store_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    INDEX idx_pc_store (store_id),
    UNIQUE KEY uq_store_pc_slug (store_id, slug),
    CONSTRAINT fk_pc_store FOREIGN KEY (store_id) 
        REFERENCES stores(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 9. TABEL PRODUK (PRODUCTS)
-- ---------------------------------------------------------------------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    store_id INT NOT NULL,
    category_id INT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL,
    description TEXT NULL,
    price DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    unit VARCHAR(30) NOT NULL DEFAULT 'pcs',
    stock_mode ENUM('managed', 'unmanaged') NOT NULL DEFAULT 'unmanaged',
    stock_quantity INT NULL DEFAULT 0,
    availability_status ENUM('available', 'out_of_stock') NOT NULL DEFAULT 'available',
    image_path VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_product_store (store_id),
    INDEX idx_product_category (category_id),
    INDEX idx_product_active (is_active),
    INDEX idx_product_status (availability_status),
    UNIQUE KEY uq_store_product_slug (store_id, slug),
    CONSTRAINT fk_products_store FOREIGN KEY (store_id) 
        REFERENCES stores(id) ON DELETE CASCADE,
    CONSTRAINT fk_products_cat FOREIGN KEY (category_id) 
        REFERENCES product_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10. TABEL KERANJANG BELANJA (CARTS)
-- ---------------------------------------------------------------------
CREATE TABLE carts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(64) NOT NULL UNIQUE,
    store_id INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_cart_token (token),
    INDEX idx_cart_store (store_id),
    CONSTRAINT fk_carts_store FOREIGN KEY (store_id) 
        REFERENCES stores(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11. TABEL ITEM KERANJANG (CART_ITEMS)
-- ---------------------------------------------------------------------
CREATE TABLE cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cart_product (cart_id, product_id),
    CONSTRAINT fk_ci_cart FOREIGN KEY (cart_id) 
        REFERENCES carts(id) ON DELETE CASCADE,
    CONSTRAINT fk_ci_product FOREIGN KEY (product_id) 
        REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 12. TABEL PESANAN (ORDERS)
-- ---------------------------------------------------------------------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    store_id INT NOT NULL,
    customer_name VARCHAR(120) NOT NULL,
    customer_phone VARCHAR(30) NOT NULL,
    fulfillment_method ENUM('pickup', 'delivery') NOT NULL DEFAULT 'pickup',
    delivery_address TEXT NULL,
    customer_note TEXT NULL,
    subtotal DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    delivery_fee DECIMAL(12, 2) NULL,
    status ENUM('pending_confirmation', 'confirmed', 'processing', 'completed', 'cancelled') 
        NOT NULL DEFAULT 'pending_confirmation',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_order_number (order_number),
    INDEX idx_order_store (store_id),
    INDEX idx_order_status (status),
    CONSTRAINT fk_orders_store FOREIGN KEY (store_id) 
        REFERENCES stores(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 13. TABEL ITEM PESANAN (ORDER_ITEMS - SNAPSHOT HISTORI)
-- ---------------------------------------------------------------------
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    product_name VARCHAR(200) NOT NULL,
    unit VARCHAR(30) NOT NULL,
    unit_price DECIMAL(12, 2) NOT NULL,
    quantity INT NOT NULL,
    line_total DECIMAL(12, 2) NOT NULL,
    INDEX idx_oi_order (order_id),
    CONSTRAINT fk_oi_order FOREIGN KEY (order_id) 
        REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_oi_product FOREIGN KEY (product_id) 
        REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

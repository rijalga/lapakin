<?php
/**
 * Lapakin.com - Beranda Publik
 */

$pageTitle = 'Temukan Toko Offline & Pesan via WhatsApp';
?>

<!-- Hero Section with Integrated Search & Location Filter -->
<section class="hero-section">
  <div class="container">
    <div class="hero-content">
      <span class="hero-tag">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
        Direktori Toko Lokal & UMKM Indonesia
      </span>
      <h1 class="hero-title">
        Temukan Toko Lokal <span class="text-highlight">di Sekitarmu</span>
      </h1>
      <p class="hero-desc">
        Cari toko terdekat, lihat katalog produk yang tersedia, dan pesan langsung melalui WhatsApp tanpa ribet.
      </p>
    </div>

    <!-- Multi-level Search & Filter Card -->
    <div class="filter-box-card">
      <form action="<?= url('toko') ?>" method="GET" id="search-directory-form">
        <input type="hidden" name="user_lat" id="filter_user_lat" value="">
        <input type="hidden" name="user_lng" id="filter_user_lng" value="">

        <!-- Keyword Search Row -->
        <div style="margin-bottom: 1.25rem;">
          <div class="form-group">
            <label for="search_kw" class="form-label">Cari Nama Toko, Produk, atau Kategori Usaha</label>
            <div style="position: relative;">
              <input type="text" name="keyword" id="search_kw" class="form-control" 
                     placeholder="Contoh: Toko Sembako Maju, Minyak Goreng, Warung Berkah, Dago..." 
                     value="<?= e($_GET['keyword'] ?? '') ?>"
                     style="padding-left: 2.75rem;">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" 
                   style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8;">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
            </div>
          </div>
        </div>

        <!-- 4-Level Dependent Location Dropdown Grid -->
        <div class="search-form-grid">
          <!-- Provinsi -->
          <div class="form-group">
            <label for="home_province_id" class="form-label">1. Provinsi</label>
            <select name="province_id" id="home_province_id" class="form-select">
              <option value="">-- Semua Provinsi --</option>
              <?php foreach ($provinces as $prov): ?>
                <option value="<?= e($prov['id']) ?>" <?= (($_GET['province_id'] ?? '') == $prov['id']) ? 'selected' : '' ?>>
                  <?= e($prov['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Kabupaten/Kota -->
          <div class="form-group">
            <label for="home_regency_id" class="form-label">2. Kabupaten / Kota</label>
            <select name="regency_id" id="home_regency_id" class="form-select" disabled>
              <option value="">-- Pilih Kab/Kota --</option>
            </select>
          </div>

          <!-- Kecamatan -->
          <div class="form-group">
            <label for="home_district_id" class="form-label">3. Kecamatan</label>
            <select name="district_id" id="home_district_id" class="form-select" disabled>
              <option value="">-- Pilih Kecamatan --</option>
            </select>
          </div>

          <!-- Kelurahan/Desa -->
          <div class="form-group">
            <label for="home_village_id" class="form-label">4. Kelurahan / Desa</label>
            <select name="village_id" id="home_village_id" class="form-select" disabled>
              <option value="">-- Semua Kelurahan --</option>
            </select>
          </div>
        </div>

        <!-- Filter Actions Footer -->
        <div class="search-filter-actions">
          <div>
            <button type="button" id="btn-get-gps" class="btn-gps" title="Urutkan toko terdekat menggunakan koordinat GPS perangkat Anda">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg>
              <span>Gunakan Lokasi Saya (GPS)</span>
            </button>
            <span style="font-size: 0.8rem; color: #94a3b8; margin-left: 8px;">(Opsional, Anda tetap dapat memilih wilayah)</span>
          </div>

          <div style="display: flex; gap: 0.75rem;">
            <a href="<?= url() ?>" class="btn btn-secondary">Reset</a>
            <button type="submit" class="btn btn-primary" style="min-width: 140px;">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <span>Cari Toko</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- Popular Business Categories -->
<section class="section" style="background: #ffffff; border-bottom: 1px solid var(--border-color);">
  <div class="container">
    <div class="section-header">
      <div>
        <h2 class="section-title">Kategori Usaha Populer</h2>
        <p class="section-subtitle">Temukan toko lokal berdasarkan jenis kebutuhan dan usaha Anda</p>
      </div>
      <a href="<?= url('kategori') ?>" class="btn btn-sm btn-secondary">Lihat Semua Kategori &rarr;</a>
    </div>

    <div class="category-chips-grid">
      <?php foreach ($popularCategories as $cat): ?>
        <a href="<?= url('toko?category_id=' . $cat['id']) ?>" class="category-chip">
          <div class="category-chip-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
              <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
          </div>
          <span class="category-chip-name"><?= e($cat['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured & Verified Stores Section -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <div>
        <h2 class="section-title">Toko Rekomendasi Terverifikasi</h2>
        <p class="section-subtitle">Toko offline yang telah diperiksa kelengkapan alamat dan nomor WhatsApp aktif</p>
      </div>
      <a href="<?= url('toko') ?>" class="btn btn-sm btn-secondary">Jelajahi Semua Toko &rarr;</a>
    </div>

    <?php if (empty($featuredStores)): ?>
      <div class="empty-state">
        <div class="empty-state-icon">🏬</div>
        <h3 class="empty-state-title">Belum Ada Toko Terdaftar</h3>
        <p class="empty-state-desc">Jadilah yang pertama mendaftarkan toko offline Anda di Lapakin.com.</p>
        <a href="<?= url('register') ?>" class="btn btn-primary">Daftarkan Toko Gratis</a>
      </div>
    <?php else: ?>
      <div class="stores-grid">
        <?php foreach ($featuredStores as $store): ?>
          <div class="store-card">
            <!-- Cover -->
            <div class="store-card-cover">
              <?php if (!empty($store['cover_image'])): ?>
                <img src="<?= upload_url($store['cover_image'], 'default-store.svg') ?>" alt="<?= e($store['name']) ?>">
              <?php else: ?>
                <img src="<?= asset('images/default-store.svg') ?>" alt="<?= e($store['name']) ?>">
              <?php endif; ?>

              <div class="store-card-badges">
                <?php $ver = get_verification_status_label($store['verification_status'] ?? 'unverified'); ?>
                <span class="badge <?= $ver['class'] ?>">
                  <?= $ver['text'] ?>
                </span>
              </div>

              <?php if (isset($store['distance_km']) && $store['distance_km'] !== null): ?>
                <div class="store-distance-badge">
                  📍 <?= number_format((float)$store['distance_km'], 1) ?> km
                </div>
              <?php endif; ?>
            </div>

            <!-- Body -->
            <div class="store-card-body">
              <div class="store-card-header">
                <img src="<?= upload_url($store['logo'], 'default-store.svg') ?>" alt="<?= e($store['name']) ?>" class="store-card-logo">
                <div class="store-card-meta">
                  <h3 class="store-card-title">
                    <a href="<?= url('toko/' . $store['slug']) ?>"><?= e($store['name']) ?></a>
                  </h3>
                  <div class="store-card-location">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <span>
                      Kec. <?= e($store['district_name'] ?? '-') ?>, <?= e($store['regency_name'] ?? '-') ?>
                    </span>
                  </div>
                </div>
              </div>

              <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                <?= e($store['description'] ?: 'Toko offline menyediakan aneka produk kebutuhan masyarakat.') ?>
              </p>

              <div class="store-card-footer">
                <span class="store-product-count">
                  🛍️ <?= (int)($store['product_count'] ?? 0) ?> Produk Tersedia
                </span>
                <a href="<?= url('toko/' . $store['slug']) ?>" class="btn btn-sm btn-primary">
                  Lihat Toko &rarr;
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Call to Action Banner for Store Owners -->
<section style="background: linear-gradient(135deg, #064e3b 0%, #059669 100%); color: #ffffff; padding: 4rem 0;">
  <div class="container" style="text-align: center; max-width: 800px;">
    <h2 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 1rem;">
      Punya Toko Offline? Bawa Tokomu ke Lapakin.
    </h2>
    <p style="font-size: 1.1rem; opacity: 0.9; margin-bottom: 2rem; line-height: 1.6;">
      Buat halaman toko sendiri secara gratis, tampilkan katalog produk lengkap, dan terima pesanan langsung dari pelanggan melalui WhatsApp tanpa potongan biaya transaksi.
    </p>
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
      <a href="<?= url('register') ?>" class="btn btn-lg btn-accent" style="font-weight: 700; color: #ffffff;">
        Daftarkan Toko Gratis Sekarang &rarr;
      </a>
      <a href="<?= url('panduan') ?>" class="btn btn-lg btn-secondary" style="background: rgba(255,255,255,0.15); color: #ffffff; border-color: rgba(255,255,255,0.3);">
        Pelajari Cara Kerjanya
      </a>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Initialize region dependent selector for home search form
  window.initRegionSelector({
    provinceId: 'home_province_id',
    regencyId: 'home_regency_id',
    districtId: 'home_district_id',
    villageId: 'home_village_id',
    selectedProvince: '<?= e($_GET['province_id'] ?? '') ?>',
    selectedRegency: '<?= e($_GET['regency_id'] ?? '') ?>',
    selectedDistrict: '<?= e($_GET['district_id'] ?? '') ?>',
    selectedVillage: '<?= e($_GET['village_id'] ?? '') ?>',
    apiBase: '<?= url('api/regions.php') ?>'
  });
});
</script>

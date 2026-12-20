<?php
/**
 * Lapakin.com - Direktori Pencarian Toko
 */

$pageTitle = 'Direktori & Pencarian Toko Offline';
?>

<div class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
  <!-- Breadcrumb & Header -->
  <div style="margin-bottom: 1.5rem;">
    <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">
      <a href="<?= url() ?>">Beranda</a> &rsaquo; <span>Jelajahi Toko</span>
    </div>
    <h1 style="font-size: 2rem; font-weight: 800; color: #0f172a;">
      Direktori Toko Lokal Indonesia
    </h1>
    <p style="color: var(--text-muted); font-size: 0.95rem;">
      Temukan toko berdasarkan wilayah administratif sampai tingkat kecamatan dan pesan langsung ke WhatsApp penjual.
    </p>
  </div>

  <!-- Filter Card -->
  <div class="filter-box-card" style="margin-bottom: 2rem;">
    <form action="<?= url('toko') ?>" method="GET" id="directory-search-form">
      <input type="hidden" name="user_lat" id="dir_user_lat" value="<?= e($_GET['user_lat'] ?? '') ?>">
      <input type="hidden" name="user_lng" id="dir_user_lng" value="<?= e($_GET['user_lng'] ?? '') ?>">

      <!-- Row 1: Keyword & Category -->
      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
        <div class="form-group">
          <label class="form-label" for="dir_keyword">Pencarian Toko, Produk, atau Alamat</label>
          <input type="text" name="keyword" id="dir_keyword" class="form-control" 
                 placeholder="Ketik nama toko, nama produk, atau jalan..." 
                 value="<?= e($_GET['keyword'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="dir_category">Kategori Usaha</label>
          <select name="category_id" id="dir_category" class="form-select">
            <option value="">-- Semua Kategori --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= e($cat['id']) ?>" <?= (($_GET['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Row 2: 4-Level Region Dropdowns -->
      <div class="search-form-grid" style="margin-bottom: 1.25rem;">
        <div class="form-group">
          <label class="form-label" for="dir_province_id">Provinsi</label>
          <select name="province_id" id="dir_province_id" class="form-select">
            <option value="">-- Semua Provinsi --</option>
            <?php foreach ($provinces as $p): ?>
              <option value="<?= e($p['id']) ?>" <?= (($_GET['province_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                <?= e($p['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="dir_regency_id">Kabupaten / Kota</label>
          <select name="regency_id" id="dir_regency_id" class="form-select" disabled>
            <option value="">-- Pilih Kab/Kota --</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="dir_district_id">Kecamatan</label>
          <select name="district_id" id="dir_district_id" class="form-select" disabled>
            <option value="">-- Pilih Kecamatan --</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="dir_village_id">Kelurahan / Desa</label>
          <select name="village_id" id="dir_village_id" class="form-select" disabled>
            <option value="">-- Semua Kelurahan --</option>
          </select>
        </div>
      </div>

      <!-- Row 3: Actions -->
      <div class="search-filter-actions">
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
          <div class="form-group" style="margin: 0; min-width: 180px;">
            <select name="verification_status" class="form-select" style="font-size: 0.85rem; padding: 0.45rem 0.75rem;">
              <option value="">-- Semua Status Toko --</option>
              <option value="verified" <?= (($_GET['verification_status'] ?? '') === 'verified') ? 'selected' : '' ?>>Hanya Toko Terverifikasi</option>
            </select>
          </div>

          <button type="button" id="btn-get-gps" class="btn-gps">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg>
            <span>Urutkan Terdekat (GPS)</span>
          </button>
        </div>

        <div style="display: flex; gap: 0.75rem;">
          <a href="<?= url('toko') ?>" class="btn btn-secondary">Reset Filter</a>
          <button type="submit" class="btn btn-primary" style="min-width: 130px;">Terapkan Filter</button>
        </div>
      </div>
    </form>
  </div>

  <!-- Search Meta Result -->
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div style="font-weight: 600; color: #475569;">
      Menampilkan <?= count($stores) ?> dari <?= $totalStores ?> toko ditemukan
    </div>

    <?php if (!empty($_GET['keyword']) || !empty($_GET['province_id']) || !empty($_GET['category_id'])): ?>
      <div style="font-size: 0.85rem; color: var(--text-muted);">
        Filter aktif:
        <?php if (!empty($_GET['keyword'])): ?>
          <span class="badge badge-info">Keyword: "<?= e($_GET['keyword']) ?>"</span>
        <?php endif; ?>
        <?php if (!empty($_GET['province_id'])): ?>
          <span class="badge badge-info">Wilayah Terpilih</span>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Stores Grid -->
  <?php if (empty($stores)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">🔍</div>
      <h3 class="empty-state-title">Tidak Ada Toko yang Cocok</h3>
      <p class="empty-state-desc">
        Tidak ditemukan toko yang sesuai dengan kriteria pencarian atau wilayah yang Anda pilih. Coba perluas pilihan wilayah atau gunakan kata kunci lain.
      </p>
      <a href="<?= url('toko') ?>" class="btn btn-primary">Tampilkan Semua Toko</a>
    </div>
  <?php else: ?>
    <div class="stores-grid">
      <?php foreach ($stores as $store): ?>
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
              <?= e($store['description'] ?: 'Toko offline melayani aneka produk.') ?>
            </p>

            <div class="store-card-footer">
              <span class="store-product-count">
                🛍️ <?= (int)($store['product_count'] ?? 0) ?> Produk
              </span>
              <a href="<?= url('toko/' . $store['slug']) ?>" class="btn btn-sm btn-primary">
                Kunjungi Toko &rarr;
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <ul class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <?php 
            $queryParams = $_GET;
            $queryParams['page'] = $i;
            $pageUrl = url('toko') . '?' . http_build_query($queryParams);
          ?>
          <li class="page-item <?= ($currentPage == $i) ? 'active' : '' ?>">
            <a href="<?= $pageUrl ?>" class="page-link"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    <?php endif; ?>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  window.initRegionSelector({
    provinceId: 'dir_province_id',
    regencyId: 'dir_regency_id',
    districtId: 'dir_district_id',
    villageId: 'dir_village_id',
    selectedProvince: '<?= e($_GET['province_id'] ?? '') ?>',
    selectedRegency: '<?= e($_GET['regency_id'] ?? '') ?>',
    selectedDistrict: '<?= e($_GET['district_id'] ?? '') ?>',
    selectedVillage: '<?= e($_GET['village_id'] ?? '') ?>',
    apiBase: '<?= url('api/regions.php') ?>'
  });
});
</script>

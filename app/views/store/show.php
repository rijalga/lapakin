<?php
/**
 * Lapakin.com - Halaman Publik Detail Toko & Katalog
 * Tampilan sederhana, fokus ke produk (Sarmi-Indah style)
 * + Zona Pengiriman: Free, Zona A, Zona B, Ambil Sendiri
 */

$pageTitle = $store['name'] . ' — Katalog Produk';

$waPhone = clean_phone_wa($store['phone']);

// ---- Hitung zona yang aktif ----
$zones = [];
if (!empty($store['shipping_free_enabled'])) {
    $zones[] = ['key' => 'free', 'label' => '🎁 Free Ongkir', 'desc' => 'Ongkos kirim gratis', 'price' => 0, 'color' => '#10b981'];
}
if (!empty($store['shipping_zone_a_enabled'])) {
    $zones[] = ['key' => 'zona_a', 'label' => '📍 Zona A', 'desc' => 'Kec. ' . e($store['district_name']), 'price' => (float)($store['shipping_zone_a_price'] ?? 0), 'color' => '#3b82f6'];
}
if (!empty($store['shipping_zone_b_enabled'])) {
    $zones[] = ['key' => 'zona_b', 'label' => '🗺️ Zona B', 'desc' => ($store['regency_name'] ?? ''), 'price' => (float)($store['shipping_zone_b_price'] ?? 0), 'color' => '#8b5cf6'];
}
if (!empty($store['shipping_pickup_enabled'])) {
    $zones[] = ['key' => 'pickup', 'label' => '🏪 Ambil Sendiri', 'desc' => 'Ke lokasi toko langsung', 'price' => 0, 'color' => '#f59e0b'];
}
?>

<!-- ============================================================
     STORE HEADER – MINIMAL
     ============================================================ -->
<div class="store-simple-top">
  <div class="container">
    <div class="store-simple-info">
      <img src="<?= upload_url($store['logo'] ?? '', 'default-store.svg') ?>"
           alt="<?= e($store['name']) ?>"
           class="store-simple-logo">
      <div>
        <h1 class="store-simple-name">
          <?= e($store['name']) ?>
          <?php if (($store['verification_status'] ?? '') === 'verified'): ?>
            <span class="badge badge-success" style="font-size:0.7rem; vertical-align:middle;">✓ Terverifikasi</span>
          <?php endif; ?>
        </h1>
        <div class="store-simple-cats">
          <?php foreach ($categories as $cat): ?>
            <span class="cat-chip"><?= e($cat['name']) ?></span>
          <?php endforeach; ?>
        </div>
        <p class="store-simple-loc">
          📍 Kec. <?= e($store['district_name']) ?>, <?= e($store['regency_name']) ?>
        </p>
      </div>
    </div>

    <!-- ======================================================
         ZONA PENGIRIMAN – Ditampilkan di bawah info toko
         ====================================================== -->
    <?php if (!empty($zones)): ?>
    <div class="shipping-zones-wrap">
      <span class="shipping-zones-label">Opsi Pengiriman:</span>
      <div class="shipping-zones-pills">
        <?php foreach ($zones as $i => $z): ?>
          <button type="button"
                  class="zone-pill <?= $i === 0 ? 'active' : '' ?>"
                  data-zone="<?= $z['key'] ?>"
                  data-price="<?= $z['price'] ?>"
                  data-label="<?= htmlspecialchars($z['label']) ?>"
                  data-desc="<?= htmlspecialchars($z['desc']) ?>"
                  style="--zone-color: <?= $z['color'] ?>">
            <?= $z['label'] ?>
          </button>
        <?php endforeach; ?>
      </div>

      <!-- Detail zona yang dipilih -->
      <div class="zone-detail-box" id="zoneDetailBox">
        <?php $z0 = $zones[0]; ?>
        <div class="zone-detail-inner" id="zoneDetailInner">
          <span class="zone-detail-name"><?= $z0['label'] ?></span>
          <span class="zone-detail-desc"><?= $z0['desc'] ?></span>
          <span class="zone-detail-price" id="zoneDetailPrice">
            <?= $z0['price'] == 0 ? '<span style="color:#10b981;font-weight:700;">Gratis</span>' : format_rupiah($z0['price']) ?>
          </span>
        </div>
        <!-- Hidden input: dikirim saat checkout -->
        <input type="hidden" id="selectedZone" name="shipping_zone" value="<?= $z0['key'] ?>">
        <input type="hidden" id="selectedZonePrice" name="shipping_fee" value="<?= $z0['price'] ?>">
        <input type="hidden" id="selectedZoneLabel" name="shipping_label" value="<?= htmlspecialchars($z0['label']) ?>">
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>

<!-- ============================================================
     KATALOG PRODUK – FULL WIDTH
     ============================================================ -->
<div class="container store-catalog-wrap">

  <!-- Search + Filter Kategori -->
  <div class="catalog-toolbar">
    <form action="<?= url('toko/' . $store['slug']) ?>" method="GET" class="catalog-search-form">
      <input type="text" name="q" class="catalog-search-input"
             placeholder="Cari produk di sini..."
             value="<?= e($_GET['q'] ?? '') ?>">
      <button type="submit" class="catalog-search-btn">🔍</button>
    </form>

    <?php if (!empty($productCategories)): ?>
    <div class="catalog-pills">
      <a href="<?= url('toko/' . $store['slug']) ?>"
         class="cat-pill <?= empty($_GET['cat']) ? 'active' : '' ?>">Semua</a>
      <?php foreach ($productCategories as $pCat): ?>
        <a href="<?= url('toko/' . $store['slug'] . '?cat=' . $pCat['id']) ?>"
           class="cat-pill <?= (($_GET['cat'] ?? '') == $pCat['id']) ? 'active' : '' ?>">
          <?= e($pCat['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Product Grid -->
  <?php if (empty($products)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">📦</div>
      <h3 class="empty-state-title">Belum Ada Produk</h3>
      <p class="empty-state-desc">Toko ini belum menambahkan produk atau tidak ada yang cocok.</p>
    </div>
  <?php else: ?>
    <div class="product-grid-simple">
      <?php foreach ($products as $product): ?>
        <div class="pcard <?= $product['availability_status'] !== 'available' ? 'pcard--oos' : '' ?>">
          <a href="<?= url('toko/' . $store['slug'] . '/' . $product['slug']) ?>" class="pcard-img-link">
            <img src="<?= !empty($product['image_path']) ? upload_url($product['image_path'], 'default-product.svg') : asset('images/default-product.svg') ?>"
                 alt="<?= e($product['name']) ?>" loading="lazy" class="pcard-img">
            <?php if ($product['availability_status'] !== 'available'): ?>
              <span class="pcard-oos-overlay">Stok Habis</span>
            <?php endif; ?>
          </a>
          <div class="pcard-body">
            <a href="<?= url('toko/' . $store['slug'] . '/' . $product['slug']) ?>" class="pcard-name">
              <?= e($product['name']) ?>
            </a>
            <div class="pcard-price"><?= format_rupiah($product['price']) ?></div>
            <?php if ($product['availability_status'] === 'available'): ?>
              <button type="button"
                      class="pcard-add-btn btn-add-to-cart"
                      data-product-id="<?= $product['id'] ?>">
                + Keranjang
              </button>
            <?php else: ?>
              <button type="button" class="pcard-add-btn pcard-add-btn--disabled" disabled>Stok Habis</button>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

<!-- ============================================================
     STYLE
     ============================================================ -->
<style>
/* ----- Store Simple Header ----- */
.store-simple-top {
  background: #fff;
  border-bottom: 1px solid #e2e8f0;
  padding: 1rem 0 0;
}
.store-simple-info {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding-bottom: 0.75rem;
}
.store-simple-logo {
  width: 64px; height: 64px;
  border-radius: 10px; object-fit: cover;
  border: 1px solid #e2e8f0; background: #f8fafc; flex-shrink: 0;
}
.store-simple-name {
  font-size: 1.2rem; font-weight: 700; color: #0f172a; margin: 0 0 4px;
}
.store-simple-cats { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 4px; }
.cat-chip {
  background: #ecfdf5; color: #059669;
  font-size: 0.72rem; font-weight: 600;
  padding: 2px 10px; border-radius: 999px;
}
.store-simple-loc { font-size: 0.82rem; color: #64748b; margin: 0; }

/* ----- Shipping Zones ----- */
.shipping-zones-wrap {
  border-top: 1px solid #f1f5f9;
  padding: 0.75rem 0;
  display: flex;
  flex-wrap: wrap;
  align-items: flex-start;
  gap: 0.5rem;
}
.shipping-zones-label {
  font-size: 0.78rem;
  font-weight: 700;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  margin-right: 4px;
  padding-top: 4px;
  white-space: nowrap;
}
.shipping-zones-pills {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
.zone-pill {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 5px 14px;
  border-radius: 999px;
  border: 2px solid var(--zone-color, #059669);
  background: #fff;
  color: var(--zone-color, #059669);
  font-size: 0.82rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.15s;
}
.zone-pill:hover,
.zone-pill.active {
  background: var(--zone-color, #059669);
  color: #fff;
}
.zone-detail-box {
  width: 100%;
  margin-top: 6px;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 0.6rem 1rem;
}
.zone-detail-inner {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 6px;
  font-size: 0.85rem;
}
.zone-detail-name { font-weight: 700; color: #0f172a; }
.zone-detail-desc { color: #64748b; }
.zone-detail-desc::before { content: '·'; margin-right: 6px; }
.zone-detail-price { margin-left: auto; font-weight: 800; color: #0f172a; font-size: 1rem; }

/* ----- Catalog Toolbar ----- */
.store-catalog-wrap { padding-top: 1.25rem; padding-bottom: 5rem; }
.catalog-toolbar { margin-bottom: 1.25rem; }
.catalog-search-form {
  display: flex;
  border: 1.5px solid #059669;
  border-radius: 999px;
  overflow: hidden;
  margin-bottom: 0.75rem;
  max-width: 420px;
}
.catalog-search-input {
  flex: 1; border: none; outline: none;
  padding: 0.5rem 1rem; font-size: 0.9rem; background: #fff;
}
.catalog-search-btn {
  background: #059669; border: none;
  padding: 0.5rem 1rem; color: #fff; cursor: pointer; font-size: 1rem;
}
.catalog-pills {
  display: flex; gap: 8px; flex-wrap: nowrap;
  overflow-x: auto; padding-bottom: 4px; scrollbar-width: none;
}
.catalog-pills::-webkit-scrollbar { display: none; }
.cat-pill {
  display: inline-block; white-space: nowrap;
  padding: 5px 14px; border-radius: 999px;
  background: #f1f5f9; color: #334155;
  font-size: 0.82rem; font-weight: 600;
  border: 1.5px solid transparent; text-decoration: none; transition: all 0.15s;
}
.cat-pill:hover { background: #e2e8f0; color: #059669; }
.cat-pill.active { background: #059669; color: #fff; border-color: #059669; }

/* ----- Product Grid ----- */
.product-grid-simple {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
}
@media (min-width: 480px) { .product-grid-simple { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 768px) { .product-grid-simple { grid-template-columns: repeat(4, 1fr); } }
@media (min-width: 1024px) { .product-grid-simple { grid-template-columns: repeat(5, 1fr); } }

/* ----- Product Card ----- */
.pcard {
  background: #fff; border-radius: 10px; border: 1px solid #e2e8f0;
  overflow: hidden; display: flex; flex-direction: column; transition: box-shadow 0.15s;
}
.pcard:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.09); }
.pcard--oos { opacity: 0.65; }
.pcard-img-link {
  position: relative; display: block;
  aspect-ratio: 1 / 1; overflow: hidden; background: #f8fafc;
}
.pcard-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.2s; }
.pcard:hover .pcard-img { transform: scale(1.04); }
.pcard-oos-overlay {
  position: absolute; inset: 0;
  background: rgba(0,0,0,0.45); color: #fff;
  font-size: 0.75rem; font-weight: 700;
  display: flex; align-items: center; justify-content: center;
}
.pcard-body {
  padding: 0.6rem 0.7rem 0.75rem;
  display: flex; flex-direction: column; gap: 4px; flex: 1;
}
.pcard-name {
  font-size: 0.82rem; font-weight: 600; color: #0f172a;
  text-decoration: none; line-height: 1.3;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.pcard-name:hover { color: #059669; }
.pcard-price { font-size: 0.88rem; font-weight: 700; color: #059669; }
.pcard-add-btn {
  margin-top: auto; width: 100%;
  padding: 6px 0; border: none; border-radius: 6px;
  background: #059669; color: #fff;
  font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: background 0.15s;
}
.pcard-add-btn:hover { background: #047857; }
.pcard-add-btn--disabled { background: #e2e8f0; color: #94a3b8; cursor: not-allowed; }
</style>

<!-- ============================================================
     JAVASCRIPT – Zone pill switching
     ============================================================ -->
<script>
(function () {
  const pills    = document.querySelectorAll('.zone-pill');
  const nameEl   = document.querySelector('.zone-detail-name');
  const descEl   = document.querySelector('.zone-detail-desc');
  const priceEl  = document.getElementById('zoneDetailPrice');
  const inputKey = document.getElementById('selectedZone');
  const inputFee = document.getElementById('selectedZonePrice');
  const inputLbl = document.getElementById('selectedZoneLabel');

  if (!pills.length) return;

  pills.forEach(function (pill) {
    pill.addEventListener('click', function () {
      // Toggle active style
      pills.forEach(function (p) { p.classList.remove('active'); });
      pill.classList.add('active');

      // Update detail box
      var label = pill.dataset.label;
      var desc  = pill.dataset.desc;
      var price = parseFloat(pill.dataset.price) || 0;
      var zone  = pill.dataset.zone;

      if (nameEl) nameEl.textContent = label;
      if (descEl) descEl.textContent = desc;
      if (priceEl) {
        priceEl.innerHTML = price === 0
          ? '<span style="color:#10b981;font-weight:700;">Gratis</span>'
          : 'Rp ' + price.toLocaleString('id-ID');
      }
      if (inputKey) inputKey.value = zone;
      if (inputFee) inputFee.value = price;
      if (inputLbl) inputLbl.value = label;

      // Simpan pilihan zona ke sessionStorage agar checkout bisa membacanya
      try {
        sessionStorage.setItem('lapakin_shipping_zone',  zone);
        sessionStorage.setItem('lapakin_shipping_fee',   price);
        sessionStorage.setItem('lapakin_shipping_label', label);
      } catch(e) {}
    });
  });
})();
</script>

<?php
/**
 * Lapakin.com - Detail Produk Toko
 */

$pageTitle = $product['name'] . ' — ' . $store['name'];
?>

<div class="container" style="padding-top: 2rem; padding-bottom: 5rem;">
  <!-- Breadcrumb -->
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem;">
    <a href="<?= url() ?>">Beranda</a> &rsaquo; 
    <a href="<?= url('toko/' . $store['slug']) ?>"><?= e($store['name']) ?></a> &rsaquo; 
    <span><?= e($product['name']) ?></span>
  </div>

  <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 2.5rem; background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 2rem; box-shadow: var(--shadow-sm);">
    <!-- Left: Product Image -->
    <div>
      <div style="aspect-ratio: 1/1; border-radius: var(--radius-md); overflow: hidden; background: #f8fafc; border: 1px solid var(--border-color);">
        <?php if (!empty($product['image_path'])): ?>
          <img src="<?= upload_url($product['image_path'], 'default-product.svg') ?>" alt="<?= e($product['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
        <?php else: ?>
          <img src="<?= asset('images/default-product.svg') ?>" alt="<?= e($product['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
        <?php endif; ?>
      </div>
    </div>

    <!-- Right: Product Information & Add to Cart -->
    <div>
      <!-- Store Badge Link -->
      <a href="<?= url('toko/' . $store['slug']) ?>" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.9rem; font-weight: 600; color: var(--primary); margin-bottom: 0.5rem;">
        <span>🏬 <?= e($store['name']) ?></span>
        <span style="color: var(--text-muted); font-size: 0.8rem;">(Kec. <?= e($store['district_name']) ?>)</span>
      </a>

      <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a; line-height: 1.3; margin-bottom: 0.75rem;">
        <?= e($product['name']) ?>
      </h1>

      <div style="font-size: 1.85rem; font-weight: 800; color: var(--primary); margin-bottom: 1rem;">
        <?= format_rupiah($product['price']) ?>
        <span style="font-size: 1rem; font-weight: 500; color: var(--text-muted);">/ <?= e($product['unit']) ?></span>
      </div>

      <!-- Availability / Stock Badge -->
      <div style="margin-bottom: 1.5rem;">
        <?php if ($product['availability_status'] === 'available'): ?>
          <span class="badge badge-success" style="font-size: 0.85rem; padding: 4px 10px;">
            ✓ Tersedia
          </span>
          <?php if ($product['stock_mode'] === 'managed'): ?>
            <span style="font-size: 0.85rem; color: var(--text-muted); margin-left: 8px;">
              (Sisa stok: <?= (int)$product['stock_quantity'] ?> <?= e($product['unit']) ?>)
            </span>
          <?php endif; ?>
        <?php else: ?>
          <span class="badge badge-danger" style="font-size: 0.85rem; padding: 4px 10px;">
            ✕ Stok Habis
          </span>
        <?php endif; ?>
      </div>

      <!-- Description -->
      <div style="margin-bottom: 2rem; padding: 1.25rem; background: #f8fafc; border-radius: var(--radius-md); border: 1px solid #e2e8f0;">
        <h4 style="font-size: 0.95rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">Deskripsi Produk</h4>
        <p style="color: #475569; font-size: 0.95rem; line-height: 1.6; white-space: pre-line;">
          <?= e($product['description'] ?: 'Tidak ada deskripsi tambahan untuk produk ini.') ?>
        </p>
      </div>

      <!-- Add to Cart Form -->
      <?php if ($product['availability_status'] === 'available'): ?>
        <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap;">
          <div class="qty-control" style="height: 44px;">
            <button type="button" class="qty-btn" onclick="let input = document.getElementById('qty-<?= $product['id'] ?>'); if(input.value > 1) input.value--;">-</button>
            <input type="number" id="qty-<?= $product['id'] ?>" class="qty-input" value="1" min="1" 
                   <?= ($product['stock_mode'] === 'managed') ? 'max="' . (int)$product['stock_quantity'] . '"' : '' ?>
                   style="height: 42px; width: 55px;">
            <button type="button" class="qty-btn" onclick="let input = document.getElementById('qty-<?= $product['id'] ?>'); input.value++;">+</button>
          </div>

          <button type="button" class="btn btn-primary btn-lg btn-add-to-cart" 
                  data-product-id="<?= $product['id'] ?>" style="flex-grow: 1;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Tambah ke Keranjang Belanja</span>
          </button>
        </div>
      <?php else: ?>
        <button type="button" class="btn btn-secondary btn-lg btn-block" disabled>
          Produk Sedang Tidak Tersedia
        </button>
      <?php endif; ?>

      <div style="display: flex; gap: 1rem; padding-top: 1.5rem; border-top: 1px solid #f1f5f9; font-size: 0.85rem; color: var(--text-muted);">
        <span>🛡️ Pemesanan resmi via WhatsApp</span>
        <span>🏬 Toko offline terverifikasi</span>
      </div>
    </div>
  </div>
</div>

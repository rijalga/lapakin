<?php
/**
 * Lapakin.com - Owner Product List
 */

$pageTitle = 'Katalog Produk Toko';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
  <div>
    <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">Katalog Produk Toko</h1>
    <p style="color: var(--text-muted); font-size: 0.95rem;">
      Kelola daftar barang yang dapat dilihat dan dipesan oleh pelanggan via WhatsApp.
    </p>
  </div>

  <a href="<?= url('owner/products/create') ?>" class="btn btn-primary" style="font-weight: 700;">
    + Tambah Produk Baru
  </a>
</div>

<!-- Product Table Card -->
<div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; box-shadow: var(--shadow-sm);">
  <!-- Filter Row -->
  <form action="<?= url('owner/products') ?>" method="GET" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
    <div style="flex-grow: 1; min-width: 200px;">
      <input type="text" name="keyword" class="form-control" placeholder="Cari nama produk..." 
             value="<?= e($_GET['keyword'] ?? '') ?>">
    </div>

    <div style="min-width: 180px;">
      <select name="category_id" class="form-select">
        <option value="">-- Semua Kategori --</option>
        <?php foreach ($productCategories as $pc): ?>
          <option value="<?= $pc['id'] ?>" <?= (($_GET['category_id'] ?? '') == $pc['id']) ? 'selected' : '' ?>>
            <?= e($pc['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn btn-primary btn-sm">Filter</button>
      <a href="<?= url('owner/products') ?>" class="btn btn-secondary btn-sm">Reset</a>
    </div>
  </form>

  <?php if (empty($products)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">📦</div>
      <h3 class="empty-state-title">Belum Ada Produk</h3>
      <p class="empty-state-desc">Toko Anda belum memiliki produk katalog. Mulai tambahkan barang pertama Anda.</p>
      <a href="<?= url('owner/products/create') ?>" class="btn btn-primary">+ Tambah Produk Sekarang</a>
    </div>
  <?php else: ?>
    <div style="overflow-x: auto;">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga & Satuan</th>
            <th>Mode Stok</th>
            <th>Status Tampil</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td style="width: 60px;">
                <img src="<?= upload_url($p['image_path'], 'default-product.svg') ?>" 
                     alt="<?= e($p['name']) ?>" 
                     style="width: 50px; height: 50px; border-radius: 6px; object-fit: cover; background: #f8fafc; border: 1px solid var(--border-color);">
              </td>
              <td>
                <div style="font-weight: 700; color: #0f172a;"><?= e($p['name']) ?></div>
                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= e($p['slug']) ?></div>
              </td>
              <td>
                <span class="badge" style="background: #f1f5f9; color: var(--text-main);">
                  <?= e($p['category_name'] ?: 'Umum') ?>
                </span>
              </td>
              <td>
                <strong style="color: var(--primary);"><?= format_rupiah($p['price']) ?></strong>
                <span style="font-size: 0.8rem; color: var(--text-muted);">/ <?= e($p['unit']) ?></span>
              </td>
              <td>
                <?php if ($p['stock_mode'] === 'managed'): ?>
                  <div><span class="badge badge-info">Dikelola Numerik</span></div>
                  <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px;">
                    Stok: <strong><?= (int)$p['stock_quantity'] ?> <?= e($p['unit']) ?></strong>
                  </div>
                <?php else: ?>
                  <div><span class="badge" style="background: #e2e8f0; color: #475569;">Non-Numerik</span></div>
                  <div style="font-size: 0.8rem; margin-top: 2px;">
                    <?= ($p['availability_status'] === 'available') ? '<span style="color:#059669;">✓ Tersedia</span>' : '<span style="color:#dc2626;">✕ Habis</span>' ?>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <?= $p['is_active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Disembunyikan</span>' ?>
              </td>
              <td style="text-align: right; white-space: nowrap;">
                <a href="<?= url('owner/products/' . $p['id'] . '/edit') ?>" class="btn btn-sm btn-secondary">
                  Ubah
                </a>
                <form action="<?= url('owner/products/' . $p['id'] . '/delete') ?>" method="POST" style="display: inline-block;" onsubmit="return confirm('Hapus produk ini secara permanen?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger" style="padding: 0.35rem 0.65rem;">
                    Hapus
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php
/**
 * Lapakin.com - Halaman Keranjang Belanja
 */

$pageTitle = 'Keranjang Belanja';
?>

<div class="container" style="padding-top: 2rem; padding-bottom: 5rem;">
  <!-- Breadcrumb -->
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem;">
    <a href="<?= url() ?>">Beranda</a> &rsaquo; <span>Keranjang Belanja</span>
  </div>

  <h1 style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 1.5rem;">
    Keranjang Belanja Anda
  </h1>

  <?php if (empty($items) || !$store): ?>
    <div class="empty-state">
      <div class="empty-state-icon">🛒</div>
      <h3 class="empty-state-title">Keranjang Belanja Anda Kosong</h3>
      <p class="empty-state-desc">
        Anda belum menambahkan produk apa pun ke dalam keranjang belanja. Temukan toko lokal di wilayah Anda dan pilih produk kebutuhan Anda.
      </p>
      <a href="<?= url('toko') ?>" class="btn btn-primary">
        Jelajahi Toko Lokal &rarr;
      </a>
    </div>
  <?php else: ?>
    <div class="cart-layout">
      <!-- Left: Cart Items Table -->
      <div class="cart-items-card">
        <!-- Single Store Notice Banner -->
        <div class="cart-store-banner">
          <div>
            <span style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; color: var(--primary);">
              Toko Pilihan:
            </span>
            <div style="font-size: 1.1rem; font-weight: 700; color: #0f172a;">
              🏬 <?= e($store['name']) ?>
            </div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">
              Kec. <?= e($store['district_name']) ?>, <?= e($store['regency_name']) ?>
            </div>
          </div>
          <a href="<?= url('toko/' . $store['slug']) ?>" class="btn btn-sm btn-secondary">
            + Tambah Produk Lain
          </a>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
          <table class="cart-table">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th style="text-align: center;">Kuantitas</th>
                <th style="text-align: right;">Subtotal</th>
                <th style="width: 40px;"></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr>
                  <td>
                    <div class="cart-item-info">
                      <img src="<?= upload_url($item['image_path'], 'default-product.svg') ?>" 
                           alt="<?= e($item['product_name']) ?>" class="cart-item-img">
                      <div>
                        <a href="<?= url('toko/' . $store['slug'] . '/' . $item['product_slug']) ?>" 
                           style="font-weight: 700; color: #0f172a;">
                          <?= e($item['product_name']) ?>
                        </a>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">
                          Satuan: <?= e($item['unit']) ?>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <?= format_rupiah($item['price']) ?>
                  </td>
                  <td style="text-align: center;">
                    <div class="qty-control">
                      <button type="button" class="qty-btn cart-qty-btn" data-product-id="<?= $item['product_id'] ?>" data-delta="-1">-</button>
                      <input type="number" id="cart-qty-<?= $item['product_id'] ?>" class="qty-input" 
                             value="<?= (int)$item['quantity'] ?>" min="1" readonly>
                      <button type="button" class="qty-btn cart-qty-btn" data-product-id="<?= $item['product_id'] ?>" data-delta="1">+</button>
                    </div>
                  </td>
                  <td style="text-align: right; font-weight: 700; color: var(--primary);">
                    <?= format_rupiah($item['line_total']) ?>
                  </td>
                  <td style="text-align: center;">
                    <button type="button" class="cart-remove-btn" data-product-id="<?= $item['product_id'] ?>" 
                            data-product-name="<?= e($item['product_name']) ?>"
                            style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 1.25rem;" title="Hapus">
                      &times;
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
          <form action="<?= url('cart/clear') ?>" method="POST" onsubmit="return confirm('Kosongkan seluruh isi keranjang?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-secondary" style="color: #ef4444;">
              Kosongkan Keranjang
            </button>
          </form>

          <a href="<?= url('toko/' . $store['slug']) ?>" class="btn btn-sm btn-secondary">
            Kembali Belanja di Toko Ini
          </a>
        </div>
      </div>

      <!-- Right: Summary Card -->
      <div class="checkout-summary-card">
        <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-bottom: 1.25rem;">
          Ringkasan Belanja
        </h3>

        <div class="summary-row">
          <span style="color: var(--text-muted);">Jumlah Barang</span>
          <strong><?= $total_items_count ?> item</strong>
        </div>

        <div class="summary-row">
          <span style="color: var(--text-muted);">Subtotal Produk</span>
          <strong><?= format_rupiah($subtotal) ?></strong>
        </div>

        <div class="summary-row">
          <span style="color: var(--text-muted);">Ongkos Kirim</span>
          <span style="color: #d97706; font-size: 0.85rem; font-weight: 600;">Dikonfirmasi via WA</span>
        </div>

        <div class="summary-total-row">
          <span>Subtotal</span>
          <span class="summary-total-price"><?= format_rupiah($subtotal) ?></span>
        </div>

        <a href="<?= url('checkout') ?>" class="btn btn-primary btn-lg btn-block" style="font-weight: 700;">
          Lanjut ke Pemesanan &rarr;
        </a>

        <div style="margin-top: 1.25rem; padding: 1rem; background: #f8fafc; border-radius: var(--radius-md); font-size: 0.85rem; color: var(--text-muted); line-height: 1.5;">
          <div style="font-weight: 600; color: #0f172a; margin-bottom: 4px;">Informasi Transaksi:</div>
          Pemesanan akan disimpan di sistem Lapakin.com dan diteruskan resmi ke WhatsApp penjual untuk konfirmasi barang dan pengantaran.
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

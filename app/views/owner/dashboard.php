<?php
/**
 * Lapakin.com - Owner Dashboard Overview
 */

$pageTitle = 'Ringkasan Dashboard Toko';
?>

<div style="margin-bottom: 2rem;">
  <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">
    Selamat Datang, <?= e($user['name']) ?>!
  </h1>
  <p style="color: var(--text-muted); font-size: 0.95rem;">
    Pantau performa toko, kelola katalog produk, dan pantau pesanan pelanggan melalui WhatsApp.
  </p>
</div>

<?php if (!$store): ?>
  <div style="background: #fffbeb; border: 1px solid #fef3c7; border-radius: var(--radius-lg); padding: 2rem; margin-bottom: 2rem; text-align: center;">
    <h3 style="font-size: 1.3rem; font-weight: 700; color: #92400e; margin-bottom: 0.5rem;">
      Toko Anda Belum Dibuat
    </h3>
    <p style="color: #b45309; max-width: 500px; margin: 0 auto 1.5rem;">
      Satu langkah lagi! Lengkapi profil toko Anda dan pilih alamat administratif bertingkat agar toko Anda dapat ditemukan oleh pembeli.
    </p>
    <a href="<?= url('owner/store') ?>" class="btn btn-primary btn-lg">
      Buat Profil Toko Sekarang &rarr;
    </a>
  </div>
<?php else: ?>
  <!-- Stats Grid -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">📦</div>
      <div>
        <div class="stat-value"><?= $totalProducts ?></div>
        <div class="stat-label">Total Produk Katalog</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon" style="background: #ecfdf5; color: #059669;">✓</div>
      <div>
        <div class="stat-value"><?= $activeProducts ?></div>
        <div class="stat-label">Produk Aktif Tampil</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon" style="background: #eff6ff; color: #2563eb;">🛒</div>
      <div>
        <div class="stat-value"><?= $totalOrders ?></div>
        <div class="stat-label">Pesanan Masuk</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon" style="background: #fef3c7; color: #d97706;">🛡️</div>
      <div>
        <?php $ver = get_verification_status_label($store['verification_status'] ?? 'unverified'); ?>
        <div style="font-size: 1.15rem; font-weight: 800; color: #0f172a;"><?= $ver['text'] ?></div>
        <div class="stat-label">Status Verifikasi Toko</div>
      </div>
    </div>
  </div>

  <!-- Store Link Share Card -->
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; box-shadow: var(--shadow-sm);">
    <div>
      <div style="font-weight: 700; color: #0f172a; font-size: 1.05rem;">Tautan Publik Toko Anda</div>
      <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 2px;">
        Bagikan tautan ini kepada pelanggan Anda di media sosial, status WhatsApp, atau brosur.
      </div>
      <code style="display: inline-block; margin-top: 6px; padding: 4px 8px; background: #f1f5f9; border-radius: 4px; color: var(--primary); font-weight: 600;">
        <?= url('toko/' . $store['slug']) ?>
      </code>
    </div>

    <div style="display: flex; gap: 8px;">
      <a href="<?= url('toko/' . $store['slug']) ?>" target="_blank" class="btn btn-secondary btn-sm">
        Buka Halaman Toko &rarr;
      </a>
      <button type="button" class="btn btn-primary btn-sm btn-share-store" 
              data-title="<?= e($store['name']) ?>" data-url="<?= url('toko/' . $store['slug']) ?>">
        Salin Tautan
      </button>
    </div>
  </div>

  <!-- Recent Orders Table -->
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
      <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a;">Pesanan Tercatat Terbaru</h3>
      <a href="<?= url('owner/orders') ?>" class="btn btn-sm btn-secondary">Lihat Semua Pesanan &rarr;</a>
    </div>

    <?php if (empty($recentOrders)): ?>
      <div style="text-align: center; padding: 2.5rem 1rem; color: var(--text-muted);">
        <div style="font-size: 2rem; margin-bottom: 0.5rem;">📋</div>
        Belum ada pesanan yang tercatat untuk toko Anda.
      </div>
    <?php else: ?>
      <div style="overflow-x: auto;">
        <table class="cart-table">
          <thead>
            <tr>
              <th>Nomor Pesanan</th>
              <th>Pemesan</th>
              <th>Metode</th>
              <th>Subtotal</th>
              <th>Status</th>
              <th>Waktu</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentOrders as $ord): ?>
              <tr>
                <td><strong><?= e($ord['order_number']) ?></strong></td>
                <td>
                  <?= e($ord['customer_name']) ?><br>
                  <span style="font-size: 0.8rem; color: var(--text-muted);"><?= e($ord['customer_phone']) ?></span>
                </td>
                <td>
                  <span class="badge" style="background: #f1f5f9; color: var(--text-main);">
                    <?= ($ord['fulfillment_method'] === 'delivery') ? 'Diantar Toko' : 'Ambil Sendiri' ?>
                  </span>
                </td>
                <td style="font-weight: 700; color: var(--primary);"><?= format_rupiah($ord['subtotal']) ?></td>
                <td>
                  <?php $stLabel = get_order_status_label($ord['status']); ?>
                  <span class="badge <?= $stLabel['class'] ?>"><?= $stLabel['text'] ?></span>
                </td>
                <td style="font-size: 0.85rem; color: var(--text-muted);"><?= format_date($ord['created_at']) ?></td>
                <td>
                  <a href="<?= url('owner/orders/' . $ord['id']) ?>" class="btn btn-sm btn-secondary">
                    Detail &rarr;
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>

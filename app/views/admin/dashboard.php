<?php
/**
 * Lapakin.com - Admin Dashboard Overview
 */

$pageTitle = 'Dashboard Administrator';
?>

<div style="margin-bottom: 2rem;">
  <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">
    Ringkasan Platform Lapakin.com
  </h1>
  <p style="color: var(--text-muted); font-size: 0.95rem;">
    Pantau direktori toko UMKM, kelola proses verifikasi, dan pantau aktivitas pesanan.
  </p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon">🏬</div>
    <div>
      <div class="stat-value"><?= $totalStores ?></div>
      <div class="stat-label">Total Toko Terdaftar</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background: #ecfdf5; color: #059669;">✓</div>
    <div>
      <div class="stat-value"><?= $verifiedStores ?></div>
      <div class="stat-label">Toko Terverifikasi</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background: #fef3c7; color: #d97706;">⏳</div>
    <div>
      <div class="stat-value"><?= $pendingStores ?></div>
      <div class="stat-label">Menunggu Verifikasi</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background: #eff6ff; color: #2563eb;">📦</div>
    <div>
      <div class="stat-value"><?= $totalProducts ?></div>
      <div class="stat-label">Total Produk Aktif</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background: #f1f5f9; color: #475569;">👥</div>
    <div>
      <div class="stat-value"><?= $totalUsers ?></div>
      <div class="stat-label">Total Pengguna</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background: #f0fdf4; color: #16a34a;">🛒</div>
    <div>
      <div class="stat-value"><?= $totalOrders ?></div>
      <div class="stat-label">Pesanan Platform</div>
    </div>
  </div>
</div>

<!-- Pending Stores Need Review -->
<div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm); margin-bottom: 2rem;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
    <div>
      <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a;">
        Toko Membutuhkan Pemeriksaan Verifikasi
      </h3>
      <p style="font-size: 0.85rem; color: var(--text-muted);">
        Periksa kesesuaian alamat bertingkat dan nomor WhatsApp sebelum memberikan badge Terverifikasi.
      </p>
    </div>
    <a href="<?= url('admin/stores?verification_status=pending') ?>" class="btn btn-sm btn-secondary">
      Lihat Semua &rarr;
    </a>
  </div>

  <?php if (empty($pendingStoreList)): ?>
    <div style="text-align: center; padding: 2rem 1rem; color: var(--text-muted);">
      <div style="font-size: 2rem; margin-bottom: 0.5rem;">🎉</div>
      Tidak ada toko yang sedang menunggu antrean verifikasi saat ini.
    </div>
  <?php else: ?>
    <div style="overflow-x: auto;">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Nama Toko</th>
            <th>Pemilik</th>
            <th>Wilayah</th>
            <th>No. WhatsApp</th>
            <th>Status Saat Ini</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pendingStoreList as $st): ?>
            <tr>
              <td>
                <strong><?= e($st['name']) ?></strong><br>
                <a href="<?= url('toko/' . $st['slug']) ?>" target="_blank" style="font-size: 0.8rem;">
                  <?= $st['slug'] ?> &nearr;
                </a>
              </td>
              <td>
                <?= e($st['owner_name']) ?><br>
                <span style="font-size: 0.8rem; color: var(--text-muted);"><?= e($st['owner_email']) ?></span>
              </td>
              <td style="font-size: 0.85rem;">
                Kec. <?= e($st['district_name']) ?>, <?= e($st['regency_name']) ?>
              </td>
              <td><?= format_phone($st['phone']) ?></td>
              <td>
                <?php $ver = get_verification_status_label($st['verification_status'] ?? 'pending'); ?>
                <span class="badge <?= $ver['class'] ?>"><?= $ver['text'] ?></span>
              </td>
              <td style="text-align: right;">
                <a href="<?= url('admin/stores/' . $st['id'] . '/verify') ?>" class="btn btn-sm btn-primary">
                  Tinjau & Verifikasi &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php
/**
 * Lapakin.com - Seluruh Pesanan Platform (Admin)
 */

$pageTitle = 'Seluruh Pesanan Platform';
?>

<div style="margin-bottom: 2rem;">
  <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">Seluruh Pesanan Platform</h1>
  <p style="color: var(--text-muted); font-size: 0.95rem;">
    Pantau seluruh transaksi pesanan WhatsApp yang dicatat di seluruh toko di Lapakin.com.
  </p>
</div>

<div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
  <!-- Filter -->
  <form action="<?= url('admin/orders') ?>" method="GET" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
    <div style="flex-grow: 1; min-width: 220px;">
      <input type="text" name="keyword" class="form-control" placeholder="Cari nomor pesanan, nama pembeli, atau toko..." 
             value="<?= e($_GET['keyword'] ?? '') ?>">
    </div>

    <div style="min-width: 180px;">
      <select name="status" class="form-select">
        <option value="">-- Semua Status --</option>
        <option value="pending_confirmation" <?= (($_GET['status'] ?? '') === 'pending_confirmation') ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
        <option value="confirmed" <?= (($_GET['status'] ?? '') === 'confirmed') ? 'selected' : '' ?>>Terkonfirmasi</option>
        <option value="processing" <?= (($_GET['status'] ?? '') === 'processing') ? 'selected' : '' ?>>Diproses</option>
        <option value="completed" <?= (($_GET['status'] ?? '') === 'completed') ? 'selected' : '' ?>>Selesai</option>
        <option value="cancelled" <?= (($_GET['status'] ?? '') === 'cancelled') ? 'selected' : '' ?>>Dibatalkan</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    <a href="<?= url('admin/orders') ?>" class="btn btn-secondary btn-sm">Reset</a>
  </form>

  <?php if (empty($orders)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">📋</div>
      <h3 class="empty-state-title">Belum Ada Pesanan Tercatat</h3>
      <p class="empty-state-desc">Belum ada transaksi pemesanan yang masuk di platform.</p>
    </div>
  <?php else: ?>
    <div style="overflow-x: auto;">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Nomor Pesanan</th>
            <th>Toko Tujuan</th>
            <th>Pemesan</th>
            <th>Metode</th>
            <th>Subtotal</th>
            <th>Status</th>
            <th>Waktu</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $ord): ?>
            <tr>
              <td>
                <strong style="color: var(--primary);"><?= e($ord['order_number']) ?></strong>
              </td>
              <td>
                <a href="<?= url('toko/' . $ord['store_slug']) ?>" target="_blank" style="font-weight: 600;">
                  <?= e($ord['store_name']) ?> &nearr;
                </a>
              </td>
              <td>
                <div style="font-weight: 600; font-size: 0.9rem;"><?= e($ord['customer_name']) ?></div>
                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= e($ord['customer_phone']) ?></div>
              </td>
              <td>
                <span class="badge" style="background: #f1f5f9; color: var(--text-main);">
                  <?= ($ord['fulfillment_method'] === 'delivery') ? 'Diantar Toko' : 'Ambil Sendiri' ?>
                </span>
              </td>
              <td style="font-weight: 700; color: var(--primary);">
                <?= format_rupiah($ord['subtotal']) ?>
              </td>
              <td>
                <?php $st = get_order_status_label($ord['status']); ?>
                <span class="badge <?= $st['class'] ?>"><?= $st['text'] ?></span>
              </td>
              <td style="font-size: 0.85rem; color: var(--text-muted);">
                <?= format_date($ord['created_at']) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

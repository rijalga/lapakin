<?php
/**
 * Lapakin.com - Daftar Pesanan Masuk (Owner)
 */

$pageTitle = 'Pesanan WhatsApp Masuk';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
  <div>
    <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">Pesanan WhatsApp Masuk</h1>
    <p style="color: var(--text-muted); font-size: 0.95rem;">
      Daftar pesanan yang telah disimpan di sistem dan diteruskan ke WhatsApp Anda.
    </p>
  </div>
</div>

<div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; box-shadow: var(--shadow-sm);">
  <!-- Filter Row -->
  <form action="<?= url('owner/orders') ?>" method="GET" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
    <div style="flex-grow: 1; min-width: 200px;">
      <input type="text" name="keyword" class="form-control" placeholder="Cari nomor pesanan atau nama pemesan..." 
             value="<?= e($_GET['keyword'] ?? '') ?>">
    </div>

    <div style="min-width: 180px;">
      <select name="status" class="form-select">
        <option value="">-- Semua Status Pesanan --</option>
        <option value="pending_confirmation" <?= (($_GET['status'] ?? '') === 'pending_confirmation') ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
        <option value="confirmed" <?= (($_GET['status'] ?? '') === 'confirmed') ? 'selected' : '' ?>>Terkonfirmasi</option>
        <option value="processing" <?= (($_GET['status'] ?? '') === 'processing') ? 'selected' : '' ?>>Sedang Diproses</option>
        <option value="completed" <?= (($_GET['status'] ?? '') === 'completed') ? 'selected' : '' ?>>Selesai</option>
        <option value="cancelled" <?= (($_GET['status'] ?? '') === 'cancelled') ? 'selected' : '' ?>>Dibatalkan</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    <a href="<?= url('owner/orders') ?>" class="btn btn-secondary btn-sm">Reset</a>
  </form>

  <?php if (empty($orders)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">📋</div>
      <h3 class="empty-state-title">Belum Ada Pesanan Masuk</h3>
      <p class="empty-state-desc">Belum ada pelanggan yang melakukan pemesanan keranjang belanja di toko Anda.</p>
    </div>
  <?php else: ?>
    <div style="overflow-x: auto;">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Nomor Pesanan</th>
            <th>Pemesan</th>
            <th>Metode Pengambilan</th>
            <th>Total Barang</th>
            <th>Subtotal</th>
            <th>Status</th>
            <th>Waktu</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $ord): ?>
            <tr>
              <td>
                <a href="<?= url('owner/orders/' . $ord['id']) ?>" style="font-weight: 700; color: var(--primary);">
                  <?= e($ord['order_number']) ?>
                </a>
              </td>
              <td>
                <div style="font-weight: 600; color: #0f172a;"><?= e($ord['customer_name']) ?></div>
                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= e($ord['customer_phone']) ?></div>
              </td>
              <td>
                <span class="badge" style="background: #f1f5f9; color: var(--text-main);">
                  <?= ($ord['fulfillment_method'] === 'delivery') ? 'Diantar Toko' : 'Ambil Sendiri' ?>
                </span>
              </td>
              <td><?= (int)$ord['total_items'] ?> macam item</td>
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
              <td style="text-align: right;">
                <a href="<?= url('owner/orders/' . $ord['id']) ?>" class="btn btn-sm btn-primary">
                  Buka Rincian &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <ul class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= ($currentPage == $i) ? 'active' : '' ?>">
            <a href="<?= url('owner/orders?page=' . $i) ?>" class="page-link"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    <?php endif; ?>
  <?php endif; ?>
</div>

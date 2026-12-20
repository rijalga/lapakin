<?php
/**
 * Lapakin.com - Detail Pesanan Masuk (Owner)
 */

$pageTitle = 'Rincian Pesanan ' . $order['order_number'];
$customerWaUrl = "https://wa.me/" . clean_phone_wa($order['customer_phone']) . "?text=" . urlencode("Halo " . $order['customer_name'] . ", kami dari " . $order['store_name'] . " terkait pesanan Anda #" . $order['order_number'] . " di Lapakin.com.");
?>

<div style="margin-bottom: 2rem;">
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">
    <a href="<?= url('owner/orders') ?>">&larr; Kembali ke Daftar Pesanan</a>
  </div>
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
      <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">
        Pesanan #<?= e($order['order_number']) ?>
      </h1>
      <div style="color: var(--text-muted); font-size: 0.9rem;">
        Dibuat pada: <?= format_date($order['created_at']) ?>
      </div>
    </div>

    <div>
      <?php $st = get_order_status_label($order['status']); ?>
      <span class="badge <?= $st['class'] ?>" style="font-size: 0.95rem; padding: 6px 14px;">
        Status: <?= $st['text'] ?>
      </span>
    </div>
  </div>
</div>

<div style="display: grid; grid-template-columns: 1.8fr 1fr; gap: 2rem; align-items: flex-start;">
  <!-- Left: Ordered Items Table -->
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
    <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
      Daftar Barang Dipesan (Snapshot Transaksi)
    </h3>

    <table class="cart-table" style="margin-bottom: 1.5rem;">
      <thead>
        <tr>
          <th>Nama Barang</th>
          <th>Harga Satuan</th>
          <th style="text-align: center;">Jumlah</th>
          <th style="text-align: right;">Total Baris</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td>
              <div style="font-weight: 700; color: #0f172a;"><?= e($item['product_name']) ?></div>
              <div style="font-size: 0.8rem; color: var(--text-muted);">Satuan: <?= e($item['unit']) ?></div>
            </td>
            <td><?= format_rupiah($item['unit_price']) ?></td>
            <td style="text-align: center; font-weight: 700;"><?= $item['quantity'] ?></td>
            <td style="text-align: right; font-weight: 700; color: var(--primary);">
              <?= format_rupiah($item['line_total']) ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div style="display: flex; justify-content: space-between; padding: 1rem 0; border-top: 2px solid var(--border-color); font-size: 1.25rem; font-weight: 800; color: #0f172a;">
      <span>Subtotal Pesanan:</span>
      <span style="color: var(--primary);"><?= format_rupiah($order['subtotal']) ?></span>
    </div>
  </div>

  <!-- Right: Customer Info & Status Updater -->
  <div>
    <!-- Customer Details Card -->
    <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem;">
        Informasi Pemesan
      </h3>

      <div style="margin-bottom: 0.75rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted);">Nama Pemesan:</span>
        <div style="font-weight: 700; color: #0f172a;"><?= e($order['customer_name']) ?></div>
      </div>

      <div style="margin-bottom: 0.75rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted);">Nomor Kontak / WhatsApp:</span>
        <div style="font-weight: 700; color: #0f172a;"><?= e($order['customer_phone']) ?></div>
      </div>

      <div style="margin-bottom: 0.75rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted);">Metode Pengambilan:</span>
        <div style="font-weight: 600;">
          <?= ($order['fulfillment_method'] === 'delivery') ? '🚚 Diantar oleh Toko' : '🏬 Ambil Sendiri di Toko' ?>
        </div>
      </div>

      <?php if (!empty($order['delivery_address'])): ?>
        <div style="margin-bottom: 0.75rem;">
          <span style="font-size: 0.8rem; color: var(--text-muted);">Alamat Pengantaran:</span>
          <div style="font-size: 0.9rem; line-height: 1.4; color: #334155; background: #f8fafc; padding: 8px; border-radius: 6px;">
            <?= nl2br(e($order['delivery_address'])) ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!empty($order['customer_note'])): ?>
        <div style="margin-bottom: 1rem;">
          <span style="font-size: 0.8rem; color: var(--text-muted);">Catatan Khusus:</span>
          <div style="font-size: 0.85rem; color: #64748b; font-style: italic;">
            "<?= e($order['customer_note']) ?>"
          </div>
        </div>
      <?php endif; ?>

      <!-- Hubungi Pembeli via WhatsApp -->
      <a href="<?= $customerWaUrl ?>" target="_blank" class="btn btn-wa btn-block" style="font-weight: 700;">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
        <span>Chat WhatsApp Pembeli</span>
      </a>
    </div>

    <!-- Status Updater Form -->
    <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem;">
        Perbarui Status Pesanan
      </h3>

      <form action="<?= url('owner/orders/' . $order['id'] . '/status') ?>" method="POST">
        <?= csrf_field() ?>

        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="order_status" class="form-label">Status Pesanan</label>
          <select name="status" id="order_status" class="form-select">
            <option value="pending_confirmation" <?= ($order['status'] === 'pending_confirmation') ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
            <option value="confirmed" <?= ($order['status'] === 'confirmed') ? 'selected' : '' ?>>Terkonfirmasi (Stok & Total Deal)</option>
            <option value="processing" <?= ($order['status'] === 'processing') ? 'selected' : '' ?>>Sedang Diproses / Dikemas</option>
            <option value="completed" <?= ($order['status'] === 'completed') ? 'selected' : '' ?>>Selesai (Sudah Diterima)</option>
            <option value="cancelled" <?= ($order['status'] === 'cancelled') ? 'selected' : '' ?>>Dibatalkan</option>
          </select>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
          Perbarui Status
        </button>
      </form>
    </div>
  </div>
</div>

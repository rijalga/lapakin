<?php
/**
 * Lapakin.com - Ringkasan Pesanan & Pengalihan WhatsApp
 */

$pageTitle = 'Pesanan Berhasil Disimpan — ' . $order['order_number'];
$waUrl = Order::buildWhatsAppUrl($order, $items);
?>

<div class="container" style="padding-top: 2rem; padding-bottom: 5rem;">
  <div class="order-success-card">
    <div class="order-success-icon">
      ✓
    </div>

    <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin-bottom: 0.5rem;">
      Pesanan Berhasil Disimpan!
    </h1>
    <p style="color: var(--text-muted); font-size: 1rem;">
      Rincian pesanan Anda telah resmi dicatat ke database Lapakin.com.
    </p>

    <!-- Order Number Badge -->
    <div class="order-number-badge">
      Nomor Pesanan: <?= e($order['order_number']) ?>
    </div>

    <div>
      <span class="badge badge-warning" style="font-size: 0.85rem; padding: 4px 12px;">
        Status: Menunggu Konfirmasi Penjual
      </span>
    </div>

    <!-- WhatsApp Redirect Actions -->
    <div style="margin: 2rem 0; padding: 1.5rem; background: #ecfdf5; border-radius: var(--radius-lg); border: 1px solid #a7f3d0;">
      <h3 style="font-size: 1.15rem; font-weight: 700; color: #065f46; margin-bottom: 0.5rem;">
        Teruskan Pesanan ke WhatsApp Penjual
      </h3>
      <p style="font-size: 0.9rem; color: #047857; margin-bottom: 1.25rem;">
        Klik tombol hijau di bawah untuk membuka aplikasi WhatsApp dengan pesan pesanan yang sudah rapi.
      </p>

      <a href="<?= $waUrl ?>" target="_blank" class="btn btn-wa btn-lg btn-block" style="font-weight: 700; font-size: 1.1rem; box-shadow: 0 4px 14px rgba(37,211,102,0.4);">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
        <span>Buka WhatsApp Penjual Sekarang</span>
      </a>

      <div style="margin-top: 10px;">
        <a href="<?= $waUrl ?>" target="_blank" class="btn btn-sm btn-secondary" style="background: #ffffff; color: #065f46; border-color: #a7f3d0;">
          Coba Buka WhatsApp Lagi &rarr;
        </a>
      </div>
    </div>

    <!-- Order Itemized Snapshot Receipt -->
    <div class="order-receipt-box">
      <div style="font-weight: 700; color: #0f172a; margin-bottom: 0.75rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.5rem;">
        Rincian Pesanan Toko: <?= e($order['store_name']) ?>
      </div>

      <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.75rem;">
        <div><strong>Pemesan:</strong> <?= e($order['customer_name']) ?> (<?= e($order['customer_phone']) ?>)</div>
        <div><strong>Metode:</strong> <?= ($order['fulfillment_method'] === 'delivery') ? 'Diantar Toko' : 'Ambil Sendiri di Toko' ?></div>
        <?php if (!empty($order['delivery_address'])): ?>
          <div><strong>Alamat Antar:</strong> <?= e($order['delivery_address']) ?></div>
        <?php endif; ?>
        <?php if (!empty($order['customer_note'])): ?>
          <div><strong>Catatan:</strong> <?= e($order['customer_note']) ?></div>
        <?php endif; ?>
      </div>

      <?php foreach ($items as $item): ?>
        <div class="order-receipt-item">
          <div>
            <strong><?= e($item['product_name']) ?></strong> 
            <span style="color: var(--text-muted);">&times; <?= $item['quantity'] ?> <?= e($item['unit']) ?></span>
          </div>
          <div><?= format_rupiah($item['line_total']) ?></div>
        </div>
      <?php endforeach; ?>

      <div class="order-receipt-item" style="margin-top: 8px; padding-top: 8px; border-top: 2px solid #e2e8f0; font-weight: 700; font-size: 1rem; color: #0f172a;">
        <div>Subtotal</div>
        <div style="color: var(--primary);"><?= format_rupiah($order['subtotal']) ?></div>
      </div>

      <div style="font-size: 0.8rem; color: #d97706; margin-top: 4px; text-align: right;">
        * Ongkir dikonfirmasi langsung dengan penjual
      </div>
    </div>

    <!-- Safety & Confirmation Notice -->
    <div style="background: #fffbeb; border: 1px solid #fef3c7; border-radius: var(--radius-md); padding: 1rem; text-align: left; font-size: 0.85rem; color: #92400e; line-height: 1.5;">
      <strong>Catatan Penting:</strong>
      <ul style="padding-left: 1.25rem; margin-top: 4px;">
        <li>Pesanan ini telah tersimpan permanen di database Lapakin.com.</li>
        <li>Membuka WhatsApp tidak otomatis menyelesaikan pesanan sampai penjual mengonfirmasi ketersediaan barang dan pembayaran.</li>
        <li>Simpan nomor pesanan ini jika Anda perlu menanyakan status pesanan kepada penjual.</li>
      </ul>
    </div>

    <div style="margin-top: 2rem;">
      <a href="<?= url('toko/' . $order['store_slug']) ?>" class="btn btn-secondary">
        Kembali ke Halaman Toko
      </a>
      <a href="<?= url() ?>" class="btn btn-secondary" style="margin-left: 8px;">
        Ke Beranda Lapakin
      </a>
    </div>
  </div>
</div>

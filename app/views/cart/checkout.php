<?php
/**
 * Lapakin.com - Checkout Pemesanan WhatsApp
 * + Zona pengiriman dari pilihan toko
 */

$pageTitle = 'Checkout Pemesanan WhatsApp';

// Baca zona yang sudah ada di session (dikirim dari store page via form / sessionStorage JS)
$shippingZone  = $_POST['shipping_zone']  ?? $_SESSION['shipping_zone']  ?? 'pickup';
$shippingFee   = (float)($_POST['shipping_fee']  ?? $_SESSION['shipping_fee']  ?? 0);
$shippingLabel = $_POST['shipping_label'] ?? $_SESSION['shipping_label'] ?? 'Ambil Sendiri';

$grandTotal = $subtotal + $shippingFee;
?>

<div class="container" style="padding-top: 2rem; padding-bottom: 5rem; max-width: 900px;">
  <!-- Breadcrumb -->
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem;">
    <a href="<?= url() ?>">Beranda</a> &rsaquo;
    <a href="<?= url('cart') ?>">Keranjang</a> &rsaquo;
    <span>Checkout Pesanan</span>
  </div>

  <h1 style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 0.5rem;">
    Informasi Pemesanan
  </h1>
  <p style="color: var(--text-muted); margin-bottom: 2rem;">
    Lengkapi data diri Anda. Pesanan akan dicatat di database Lapakin.com sebelum membuka WhatsApp penjual.
  </p>

  <form action="<?= url('checkout/process') ?>" method="POST" id="checkout-form">
    <?= csrf_field() ?>

    <!-- Kirim info zona sebagai hidden field -->
    <input type="hidden" name="shipping_zone"  id="chk_zone"  value="<?= e($shippingZone) ?>">
    <input type="hidden" name="shipping_fee"   id="chk_fee"   value="<?= $shippingFee ?>">
    <input type="hidden" name="shipping_label" id="chk_label" value="<?= e($shippingLabel) ?>">

    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 2rem; align-items: flex-start;">
      <!-- Left Column: Customer Details -->
      <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
          1. Data Pemesan
        </h3>

        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="cust_name" class="form-label">Nama Lengkap Pemesan <span style="color:#ef4444;">*</span></label>
          <input type="text" name="customer_name" id="cust_name" class="form-control"
                 placeholder="Contoh: Rahmat Hidayat" required
                 value="<?= e($_POST['customer_name'] ?? ($user['name'] ?? '')) ?>">
        </div>

        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="cust_phone" class="form-label">Nomor WhatsApp Aktif <span style="color:#ef4444;">*</span></label>
          <input type="tel" name="customer_phone" id="cust_phone" class="form-control"
                 placeholder="Contoh: 081234567890" required
                 value="<?= e($_POST['customer_phone'] ?? ($user['phone'] ?? '')) ?>">
          <span style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
            Nomor ini akan digunakan penjual untuk mengonfirmasi pesanan.
          </span>
        </div>

        <!-- =====================================================
             METODE PENGIRIMAN (Zona dari toko)
             ===================================================== -->
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-top: 1.75rem; margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
          2. Metode Pengiriman
        </h3>

        <?php
        // Bangun ulang daftar zona dari store data
        $checkoutZones = [];
        if (!empty($store['shipping_free_enabled']))
            $checkoutZones[] = ['key'=>'free',    'label'=>'🎁 Free Ongkir',    'desc'=>'Gratis',                         'price'=>0,                                   'color'=>'#10b981'];
        if (!empty($store['shipping_zone_a_enabled']))
            $checkoutZones[] = ['key'=>'zona_a',  'label'=>'📍 Zona A',          'desc'=>'Kec. '.e($store['district_name']),'price'=>(float)$store['shipping_zone_a_price'],'color'=>'#3b82f6'];
        if (!empty($store['shipping_zone_b_enabled']))
            $checkoutZones[] = ['key'=>'zona_b',  'label'=>'🗺️ Zona B',          'desc'=>($store['regency_name']??''),     'price'=>(float)$store['shipping_zone_b_price'],'color'=>'#8b5cf6'];
        if (!empty($store['shipping_pickup_enabled']))
            $checkoutZones[] = ['key'=>'pickup',  'label'=>'🏪 Ambil Sendiri',   'desc'=>'Ke lokasi toko',                  'price'=>0,                                   'color'=>'#f59e0b'];
        ?>

        <?php if (!empty($checkoutZones)): ?>
          <div class="checkout-zones">
            <?php foreach ($checkoutZones as $z): ?>
              <label class="checkout-zone-card <?= $shippingZone === $z['key'] ? 'selected' : '' ?>"
                     style="--zc: <?= $z['color'] ?>"
                     onclick="selectCheckoutZone('<?= $z['key'] ?>', <?= $z['price'] ?>, '<?= addslashes($z['label']) ?>', '<?= addslashes($z['desc']) ?>')">
                <input type="radio" name="_zone_pick" value="<?= $z['key'] ?>"
                       <?= $shippingZone === $z['key'] ? 'checked' : '' ?> hidden>
                <div class="czc-left">
                  <strong><?= $z['label'] ?></strong>
                  <span><?= $z['desc'] ?></span>
                </div>
                <div class="czc-price">
                  <?= $z['price'] == 0 ? '<span style="color:#10b981;font-weight:800;">Gratis</span>' : format_rupiah($z['price']) ?>
                </div>
              </label>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p style="font-size:0.85rem; color:var(--text-muted);">Konfirmasi metode pengiriman langsung kepada penjual via WhatsApp.</p>
        <?php endif; ?>

        <!-- Alamat pengantaran (muncul jika bukan pickup/free) -->
        <div id="delivery_address_container" style="<?= in_array($shippingZone, ['pickup','free']) ? 'display:none;' : '' ?> margin-top:1.25rem;">
          <label for="del_address" class="form-label">Alamat Lengkap Pengantaran <span style="color:#ef4444;">*</span></label>
          <textarea name="delivery_address" id="del_address" rows="3" class="form-control"
                    placeholder="Nama jalan, nomor rumah, RT/RW, patokan..."
                    <?= !in_array($shippingZone, ['pickup','free']) ? 'required' : '' ?>></textarea>
        </div>

        <!-- Catatan -->
        <div class="form-group" style="margin-bottom: 1rem; margin-top: 1.25rem;">
          <label for="cust_note" class="form-label">Catatan untuk Penjual (Opsional)</label>
          <textarea name="customer_note" id="cust_note" rows="2" class="form-control"
                    placeholder="Contoh: Tolong pilihkan yang masih baru..."></textarea>
        </div>
      </div>

      <!-- Right Column: Order Summary -->
      <div class="checkout-summary-card">
        <div style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
          <span style="font-size: 0.75rem; font-weight: 700; color: var(--primary); text-transform: uppercase;">Memesan Kepada Toko:</span>
          <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a;"><?= e($store['name']) ?></h3>
          <div style="font-size: 0.85rem; color: var(--text-muted);">
            Kec. <?= e($store['district_name']) ?>, <?= e($store['regency_name']) ?>
          </div>
        </div>

        <h4 style="font-size: 0.95rem; font-weight: 700; color: #0f172a; margin-bottom: 0.75rem;">
          Daftar Barang (<?= count($items) ?> macam)
        </h4>

        <div style="max-height: 200px; overflow-y: auto; margin-bottom: 1rem; padding-right: 4px;">
          <?php foreach ($items as $item): ?>
            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 8px;">
              <div>
                <span style="font-weight: 600; color: #0f172a;"><?= e($item['product_name']) ?></span>
                <span style="color: var(--text-muted);"> &times; <?= $item['quantity'] ?> <?= e($item['unit']) ?></span>
              </div>
              <span style="font-weight: 600;"><?= format_rupiah($item['line_total']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="summary-row">
          <span style="color: var(--text-muted);">Subtotal Barang</span>
          <strong><?= format_rupiah($subtotal) ?></strong>
        </div>

        <!-- Baris ongkir yang update dinamis -->
        <div class="summary-row">
          <span style="color: var(--text-muted);">Ongkos Kirim</span>
          <strong id="summaryShipping">
            <?= $shippingFee == 0 ? '<span style="color:#10b981;">Gratis</span>' : format_rupiah($shippingFee) ?>
          </strong>
        </div>

        <div class="summary-total-row">
          <span>Total</span>
          <span class="summary-total-price" id="summaryTotal"><?= format_rupiah($grandTotal) ?></span>
        </div>

        <button type="submit" class="btn btn-wa btn-lg btn-block" style="font-weight: 700; font-size: 1rem;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
          <span>Pesan via WhatsApp &rarr;</span>
        </button>

        <p style="font-size: 0.8rem; color: var(--text-muted); text-align: center; margin-top: 1rem; line-height: 1.4;">
          🛡️ Pesanan disimpan aman di database sebelum WhatsApp dibuka.
        </p>
      </div>
    </div>
  </form>
</div>

<!-- Style untuk zona checkout -->
<style>
.checkout-zones { display: flex; flex-direction: column; gap: 8px; }
.checkout-zone-card {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 14px;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.15s;
  background: #f8fafc;
}
.checkout-zone-card:hover { border-color: var(--zc); }
.checkout-zone-card.selected { border-color: var(--zc); background: #fff; }
.czc-left { display: flex; flex-direction: column; }
.czc-left strong { font-size: 0.9rem; color: #0f172a; }
.czc-left span { font-size: 0.78rem; color: #64748b; }
.czc-price { font-weight: 800; font-size: 0.95rem; color: #0f172a; }
@media (max-width: 640px) {
  [style*="grid-template-columns: 1.4fr"] { grid-template-columns: 1fr !important; }
}
</style>

<script>
// Baca zona dari sessionStorage (dipilih di halaman toko)
(function(){
  try {
    var z = sessionStorage.getItem('lapakin_shipping_zone');
    var f = parseFloat(sessionStorage.getItem('lapakin_shipping_fee')) || 0;
    var l = sessionStorage.getItem('lapakin_shipping_label') || '';
    if (z) selectCheckoutZone(z, f, l, '');
  } catch(e) {}
})();

function selectCheckoutZone(zone, fee, label, desc) {
  // Update hidden inputs
  document.getElementById('chk_zone').value  = zone;
  document.getElementById('chk_fee').value   = fee;
  document.getElementById('chk_label').value = label;

  // Update visual selection
  document.querySelectorAll('.checkout-zone-card').forEach(function(el){
    el.classList.remove('selected');
  });
  var cards = document.querySelectorAll('.checkout-zone-card');
  cards.forEach(function(card){
    var radio = card.querySelector('input[type=radio]');
    if (radio && radio.value === zone) {
      card.classList.add('selected');
      radio.checked = true;
    }
  });

  // Update summary
  var shippingEl = document.getElementById('summaryShipping');
  var totalEl    = document.getElementById('summaryTotal');
  var subtotal   = <?= $subtotal ?>;

  if (shippingEl) {
    shippingEl.innerHTML = fee === 0
      ? '<span style="color:#10b981;">Gratis</span>'
      : 'Rp ' + fee.toLocaleString('id-ID');
  }
  if (totalEl) {
    totalEl.textContent = 'Rp ' + (subtotal + fee).toLocaleString('id-ID');
  }

  // Tampilkan/sembunyikan kolom alamat
  var addrBox   = document.getElementById('delivery_address_container');
  var addrInput = document.getElementById('del_address');
  if (addrBox) {
    var needAddr = (zone !== 'pickup' && zone !== 'free');
    addrBox.style.display = needAddr ? 'block' : 'none';
    if (addrInput) addrInput.required = needAddr;
  }
}
</script>

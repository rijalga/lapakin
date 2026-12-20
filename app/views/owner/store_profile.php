<?php
/**
 * Lapakin.com - Profil & Formulir Alamat Toko Bertingkat
 */

$pageTitle = $store ? 'Pengaturan Profil & Alamat Toko' : 'Pendaftaran Profil Toko Baru';
$isEdit = !empty($store);
$selectedCategories = $storeCategories ?? [];
?>

<div style="margin-bottom: 2rem;">
  <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">
    <?= $isEdit ? 'Profil & Alamat Toko' : 'Lengkapi Profil Toko Baru' ?>
  </h1>
  <p style="color: var(--text-muted); font-size: 0.95rem;">
    Alamat toko bertingkat wajib diisi dengan benar hingga tingkat kecamatan agar toko Anda dapat ditemukan oleh masyarakat sekitar.
  </p>
</div>

<form action="<?= url($isEdit ? 'owner/store/update' : 'owner/store/save') ?>" method="POST" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 2rem; align-items: flex-start;">
    <!-- Left Column: Primary Information & Multi-level Address -->
    <div>
      <!-- Section 1: Basic Info -->
      <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; margin-bottom: 1.5rem; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
          1. Informasi Utama Toko
        </h3>

        <!-- Nama Toko -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="store_name" class="form-label">Nama Toko Offline <span style="color:#ef4444;">*</span></label>
          <input type="text" name="name" id="store_name" class="form-control" 
                 placeholder="Contoh: Toko Sembako Maju" required 
                 value="<?= e($_POST['name'] ?? ($store['name'] ?? '')) ?>">
        </div>

        <!-- WhatsApp Toko -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="store_phone" class="form-label">Nomor WhatsApp Toko <span style="color:#ef4444;">*</span></label>
          <input type="tel" name="phone" id="store_phone" class="form-control" 
                 placeholder="Contoh: 081298765432" required 
                 value="<?= e($_POST['phone'] ?? ($store['phone'] ?? ($user['phone'] ?? ''))) ?>">
          <span style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
            Pesan order dari keranjang belanja pembeli akan langsung dikirimkan ke nomor ini.
          </span>
        </div>

        <!-- Deskripsi Toko -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="store_description" class="form-label">Deskripsi Singkat Toko</label>
          <textarea name="description" id="store_description" rows="3" class="form-control" 
                    placeholder="Jelaskan jenis barang atau produk yang Anda sediakan di toko offline Anda..."><?= e($_POST['description'] ?? ($store['description'] ?? '')) ?></textarea>
        </div>

        <!-- Jam Operasional -->
        <div class="form-group">
          <label for="opening_hours" class="form-label">Jam Operasional Toko</label>
          <textarea name="opening_hours" id="opening_hours" rows="2" class="form-control" 
                    placeholder="Contoh: Senin - Sabtu: 08:00 - 21:00&#10;Minggu: 09:00 - 17:00"><?= e($_POST['opening_hours'] ?? ($store['opening_hours'] ?? '')) ?></textarea>
          <span style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
            Isi dengan jelas agar pelanggan mengetahui waktu operasional toko Anda.
          </span>
        </div>
      </div>

      <!-- Section 2: FORMULIR ALAMAT BERTINGKAT (MANDATORY FITUR) -->
      <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm); margin-bottom: 1.5rem;">
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
          2. Formulir Alamat Bertingkat (Wilayah Indonesia)
        </h3>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.25rem;">
          Pilih wilayah secara bertahap mulai dari Provinsi, Kabupaten/Kota, Kecamatan, dan Kelurahan/Desa.
        </p>

        <!-- Dependent Dropdown Grid -->
        <div class="search-form-grid" style="margin-bottom: 1.25rem;">
          <!-- 1. Provinsi -->
          <div class="form-group">
            <label for="addr_province_id" class="form-label">Provinsi <span style="color:#ef4444;">*</span></label>
            <select name="province_id" id="addr_province_id" class="form-select" required>
              <option value="">-- Pilih Provinsi --</option>
              <?php foreach ($provinces as $p): ?>
                <option value="<?= e($p['id']) ?>" 
                  <?= (($_POST['province_id'] ?? ($store['province_id'] ?? '')) == $p['id']) ? 'selected' : '' ?>>
                  <?= e($p['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- 2. Kabupaten/Kota -->
          <div class="form-group">
            <label for="addr_regency_id" class="form-label">Kabupaten / Kota <span style="color:#ef4444;">*</span></label>
            <select name="regency_id" id="addr_regency_id" class="form-select" required disabled>
              <option value="">-- Pilih Kab/Kota --</option>
            </select>
          </div>

          <!-- 3. Kecamatan -->
          <div class="form-group">
            <label for="addr_district_id" class="form-label">Kecamatan <span style="color:#ef4444;">*</span></label>
            <select name="district_id" id="addr_district_id" class="form-select" required disabled>
              <option value="">-- Pilih Kecamatan --</option>
            </select>
          </div>

          <!-- 4. Kelurahan/Desa -->
          <div class="form-group">
            <label for="addr_village_id" class="form-label">Kelurahan / Desa</label>
            <select name="village_id" id="addr_village_id" class="form-select" disabled>
              <option value="">-- Pilih Kelurahan/Desa --</option>
            </select>
          </div>
        </div>

        <!-- 5. Kode Pos -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="addr_postal_code" class="form-label">Kode Pos (Opsional)</label>
          <input type="text" name="postal_code" id="addr_postal_code" class="form-control" 
                 placeholder="Contoh: 90231" 
                 value="<?= e($_POST['postal_code'] ?? ($store['postal_code'] ?? '')) ?>">
        </div>

        <!-- 6. Alamat Detail -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="addr_detail" class="form-label">Alamat Detail Toko Fisik <span style="color:#ef4444;">*</span></label>
          <textarea name="address_detail" id="addr_detail" rows="3" class="form-control" required 
                    placeholder="Nama jalan, nomor bangunan, nama kompleks, blok, pasar, atau patokan terdekat..."><?= e($_POST['address_detail'] ?? ($store['address_detail'] ?? '')) ?></textarea>
        </div>

        <!-- 7 & 8: Koordinat GPS (Opsional) -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label for="addr_lat" class="form-label">Latitude (Opsional)</label>
            <input type="text" name="latitude" id="addr_lat" class="form-control" 
                   placeholder="Contoh: -5.155823" 
                   value="<?= e($_POST['latitude'] ?? ($store['latitude'] ?? '')) ?>">
          </div>
          <div class="form-group">
            <label for="addr_lng" class="form-label">Longitude (Opsional)</label>
            <input type="text" name="longitude" id="addr_lng" class="form-control" 
                   placeholder="Contoh: 119.444211" 
                   value="<?= e($_POST['longitude'] ?? ($store['longitude'] ?? '')) ?>">
          </div>
        </div>
        <span style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px; display: block;">
          Koordinat akurat digunakan untuk tombol petunjuk arah ke toko Anda dan pencarian jarak terdekat.
        </span>
      </div>

      <button type="submit" class="btn btn-primary btn-lg btn-block" style="font-weight: 700;">
        <?= $isEdit ? 'Simpan Perubahan Profil Toko' : 'Daftarkan Toko Sekarang' ?> &rarr;
      </button>
    </div>

    <!-- Right Column: Business Categories & Images -->
    <div>
      <!-- Kategori Usaha Multi-check -->
      <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">
          Kategori Usaha
        </h3>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">
          Pilih kategori yang paling sesuai dengan jenis toko Anda:
        </p>

        <div style="display: flex; flex-direction: column; gap: 0.6rem; max-height: 260px; overflow-y: auto; padding-right: 4px;">
          <?php foreach ($categories as $cat): ?>
            <?php 
              $isChecked = in_array($cat['id'], $selectedCategoryIds ?? []);
            ?>
            <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; cursor: pointer;">
              <input type="checkbox" name="category_ids[]" value="<?= $cat['id'] ?>" <?= $isChecked ? 'checked' : '' ?>>
              <span><?= e($cat['name']) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Foto Logo & Sampul -->
      <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem;">
          Foto & Tampilan Toko
        </h3>

        <!-- Logo -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label class="form-label" for="store_logo">Logo Toko (Rasio 1:1, Max 3MB)</label>
          <?php if (!empty($store['logo'])): ?>
            <div style="margin-bottom: 8px;">
              <img src="<?= upload_url($store['logo']) ?>" alt="Logo Toko" style="width: 70px; height: 70px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border-color);">
            </div>
          <?php endif; ?>
          <input type="file" name="logo" id="store_logo" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>

        <!-- Cover Banner -->
        <div class="form-group">
          <label class="form-label" for="store_cover">Foto Sampul / Banner Toko (Max 3MB)</label>
          <?php if (!empty($store['cover_image'])): ?>
            <div style="margin-bottom: 8px;">
              <img src="<?= upload_url($store['cover_image']) ?>" alt="Cover Toko" style="width: 100%; height: 90px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border-color);">
            </div>
          <?php endif; ?>
          <input type="file" name="cover_image" id="store_cover" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>
      </div>

      <!-- ======================================================
           SECTION: PENGATURAN ZONA PENGIRIMAN
           ====================================================== -->
      <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; margin-top: 1.5rem; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 0.4rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
          🚚 Pengaturan Zona Pengiriman
        </h3>
        <p style="font-size: 0.83rem; color: var(--text-muted); margin-bottom: 1.25rem;">
          Centang opsi yang ingin Anda tawarkan kepada pembeli. Zona A = kecamatan yang sama, Zona B = kabupaten/kota yang sama.
        </p>

        <!-- Free Ongkir -->
        <div class="shipping-zone-row">
          <label class="zone-toggle-label">
            <input type="checkbox" name="shipping_free_enabled" value="1"
                   <?= !empty($store['shipping_free_enabled']) ? 'checked' : '' ?>>
            <span class="zone-toggle-box">🎁 Free Ongkir</span>
          </label>
          <div class="zone-price-info" style="color:#10b981; font-weight:700;">Rp 0 — Gratis</div>
        </div>

        <!-- Zona A -->
        <div class="shipping-zone-row" id="rowZoneA">
          <label class="zone-toggle-label">
            <input type="checkbox" name="shipping_zone_a_enabled" value="1"
                   id="chkZoneA"
                   <?= !empty($store['shipping_zone_a_enabled']) ? 'checked' : '' ?>
                   onchange="toggleZonePrice('zoneAPrice', this.checked)">
            <span class="zone-toggle-box">📍 Zona A <small style="font-weight:400;">(kecamatan sama)</small></span>
          </label>
          <div id="zoneAPrice" style="<?= empty($store['shipping_zone_a_enabled']) ? 'display:none;' : '' ?>">
            <div style="display:flex; align-items:center; gap:8px;">
              <span style="font-size:0.85rem; color:var(--text-muted);">Harga flat:</span>
              <div style="display:flex; align-items:center; border:1.5px solid #e2e8f0; border-radius:8px; overflow:hidden; background:#f8fafc;">
                <span style="padding:6px 10px; background:#f1f5f9; font-size:0.85rem; font-weight:600; color:#475569;">Rp</span>
                <input type="number" name="shipping_zone_a_price" min="0" step="500"
                       class="form-control" style="border:none; max-width:120px; font-weight:700;"
                       value="<?= (int)($store['shipping_zone_a_price'] ?? 0) ?>"
                       placeholder="5000">
              </div>
            </div>
          </div>
        </div>

        <!-- Zona B -->
        <div class="shipping-zone-row" id="rowZoneB">
          <label class="zone-toggle-label">
            <input type="checkbox" name="shipping_zone_b_enabled" value="1"
                   id="chkZoneB"
                   <?= !empty($store['shipping_zone_b_enabled']) ? 'checked' : '' ?>
                   onchange="toggleZonePrice('zoneBPrice', this.checked)">
            <span class="zone-toggle-box">🗺️ Zona B <small style="font-weight:400;">(kabupaten/kota sama)</small></span>
          </label>
          <div id="zoneBPrice" style="<?= empty($store['shipping_zone_b_enabled']) ? 'display:none;' : '' ?>">
            <div style="display:flex; align-items:center; gap:8px;">
              <span style="font-size:0.85rem; color:var(--text-muted);">Harga flat:</span>
              <div style="display:flex; align-items:center; border:1.5px solid #e2e8f0; border-radius:8px; overflow:hidden; background:#f8fafc;">
                <span style="padding:6px 10px; background:#f1f5f9; font-size:0.85rem; font-weight:600; color:#475569;">Rp</span>
                <input type="number" name="shipping_zone_b_price" min="0" step="500"
                       class="form-control" style="border:none; max-width:120px; font-weight:700;"
                       value="<?= (int)($store['shipping_zone_b_price'] ?? 0) ?>"
                       placeholder="12000">
              </div>
            </div>
          </div>
        </div>

        <!-- Ambil Sendiri -->
        <div class="shipping-zone-row">
          <label class="zone-toggle-label">
            <input type="checkbox" name="shipping_pickup_enabled" value="1"
                   <?= !empty($store['shipping_pickup_enabled']) ? 'checked' : '' ?>>
            <span class="zone-toggle-box">🏪 Ambil Sendiri</span>
          </label>
          <div class="zone-price-info" style="color:#f59e0b; font-weight:700;">Rp 0 — Gratis</div>
        </div>

      </div>
    </div>
  </div>
</form>

<style>
.shipping-zone-row {
  display: flex; align-items: center; gap: 1.25rem;
  padding: 0.75rem 0;
  border-bottom: 1px solid #f8fafc;
  flex-wrap: wrap;
}
.zone-toggle-label {
  display: flex; align-items: center; gap: 10px; cursor: pointer; flex: 1; min-width: 200px;
}
.zone-toggle-label input[type=checkbox] { width: 18px; height: 18px; accent-color: #059669; cursor: pointer; }
.zone-toggle-box { font-weight: 600; font-size: 0.92rem; color: #0f172a; }
.zone-price-info { font-size: 0.85rem; }
</style>

<script>
function toggleZonePrice(divId, show) {
  var el = document.getElementById(divId);
  if (el) el.style.display = show ? 'block' : 'none';
  // Jika disembunyikan, reset nilai agar tidak dikirim
  if (!show && el) {
    var inp = el.querySelector('input[type=number]');
    if (inp) inp.value = 0;
  }
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  window.initRegionSelector({
    provinceId: 'addr_province_id',
    regencyId: 'addr_regency_id',
    districtId: 'addr_district_id',
    villageId: 'addr_village_id',
    postalCodeId: 'addr_postal_code',
    selectedProvince: '<?= e($_POST['province_id'] ?? ($store['province_id'] ?? '')) ?>',
    selectedRegency: '<?= e($_POST['regency_id'] ?? ($store['regency_id'] ?? '')) ?>',
    selectedDistrict: '<?= e($_POST['district_id'] ?? ($store['district_id'] ?? '')) ?>',
    selectedVillage: '<?= e($_POST['village_id'] ?? ($store['village_id'] ?? '')) ?>',
    apiBase: '<?= url('api/regions.php') ?>'
  });
});
</script>

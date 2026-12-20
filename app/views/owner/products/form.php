<?php
/**
 * Lapakin.com - Form Tambah / Edit Produk
 */

$isEdit = !empty($product);
$pageTitle = $isEdit ? 'Ubah Produk — ' . $product['name'] : 'Tambah Produk Baru';
$actionUrl = $isEdit ? url('owner/products/' . $product['id'] . '/update') : url('owner/products/save');
?>

<div style="margin-bottom: 2rem;">
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">
    <a href="<?= url('owner/products') ?>">&larr; Kembali ke Daftar Produk</a>
  </div>
  <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">
    <?= $isEdit ? 'Ubah Informasi Produk' : 'Tambah Produk Baru ke Katalog' ?>
  </h1>
</div>

<form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 2rem; align-items: flex-start;">
    <!-- Left Column: Details -->
    <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
      <!-- Nama Produk -->
      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="prod_name" class="form-label">Nama Produk <span style="color:#ef4444;">*</span></label>
        <input type="text" name="name" id="prod_name" class="form-control" 
               placeholder="Contoh: Beras Ramos 5 kg / Minyak Goreng 1 Liter" required 
               value="<?= e($_POST['name'] ?? ($product['name'] ?? '')) ?>">
      </div>

      <!-- Kategori Produk Internal Toko -->
      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="prod_category" class="form-label">Kategori Produk</label>
        <select name="category_id" id="prod_category" class="form-select">
          <option value="">-- Tanpa Kategori (Umum) --</option>
          <?php foreach ($productCategories as $pc): ?>
            <option value="<?= $pc['id'] ?>" 
              <?= (($_POST['category_id'] ?? ($product['category_id'] ?? '')) == $pc['id']) ? 'selected' : '' ?>>
              <?= e($pc['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <span style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
          Atau buat kategori baru di bawah jika belum tersedia.
        </span>
      </div>

      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="new_category_name" class="form-label">Buat Kategori Produk Baru (Opsional)</label>
        <input type="text" name="new_category_name" id="new_category_name" class="form-control" 
               placeholder="Ketik nama kategori baru di sini jika ingin membuat kategori baru...">
      </div>

      <!-- Harga & Satuan -->
      <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
        <div class="form-group">
          <label for="prod_price" class="form-label">Harga (Rupiah) <span style="color:#ef4444;">*</span></label>
          <input type="number" step="100" name="price" id="prod_price" class="form-control" 
                 placeholder="Contoh: 75000" required 
                 value="<?= e($_POST['price'] ?? ($product['price'] ?? '')) ?>">
        </div>

        <div class="form-group">
          <label for="prod_unit" class="form-label">Satuan <span style="color:#ef4444;">*</span></label>
          <select name="unit" id="prod_unit" class="form-select" required>
            <?php 
              $units = ['pcs', 'kg', 'gram', 'liter', 'dus', 'botol', 'meter', 'paket', 'porsi', 'bungkus', 'karung', 'rak/tray', 'mika', 'lembar', 'set'];
              $currentUnit = $_POST['unit'] ?? ($product['unit'] ?? 'pcs');
            ?>
            <?php foreach ($units as $u): ?>
              <option value="<?= $u ?>" <?= ($currentUnit === $u) ? 'selected' : '' ?>><?= $u ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Deskripsi Produk -->
      <div class="form-group" style="margin-bottom: 1rem;">
        <label for="prod_desc" class="form-label">Deskripsi Lengkap Produk</label>
        <textarea name="description" id="prod_desc" rows="4" class="form-control" 
                  placeholder="Jelaskan spesifikasi, merk, berat, rasa, atau keunggulan produk ini..."><?= e($_POST['description'] ?? ($product['description'] ?? '')) ?></textarea>
      </div>
    </div>

    <!-- Right Column: Stock Mode, Availability & Photo -->
    <div>
      <!-- Pengelolaan Stok -->
      <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem;">
          Stok & Ketersediaan
        </h3>

        <!-- Mode Stok -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label class="form-label">Mode Pengelolaan Stok</label>
          <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 4px;">
            <?php $stockMode = $_POST['stock_mode'] ?? ($product['stock_mode'] ?? 'unmanaged'); ?>
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer; font-size: 0.9rem;">
              <input type="radio" name="stock_mode" value="unmanaged" <?= ($stockMode === 'unmanaged') ? 'checked' : '' ?> onchange="toggleStockQuantity(false)">
              <div>
                <strong>Non-Numerik (Rekomendasi Toko Fisik)</strong>
                <div style="font-size: 0.8rem; color: var(--text-muted);">Hanya tentukan ketersediaan (Tersedia / Habis) tanpa menghitung angka stok.</div>
              </div>
            </label>

            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer; font-size: 0.9rem;">
              <input type="radio" name="stock_mode" value="managed" <?= ($stockMode === 'managed') ? 'checked' : '' ?> onchange="toggleStockQuantity(true)">
              <div>
                <strong>Numerik (Kelola Jumlah Stok)</strong>
                <div style="font-size: 0.8rem; color: var(--text-muted);">Masukkan angka kuantitas stok yang tersedia di toko.</div>
              </div>
            </label>
          </div>
        </div>

        <!-- Jumlah Stok Numerik (Toggled) -->
        <div class="form-group" id="stock_quantity_container" style="display: <?= ($stockMode === 'managed') ? 'block' : 'none' ?>; margin-bottom: 1.25rem;">
          <label for="prod_stock_qty" class="form-label">Jumlah Angka Stok</label>
          <input type="number" min="0" name="stock_quantity" id="prod_stock_qty" class="form-control" 
                 value="<?= e($_POST['stock_quantity'] ?? ($product['stock_quantity'] ?? 0)) ?>">
        </div>

        <!-- Status Ketersediaan -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="prod_avail" class="form-label">Status Ketersediaan</label>
          <?php $avail = $_POST['availability_status'] ?? ($product['availability_status'] ?? 'available'); ?>
          <select name="availability_status" id="prod_avail" class="form-select">
            <option value="available" <?= ($avail === 'available') ? 'selected' : '' ?>>✓ Tersedia untuk Dipesan</option>
            <option value="out_of_stock" <?= ($avail === 'out_of_stock') ? 'selected' : '' ?>>✕ Stok Habis</option>
          </select>
        </div>

        <!-- Status Tampil Aktif -->
        <div class="form-group">
          <?php $isActive = isset($_POST['is_active']) ? (int)$_POST['is_active'] : ($product['is_active'] ?? 1); ?>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.95rem;">
            <input type="checkbox" name="is_active" value="1" <?= $isActive ? 'checked' : '' ?>>
            <span><strong>Tampilkan Produk di Katalog Publik</strong></span>
          </label>
        </div>
      </div>

      <!-- Foto Produk -->
      <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem;">
          Foto Produk
        </h3>

        <?php if (!empty($product['image_path'])): ?>
          <div style="margin-bottom: 12px; text-align: center;">
            <img src="<?= upload_url($product['image_path'], 'default-product.svg') ?>" alt="Foto Produk" 
                 style="width: 140px; height: 140px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border-color);">
          </div>
        <?php endif; ?>

        <div class="form-group">
          <label class="form-label" for="prod_image">Unggah Foto (JPG, PNG, WebP Max 3MB)</label>
          <input type="file" name="image" id="prod_image" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-lg btn-block" style="font-weight: 700;">
        <?= $isEdit ? 'Simpan Perubahan Produk' : 'Terbitkan Produk ke Toko' ?> &rarr;
      </button>
    </div>
  </div>
</form>

<script>
function toggleStockQuantity(isManaged) {
  const container = document.getElementById('stock_quantity_container');
  container.style.display = isManaged ? 'block' : 'none';
}
</script>

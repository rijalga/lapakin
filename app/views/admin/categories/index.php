<?php
/**
 * Lapakin.com - Kelola Kategori Usaha (Admin)
 */

$pageTitle = 'Kelola Kategori Usaha Toko';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
  <div>
    <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">Kategori Usaha</h1>
    <p style="color: var(--text-muted); font-size: 0.95rem;">
      Atur jenis-jenis usaha toko lokal (Kelontong, Kuliner, Fashion, Elektronik, Bangunan, dll).
    </p>
  </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 2rem; align-items: flex-start;">
  <!-- Add New Category Form -->
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
    <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem;">
      Tambah Kategori Baru
    </h3>

    <form action="<?= url('admin/categories/save') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="cat_name" class="form-label">Nama Kategori Usaha <span style="color:#ef4444;">*</span></label>
        <input type="text" name="name" id="cat_name" class="form-control" placeholder="Contoh: Toko Buku & Alat Tulis" required>
      </div>

      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="cat_desc" class="form-label">Deskripsi Singkat</label>
        <textarea name="description" id="cat_desc" rows="2" class="form-control" placeholder="Keterangan kategori usaha..."></textarea>
      </div>

      <div class="form-group" style="margin-bottom: 1.5rem;">
        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.9rem;">
          <input type="checkbox" name="is_popular" value="1" checked>
          <span><strong>Tampilkan di Kategori Populer Beranda</strong></span>
        </label>
      </div>

      <button type="submit" class="btn btn-primary btn-block">
        + Simpan Kategori
      </button>
    </form>
  </div>

  <!-- Categories Table -->
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
    <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem;">
      Daftar Kategori Usaha (<?= count($categories) ?>)
    </h3>

    <div style="overflow-x: auto;">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Nama Kategori</th>
            <th>Slug</th>
            <th>Populer</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $cat): ?>
            <tr>
              <td>
                <div style="font-weight: 700; color: #0f172a;"><?= e($cat['name']) ?></div>
                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= e($cat['description'] ?: '-') ?></div>
              </td>
              <td><code><?= e($cat['slug']) ?></code></td>
              <td>
                <?= $cat['is_popular'] ? '<span class="badge badge-success">Ya</span>' : '<span class="badge badge-secondary">Tidak</span>' ?>
              </td>
              <td style="text-align: right;">
                <form action="<?= url('admin/categories/' . $cat['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Hapus kategori ini?');" style="display: inline-block;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger" style="padding: 2px 8px; font-size: 0.75rem;">
                    Hapus
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

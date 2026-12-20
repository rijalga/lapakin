<?php
/**
 * Lapakin.com - Galeri Foto Toko (Owner)
 */

$pageTitle = 'Galeri Foto Toko Fisik';
?>

<div style="margin-bottom: 2rem;">
  <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">Galeri Foto Toko</h1>
  <p style="color: var(--text-muted); font-size: 0.95rem;">
    Unggah foto tampak depan toko fisik, rak barang, atau suasana tempat usaha agar lebih meyakinkan calon pembeli.
  </p>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: flex-start;">
  <!-- Upload Box -->
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
    <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem;">
      Unggah Foto Baru
    </h3>

    <form action="<?= url('owner/photos/upload') ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="photo_file" class="form-label">Pilih File Foto (JPG, PNG, WebP Max 3MB) <span style="color:#ef4444;">*</span></label>
        <input type="file" name="photo" id="photo_file" class="form-control" accept="image/jpeg,image/png,image/webp" required>
      </div>

      <div class="form-group" style="margin-bottom: 1.5rem;">
        <label for="photo_caption" class="form-label">Keterangan / Kepsyen Foto (Opsional)</label>
        <input type="text" name="caption" id="photo_caption" class="form-control" 
               placeholder="Contoh: Tampak depan toko, etalase utama...">
      </div>

      <button type="submit" class="btn btn-primary btn-block">
        + Unggah Foto ke Galeri
      </button>
    </form>
  </div>

  <!-- Photos Grid -->
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
    <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem;">
      Koleksi Foto Toko (<?= count($photos) ?>)
    </h3>

    <?php if (empty($photos)): ?>
      <div class="empty-state">
        <div class="empty-state-icon">📷</div>
        <h3 class="empty-state-title">Belum Ada Foto Toko</h3>
        <p class="empty-state-desc">Unggah foto suasana toko fisik Anda menggunakan formulir di sebelah kiri.</p>
      </div>
    <?php else: ?>
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
        <?php foreach ($photos as $ph): ?>
          <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden; display: flex; flex-direction: column;">
            <div style="aspect-ratio: 4/3; overflow: hidden; background: #e2e8f0;">
              <img src="<?= upload_url($ph['image_path']) ?>" alt="<?= e($ph['caption'] ?? 'Foto Toko') ?>" 
                   style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div style="padding: 8px 10px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
              <div style="font-size: 0.8rem; color: #475569; margin-bottom: 6px;">
                <?= e($ph['caption'] ?: 'Tanpa keterangan') ?>
              </div>

              <form action="<?= url('owner/photos/' . $ph['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Hapus foto ini dari galeri?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-danger btn-block" style="padding: 2px 6px; font-size: 0.75rem;">
                  Hapus
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

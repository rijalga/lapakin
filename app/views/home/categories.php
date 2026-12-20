<?php
/**
 * Lapakin.com - Daftar Kategori Usaha
 */

$pageTitle = 'Kategori Usaha & Bisnis Lokal';
?>

<div class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
  <div style="margin-bottom: 2rem; text-align: center; max-width: 700px; margin-left: auto; margin-right: auto;">
    <h1 style="font-size: 2.2rem; font-weight: 800; color: #0f172a; margin-bottom: 0.5rem;">
      Kategori Usaha Lokal
    </h1>
    <p style="color: var(--text-muted); font-size: 1.05rem;">
      Pilih kategori usaha di bawah ini untuk melihat daftar toko dan produk yang tersedia di sekitar Anda.
    </p>
  </div>

  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
    <?php foreach ($categories as $cat): ?>
      <a href="<?= url('toko?category_id=' . $cat['id']) ?>" 
         style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 1.5rem; display: flex; gap: 1rem; align-items: flex-start; transition: all 0.2s; box-shadow: var(--shadow-sm);"
         onmouseover="this.style.borderColor='var(--primary)'; this.style.transform='translateY(-3px)'; this.style.boxShadow='var(--shadow-md)';"
         onmouseout="this.style.borderColor='var(--border-color)'; this.style.transform='none'; this.style.boxShadow='var(--shadow-sm)';">
        <div style="width: 50px; height: 50px; border-radius: var(--radius-md); background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">
          🏪
        </div>
        <div>
          <h3 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 4px;">
            <?= e($cat['name']) ?>
          </h3>
          <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.4;">
            <?= e($cat['description'] ?: 'Kumpulan toko dan UMKM di kategori ' . $cat['name']) ?>
          </p>
          <div style="font-size: 0.8rem; font-weight: 600; color: var(--primary); margin-top: 8px;">
            Lihat Toko &rarr;
          </div>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</div>

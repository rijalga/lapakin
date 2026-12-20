<?php
/**
 * Lapakin.com - Daftar Seluruh Toko (Admin)
 */

$pageTitle = 'Moderasi & Verifikasi Seluruh Toko';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
  <div>
    <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">Moderasi & Verifikasi Toko</h1>
    <p style="color: var(--text-muted); font-size: 0.95rem;">
      Kelola status keaktifan toko, audit alamat bertingkat, dan berikan verifikasi toko.
    </p>
  </div>
</div>

<div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.5rem; box-shadow: var(--shadow-sm);">
  <!-- Filter Row -->
  <form action="<?= url('admin/stores') ?>" method="GET" style="margin-bottom: 1.5rem;">
    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
      <div class="form-group">
        <label class="form-label" for="adm_kw">Pencarian Toko atau Pemilik</label>
        <input type="text" name="keyword" id="adm_kw" class="form-control" placeholder="Nama toko, email, atau nama pemilik..." 
               value="<?= e($_GET['keyword'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label class="form-label" for="adm_ver">Status Verifikasi</label>
        <select name="verification_status" id="adm_ver" class="form-select">
          <option value="">-- Semua Status Verifikasi --</option>
          <option value="verified" <?= (($_GET['verification_status'] ?? '') === 'verified') ? 'selected' : '' ?>>Terverifikasi</option>
          <option value="pending" <?= (($_GET['verification_status'] ?? '') === 'pending') ? 'selected' : '' ?>>Menunggu Verifikasi</option>
          <option value="unverified" <?= (($_GET['verification_status'] ?? '') === 'unverified') ? 'selected' : '' ?>>Belum Terverifikasi</option>
          <option value="rejected" <?= (($_GET['verification_status'] ?? '') === 'rejected') ? 'selected' : '' ?>>Ditolak</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label" for="adm_stat">Status Toko</label>
        <select name="status" id="adm_stat" class="form-select">
          <option value="">-- Semua Status Aktif --</option>
          <option value="active" <?= (($_GET['status'] ?? '') === 'active') ? 'selected' : '' ?>>Aktif (Tampil)</option>
          <option value="inactive" <?= (($_GET['status'] ?? '') === 'inactive') ? 'selected' : '' ?>>Non-Aktif</option>
          <option value="suspended" <?= (($_GET['status'] ?? '') === 'suspended') ? 'selected' : '' ?>>Ditangguhkan (Suspended)</option>
        </select>
      </div>
    </div>

    <!-- Region Filters -->
    <div class="search-form-grid" style="margin-bottom: 1rem;">
      <div class="form-group">
        <label class="form-label" for="adm_prov">Filter Provinsi</label>
        <select name="province_id" id="adm_prov" class="form-select">
          <option value="">-- Semua Provinsi --</option>
          <?php foreach ($provinces as $p): ?>
            <option value="<?= e($p['id']) ?>" <?= (($_GET['province_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
              <?= e($p['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label" for="adm_reg">Filter Kab/Kota</label>
        <select name="regency_id" id="adm_reg" class="form-select" disabled>
          <option value="">-- Pilih Kab/Kota --</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label" for="adm_dist">Filter Kecamatan</label>
        <select name="district_id" id="adm_dist" class="form-select" disabled>
          <option value="">-- Pilih Kecamatan --</option>
        </select>
      </div>

      <div style="display: flex; align-items: flex-end; gap: 8px;">
        <button type="submit" class="btn btn-primary" style="flex: 1;">Filter</button>
        <a href="<?= url('admin/stores') ?>" class="btn btn-secondary">Reset</a>
      </div>
    </div>
  </form>

  <!-- Table -->
  <?php if (empty($stores)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">🏬</div>
      <h3 class="empty-state-title">Tidak Ada Toko yang Ditemukan</h3>
      <p class="empty-state-desc">Sesuaikan kriteria filter di atas.</p>
    </div>
  <?php else: ?>
    <div style="overflow-x: auto;">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Toko & Slug</th>
            <th>Pemilik Akun</th>
            <th>Wilayah Administratif</th>
            <th>No. WhatsApp</th>
            <th>Katalog</th>
            <th>Verifikasi</th>
            <th>Status Toko</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($stores as $s): ?>
            <tr>
              <td>
                <div style="font-weight: 700; color: #0f172a;"><?= e($s['name']) ?></div>
                <a href="<?= url('toko/' . $s['slug']) ?>" target="_blank" style="font-size: 0.8rem;">
                  <?= e($s['slug']) ?> &nearr;
                </a>
              </td>
              <td>
                <div style="font-weight: 600; font-size: 0.9rem;"><?= e($s['owner_name']) ?></div>
                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= e($s['owner_email']) ?></div>
              </td>
              <td style="font-size: 0.85rem;">
                Kec. <?= e($s['district_name']) ?><br>
                <span style="color: var(--text-muted);"><?= e($s['regency_name']) ?>, <?= e($s['province_name']) ?></span>
              </td>
              <td><?= format_phone($s['phone']) ?></td>
              <td>
                <span style="font-weight: 600;"><?= (int)$s['total_products'] ?></span> prod / 
                <span style="color: var(--text-muted);"><?= (int)$s['total_orders'] ?> order</span>
              </td>
              <td>
                <?php $vLabel = get_verification_status_label($s['verification_status'] ?? 'unverified'); ?>
                <span class="badge <?= $vLabel['class'] ?>"><?= $vLabel['text'] ?></span>
              </td>
              <td>
                <?php if ($s['status'] === 'active'): ?>
                  <span class="badge badge-success">Aktif</span>
                <?php elseif ($s['status'] === 'suspended'): ?>
                  <span class="badge badge-danger">Ditangguhkan</span>
                <?php else: ?>
                  <span class="badge badge-secondary">Nonaktif</span>
                <?php endif; ?>
              </td>
              <td style="text-align: right; white-space: nowrap;">
                <a href="<?= url('admin/stores/' . $s['id'] . '/verify') ?>" class="btn btn-sm btn-primary">
                  Tinjau & Verifikasi &rarr;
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
            <a href="<?= url('admin/stores?page=' . $i) ?>" class="page-link"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    <?php endif; ?>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  window.initRegionSelector({
    provinceId: 'adm_prov',
    regencyId: 'adm_reg',
    districtId: 'adm_dist',
    selectedProvince: '<?= e($_GET['province_id'] ?? '') ?>',
    selectedRegency: '<?= e($_GET['regency_id'] ?? '') ?>',
    selectedDistrict: '<?= e($_GET['district_id'] ?? '') ?>',
    apiBase: '<?= url('api/regions.php') ?>'
  });
});
</script>

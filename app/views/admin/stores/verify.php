<?php
/**
 * Lapakin.com - Tinjau & Verifikasi Toko (Admin)
 */

$pageTitle = 'Pemeriksaan Verifikasi Toko — ' . $store['name'];
$currentVer = $store['verification_status'] ?? 'unverified';
?>

<div style="margin-bottom: 2rem;">
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">
    <a href="<?= url('admin/stores') ?>">&larr; Kembali ke Daftar Toko</a>
  </div>
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
      <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">
        Audit & Verifikasi Toko: <?= e($store['name']) ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 0.95rem;">
        Periksa validitas data toko offline, kesesuaian wilayah bertingkat, dan nomor WhatsApp.
      </p>
    </div>

    <div>
      <a href="<?= url('toko/' . $store['slug']) ?>" target="_blank" class="btn btn-secondary btn-sm">
        Buka Halaman Publik &nearr;
      </a>
    </div>
  </div>
</div>

<div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 2rem; align-items: flex-start;">
  <!-- Left Column: Store Profile & Address Audit Details -->
  <div>
    <!-- Store Details Box -->
    <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; margin-bottom: 1.5rem; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
        1. Rincian Toko & Pemilik
      </h3>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
        <div>
          <span style="font-size: 0.8rem; color: var(--text-muted);">Nama Toko:</span>
          <div style="font-weight: 700; font-size: 1.05rem;"><?= e($store['name']) ?></div>
          <div style="font-size: 0.85rem; color: var(--primary);">Slug: <?= e($store['slug']) ?></div>
        </div>
        <div>
          <span style="font-size: 0.8rem; color: var(--text-muted);">Pemilik Akun:</span>
          <div style="font-weight: 600;"><?= e($store['owner_name']) ?></div>
          <div style="font-size: 0.85rem; color: var(--text-muted);"><?= e($store['owner_email']) ?></div>
        </div>
      </div>

      <div style="margin-bottom: 1rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted);">Nomor WhatsApp Toko:</span>
        <div style="display: flex; align-items: center; gap: 10px; margin-top: 2px;">
          <strong style="font-size: 1.1rem;"><?= format_phone($store['phone']) ?></strong>
          <a href="https://wa.me/<?= clean_phone_wa($store['phone']) ?>" target="_blank" class="btn btn-wa btn-sm">
            Tes WhatsApp Toko &nearr;
          </a>
        </div>
      </div>

      <div style="margin-bottom: 1rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted);">Deskripsi Toko:</span>
        <div style="font-size: 0.95rem; color: #334155; line-height: 1.5; background: #f8fafc; padding: 10px; border-radius: 6px; margin-top: 4px;">
          <?= nl2br(e($store['description'] ?: 'Tidak ada deskripsi.')) ?>
        </div>
      </div>

      <div>
        <span style="font-size: 0.8rem; color: var(--text-muted);">Jam Operasional:</span>
        <div style="font-size: 0.9rem; color: #334155; white-space: pre-line; margin-top: 2px;">
          <?= !empty($store['opening_hours']) ? e($store['opening_hours']) : '-' ?>
        </div>
      </div>
    </div>

    <!-- Multi-level Address Audit Box -->
    <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; margin-bottom: 1.5rem; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
        2. Audit Alamat Bertingkat
      </h3>

      <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1rem;">
        <div style="background: #f8fafc; padding: 10px; border-radius: 6px;">
          <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Provinsi</span>
          <div style="font-weight: 700; color: #0f172a;"><?= e($store['province_name']) ?></div>
          <span style="font-size: 0.75rem; color: #94a3b8;">ID: <?= e($store['province_id']) ?></span>
        </div>

        <div style="background: #f8fafc; padding: 10px; border-radius: 6px;">
          <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Kabupaten / Kota</span>
          <div style="font-weight: 700; color: #0f172a;"><?= e($store['regency_name']) ?></div>
          <span style="font-size: 0.75rem; color: #94a3b8;">ID: <?= e($store['regency_id']) ?></span>
        </div>

        <div style="background: #f8fafc; padding: 10px; border-radius: 6px;">
          <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Kecamatan</span>
          <div style="font-weight: 700; color: #0f172a;"><?= e($store['district_name']) ?></div>
          <span style="font-size: 0.75rem; color: #94a3b8;">ID: <?= e($store['district_id']) ?></span>
        </div>

        <div style="background: #f8fafc; padding: 10px; border-radius: 6px;">
          <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Kelurahan / Desa</span>
          <div style="font-weight: 700; color: #0f172a;"><?= e($store['village_name'] ?: '-') ?></div>
          <span style="font-size: 0.75rem; color: #94a3b8;">Kode Pos: <?= e($store['postal_code'] ?: '-') ?></span>
        </div>
      </div>

      <div style="margin-bottom: 1rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted);">Alamat Detail Toko:</span>
        <div style="font-size: 0.95rem; font-weight: 600; color: #0f172a; margin-top: 4px; line-height: 1.5;">
          <?= e($store['address_detail']) ?>
        </div>
      </div>

      <?php if (!empty($store['latitude']) && !empty($store['longitude'])): ?>
        <div style="font-size: 0.85rem; color: var(--text-muted);">
          📍 Koordinat: <?= $store['latitude'] ?>, <?= $store['longitude'] ?>
          <a href="https://www.google.com/maps/search/?api=1&query=<?= $store['latitude'] ?>,<?= $store['longitude'] ?>" target="_blank" style="margin-left: 8px;">
            Cek di Google Maps &nearr;
          </a>
        </div>
      <?php endif; ?>
    </div>

    <!-- Verification Audit History Log -->
    <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.75rem;">
        Riwayat Catatan Audit & Verifikasi
      </h3>

      <?php if (empty($verificationHistory)): ?>
        <div style="color: var(--text-muted); font-size: 0.9rem;">Belum ada riwayat audit sebelumnya.</div>
      <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
          <?php foreach ($verificationHistory as $vh): ?>
            <div style="padding: 10px 14px; background: #f8fafc; border-radius: 8px; border-left: 4px solid var(--primary);">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                <?php $vl = get_verification_status_label($vh['status']); ?>
                <span class="badge <?= $vl['class'] ?>"><?= $vl['text'] ?></span>
                <span style="font-size: 0.8rem; color: var(--text-muted);"><?= format_date($vh['created_at']) ?></span>
              </div>
              <p style="font-size: 0.85rem; color: #334155; margin: 4px 0;">
                <?= e($vh['notes'] ?: 'Tidak ada catatan.') ?>
              </p>
              <div style="font-size: 0.75rem; color: var(--text-muted);">
                Auditor / Peninjau: <strong><?= e($vh['reviewer_name'] ?: 'Sistem Lapakin') ?></strong>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Right Column: Verification Action Form -->
  <div>
    <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-md); position: sticky; top: 80px;">
      <h3 style="font-size: 1.2rem; font-weight: 800; color: #0f172a; margin-bottom: 1rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 0.5rem;">
        Tindakan Verifikasi
      </h3>

      <div style="margin-bottom: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted);">Status Saat Ini:</span>
        <div style="margin-top: 4px;">
          <?php $curLabel = get_verification_status_label($currentVer); ?>
          <span class="badge <?= $curLabel['class'] ?>" style="font-size: 0.9rem; padding: 5px 12px;">
            <?= $curLabel['text'] ?>
          </span>
        </div>
      </div>

      <form action="<?= url('admin/stores/' . $store['id'] . '/verify/process') ?>" method="POST">
        <?= csrf_field() ?>

        <!-- Status Verifikasi -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="ver_status" class="form-label">Keputusan Verifikasi <span style="color:#ef4444;">*</span></label>
          <select name="status" id="ver_status" class="form-select" required>
            <option value="verified" <?= ($currentVer === 'verified') ? 'selected' : '' ?>>
              ✓ Terverifikasi (Telah lolos audit alamat & kontak)
            </option>
            <option value="pending" <?= ($currentVer === 'pending') ? 'selected' : '' ?>>
              ⏳ Menunggu Verifikasi (Butuh konfirmasi tambahan)
            </option>
            <option value="rejected" <?= ($currentVer === 'rejected') ? 'selected' : '' ?>>
              ✕ Tolak Verifikasi (Data tidak valid / fiktif)
            </option>
            <option value="unverified" <?= ($currentVer === 'unverified') ? 'selected' : '' ?>>
              ○ Belum Terverifikasi
            </option>
          </select>
        </div>

        <!-- Status Keaktifan Toko -->
        <div class="form-group" style="margin-bottom: 1.25rem;">
          <label for="store_active_status" class="form-label">Status Keaktifan Toko di Direktori</label>
          <select name="store_status" id="store_active_status" class="form-select">
            <option value="active" <?= ($store['status'] === 'active') ? 'selected' : '' ?>>Aktif (Toko Tampil Publik)</option>
            <option value="inactive" <?= ($store['status'] === 'inactive') ? 'selected' : '' ?>>Nonaktif</option>
            <option value="suspended" <?= ($store['status'] === 'suspended') ? 'selected' : '' ?>>Tangguhkan / Blokir (Suspended)</option>
          </select>
        </div>

        <!-- Catatan Audit -->
        <div class="form-group" style="margin-bottom: 1.5rem;">
          <label for="ver_notes" class="form-label">Catatan Auditor / Alasan Keputusan <span style="color:#ef4444;">*</span></label>
          <textarea name="notes" id="ver_notes" rows="4" class="form-control" required 
                    placeholder="Contoh: Nomor WhatsApp telah dihubungi dan aktif. Lokasi toko sesuai di Panakkukang Makassar."><?= ($currentVer === 'verified') ? 'Data alamat dan nomor WhatsApp toko valid.' : '' ?></textarea>
          <span style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
            Catatan ini akan tersimpan permanen di histori audit verifikasi platform.
          </span>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg" style="font-weight: 700;">
          Simpan Keputusan Verifikasi &rarr;
        </button>
      </form>
    </div>
  </div>
</div>

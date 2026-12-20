<?php
/**
 * Lapakin.com - Daftar Pengguna (Admin)
 */

$pageTitle = 'Kelola Pengguna Sistem';
?>

<div style="margin-bottom: 2rem;">
  <h1 style="font-size: 1.85rem; font-weight: 800; color: #0f172a;">Kelola Akun Pengguna</h1>
  <p style="color: var(--text-muted); font-size: 0.95rem;">
    Daftar akun pemilik toko dan administrator yang terdaftar di Lapakin.com.
  </p>
</div>

<div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 1.75rem; box-shadow: var(--shadow-sm);">
  <div style="overflow-x: auto;">
    <table class="cart-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Lengkap</th>
          <th>Email</th>
          <th>Nomor Telepon / WA</th>
          <th>Peran (Role)</th>
          <th>Tanggal Daftar</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td>#<?= $u['id'] ?></td>
            <td style="font-weight: 700; color: #0f172a;"><?= e($u['name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= format_phone($u['phone']) ?></td>
            <td>
              <?php if ($u['role'] === 'admin'): ?>
                <span class="badge badge-danger">Administrator</span>
              <?php else: ?>
                <span class="badge badge-info">Pemilik Toko (Owner)</span>
              <?php endif; ?>
            </td>
            <td style="font-size: 0.85rem; color: var(--text-muted);"><?= format_date($u['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

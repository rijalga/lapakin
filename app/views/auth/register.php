<?php
/**
 * Lapakin.com - Registrasi Pemilik Toko
 */

$pageTitle = 'Daftarkan Toko Offline Gratis';
?>

<div class="container" style="padding-top: 3.5rem; padding-bottom: 5rem; max-width: 500px;">
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 2.5rem 2rem; box-shadow: var(--shadow-md);">
    <div style="text-align: center; margin-bottom: 2rem;">
      <a href="<?= url() ?>" class="brand-logo" style="justify-content: center; margin-bottom: 1rem;">
        <img src="<?= asset('images/logo.svg') ?>" alt="Lapakin.com" style="height: 38px;">
      </a>
      <h1 style="font-size: 1.5rem; font-weight: 800; color: #0f172a;">Daftarkan Toko Gratis</h1>
      <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
        Bawa tokomu online, tampilkan katalog, dan terima pesanan via WhatsApp
      </p>
    </div>

    <form action="<?= url('register') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="reg_name" class="form-label">Nama Lengkap Pemilik Toko <span style="color:#ef4444;">*</span></label>
        <input type="text" name="name" id="reg_name" class="form-control" 
               placeholder="Contoh: Budi Santoso" required 
               value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name">
      </div>

      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="reg_email" class="form-label">Alamat Email <span style="color:#ef4444;">*</span></label>
        <input type="email" name="email" id="reg_email" class="form-control" 
               placeholder="nama@email.com" required 
               value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email">
      </div>

      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="reg_phone" class="form-label">Nomor WhatsApp Aktif <span style="color:#ef4444;">*</span></label>
        <input type="tel" name="phone" id="reg_phone" class="form-control" 
               placeholder="Contoh: 081298765432" required 
               value="<?= e($_POST['phone'] ?? '') ?>">
        <span style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
          Pesanan pembeli akan diteruskan langsung ke nomor WhatsApp ini.
        </span>
      </div>

      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="reg_password" class="form-label">Kata Sandi (Minimal 6 Karakter) <span style="color:#ef4444;">*</span></label>
        <input type="password" name="password" id="reg_password" class="form-control" 
               placeholder="Buat kata sandi aman..." required autocomplete="new-password">
      </div>

      <div class="form-group" style="margin-bottom: 1.75rem;">
        <label for="reg_password_confirm" class="form-label">Konfirmasi Kata Sandi <span style="color:#ef4444;">*</span></label>
        <input type="password" name="password_confirm" id="reg_password_confirm" class="form-control" 
               placeholder="Ulangi kata sandi..." required autocomplete="new-password">
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg" style="font-weight: 700;">
        Daftar & Buat Toko Sekarang &rarr;
      </button>
    </form>

    <div style="text-align: center; margin-top: 1.75rem; font-size: 0.9rem; color: var(--text-muted);">
      Sudah memiliki akun? <br>
      <a href="<?= url('login') ?>" style="font-weight: 700; color: var(--primary);">
        Masuk ke Akun Anda &rarr;
      </a>
    </div>
  </div>
</div>

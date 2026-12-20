<?php
/**
 * Lapakin.com - Halaman Masuk (Login)
 */

$pageTitle = 'Masuk ke Akun Lapakin.com';
?>

<div class="container" style="padding-top: 3.5rem; padding-bottom: 5rem; max-width: 460px;">
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 2.5rem 2rem; box-shadow: var(--shadow-md);">
    <div style="text-align: center; margin-bottom: 2rem;">
      <a href="<?= url() ?>" class="brand-logo" style="justify-content: center; margin-bottom: 1rem;">
        <img src="<?= asset('images/logo.svg') ?>" alt="Lapakin.com" style="height: 38px;">
      </a>
      <h1 style="font-size: 1.5rem; font-weight: 800; color: #0f172a;">Masuk ke Akun Anda</h1>
      <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
        Kelola profil toko, produk, dan pesanan WhatsApp Anda
      </p>
    </div>

    <form action="<?= url('login') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label for="login_email" class="form-label">Alamat Email</label>
        <input type="email" name="email" id="login_email" class="form-control" 
               placeholder="nama@email.com" required 
               value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email">
      </div>

      <div class="form-group" style="margin-bottom: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <label for="login_password" class="form-label">Kata Sandi</label>
        </div>
        <input type="password" name="password" id="login_password" class="form-control" 
               placeholder="Masukkan kata sandi..." required autocomplete="current-password">
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg" style="font-weight: 700;">
        Masuk Sekarang &rarr;
      </button>
    </form>

    <!-- Quick Demo Accounts Box -->
    <div style="margin-top: 2rem; padding: 1rem; background: #f8fafc; border-radius: var(--radius-md); border: 1px dashed #cbd5e1; font-size: 0.85rem; color: #475569;">
      <div style="font-weight: 700; color: #0f172a; margin-bottom: 6px;">Akun Demo untuk Pengujian:</div>
      <div style="margin-bottom: 4px;">
        <strong>Admin:</strong> <code>admin@lapakin.com</code> / <code>admin123</code>
      </div>
      <div>
        <strong>Pemilik Toko:</strong> <code>budi@sembakomaju.com</code> / <code>owner123</code>
      </div>
    </div>

    <div style="text-align: center; margin-top: 1.75rem; font-size: 0.9rem; color: var(--text-muted);">
      Belum memiliki toko di Lapakin? <br>
      <a href="<?= url('register') ?>" style="font-weight: 700; color: var(--primary);">
        Daftarkan Toko Gratis Sekarang &rarr;
      </a>
    </div>
  </div>
</div>

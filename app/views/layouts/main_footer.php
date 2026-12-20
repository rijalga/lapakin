  <!-- Public Main Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <!-- Col 1: Brand & Slogan -->
        <div class="footer-brand">
          <a href="<?= url() ?>" class="brand-logo">
            <img src="<?= asset('images/logo.svg') ?>" alt="Lapakin.com">
          </a>
          <p>
            <strong>Lapakin.com</strong> — Direktori toko offline lokal, katalog produk, keranjang belanja, dan pemesanan praktis via WhatsApp untuk UMKM Indonesia.
          </p>
          <div style="margin-top: 1rem; color: var(--text-muted); font-size: 0.85rem;">
            <em>“Temukan Tokonya, Pilih Barangnya, Pesan via WhatsApp.”</em>
          </div>
        </div>

        <!-- Col 2: Jelajahi -->
        <div class="footer-col">
          <h4>Jelajahi</h4>
          <ul>
            <li><a href="<?= url('toko') ?>">Semua Toko</a></li>
            <li><a href="<?= url('kategori') ?>">Kategori Usaha</a></li>
            <li><a href="<?= url('cart') ?>">Keranjang Belanja</a></li>
            <li><a href="<?= url('toko?verification_status=verified') ?>">Toko Terverifikasi</a></li>
          </ul>
        </div>

        <!-- Col 3: Untuk Penjual -->
        <div class="footer-col">
          <h4>Untuk Penjual</h4>
          <ul>
            <li><a href="<?= url('register') ?>">Daftarkan Toko Gratis</a></li>
            <li><a href="<?= url('login') ?>">Masuk ke Dashboard Toko</a></li>
            <li><a href="<?= url('owner/products') ?>">Kelola Katalog Produk</a></li>
            <li><a href="<?= url('owner/orders') ?>">Pesanan WhatsApp Masuk</a></li>
          </ul>
        </div>

        <!-- Col 4: Bantuan & Keamanan -->
        <div class="footer-col">
          <h4>Lapakin</h4>
          <ul>
            <li><a href="<?= url('tentang') ?>">Tentang Kami</a></li>
            <li><a href="<?= url('panduan') ?>">Panduan Pemesanan WA</a></li>
            <li><a href="<?= url('kebijakan-privasi') ?>">Kebijakan Privasi</a></li>
            <li><a href="<?= url('syarat-ketentuan') ?>">Syarat & Ketentuan</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div>
          &copy; <?= date('Y') ?> <strong>Lapakin.com</strong>. Hak cipta dilindungi undang-undang.
        </div>
        <div>
          Dibuat dengan bangga untuk memajukan UMKM Indonesia.
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="<?= asset('js/regions.js') ?>"></script>
  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>

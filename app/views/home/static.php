<?php
/**
 * Lapakin.com - Static Information Pages
 */

$pageKey = $pageKey ?? 'tentang';

$titles = [
    'tentang'           => 'Tentang Lapakin.com',
    'panduan'           => 'Panduan Pemesanan via WhatsApp',
    'kebijakan-privasi' => 'Kebijakan Privasi',
    'syarat-ketentuan'  => 'Syarat & Ketentuan'
];

$pageTitle = $titles[$pageKey] ?? 'Informasi Platform';
?>

<div class="container" style="padding-top: 3rem; padding-bottom: 5rem; max-width: 800px;">
  <div style="background: #ffffff; border-radius: var(--radius-lg); border: 1px solid var(--border-color); padding: 2.5rem; box-shadow: var(--shadow-sm);">
    <h1 style="font-size: 2.2rem; font-weight: 800; color: #0f172a; margin-bottom: 1.5rem; border-bottom: 2px solid var(--border-color); padding-bottom: 1rem;">
      <?= e($pageTitle) ?>
    </h1>

    <?php if ($pageKey === 'tentang'): ?>
      <div style="line-height: 1.8; color: #334155; font-size: 1.05rem;">
        <p style="margin-bottom: 1rem;">
          <strong>Lapakin.com</strong> adalah platform digital inovatif yang dirancang khusus untuk menghubungkan masyarakat dengan toko fisik (offline) di wilayah sekitarnya.
        </p>
        <p style="margin-bottom: 1rem;">
          Banyak toko kelontong, sembako, pakaian, elektronik, bahan bangunan, kuliner, dan UMKM lokal memiliki produk berkualitas dengan harga bersaing, namun seringkali sulit ditemukan secara online oleh calon pembeli di lingkungan mereka sendiri.
        </p>
        <p style="margin-bottom: 1rem;">
          Slogan kami: <em>“Lapakin.com — Temukan Tokonya, Pilih Barangnya, Pesan via WhatsApp.”</em>
        </p>
        <p style="margin-bottom: 1rem;">
          Dengan Lapakin, pembeli tidak perlu membuat akun dan tidak dibebani biaya layanan yang mahal. Pembeli dapat memilih toko di kecamatannya, menyusun daftar belanja di keranjang, dan langsung meneruskan pesanan resmi ke WhatsApp pemilik toko.
        </p>
      </div>

    <?php elseif ($pageKey === 'panduan'): ?>
      <div style="line-height: 1.8; color: #334155; font-size: 1.05rem;">
        <h3 style="color: var(--primary); margin-bottom: 0.5rem;">Alur Pemesanan via WhatsApp di Lapakin.com:</h3>
        <ol style="padding-left: 1.5rem; margin-bottom: 1.5rem;">
          <li style="margin-bottom: 0.75rem;">
            <strong>Pilih Wilayah Anda:</strong> Buka beranda, pilih provinsi, kabupaten/kota, dan kecamatan Anda untuk menemukan toko offline terdekat.
          </li>
          <li style="margin-bottom: 0.75rem;">
            <strong>Pilih Toko & Masukkan Produk ke Keranjang:</strong> Lihat katalog produk toko yang Anda inginkan. Klik tombol "Tambah ke Keranjang" untuk setiap barang yang ingin Anda beli. <em>(Catatan: Satu keranjang belanja dikhususkan untuk satu toko agar pesanan akurat).</em>
          </li>
          <li style="margin-bottom: 0.75rem;">
            <strong>Periksa Keranjang & Checkout:</strong> Masukkan nama dan nomor kontak Anda, pilih metode pengambilan (ambil sendiri di toko atau diantar oleh toko jika tersedia).
          </li>
          <li style="margin-bottom: 0.75rem;">
            <strong>Sistem Menyimpan Pesanan & Membuka WhatsApp:</strong> Sistem mencatat pesanan Anda secara resmi di database dengan Nomor Pesanan unik, lalu membuka aplikasi WhatsApp penjual dengan pesan pemesanan yang rapi.
          </li>
          <li style="margin-bottom: 0.75rem;">
            <strong>Konfirmasi Langsung:</strong> Penjual akan memeriksa ketersediaan barang dan mengonfirmasi total pembayaran serta ongkos kirim jika diantar.
          </li>
        </ol>
      </div>

    <?php elseif ($pageKey === 'kebijakan-privasi'): ?>
      <div style="line-height: 1.8; color: #334155;">
        <p style="margin-bottom: 1rem;">
          Lapakin.com menghargai privasi setiap pengguna. Informasi yang Anda masukkan saat checkout (seperti nama, nomor telepon, dan alamat pengantaran) hanya digunakan untuk memproses pesanan dengan toko terkait dan tidak dijual kepada pihak ketiga mana pun.
        </p>
        <p style="margin-bottom: 1rem;">
          Izin lokasi GPS di browser bersifat opsional untuk membantu mengurutkan toko terdekat. Kami tidak melacak pergerakan lokasi pengguna secara terus-menerus.
        </p>
      </div>

    <?php else: ?>
      <div style="line-height: 1.8; color: #334155;">
        <p style="margin-bottom: 1rem;">
          Dengan menggunakan layanan Lapakin.com, Anda menyetujui ketentuan platform. Lapakin.com bertindak sebagai direktori dan penghubung katalog toko lokal. Kesepakatan transaksi jual beli, konfirmasi ketersediaan barang, dan pembayaran dilakukan secara langsung antara pembeli dan penjual melalui komunikasi WhatsApp.
        </p>
      </div>
    <?php endif; ?>
  </div>
</div>

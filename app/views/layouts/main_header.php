<?php
/**
 * Lapakin.com - Public Main Header Layout
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/security.php';
require_once __DIR__ . '/../../helpers/auth.php';
require_once __DIR__ . '/../../helpers/view.php';
require_once __DIR__ . '/../../models/Cart.php';

$pageTitle = $pageTitle ?? 'Temukan Toko Offline & Pesan via WhatsApp';
$cartDetails = Cart::getCartDetails();
$cartCount = $cartDetails['total_items_count'];
$user = auth_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
  <meta name="description" content="<?= e(APP_TAGLINE) ?>">
  
  <!-- Favicon & Stylesheet -->
  <link rel="icon" type="image/svg+xml" href="<?= asset('images/logo.svg') ?>">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">

  <script>
    window.LAPAKIN_BASE_URL = '<?= e(BASE_URL) ?>';
  </script>
</head>
<body>

  <!-- Site Header -->
  <header class="site-header">
    <div class="container">
      <div class="nav-wrapper">
        <!-- Brand Logo -->
        <a href="<?= url() ?>" class="brand-logo">
          <img src="<?= asset('images/logo.svg') ?>" alt="Lapakin.com Logo">
        </a>

        <!-- Navigation Links -->
        <ul class="nav-links">
          <li><a href="<?= url() ?>" class="nav-link <?= empty($_GET['route']) ? 'active' : '' ?>">Beranda</a></li>
          <li><a href="<?= url('toko') ?>" class="nav-link <?= (($_GET['route'] ?? '') === 'toko') ? 'active' : '' ?>">Jelajahi Toko</a></li>
          <li><a href="<?= url('kategori') ?>" class="nav-link <?= (($_GET['route'] ?? '') === 'kategori') ? 'active' : '' ?>">Kategori</a></li>
          <li><a href="<?= url('register') ?>" class="nav-link text-highlight" style="color: var(--primary); font-weight: 700;">Daftarkan Toko</a></li>
        </ul>

        <!-- Action Buttons -->
        <div class="nav-actions">
          <!-- Cart Link -->
          <a href="<?= url('cart') ?>" class="cart-btn-link" title="Keranjang Belanja">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
            <span class="cart-badge" style="<?= $cartCount > 0 ? '' : 'display:none;' ?>"><?= $cartCount ?></span>
          </a>

          <!-- User Auth Links -->
          <?php if ($user): ?>
            <?php if ($user['role'] === 'admin'): ?>
              <a href="<?= url('admin/dashboard') ?>" class="btn btn-sm btn-primary">Dashboard Admin</a>
            <?php else: ?>
              <a href="<?= url('owner/dashboard') ?>" class="btn btn-sm btn-primary">Dashboard Toko</a>
            <?php endif; ?>
          <?php else: ?>
            <a href="<?= url('login') ?>" class="btn btn-sm btn-secondary">Masuk</a>
            <a href="<?= url('register') ?>" class="btn btn-sm btn-primary">Buka Toko Gratis</a>
          <?php endif; ?>

          <!-- Mobile Toggle -->
          <button type="button" class="btn-mobile-menu" aria-label="Toggle Menu">
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="3" y1="12" x2="21" y2="12"></line>
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- Flash Alerts Container -->
  <div class="container" style="margin-top: 1rem;">
    <?= render_flashes() ?>
  </div>

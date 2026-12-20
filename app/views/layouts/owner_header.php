<?php
/**
 * Lapakin.com - Owner Dashboard Header Layout
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/security.php';
require_once __DIR__ . '/../../helpers/auth.php';
require_once __DIR__ . '/../../helpers/format.php';
require_once __DIR__ . '/../../helpers/view.php';
require_once __DIR__ . '/../../models/Store.php';

require_owner();
$user = auth_user();
$store = Store::findByUserId($user['id']);
$pageTitle = $pageTitle ?? 'Dashboard Pemilik Toko';
$currentRoute = $_GET['route'] ?? 'owner/dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — Lapakin.com</title>
  <link rel="icon" type="image/svg+xml" href="<?= asset('images/logo.svg') ?>">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <script>window.LAPAKIN_BASE_URL = '<?= e(BASE_URL) ?>';</script>
</head>
<body style="background: #f1f5f9;">

  <!-- Owner Header Bar -->
  <header class="site-header" style="background: #ffffff; border-bottom: 1px solid var(--border-color);">
    <div class="container" style="max-width: 100%;">
      <div class="nav-wrapper" style="height: 64px;">
        <div style="display: flex; align-items: center; gap: 1rem;">
          <a href="<?= url() ?>" class="brand-logo" title="Ke Beranda Lapakin">
            <img src="<?= asset('images/logo.svg') ?>" alt="Lapakin.com" style="height: 32px;">
          </a>
          <span style="background: #ecfdf5; color: #059669; font-weight: 700; font-size: 0.75rem; padding: 2px 8px; border-radius: 4px;">
            PORTAL PEMILIK TOKO
          </span>
        </div>

        <div style="display: flex; align-items: center; gap: 1rem;">
          <?php if ($store): ?>
            <a href="<?= url('toko/' . $store['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-primary" style="gap: 4px;">
              <span>Lihat Toko Publik</span>
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
            </a>
          <?php endif; ?>

          <span style="font-size: 0.9rem; font-weight: 600; color: var(--text-main);">
            <?= e($user['name']) ?>
          </span>

          <a href="<?= url('logout') ?>" class="btn btn-sm btn-secondary" onclick="return confirm('Yakin ingin keluar?');">
            Keluar
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- Dashboard Container with Sidebar -->
  <div class="dashboard-layout">
    <!-- Sidebar -->
    <aside class="dashboard-sidebar">
      <div style="padding-bottom: 1.25rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color);">
        <div style="font-weight: 700; color: #0f172a; font-size: 1.05rem;">
          <?= $store ? e($store['name']) : 'Belum Ada Toko' ?>
        </div>
        <?php if ($store): ?>
          <?php $verLabel = get_verification_status_label($store['verification_status'] ?? 'unverified'); ?>
          <div style="margin-top: 6px;">
            <span class="badge <?= $verLabel['class'] ?>"><?= $verLabel['text'] ?></span>
          </div>
        <?php else: ?>
          <a href="<?= url('owner/store/create') ?>" class="btn btn-sm btn-primary" style="margin-top: 8px;">Buat Toko Sekarang</a>
        <?php endif; ?>
      </div>

      <ul class="dashboard-menu">
        <li>
          <a href="<?= url('owner/dashboard') ?>" class="dashboard-menu-link <?= $currentRoute === 'owner/dashboard' ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            <span>Ringkasan</span>
          </a>
        </li>
        <li>
          <a href="<?= url('owner/store') ?>" class="dashboard-menu-link <?= str_starts_with($currentRoute, 'owner/store') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span>Profil & Alamat Toko</span>
          </a>
        </li>
        <li>
          <a href="<?= url('owner/products') ?>" class="dashboard-menu-link <?= str_starts_with($currentRoute, 'owner/products') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
            <span>Katalog Produk</span>
          </a>
        </li>
        <li>
          <a href="<?= url('owner/orders') ?>" class="dashboard-menu-link <?= str_starts_with($currentRoute, 'owner/orders') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <span>Pesanan Tercatat</span>
          </a>
        </li>
        <li>
          <a href="<?= url('owner/photos') ?>" class="dashboard-menu-link <?= str_starts_with($currentRoute, 'owner/photos') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
            <span>Galeri Foto Toko</span>
          </a>
        </li>
      </ul>
    </aside>

    <!-- Main Content Area -->
    <main class="dashboard-content">
      <div style="max-width: 1100px; margin: 0 auto;">
        <?= render_flashes() ?>

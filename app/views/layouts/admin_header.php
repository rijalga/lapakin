<?php
/**
 * Lapakin.com - Admin Dashboard Header Layout
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/security.php';
require_once __DIR__ . '/../../helpers/auth.php';
require_once __DIR__ . '/../../helpers/format.php';
require_once __DIR__ . '/../../helpers/view.php';

require_admin();
$user = auth_user();
$pageTitle = $pageTitle ?? 'Dashboard Administrator';
$currentRoute = $_GET['route'] ?? 'admin/dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — Admin Lapakin.com</title>
  <link rel="icon" type="image/svg+xml" href="<?= asset('images/logo.svg') ?>">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <script>window.LAPAKIN_BASE_URL = '<?= e(BASE_URL) ?>';</script>
</head>
<body style="background: #f8fafc;">

  <!-- Admin Header Bar -->
  <header class="site-header" style="background: #0f172a; border-bottom: 1px solid #1e293b;">
    <div class="container" style="max-width: 100%;">
      <div class="nav-wrapper" style="height: 64px;">
        <div style="display: flex; align-items: center; gap: 1rem;">
          <a href="<?= url() ?>" class="brand-logo" title="Ke Beranda Lapakin">
            <span style="color: #ffffff; font-weight: 800; font-size: 1.35rem;">Lapakin<span style="color: var(--accent);">.com</span></span>
          </a>
          <span style="background: #dc2626; color: #ffffff; font-weight: 700; font-size: 0.75rem; padding: 2px 8px; border-radius: 4px;">
            PANEL ADMINISTRATOR
          </span>
        </div>

        <div style="display: flex; align-items: center; gap: 1rem;">
          <a href="<?= url() ?>" target="_blank" class="btn btn-sm btn-secondary" style="background: #1e293b; color: #ffffff; border-color: #334155;">
            Lihat Website Publik &rarr;
          </a>
          <span style="font-size: 0.9rem; font-weight: 600; color: #e2e8f0;">
            <?= e($user['name']) ?>
          </span>
          <a href="<?= url('logout') ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin keluar dari panel admin?');">
            Keluar
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- Admin Dashboard Container with Sidebar -->
  <div class="dashboard-layout">
    <aside class="dashboard-sidebar" style="background: #ffffff;">
      <ul class="dashboard-menu">
        <li>
          <a href="<?= url('admin/dashboard') ?>" class="dashboard-menu-link <?= $currentRoute === 'admin/dashboard' ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            <span>Ringkasan Statistik</span>
          </a>
        </li>
        <li>
          <a href="<?= url('admin/stores') ?>" class="dashboard-menu-link <?= str_starts_with($currentRoute, 'admin/stores') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span>Verifikasi & Toko</span>
          </a>
        </li>
        <li>
          <a href="<?= url('admin/categories') ?>" class="dashboard-menu-link <?= str_starts_with($currentRoute, 'admin/categories') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
            <span>Kategori Usaha</span>
          </a>
        </li>
        <li>
          <a href="<?= url('admin/users') ?>" class="dashboard-menu-link <?= str_starts_with($currentRoute, 'admin/users') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span>Kelola Pengguna</span>
          </a>
        </li>
        <li>
          <a href="<?= url('admin/orders') ?>" class="dashboard-menu-link <?= str_starts_with($currentRoute, 'admin/orders') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
            <span>Seluruh Pesanan</span>
          </a>
        </li>
        <li>
          <a href="<?= url('admin/analytics') ?>" class="dashboard-menu-link <?= str_starts_with($currentRoute, 'admin/analytics') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            <span>Analitik BI &amp; Bundling</span>
          </a>
        </li>
      </ul>
    </aside>

    <main class="dashboard-content">
      <div style="max-width: 1200px; margin: 0 auto;">
        <?= render_flashes() ?>

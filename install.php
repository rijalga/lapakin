<?php
/**
 * Lapakin.com - One-Click Database Installer & Setup Wizard
 * Compatible with XAMPP, shared hosting, and PHP CLI
 */

define('INSTALL_ROOT', __DIR__);
require_once __DIR__ . '/app/config/config.php';

$isCli = (php_sapi_name() === 'cli');
$action = $_POST['action'] ?? ($isCli ? 'install' : '');
$message = '';
$isSuccess = false;

if ($action === 'install') {
    try {
        $host = $_POST['db_host'] ?? DB_HOST;
        $port = $_POST['db_port'] ?? DB_PORT;
        $name = $_POST['db_name'] ?? DB_NAME;
        $user = $_POST['db_user'] ?? DB_USER;
        $pass = $_POST['db_pass'] ?? DB_PASS;

        // 1. Connect to MySQL server without database name to ensure DB exists
        $pdoServer = new PDO(
            "mysql:host={$host};port={$port};charset=utf8mb4",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // 2. Create database if it does not exist
        $pdoServer->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

        // 3. Connect to target database
        $pdo = new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]
        );

        // 4. Run Schema SQL
        $schemaSql = file_get_contents(INSTALL_ROOT . '/database/schema.sql');
        $pdo->exec($schemaSql);

        // 5. Run Wilayah Indonesia SQL
        $wilayahSql = file_get_contents(INSTALL_ROOT . '/database/wilayah.sql');
        $pdo->exec($wilayahSql);

        // 6. Run Seed SQL
        $seedSql = file_get_contents(INSTALL_ROOT . '/database/seed.sql');
        $pdo->exec($seedSql);

        // 7. Update Demo Accounts with real bcrypt hashes generated on this server
        $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
        $ownerHash = password_hash('owner123', PASSWORD_DEFAULT);

        $upd = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = 'admin@lapakin.com'");
        $upd->execute([$adminHash]);

        $updOwner = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email IN ('budi@sembakomaju.com', 'siti@warungberkah.com')");
        $updOwner->execute([$ownerHash]);

        // 8. Ensure uploads directory structure exists
        $uploadDirs = [
            INSTALL_ROOT . '/public/uploads',
            INSTALL_ROOT . '/public/uploads/stores',
            INSTALL_ROOT . '/public/uploads/products',
            INSTALL_ROOT . '/public/uploads/covers'
        ];
        foreach ($uploadDirs as $dir) {
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
        }

        $isSuccess = true;
        $message = "Database `{$name}` berhasil diinisialisasi dan diimpor lengkap dengan data wilayah resmi dan akun demo!";
    } catch (Exception $e) {
        $isSuccess = false;
        $message = "Terjadi kesalahan saat instalasi: " . $e->getMessage();
    }

    if ($isCli) {
        echo ($isSuccess ? "[SUKSES] " : "[GAGAL] ") . $message . "\n";
        exit($isSuccess ? 0 : 1);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instalasi Database — Lapakin.com</title>
  <link rel="stylesheet" href="public/assets/css/style.css">
  <style>
    body { background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
    .install-box { max-width: 600px; width: 100%; background: #ffffff; border-radius: 16px; padding: 2.5rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; }
  </style>
</head>
<body>
  <div class="install-box">
    <div style="text-align: center; margin-bottom: 2rem;">
      <img src="public/assets/images/logo.svg" alt="Lapakin.com" style="height: 44px; margin: 0 auto 1rem;">
      <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">Wisard Instalasi Database</h1>
      <p style="color: #64748b; font-size: 0.95rem; margin-top: 4px;">
        Setup otomatis database Lapakin.com, tabel relasi, data wilayah Indonesia, dan akun pengujian.
      </p>
    </div>

    <?php if ($message): ?>
      <div class="alert <?= $isSuccess ? 'alert-success' : 'alert-danger' ?>" style="margin-bottom: 1.5rem;">
        <span><?= htmlspecialchars($message) ?></span>
      </div>
    <?php endif; ?>

    <?php if ($isSuccess): ?>
      <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.25rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
        <h4 style="color: #0f172a; margin-bottom: 0.5rem;">Akun Siap Digunakan:</h4>
        <ul style="padding-left: 1.25rem; color: #334155;">
          <li><strong>Administrator:</strong> <code>admin@lapakin.com</code> / <code>admin123</code></li>
          <li><strong>Pemilik Toko Budi:</strong> <code>budi@sembakomaju.com</code> / <code>owner123</code></li>
          <li><strong>Pemilik Toko Siti:</strong> <code>siti@warungberkah.com</code> / <code>owner123</code></li>
        </ul>
      </div>

      <a href="<?= BASE_URL ?>" class="btn btn-primary btn-lg btn-block" style="font-weight: 700;">
        Buka Lapakin.com Sekarang &rarr;
      </a>
    <?php else: ?>
      <form action="install.php" method="POST">
        <input type="hidden" name="action" value="install">

        <div class="form-group" style="margin-bottom: 1rem;">
          <label class="form-label">Database Host</label>
          <input type="text" name="db_host" class="form-control" value="<?= htmlspecialchars(DB_HOST) ?>" required>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
          <div class="form-group">
            <label class="form-label">Database Name</label>
            <input type="text" name="db_name" class="form-control" value="<?= htmlspecialchars(DB_NAME) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Port</label>
            <input type="text" name="db_port" class="form-control" value="<?= htmlspecialchars(DB_PORT) ?>" required>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
          <div class="form-group">
            <label class="form-label">User MySQL</label>
            <input type="text" name="db_user" class="form-control" value="<?= htmlspecialchars(DB_USER) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Password MySQL</label>
            <input type="password" name="db_pass" class="form-control" value="<?= htmlspecialchars(DB_PASS) ?>" placeholder="(Kosongkan jika default XAMPP)">
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block" style="font-weight: 700;">
          Mulai Instalasi & Impor Data Wilayah &rarr;
        </button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>

<?php
/**
 * Lapakin.com - PDO Database Connection Singleton
 */

require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];

            try {
                $dsn = sprintf(
                    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                    DB_HOST,
                    DB_PORT,
                    DB_NAME
                );
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Windows XAMPP Fallback: if 'localhost' IPv6 fails, try 127.0.0.1
                if (DB_HOST === 'localhost') {
                    try {
                        $fallbackDsn = sprintf(
                            'mysql:host=127.0.0.1;port=%s;dbname=%s;charset=utf8mb4',
                            DB_PORT,
                            DB_NAME
                        );
                        self::$instance = new PDO($fallbackDsn, DB_USER, DB_PASS, $options);
                        return self::$instance;
                    } catch (PDOException $e2) {
                        // Keep original error message
                    }
                }

                // If in development, provide helpful hint; in production, friendly error
                if (APP_ENV === 'development') {
                    die('<div style="font-family: sans-serif; padding: 2rem; background: #fff5f5; border: 1px solid #feb2b2; margin: 2rem; border-radius: 8px;">'
                        . '<h2 style="color: #c53030; margin-top: 0;">Gagal Terhubung ke Database MySQL</h2>'
                        . '<p><strong>Pesan:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>'
                        . '<p>Pastikan database <code>' . htmlspecialchars(DB_NAME) . '</code> sudah dibuat di phpMyAdmin / MySQL dan XAMPP MySQL aktif.</p>'
                        . '<p><a href="' . BASE_URL . '/install.php" style="display:inline-block; padding: 8px 16px; background: #2f855a; color: white; text-decoration: none; border-radius: 4px;">Jalankan Installer Lapakin.com &rarr;</a></p>'
                        . '</div>');
                } else {
                    error_log('Database connection error: ' . $e->getMessage());
                    die('Layanan sedang mengalami gangguan koneksi database. Silakan coba beberapa saat lagi.');
                }
            }
        }
        return self::$instance;
    }

    /**
     * Helper to run queries with prepared statements
     */
    public static function query(string $sql, array $params = []): PDOStatement {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}

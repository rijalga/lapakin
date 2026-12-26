<?php
/**
 * Lapakin - Business Intelligence & Market Basket Analytics Model
 * Menggabungkan KPI langsung dari lapakin_db dengan hasil eksperimen
 * Market Basket Analysis (Apriori vs FP-Growth) pada dataset ritel.
 */

require_once __DIR__ . '/../config/database.php';

class Analytics {
    /**
     * Ambil ringkasan KPI Business Intelligence langsung dari database lokal lapakin_db
     */
    public static function getLocalBiSummary(): array {
        $pdo = Database::getConnection();

        $totalStores   = (int)$pdo->query("SELECT COUNT(*) FROM stores")->fetchColumn();
        $activeStores  = (int)$pdo->query("SELECT COUNT(*) FROM stores WHERE status = 'active'")->fetchColumn();
        $totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();
        $totalOrders   = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $totalGmv      = (float)$pdo->query("SELECT COALESCE(SUM(subtotal), 0) FROM orders WHERE status != 'cancelled'")->fetchColumn();

        $byProvince = $pdo->query(
            "SELECT p.name AS province_name, COUNT(s.id) AS store_count
             FROM stores s
             JOIN provinces p ON s.province_id = p.id
             GROUP BY p.id, p.name
             ORDER BY store_count DESC
             LIMIT 10"
        )->fetchAll();

        $byFulfillment = $pdo->query(
            "SELECT fulfillment_method, COUNT(*) AS cnt
             FROM orders
             GROUP BY fulfillment_method"
        )->fetchAll();

        return [
            'total_stores'   => $totalStores,
            'active_stores'  => $activeStores,
            'total_products' => $totalProducts,
            'total_orders'   => $totalOrders,
            'total_gmv'      => $totalGmv,
            'by_province'    => $byProvince,
            'by_fulfillment' => $byFulfillment,
        ];
    }

    /**
     * Muat hasil eksperimen Market Basket Analysis (Apriori vs FP-Growth)
     * dan agregasi Business Intelligence dari snapshot JSON.
     */
    public static function getMarketBasketSnapshot(): ?array {
        $path = ROOT_PATH . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'bi_analytics_snapshot.json';
        if (!file_exists($path)) {
            return null;
        }
        $raw = file_get_contents($path);
        $data = json_decode($raw, true);
        return is_array($data) ? $data : null;
    }
}

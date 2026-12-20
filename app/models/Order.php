<?php
/**
 * Lapakin.com - Order Model
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/security.php';
require_once __DIR__ . '/../helpers/format.php';
require_once __DIR__ . '/Cart.php';
require_once __DIR__ . '/Store.php';

class Order {
    public static function findById(int $id): ?array {
        $sql = "SELECT o.*, s.name AS store_name, s.slug AS store_slug, s.phone AS store_phone,
                       s.address_detail AS store_address
                FROM orders o
                JOIN stores s ON o.store_id = s.id
                WHERE o.id = ? LIMIT 1";
        $stmt = Database::query($sql, [$id]);
        $order = $stmt->fetch();
        return $order ?: null;
    }

    public static function findByOrderNumber(string $orderNumber): ?array {
        $sql = "SELECT o.*, s.name AS store_name, s.slug AS store_slug, s.phone AS store_phone,
                       s.address_detail AS store_address
                FROM orders o
                JOIN stores s ON o.store_id = s.id
                WHERE o.order_number = ? LIMIT 1";
        $stmt = Database::query($sql, [trim($orderNumber)]);
        $order = $stmt->fetch();
        return $order ?: null;
    }

    public static function getOrderItems(int $orderId): array {
        $sql = "SELECT oi.*, p.image_path, p.slug AS product_slug 
                FROM order_items oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ? 
                ORDER BY oi.id ASC";
        $stmt = Database::query($sql, [$orderId]);
        return $stmt->fetchAll();
    }

    /**
     * Create order from current shopping cart using SQL Transaction
     */
    public static function createFromCart(array $customerData): array {
        $cartDetails = Cart::getCartDetails();
        $items = $cartDetails['items'];
        $store = $cartDetails['store'];

        if (empty($items) || !$store) {
            return ['success' => false, 'error' => 'Keranjang belanja Anda kosong.'];
        }

        // Validate customer input
        $customerName = trim($customerData['customer_name'] ?? '');
        $customerPhone = trim($customerData['customer_phone'] ?? '');
        $fulfillmentMethod = $customerData['fulfillment_method'] ?? 'pickup';
        $deliveryAddress = trim($customerData['delivery_address'] ?? '');
        $customerNote = trim($customerData['customer_note'] ?? '');

        if (empty($customerName)) {
            return ['success' => false, 'error' => 'Nama lengkap pemesan wajib diisi.'];
        }

        if (empty($customerPhone)) {
            return ['success' => false, 'error' => 'Nomor WhatsApp pemesan wajib diisi.'];
        }

        if ($fulfillmentMethod === 'delivery' && empty($deliveryAddress)) {
            return ['success' => false, 'error' => 'Alamat pengantaran wajib diisi jika memilih opsi pengantaran oleh toko.'];
        }

        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            // Re-fetch all products fresh from database to prevent price manipulation and check stock
            $verifiedItems = [];
            $serverSubtotal = 0.0;

            foreach ($items as $item) {
                $pStmt = $pdo->prepare("SELECT id, name, price, unit, stock_mode, stock_quantity, availability_status, is_active FROM products WHERE id = ? FOR UPDATE");
                $pStmt->execute([$item['product_id']]);
                $freshProduct = $pStmt->fetch();

                if (!$freshProduct || !$freshProduct['is_active']) {
                    $pdo->rollBack();
                    return ['success' => false, 'error' => "Produk '{$item['product_name']}' sudah tidak tersedia."];
                }

                if ($freshProduct['availability_status'] !== 'available') {
                    $pdo->rollBack();
                    return ['success' => false, 'error' => "Produk '{$freshProduct['name']}' saat ini habis."];
                }

                $qty = (int)$item['quantity'];
                if ($qty <= 0) {
                    $pdo->rollBack();
                    return ['success' => false, 'error' => "Kuantitas pesanan tidak valid."];
                }

                if ($freshProduct['stock_mode'] === 'managed' && $qty > (int)$freshProduct['stock_quantity']) {
                    $pdo->rollBack();
                    return ['success' => false, 'error' => "Stok '{$freshProduct['name']}' tidak mencukupi (Tersisa {$freshProduct['stock_quantity']} {$freshProduct['unit']})."];
                }

                $price = (float)$freshProduct['price'];
                $lineTotal = $price * $qty;
                $serverSubtotal += $lineTotal;

                $verifiedItems[] = [
                    'product_id'   => $freshProduct['id'],
                    'product_name' => $freshProduct['name'],
                    'unit'         => $freshProduct['unit'],
                    'unit_price'   => $price,
                    'quantity'     => $qty,
                    'line_total'   => $lineTotal
                ];
            }

            // Generate unique order number
            $orderNumber = generate_order_number();

            // Insert into orders table
            $orderSql = "INSERT INTO orders (
                            order_number, store_id, customer_name, customer_phone,
                            fulfillment_method, delivery_address, customer_note,
                            subtotal, delivery_fee, status
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NULL, 'pending_confirmation')";

            $orderStmt = $pdo->prepare($orderSql);
            $orderStmt->execute([
                $orderNumber,
                $store['id'],
                $customerName,
                clean_phone_wa($customerPhone),
                $fulfillmentMethod,
                $fulfillmentMethod === 'delivery' ? $deliveryAddress : null,
                !empty($customerNote) ? $customerNote : null,
                $serverSubtotal
            ]);

            $orderId = (int)$pdo->lastInsertId();

            // Insert order items
            $itemSql = "INSERT INTO order_items (order_id, product_id, product_name, unit, unit_price, quantity, line_total) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $itemStmt = $pdo->prepare($itemSql);

            foreach ($verifiedItems as $vItem) {
                $itemStmt->execute([
                    $orderId,
                    $vItem['product_id'],
                    $vItem['product_name'],
                    $vItem['unit'],
                    $vItem['unit_price'],
                    $vItem['quantity'],
                    $vItem['line_total']
                ]);
            }

            // Clear Cart after successful checkout
            $clearStmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_id = ?");
            $clearStmt->execute([$cartDetails['cart']['id']]);

            $resetStoreStmt = $pdo->prepare("UPDATE carts SET store_id = NULL WHERE id = ?");
            $resetStoreStmt->execute([$cartDetails['cart']['id']]);

            $pdo->commit();

            return [
                'success'      => true,
                'order_id'     => $orderId,
                'order_number' => $orderNumber
            ];
        } catch (Exception $e) {
            $pdo->rollBack();
            return ['success' => false, 'error' => 'Gagal memproses pesanan: ' . $e->getMessage()];
        }
    }

    /**
     * Build WhatsApp link with pre-formatted message
     */
    public static function buildWhatsAppUrl(array $order, array $items): string {
        $waNumber = clean_phone_wa($order['store_phone']);
        $methodText = ($order['fulfillment_method'] === 'delivery') ? 'Diantar oleh Toko' : 'Ambil Sendiri di Toko';

        $msg = "Halo " . $order['store_name'] . ", saya ingin memesan melalui Lapakin.com.\n\n";
        $msg .= "*Nomor Pesanan:* " . $order['order_number'] . "\n";
        $msg .= "*Nama Pemesan:* " . $order['customer_name'] . " (" . $order['customer_phone'] . ")\n";
        $msg .= "*Metode Pengambilan:* " . $methodText . "\n";

        if ($order['fulfillment_method'] === 'delivery' && !empty($order['delivery_address'])) {
            $msg .= "*Alamat Pengantaran:* " . $order['delivery_address'] . "\n";
        }

        $msg .= "\n*Rincian Pesanan:*\n";
        $no = 1;
        foreach ($items as $item) {
            $msg .= $no . ". " . $item['product_name'] . " (" . $item['quantity'] . " " . $item['unit'] . ") = " . format_rupiah($item['line_total']) . "\n";
            $no++;
        }

        $msg .= "\n*Subtotal:* " . format_rupiah($order['subtotal']) . "\n";
        $msg .= "*Ongkir:* " . (!empty($order['delivery_fee']) ? format_rupiah($order['delivery_fee']) : "Mohon konfirmasi dengan penjual") . "\n";

        if (!empty($order['customer_note'])) {
            $msg .= "*Catatan Tambahan:* " . $order['customer_note'] . "\n";
        }

        $msg .= "\nMohon konfirmasi ketersediaan barang dan total pembayaran. Terima kasih.";

        return 'https://wa.me/' . $waNumber . '?text=' . urlencode($msg);
    }

    public static function getByStoreId(int $storeId, array $filters = [], int $page = 1, int $perPage = 20): array {
        $offset = ($page - 1) * $perPage;
        $params = [$storeId];
        $where = ["o.store_id = ?"];

        if (!empty($filters['status'])) {
            $where[] = "o.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['keyword'])) {
            $where[] = "(o.order_number LIKE ? OR o.customer_name LIKE ? OR o.customer_phone LIKE ?)";
            $kw = '%' . trim($filters['keyword']) . '%';
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $whereClause = implode(" AND ", $where);
        $sql = "SELECT o.*, (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS total_items
                FROM orders o
                WHERE {$whereClause}
                ORDER BY o.id DESC
                LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;

        $stmt = Database::query($sql, $params);
        return $stmt->fetchAll();
    }

    public static function countByStoreId(int $storeId, array $filters = []): int {
        $params = [$storeId];
        $where = ["o.store_id = ?"];

        if (!empty($filters['status'])) {
            $where[] = "o.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['keyword'])) {
            $where[] = "(o.order_number LIKE ? OR o.customer_name LIKE ? OR o.customer_phone LIKE ?)";
            $kw = '%' . trim($filters['keyword']) . '%';
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $whereClause = implode(" AND ", $where);
        $stmt = Database::query("SELECT COUNT(*) as total FROM orders o WHERE {$whereClause}", $params);
        return (int)$stmt->fetch()['total'];
    }

    public static function updateStatus(int $orderId, int $storeId, string $status): bool {
        $allowedStatuses = ['pending_confirmation', 'confirmed', 'processing', 'completed', 'cancelled'];
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }

        $stmt = Database::query(
            "UPDATE orders SET status = ? WHERE id = ? AND store_id = ?",
            [$status, $orderId, $storeId]
        );
        return $stmt->rowCount() > 0;
    }

    public static function getAllForAdmin(array $filters = [], int $page = 1, int $perPage = 25): array {
        $offset = ($page - 1) * $perPage;
        $params = [];
        $where = ["1=1"];

        if (!empty($filters['status'])) {
            $where[] = "o.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['keyword'])) {
            $where[] = "(o.order_number LIKE ? OR o.customer_name LIKE ? OR s.name LIKE ?)";
            $kw = '%' . trim($filters['keyword']) . '%';
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $whereClause = implode(" AND ", $where);
        $sql = "SELECT o.*, s.name AS store_name, s.slug AS store_slug
                FROM orders o
                JOIN stores s ON o.store_id = s.id
                WHERE {$whereClause}
                ORDER BY o.id DESC
                LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;

        $stmt = Database::query($sql, $params);
        return $stmt->fetchAll();
    }

    public static function countAll(): int {
        $stmt = Database::query("SELECT COUNT(*) as total FROM orders");
        return (int)$stmt->fetch()['total'];
    }
}

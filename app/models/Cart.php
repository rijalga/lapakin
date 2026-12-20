<?php
/**
 * Lapakin.com - Shopping Cart Model
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/Store.php';

class Cart {
    const COOKIE_NAME = 'lapakin_cart_token';

    /**
     * Get or create anonymous cart token
     */
    public static function getToken(): string {
        if (!empty($_COOKIE[self::COOKIE_NAME])) {
            return $_COOKIE[self::COOKIE_NAME];
        }

        $token = bin2hex(random_bytes(32));
        // Set cookie for 30 days
        setcookie(self::COOKIE_NAME, $token, time() + (86400 * 30), '/', '', false, true);
        $_COOKIE[self::COOKIE_NAME] = $token;
        return $token;
    }

    /**
     * Get or create cart record in database
     */
    public static function getOrCreateCart(string $token): array {
        $stmt = Database::query("SELECT * FROM carts WHERE token = ? LIMIT 1", [$token]);
        $cart = $stmt->fetch();

        if (!$cart) {
            Database::query("INSERT INTO carts (token, store_id) VALUES (?, NULL)", [$token]);
            $id = (int)Database::getConnection()->lastInsertId();
            $cart = [
                'id' => $id,
                'token' => $token,
                'store_id' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
        }

        return $cart;
    }

    /**
     * Get current cart details along with items and fresh product info
     */
    public static function getCartDetails(): array {
        $token = self::getToken();
        $cart = self::getOrCreateCart($token);

        $items = [];
        $totalItemsCount = 0;
        $subtotal = 0.0;
        $store = null;

        if (!empty($cart['store_id'])) {
            $store = Store::findById((int)$cart['store_id']);

            $sql = "SELECT ci.id AS cart_item_id, ci.quantity, 
                           p.id AS product_id, p.name AS product_name, p.slug AS product_slug,
                           p.price, p.unit, p.stock_mode, p.stock_quantity, 
                           p.availability_status, p.is_active, p.image_path
                    FROM cart_items ci
                    JOIN products p ON ci.product_id = p.id
                    WHERE ci.cart_id = ?
                    ORDER BY ci.id ASC";

            $stmt = Database::query($sql, [$cart['id']]);
            $rawItems = $stmt->fetchAll();

            foreach ($rawItems as $item) {
                $qty = (int)$item['quantity'];
                $price = (float)$item['price'];
                $lineTotal = $price * $qty;

                $totalItemsCount += $qty;
                $subtotal += $lineTotal;

                $items[] = array_merge($item, [
                    'line_total' => $lineTotal
                ]);
            }
        }

        return [
            'cart'             => $cart,
            'store'            => $store,
            'items'            => $items,
            'total_items_count'=> $totalItemsCount,
            'subtotal'         => $subtotal
        ];
    }

    /**
     * Add product to cart with Single-Store check and stock verification
     */
    public static function addItem(int $productId, int $quantity = 1): array {
        if ($quantity < 1) {
            $quantity = 1;
        }

        $product = Product::findById($productId);
        if (!$product || !$product['is_active']) {
            return ['success' => false, 'error' => 'Produk tidak ditemukan atau sudah tidak aktif.'];
        }

        if ($product['availability_status'] !== 'available') {
            return ['success' => false, 'error' => 'Maaf, stok produk ini sedang tidak tersedia.'];
        }

        $token = self::getToken();
        $cart = self::getOrCreateCart($token);

        // Check if cart already has items from another store
        if (!empty($cart['store_id']) && (int)$cart['store_id'] !== (int)$product['store_id']) {
            // Count items to confirm it's not empty
            $countStmt = Database::query("SELECT COUNT(*) as count FROM cart_items WHERE cart_id = ?", [$cart['id']]);
            $existingCount = (int)$countStmt->fetch()['count'];

            if ($existingCount > 0) {
                $currentStore = Store::findById((int)$cart['store_id']);
                $newStore = Store::findById((int)$product['store_id']);

                return [
                    'success'            => false,
                    'is_store_conflict'  => true,
                    'current_store_id'   => $currentStore['id'] ?? null,
                    'current_store_name' => $currentStore['name'] ?? 'Toko Lain',
                    'new_store_id'       => $newStore['id'] ?? null,
                    'new_store_name'     => $newStore['name'] ?? 'Toko Baru',
                    'product_id'         => $productId,
                    'quantity'           => $quantity,
                    'error'              => "Keranjang Anda berisi produk dari toko '{$currentStore['name']}'. Kosongkan keranjang sebelumnya untuk belanja di toko ini?"
                ];
            }
        }

        // Set store_id on cart if empty
        if (empty($cart['store_id']) || (int)$cart['store_id'] !== (int)$product['store_id']) {
            Database::query("UPDATE carts SET store_id = ? WHERE id = ?", [$product['store_id'], $cart['id']]);
        }

        // Check existing quantity in cart
        $checkStmt = Database::query("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?", [$cart['id'], $productId]);
        $existingItem = $checkStmt->fetch();

        $newQty = $quantity;
        if ($existingItem) {
            $newQty += (int)$existingItem['quantity'];
        }

        // Stock limit check
        if ($product['stock_mode'] === 'managed' && $newQty > (int)$product['stock_quantity']) {
            $maxStock = (int)$product['stock_quantity'];
            return [
                'success' => false,
                'error'   => "Jumlah pesanan melebihi stok yang tersedia (Maksimal {$maxStock} {$product['unit']})."
            ];
        }

        if ($existingItem) {
            Database::query("UPDATE cart_items SET quantity = ? WHERE id = ?", [$newQty, $existingItem['id']]);
        } else {
            Database::query("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)", [$cart['id'], $productId, $newQty]);
        }

        return ['success' => true, 'message' => "Produk '{$product['name']}' berhasil ditambahkan ke keranjang!"];
    }

    /**
     * Update quantity of a product in cart
     */
    public static function updateQuantity(int $productId, int $quantity): array {
        $token = self::getToken();
        $cart = self::getOrCreateCart($token);

        if ($quantity <= 0) {
            return self::removeItem($productId);
        }

        $product = Product::findById($productId);
        if (!$product) {
            return ['success' => false, 'error' => 'Produk tidak ditemukan.'];
        }

        if ($product['stock_mode'] === 'managed' && $quantity > (int)$product['stock_quantity']) {
            return [
                'success' => false,
                'error'   => "Jumlah pesanan melebihi stok yang tersedia (Maksimal {$product['stock_quantity']} {$product['unit']})."
            ];
        }

        Database::query("UPDATE cart_items SET quantity = ? WHERE cart_id = ? AND product_id = ?", [$quantity, $cart['id'], $productId]);
        return ['success' => true];
    }

    /**
     * Remove item from cart
     */
    public static function removeItem(int $productId): array {
        $token = self::getToken();
        $cart = self::getOrCreateCart($token);

        Database::query("DELETE FROM cart_items WHERE cart_id = ? AND product_id = ?", [$cart['id'], $productId]);

        // If cart is now empty, reset store_id
        $countStmt = Database::query("SELECT COUNT(*) as count FROM cart_items WHERE cart_id = ?", [$cart['id']]);
        if ((int)$countStmt->fetch()['count'] === 0) {
            Database::query("UPDATE carts SET store_id = NULL WHERE id = ?", [$cart['id']]);
        }

        return ['success' => true];
    }

    /**
     * Clear all items in cart
     */
    public static function clearCart(): bool {
        $token = self::getToken();
        $cart = self::getOrCreateCart($token);

        Database::query("DELETE FROM cart_items WHERE cart_id = ?", [$cart['id']]);
        Database::query("UPDATE carts SET store_id = NULL WHERE id = ?", [$cart['id']]);
        return true;
    }

    /**
     * Clear previous store items and start with new store
     */
    public static function resetAndAdd(int $productId, int $quantity = 1): array {
        self::clearCart();
        return self::addItem($productId, $quantity);
    }
}

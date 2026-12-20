<?php
/**
 * Lapakin.com - Cart AJAX API
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/security.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/format.php';
require_once __DIR__ . '/../../app/models/Cart.php';

$method = $_SERVER['REQUEST_METHOD'];

// Handle GET for count and summary
if ($method === 'GET') {
    $cartDetails = Cart::getCartDetails();
    echo json_encode([
        'success'            => true,
        'total_items_count'  => $cartDetails['total_items_count'],
        'subtotal'           => $cartDetails['subtotal'],
        'subtotal_formatted' => format_rupiah($cartDetails['subtotal']),
        'store_id'           => $cartDetails['store']['id'] ?? null,
        'store_name'         => $cartDetails['store']['name'] ?? null
    ]);
    exit;
}

// POST Requests
if ($method === 'POST') {
    // Read input (supports json or form data)
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = $_POST;
    }

    $action = $input['action'] ?? '';
    $productId = (int)($input['product_id'] ?? 0);
    $quantity = (int)($input['quantity'] ?? 1);

    if ($action === 'add') {
        if ($productId <= 0) {
            echo json_encode(['success' => false, 'error' => 'ID Produk tidak valid']);
            exit;
        }

        $res = Cart::addItem($productId, $quantity);
        $cartDetails = Cart::getCartDetails();
        
        $currentProductQty = 0;
        foreach ($cartDetails['items'] as $it) {
            if ((int)$it['product_id'] === $productId) {
                $currentProductQty = (int)$it['quantity'];
                break;
            }
        }

        $res['total_items_count']  = $cartDetails['total_items_count'];
        $res['subtotal']           = $cartDetails['subtotal'];
        $res['subtotal_formatted'] = format_rupiah($cartDetails['subtotal']);
        $res['product_quantity']   = $currentProductQty;
        $res['store_id']           = $cartDetails['store']['id'] ?? null;
        $res['store_name']         = $cartDetails['store']['name'] ?? null;
        echo json_encode($res);
        exit;
    }

    if ($action === 'reset_and_add') {
        if ($productId <= 0) {
            echo json_encode(['success' => false, 'error' => 'ID Produk tidak valid']);
            exit;
        }

        $res = Cart::resetAndAdd($productId, $quantity);
        $cartDetails = Cart::getCartDetails();

        $currentProductQty = 0;
        foreach ($cartDetails['items'] as $it) {
            if ((int)$it['product_id'] === $productId) {
                $currentProductQty = (int)$it['quantity'];
                break;
            }
        }

        $res['total_items_count']  = $cartDetails['total_items_count'];
        $res['subtotal']           = $cartDetails['subtotal'];
        $res['subtotal_formatted'] = format_rupiah($cartDetails['subtotal']);
        $res['product_quantity']   = $currentProductQty;
        $res['store_id']           = $cartDetails['store']['id'] ?? null;
        $res['store_name']         = $cartDetails['store']['name'] ?? null;
        echo json_encode($res);
        exit;
    }

    if ($action === 'update') {
        $res = Cart::updateQuantity($productId, $quantity);
        $cartDetails = Cart::getCartDetails();

        $currentProductQty = 0;
        foreach ($cartDetails['items'] as $it) {
            if ((int)$it['product_id'] === $productId) {
                $currentProductQty = (int)$it['quantity'];
                break;
            }
        }

        $res['total_items_count']  = $cartDetails['total_items_count'];
        $res['subtotal']           = $cartDetails['subtotal'];
        $res['subtotal_formatted'] = format_rupiah($cartDetails['subtotal']);
        $res['product_quantity']   = $currentProductQty;
        $res['store_id']           = $cartDetails['store']['id'] ?? null;
        $res['store_name']         = $cartDetails['store']['name'] ?? null;
        echo json_encode($res);
        exit;
    }

    if ($action === 'remove') {
        $res = Cart::removeItem($productId);
        $cartDetails = Cart::getCartDetails();
        $res['total_items_count']  = $cartDetails['total_items_count'];
        $res['subtotal']           = $cartDetails['subtotal'];
        $res['subtotal_formatted'] = format_rupiah($cartDetails['subtotal']);
        $res['product_quantity']   = 0;
        echo json_encode($res);
        exit;
    }

    if ($action === 'clear') {
        Cart::clearCart();
        echo json_encode([
            'success'            => true,
            'total_items_count'  => 0,
            'subtotal'           => 0,
            'subtotal_formatted' => format_rupiah(0)
        ]);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Aksi tidak dikenali']);
    exit;
}

<?php
/**
 * Lapakin.com - Front Controller & Central Router
 */

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/security.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/format.php';
require_once __DIR__ . '/../app/helpers/view.php';

require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Region.php';
require_once __DIR__ . '/../app/models/Category.php';
require_once __DIR__ . '/../app/models/Store.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/models/Cart.php';
require_once __DIR__ . '/../app/models/Order.php';
require_once __DIR__ . '/../app/models/Analytics.php';

// Determine requested route
if (isset($_GET['route']) && $_GET['route'] !== '') {
    $route = $_GET['route'];
} else {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($scriptDir !== '/' && !empty($scriptDir) && str_starts_with($uri, $scriptDir)) {
        $uri = substr($uri, strlen($scriptDir));
    }
    if (str_starts_with($uri, '/public')) {
        $uri = substr($uri, 7);
    }
    $route = trim($uri, '/');
    if ($route === 'index.php') {
        $route = '';
    }
}
$route = trim($route, '/');
$segments = explode('/', $route);

// Method
$method = $_SERVER['REQUEST_METHOD'];

// =====================================================================
// ROUTE DISPATCHER
// =====================================================================

// 1. HOME & PUBLIC DIRECTORY
if ($route === '' || $route === 'index.php') {
    $popularCategories = Category::getPopular(8);
    $provinces = Region::getProvinces();
    $featuredStores = Store::searchStores(['verification_status' => 'verified'], 1, 6);
    if (empty($featuredStores)) {
        $featuredStores = Store::searchStores([], 1, 6);
    }
    view('home/index', compact('popularCategories', 'provinces', 'featuredStores'));
    exit;
}

if ($route === 'toko') {
    $provinces = Region::getProvinces();
    $categories = Category::getAll();

    $page = max(1, (int)($_GET['page'] ?? 1));
    $perPage = 12;

    $filters = [
        'keyword'             => $_GET['keyword'] ?? '',
        'category_id'         => $_GET['category_id'] ?? '',
        'province_id'         => $_GET['province_id'] ?? '',
        'regency_id'          => $_GET['regency_id'] ?? '',
        'district_id'         => $_GET['district_id'] ?? '',
        'village_id'          => $_GET['village_id'] ?? '',
        'verification_status' => $_GET['verification_status'] ?? ''
    ];

    $userLat = !empty($_GET['user_lat']) ? (float)$_GET['user_lat'] : null;
    $userLng = !empty($_GET['user_lng']) ? (float)$_GET['user_lng'] : null;

    $stores = Store::searchStores($filters, $page, $perPage, $userLat, $userLng);
    $totalStores = Store::countStores($filters);
    $totalPages = ceil($totalStores / $perPage);

    $currentPage = $page;

    view('home/directory', compact('stores', 'totalStores', 'totalPages', 'currentPage', 'provinces', 'categories'));
    exit;
}

if ($route === 'kategori') {
    $categories = Category::getAll();
    view('home/categories', compact('categories'));
    exit;
}

if (in_array($route, ['tentang', 'panduan', 'kebijakan-privasi', 'syarat-ketentuan'])) {
    $pageKey = $route;
    view('home/static', compact('pageKey'));
    exit;
}

// 2. AUTHENTICATION
if ($route === 'login') {
    if (is_logged_in()) {
        redirect(is_admin() ? 'admin/dashboard' : 'owner/dashboard');
    }

    if ($method === 'POST') {
        validate_csrf_or_die();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);
        if ($user && verify_user_password($password, $user['password_hash'])) {
            login_user($user);
            set_flash('success', "Selamat datang kembali, {$user['name']}!");
            redirect(($user['role'] === 'admin') ? 'admin/dashboard' : 'owner/dashboard');
        } else {
            set_flash('danger', 'Email atau kata sandi yang Anda masukkan salah.');
            view('auth/login');
            exit;
        }
    }

    view('auth/login');
    exit;
}

if ($route === 'register') {
    if (is_logged_in()) {
        redirect('owner/dashboard');
    }

    if ($method === 'POST') {
        validate_csrf_or_die();
        $name = trim($_POST['name'] ?? '');
        $email = trim(strtolower($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if (empty($name) || empty($email) || empty($phone) || empty($password)) {
            set_flash('danger', 'Seluruh kolom wajib diisi.');
            view('auth/register');
            exit;
        }

        if (strlen($password) < 6) {
            set_flash('danger', 'Kata sandi minimal 6 karakter.');
            view('auth/register');
            exit;
        }

        if ($password !== $confirm) {
            set_flash('danger', 'Konfirmasi kata sandi tidak cocok.');
            view('auth/register');
            exit;
        }

        if (User::findByEmail($email)) {
            set_flash('danger', 'Alamat email ini sudah terdaftar. Silakan gunakan email lain atau masuk.');
            view('auth/register');
            exit;
        }

        $userId = User::create([
            'name'          => $name,
            'email'         => $email,
            'phone'         => clean_phone_wa($phone),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => 'owner'
        ]);

        $newUser = User::findById($userId);
        login_user($newUser);

        set_flash('success', 'Akun pemilik toko berhasil dibuat! Silakan lengkapi profil dan alamat toko Anda.');
        redirect('owner/store');
    }

    view('auth/register');
    exit;
}

if ($route === 'logout') {
    logout_user();
    set_flash('success', 'Anda telah berhasil keluar.');
    redirect('login');
}

// 3. SHOPPING CART & CHECKOUT
if ($route === 'cart') {
    $cartDetails = Cart::getCartDetails();
    view('cart/index', $cartDetails);
    exit;
}

if ($route === 'cart/clear' && $method === 'POST') {
    validate_csrf_or_die();
    Cart::clearCart();
    set_flash('success', 'Keranjang belanja berhasil dikosongkan.');
    redirect('cart');
}

if ($route === 'checkout') {
    $cartDetails = Cart::getCartDetails();
    if (empty($cartDetails['items']) || !$cartDetails['store']) {
        set_flash('warning', 'Keranjang belanja Anda masih kosong.');
        redirect('cart');
    }
    view('cart/checkout', array_merge($cartDetails, ['user' => auth_user()]));
    exit;
}

if ($route === 'checkout/process' && $method === 'POST') {
    validate_csrf_or_die();
    $result = Order::createFromCart($_POST);

    if ($result['success']) {
        // Store order number in session to allow viewing success page
        $_SESSION['last_order_number'] = $result['order_number'];
        redirect('order-success?order_number=' . $result['order_number']);
    } else {
        set_flash('danger', $result['error'] ?? 'Gagal memproses pesanan.');
        redirect('checkout');
    }
}

if ($route === 'order-success') {
    $orderNumber = $_GET['order_number'] ?? ($_SESSION['last_order_number'] ?? '');
    if (empty($orderNumber)) {
        redirect('');
    }

    $order = Order::findByOrderNumber($orderNumber);
    if (!$order) {
        set_flash('danger', 'Pesanan tidak ditemukan.');
        redirect('');
    }

    $items = Order::getOrderItems($order['id']);
    view('cart/order_success', compact('order', 'items'));
    exit;
}

// 4. OWNER DASHBOARD
if (str_starts_with($route, 'owner/')) {
    require_owner();
    $currentUser = auth_user();
    $currentStore = Store::findByUserId($currentUser['id']);

    // Owner Dashboard Overview
    if ($route === 'owner/dashboard') {
        $totalProducts = 0;
        $activeProducts = 0;
        $totalOrders = 0;
        $recentOrders = [];

        if ($currentStore) {
            $totalProducts = count(Product::getByStoreId($currentStore['id']));
            $activeProducts = count(Product::getByStoreId($currentStore['id'], ['is_active' => 1]));
            $totalOrders = Order::countByStoreId($currentStore['id']);
            $recentOrders = Order::getByStoreId($currentStore['id'], [], 1, 5);
        }

        view('owner/dashboard', compact('totalProducts', 'activeProducts', 'totalOrders', 'recentOrders', 'currentStore'), 'owner');
        exit;
    }

    // Owner Store Profile Form
    if ($route === 'owner/store' || $route === 'owner/store/create') {
        $store = $currentStore;
        $provinces = Region::getProvinces();
        $categories = Category::getAll();
        $selectedCategoryIds = $store ? array_column(Store::getStoreCategories($store['id']), 'id') : [];

        view('owner/store_profile', compact('store', 'provinces', 'categories', 'selectedCategoryIds'), 'owner');
        exit;
    }

    // Owner Save New Store
    if ($route === 'owner/store/save' && $method === 'POST') {
        validate_csrf_or_die();

        // Server-Side Hierarchy Validation
        $val = Region::validateHierarchy(
            $_POST['province_id'] ?? '',
            $_POST['regency_id'] ?? '',
            $_POST['district_id'] ?? '',
            !empty($_POST['village_id']) ? $_POST['village_id'] : null
        );

        if (!$val['valid']) {
            set_flash('danger', $val['error']);
            $store = null;
            $provinces = Region::getProvinces();
            $categories = Category::getAll();
            $selectedCategoryIds = $_POST['category_ids'] ?? [];
            view('owner/store_profile', compact('store', 'provinces', 'categories', 'selectedCategoryIds'), 'owner');
            exit;
        }

        // Logo Upload
        $logoFilename = null;
        if (!empty($_FILES['logo']['tmp_name'])) {
            $up = validate_and_upload_image($_FILES['logo'], UPLOADS_PATH . '/stores');
            if ($up['success']) {
                $logoFilename = 'stores/' . $up['filename'];
            }
        }

        // Cover Upload
        $coverFilename = null;
        if (!empty($_FILES['cover_image']['tmp_name'])) {
            $up = validate_and_upload_image($_FILES['cover_image'], UPLOADS_PATH . '/covers');
            if ($up['success']) {
                $coverFilename = 'covers/' . $up['filename'];
            }
        }

        $storeId = Store::create([
            'user_id'        => $currentUser['id'],
            'name'           => $_POST['name'] ?? '',
            'description'    => $_POST['description'] ?? '',
            'phone'          => $_POST['phone'] ?? '',
            'province_id'    => $_POST['province_id'] ?? '',
            'regency_id'     => $_POST['regency_id'] ?? '',
            'district_id'    => $_POST['district_id'] ?? '',
            'village_id'     => $_POST['village_id'] ?? null,
            'postal_code'    => $_POST['postal_code'] ?? null,
            'address_detail' => $_POST['address_detail'] ?? '',
            'latitude'       => $_POST['latitude'] ?? null,
            'longitude'      => $_POST['longitude'] ?? null,
            'opening_hours'  => $_POST['opening_hours'] ?? '',
            'logo'           => $logoFilename,
            'cover_image'    => $coverFilename,
            'category_ids'   => $_POST['category_ids'] ?? []
        ]);

        set_flash('success', 'Profil dan alamat toko berhasil dibuat! Sekarang Anda dapat menambahkan produk.');
        redirect('owner/products/create');
    }

    // Owner Update Store Profile
    if ($route === 'owner/store/update' && $method === 'POST') {
        validate_csrf_or_die();
        if (!$currentStore) {
            redirect('owner/store');
        }

        // Server-Side Hierarchy Validation
        $val = Region::validateHierarchy(
            $_POST['province_id'] ?? '',
            $_POST['regency_id'] ?? '',
            $_POST['district_id'] ?? '',
            !empty($_POST['village_id']) ? $_POST['village_id'] : null
        );

        if (!$val['valid']) {
            set_flash('danger', $val['error']);
            redirect('owner/store');
        }

        $updateData = [
            'name'           => $_POST['name'] ?? '',
            'description'    => $_POST['description'] ?? '',
            'phone'          => $_POST['phone'] ?? '',
            'province_id'    => $_POST['province_id'] ?? '',
            'regency_id'     => $_POST['regency_id'] ?? '',
            'district_id'    => $_POST['district_id'] ?? '',
            'village_id'     => $_POST['village_id'] ?? null,
            'postal_code'    => $_POST['postal_code'] ?? null,
            'address_detail' => $_POST['address_detail'] ?? '',
            'latitude'       => $_POST['latitude'] ?? null,
            'longitude'      => $_POST['longitude'] ?? null,
            'opening_hours'  => $_POST['opening_hours'] ?? '',
            'category_ids'   => $_POST['category_ids'] ?? [],
            // Zona Pengiriman
            'shipping_free_enabled'   => $_POST['shipping_free_enabled'] ?? null,
            'shipping_zone_a_enabled' => $_POST['shipping_zone_a_enabled'] ?? null,
            'shipping_zone_a_price'   => $_POST['shipping_zone_a_price'] ?? 0,
            'shipping_zone_b_enabled' => $_POST['shipping_zone_b_enabled'] ?? null,
            'shipping_zone_b_price'   => $_POST['shipping_zone_b_price'] ?? 0,
            'shipping_pickup_enabled' => $_POST['shipping_pickup_enabled'] ?? null,
        ];

        // Logo Upload
        if (!empty($_FILES['logo']['tmp_name'])) {
            $up = validate_and_upload_image($_FILES['logo'], UPLOADS_PATH . '/stores');
            if ($up['success']) {
                $updateData['logo'] = 'stores/' . $up['filename'];
            }
        }

        // Cover Upload
        if (!empty($_FILES['cover_image']['tmp_name'])) {
            $up = validate_and_upload_image($_FILES['cover_image'], UPLOADS_PATH . '/covers');
            if ($up['success']) {
                $updateData['cover_image'] = 'covers/' . $up['filename'];
            }
        }

        Store::updateProfile($currentStore['id'], $updateData);
        set_flash('success', 'Profil toko berhasil diperbarui.');
        redirect('owner/store');
    }

    // Product Management
    if ($route === 'owner/products') {
        if (!$currentStore) redirect('owner/store');
        $filters = [
            'keyword'     => $_GET['keyword'] ?? '',
            'category_id' => $_GET['category_id'] ?? ''
        ];
        $products = Product::getByStoreId($currentStore['id'], $filters);
        $productCategories = Product::getProductCategories($currentStore['id']);
        view('owner/products/index', compact('products', 'productCategories'), 'owner');
        exit;
    }

    if ($route === 'owner/products/create') {
        if (!$currentStore) redirect('owner/store');
        $product = null;
        $productCategories = Product::getProductCategories($currentStore['id']);
        view('owner/products/form', compact('product', 'productCategories'), 'owner');
        exit;
    }

    if ($route === 'owner/products/save' && $method === 'POST') {
        validate_csrf_or_die();
        if (!$currentStore) redirect('owner/store');

        // Handle category creation on the fly if given
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        if (!empty($_POST['new_category_name'])) {
            $categoryId = Product::createProductCategory($currentStore['id'], $_POST['new_category_name']);
        }

        // Image upload
        $imagePath = null;
        if (!empty($_FILES['image']['tmp_name'])) {
            $up = validate_and_upload_image($_FILES['image'], UPLOADS_PATH . '/products');
            if ($up['success']) {
                $imagePath = 'products/' . $up['filename'];
            }
        }

        Product::create([
            'store_id'            => $currentStore['id'],
            'category_id'         => $categoryId,
            'name'                => $_POST['name'] ?? '',
            'description'         => $_POST['description'] ?? '',
            'price'               => (float)($_POST['price'] ?? 0),
            'unit'                => $_POST['unit'] ?? 'pcs',
            'stock_mode'          => $_POST['stock_mode'] ?? 'unmanaged',
            'stock_quantity'      => (int)($_POST['stock_quantity'] ?? 0),
            'availability_status' => $_POST['availability_status'] ?? 'available',
            'image_path'          => $imagePath,
            'is_active'           => isset($_POST['is_active']) ? 1 : 0
        ]);

        set_flash('success', 'Produk berhasil ditambahkan ke katalog toko!');
        redirect('owner/products');
    }

    if (isset($segments[1]) && $segments[1] === 'products' && isset($segments[3]) && $segments[3] === 'edit') {
        if (!$currentStore) redirect('owner/store');
        $productId = (int)$segments[2];
        $product = Product::findById($productId);

        if (!$product || (int)$product['store_id'] !== (int)$currentStore['id']) {
            set_flash('danger', 'Produk tidak ditemukan atau bukan milik toko Anda.');
            redirect('owner/products');
        }

        $productCategories = Product::getProductCategories($currentStore['id']);
        view('owner/products/form', compact('product', 'productCategories'), 'owner');
        exit;
    }

    if (isset($segments[1]) && $segments[1] === 'products' && isset($segments[3]) && $segments[3] === 'update' && $method === 'POST') {
        validate_csrf_or_die();
        if (!$currentStore) redirect('owner/store');
        $productId = (int)$segments[2];
        $product = Product::findById($productId);

        if (!$product || (int)$product['store_id'] !== (int)$currentStore['id']) {
            set_flash('danger', 'Produk tidak ditemukan.');
            redirect('owner/products');
        }

        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        if (!empty($_POST['new_category_name'])) {
            $categoryId = Product::createProductCategory($currentStore['id'], $_POST['new_category_name']);
        }

        $updateData = [
            'category_id'         => $categoryId,
            'name'                => $_POST['name'] ?? '',
            'description'         => $_POST['description'] ?? '',
            'price'               => (float)($_POST['price'] ?? 0),
            'unit'                => $_POST['unit'] ?? 'pcs',
            'stock_mode'          => $_POST['stock_mode'] ?? 'unmanaged',
            'stock_quantity'      => (int)($_POST['stock_quantity'] ?? 0),
            'availability_status' => $_POST['availability_status'] ?? 'available',
            'is_active'           => isset($_POST['is_active']) ? 1 : 0
        ];

        if (!empty($_FILES['image']['tmp_name'])) {
            $up = validate_and_upload_image($_FILES['image'], UPLOADS_PATH . '/products');
            if ($up['success']) {
                $updateData['image_path'] = 'products/' . $up['filename'];
            }
        }

        Product::update($productId, $currentStore['id'], $updateData);
        set_flash('success', 'Data produk berhasil diperbarui.');
        redirect('owner/products');
    }

    if (isset($segments[1]) && $segments[1] === 'products' && isset($segments[3]) && $segments[3] === 'delete' && $method === 'POST') {
        validate_csrf_or_die();
        if (!$currentStore) redirect('owner/store');
        $productId = (int)$segments[2];

        Product::delete($productId, $currentStore['id']);
        set_flash('success', 'Produk berhasil dihapus dari katalog.');
        redirect('owner/products');
    }

    // Owner Orders Management
    if ($route === 'owner/orders') {
        if (!$currentStore) redirect('owner/store');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'status'  => $_GET['status'] ?? '',
            'keyword' => $_GET['keyword'] ?? ''
        ];
        $orders = Order::getByStoreId($currentStore['id'], $filters, $page, 20);
        $totalOrders = Order::countByStoreId($currentStore['id'], $filters);
        $totalPages = ceil($totalOrders / 20);
        $currentPage = $page;

        view('owner/orders/index', compact('orders', 'totalPages', 'currentPage'), 'owner');
        exit;
    }

    if (isset($segments[1]) && $segments[1] === 'orders' && isset($segments[2]) && is_numeric($segments[2]) && !isset($segments[3])) {
        if (!$currentStore) redirect('owner/store');
        $orderId = (int)$segments[2];
        $order = Order::findById($orderId);

        if (!$order || (int)$order['store_id'] !== (int)$currentStore['id']) {
            set_flash('danger', 'Pesanan tidak ditemukan.');
            redirect('owner/orders');
        }

        $items = Order::getOrderItems($orderId);
        view('owner/orders/detail', compact('order', 'items'), 'owner');
        exit;
    }

    if (isset($segments[1]) && $segments[1] === 'orders' && isset($segments[3]) && $segments[3] === 'status' && $method === 'POST') {
        validate_csrf_or_die();
        if (!$currentStore) redirect('owner/store');
        $orderId = (int)$segments[2];
        $status = $_POST['status'] ?? '';

        Order::updateStatus($orderId, $currentStore['id'], $status);
        set_flash('success', 'Status pesanan berhasil diperbarui.');
        redirect('owner/orders/' . $orderId);
    }

    // Owner Store Photos
    if ($route === 'owner/photos') {
        if (!$currentStore) redirect('owner/store');
        $photos = Store::getPhotos($currentStore['id']);
        view('owner/photos', compact('photos'), 'owner');
        exit;
    }

    if ($route === 'owner/photos/upload' && $method === 'POST') {
        validate_csrf_or_die();
        if (!$currentStore) redirect('owner/store');

        if (!empty($_FILES['photo']['tmp_name'])) {
            $up = validate_and_upload_image($_FILES['photo'], UPLOADS_PATH . '/stores');
            if ($up['success']) {
                Store::addPhoto($currentStore['id'], 'stores/' . $up['filename'], $_POST['caption'] ?? null);
                set_flash('success', 'Foto berhasil ditambahkan ke galeri.');
            } else {
                set_flash('danger', $up['error']);
            }
        }
        redirect('owner/photos');
    }

    if (isset($segments[1]) && $segments[1] === 'photos' && isset($segments[3]) && $segments[3] === 'delete' && $method === 'POST') {
        validate_csrf_or_die();
        if (!$currentStore) redirect('owner/store');
        $photoId = (int)$segments[2];

        Store::deletePhoto($photoId, $currentStore['id']);
        set_flash('success', 'Foto berhasil dihapus.');
        redirect('owner/photos');
    }
}

// 5. ADMIN DASHBOARD
if (str_starts_with($route, 'admin/')) {
    require_admin();

    if ($route === 'admin/dashboard') {
        $totalStores = Store::countStores([]);
        $verifiedStores = Store::countStores(['verification_status' => 'verified']);
        $pendingStores = Store::countStores(['verification_status' => 'pending']);
        $totalProducts = Product::countAll();
        $totalUsers = User::countAll();
        $totalOrders = Order::countAll();
        $pendingStoreList = Store::getAllForAdmin(['verification_status' => 'pending'], 1, 5);

        view('admin/dashboard', compact('totalStores', 'verifiedStores', 'pendingStores', 'totalProducts', 'totalUsers', 'totalOrders', 'pendingStoreList'), 'admin');
        exit;
    }

    if ($route === 'admin/stores') {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'keyword'             => $_GET['keyword'] ?? '',
            'verification_status' => $_GET['verification_status'] ?? '',
            'status'              => $_GET['status'] ?? '',
            'province_id'         => $_GET['province_id'] ?? '',
            'regency_id'          => $_GET['regency_id'] ?? '',
            'district_id'         => $_GET['district_id'] ?? ''
        ];

        $stores = Store::getAllForAdmin($filters, $page, 20);
        $totalStores = Store::countStores($filters);
        $totalPages = ceil($totalStores / 20);
        $currentPage = $page;
        $provinces = Region::getProvinces();

        view('admin/stores/index', compact('stores', 'totalPages', 'currentPage', 'provinces'), 'admin');
        exit;
    }

    if (isset($segments[1]) && $segments[1] === 'stores' && isset($segments[3]) && $segments[3] === 'verify') {
        $storeId = (int)$segments[2];
        $store = Store::findById($storeId);
        if (!$store) {
            set_flash('danger', 'Toko tidak ditemukan.');
            redirect('admin/stores');
        }

        $verificationHistory = Store::getVerificationHistory($storeId);
        view('admin/stores/verify', compact('store', 'verificationHistory'), 'admin');
        exit;
    }

    if (isset($segments[1]) && $segments[1] === 'stores' && isset($segments[4]) && $segments[4] === 'process' && $method === 'POST') {
        validate_csrf_or_die();
        $storeId = (int)$segments[2];
        $status = $_POST['status'] ?? 'unverified';
        $storeStatus = $_POST['store_status'] ?? 'active';
        $notes = $_POST['notes'] ?? '';
        $adminUser = auth_user();

        // Record verification decision into audit log
        Store::setVerificationStatus($storeId, $status, $notes, $adminUser['id']);

        // Update active/suspended status if changed
        Database::query("UPDATE stores SET status = ? WHERE id = ?", [$storeStatus, $storeId]);

        set_flash('success', 'Keputusan verifikasi dan status toko berhasil disimpan ke audit log.');
        redirect('admin/stores/' . $storeId . '/verify');
    }

    if ($route === 'admin/categories') {
        $categories = Category::getAll();
        view('admin/categories/index', compact('categories'), 'admin');
        exit;
    }

    if ($route === 'admin/categories/save' && $method === 'POST') {
        validate_csrf_or_die();
        Category::create([
            'name'        => $_POST['name'] ?? '',
            'description' => $_POST['description'] ?? '',
            'is_popular'  => isset($_POST['is_popular']) ? 1 : 0
        ]);
        set_flash('success', 'Kategori usaha baru berhasil ditambahkan.');
        redirect('admin/categories');
    }

    if (isset($segments[1]) && $segments[1] === 'categories' && isset($segments[3]) && $segments[3] === 'delete' && $method === 'POST') {
        validate_csrf_or_die();
        Category::delete((int)$segments[2]);
        set_flash('success', 'Kategori usaha berhasil dihapus.');
        redirect('admin/categories');
    }

    if ($route === 'admin/users') {
        $users = User::getAll(50);
        view('admin/users/index', compact('users'), 'admin');
        exit;
    }

    if ($route === 'admin/orders') {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'status'  => $_GET['status'] ?? '',
            'keyword' => $_GET['keyword'] ?? ''
        ];
        $orders = Order::getAllForAdmin($filters, $page, 25);
        view('admin/orders/index', compact('orders'), 'admin');
        exit;
    }

    if ($route === 'admin/analytics') {
        $localBi = Analytics::getLocalBiSummary();
        $mba = Analytics::getMarketBasketSnapshot();
        view('admin/analytics', compact('localBi', 'mba'), 'admin');
        exit;
    }
}

// 6. STORE PUBLIC DETAIL & PRODUCT DETAIL
// Supports /toko/{store_slug} and direct /{store_slug}
$possibleStoreSlug = ($segments[0] === 'toko' && isset($segments[1])) ? $segments[1] : $segments[0];
$store = Store::findBySlug($possibleStoreSlug);

if ($store) {
    // Check if this is a product detail: /toko/{store_slug}/{product_slug} or /{store_slug}/{product_slug}
    $productSlug = ($segments[0] === 'toko' && isset($segments[2])) ? $segments[2] : ($segments[1] ?? null);

    if ($productSlug) {
        $product = Product::findByStoreAndSlug($store['id'], $productSlug);
        if ($product) {
            view('store/product_detail', compact('store', 'product'));
            exit;
        }
    }

    // View Store Detail Page
    $productFilters = ['is_active' => 1];
    if (!empty($_GET['cat'])) {
        $productFilters['category_id'] = (int)$_GET['cat'];
    }
    if (!empty($_GET['q'])) {
        $productFilters['keyword'] = $_GET['q'];
    }

    $products = Product::getByStoreId($store['id'], $productFilters);
    $productCategories = Product::getProductCategories($store['id']);
    $photos = Store::getPhotos($store['id']);
    $categories = Store::getStoreCategories($store['id']);

    view('store/show', compact('store', 'products', 'productCategories', 'photos', 'categories'));
    exit;
}

// 7. 404 NOT FOUND
http_response_code(404);
view('home/static', [
    'pageKey'   => 'not-found',
    'pageTitle' => '404 — Halaman Tidak Ditemukan'
]);

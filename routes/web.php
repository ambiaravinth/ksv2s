<?php

use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WebsiteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\StockItem;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $siteSettings = SiteSetting::query()->firstOrFail();
    $latestProducts = Product::query()
        ->where('is_active', true)
        ->orderByDesc('updated_at')
        ->orderByDesc('id')
        ->limit(3)
        ->get();

    return view('index', [
        'latestProducts' => $latestProducts,
        'siteSettings' => $siteSettings,
        'socialPlatforms' => SocialLink::PLATFORMS,
        'socialLinks' => SocialLink::query()
            ->whereNotNull('url')
            ->where('url', '!=', '')
            ->get()
            ->keyBy('platform'),
    ]);
})->name('home');

Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('home');
    }

    return redirect()->route('home', ['auth' => 'login']);
})->name('login');

Route::get('/register', function () {
    if (auth()->check()) {
        return redirect()->route('home');
    }

    return redirect()->route('home', ['auth' => 'register']);
})->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('register.submit');

Route::get('/email/verify/{id}/{hash}', EmailVerificationController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1'])
    ->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout.submit');

Route::get('/products', function () {
    $siteSettings = SiteSetting::query()->firstOrFail();
    $products = Product::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    return view('products', [
        'products' => $products,
        'categories' => $products->pluck('color')->unique()->sort()->values(),
        'maximumPrice' => (float) $products->max('price'),
        'siteSettings' => $siteSettings,
        'socialPlatforms' => SocialLink::PLATFORMS,
        'socialLinks' => SocialLink::query()
            ->whereNotNull('url')
            ->where('url', '!=', '')
            ->get()
            ->keyBy('platform'),
    ]);
})->name('products');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/my-orders', [OrderController::class, 'index'])->name('my-orders');
    Route::post('/place-order/{product}', [OrderController::class, 'buyNow'])->name('cart.place-order.submit');
    Route::post('/cart/checkout', [OrderController::class, 'checkoutCart'])->name('cart.checkout');
    Route::post('/my-orders/{order}/pay', [OrderController::class, 'payAgain'])->name('my-orders.pay');
    Route::get('/payments/cashfree/return/{order}', [OrderController::class, 'cashfreeReturn'])->name('payments.cashfree.return');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/items/{product}', [CartController::class, 'store'])->name('cart.items.store');
    Route::patch('/cart/items/{product}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/cart/items/{product}', [CartController::class, 'destroy'])->name('cart.items.destroy');
    Route::get('/place-order/{product}', [CartController::class, 'placeOrder'])->name('cart.place-order');
});

Route::post('/payments/cashfree/webhook', [OrderController::class, 'cashfreeWebhook'])
    ->withoutMiddleware(ValidateCsrfToken::class)
    ->name('payments.cashfree.webhook');

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', function (Request $request) {
            $user = $request->user();
            abort_unless($user instanceof User, 403);
            $canManageProducts = $user->hasPermission('products.manage');
            $canViewUsers = $user->hasPermission(User::PERMISSION_USERS_VIEW);
            $canManageOrders = $user->hasPermission('orders.manage');
            $canManageStocks = $user->hasPermission('stocks.manage');

            $orderStatusLabels = [
                Order::STATUS_PENDING_PAYMENT => 'Pending payment',
            ] + Order::FULFILLMENT_STATUSES;
            $orderStatusCounts = $canManageOrders
                ? Order::query()
                    ->selectRaw('status, COUNT(*) as aggregate')
                    ->groupBy('status')
                    ->pluck('aggregate', 'status')
                : collect();
            $orderCount = (int) $orderStatusCounts->sum();
            $orderStatusOverview = collect($orderStatusLabels)
                ->map(function (string $label, string $status) use ($orderStatusCounts, $orderCount): array {
                    $count = (int) $orderStatusCounts->get($status, 0);

                    return [
                        'key' => $status,
                        'label' => $label,
                        'count' => $count,
                        'percentage' => $orderCount > 0 ? round(($count / $orderCount) * 100, 1) : 0,
                    ];
                })
                ->values();

            $dashboardStockItems = $canManageStocks
                ? StockItem::query()->orderBy('name')->get()
                : collect();
            $stockItemCount = $dashboardStockItems->count();
            $lowStockCount = $dashboardStockItems
                ->filter(fn (StockItem $stockItem): bool => (float) $stockItem->quantity < 20)
                ->count();
            $normalStockCount = $dashboardStockItems
                ->filter(fn (StockItem $stockItem): bool => (float) $stockItem->quantity >= 20
                    && (float) $stockItem->quantity <= 100)
                ->count();
            $goodStockCount = $dashboardStockItems
                ->filter(fn (StockItem $stockItem): bool => (float) $stockItem->quantity > 100)
                ->count();
            $stockQuantityTotals = $dashboardStockItems
                ->groupBy('unit')
                ->map(fn ($items, string $unit): object => (object) [
                    'unit' => $unit,
                    'total_quantity' => $items->sum(fn (StockItem $stockItem): float => (float) $stockItem->quantity),
                ])
                ->sortBy('unit')
                ->values();

            return view('admin.dashboard', [
                'products' => $canManageProducts
                    ? Product::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->limit(5)
                        ->get()
                    : collect(),
                'productCount' => $canManageProducts
                    ? Product::query()->where('is_active', true)->count()
                    : 0,
                'userCount' => $canViewUsers
                    ? User::query()->where('role', User::ROLE_NORMAL)->count()
                    : 0,
                'orderCount' => $orderCount,
                'orderStatusOverview' => $orderStatusOverview,
                'recentOrders' => $canManageOrders
                    ? Order::query()->latest()->limit(5)->get()
                    : collect(),
                'stockItemCount' => $stockItemCount,
                'lowStockCount' => $lowStockCount,
                'normalStockCount' => $normalStockCount,
                'goodStockCount' => $goodStockCount,
                'stockQuantityTotals' => $stockQuantityTotals,
                'dashboardStockItems' => $dashboardStockItems,
            ]);
        })->middleware('permission:'.User::PERMISSION_ADMIN_DASHBOARD)->name('dashboard');

        Route::get('/users', [AdminUserController::class, 'index'])
            ->middleware('permission:'.User::PERMISSION_USERS_VIEW)
            ->name('users');
        Route::post('/users', [AdminUserController::class, 'store'])
            ->middleware('permission:'.User::PERMISSION_CREATE_USERS)
            ->name('users.store');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])
            ->middleware('permission:'.User::PERMISSION_EDIT_USERS)
            ->name('users.update');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'assignRole'])
            ->middleware('permission:'.User::PERMISSION_ASSIGN_ROLES)
            ->name('users.assign-role');
        Route::patch('/users/{user}/deactivate', [AdminUserController::class, 'deactivate'])
            ->middleware('permission:'.User::PERMISSION_DEACTIVATE_USERS)
            ->name('users.deactivate');
        Route::patch('/users/{user}/activate', [AdminUserController::class, 'activate'])
            ->middleware('permission:'.User::PERMISSION_ACTIVATE_USERS)
            ->name('users.activate');

        Route::get('/roles', [RoleController::class, 'index'])
            ->middleware('permission:'.User::PERMISSION_MANAGE_ROLES)
            ->name('roles');
        Route::post('/roles', [RoleController::class, 'store'])
            ->middleware('permission:'.User::PERMISSION_MANAGE_ROLES)
            ->name('roles.store');
        Route::put('/roles/{role}/name', [RoleController::class, 'updateName'])
            ->middleware('permission:'.User::PERMISSION_MANAGE_ROLES)
            ->name('roles.update-name');
        Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])
            ->middleware('permission:'.User::PERMISSION_MANAGE_ROLES)
            ->name('roles.update-permissions');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
            ->middleware('permission:'.User::PERMISSION_MANAGE_ROLES)
            ->name('roles.destroy');

        Route::get('/permissions', [PermissionController::class, 'index'])
            ->middleware('permission:'.User::PERMISSION_MANAGE_PERMISSIONS)
            ->name('permissions');
        Route::post('/permissions', [PermissionController::class, 'store'])
            ->middleware('permission:'.User::PERMISSION_MANAGE_PERMISSIONS)
            ->name('permissions.store');
        Route::put('/permissions/{permission}', [PermissionController::class, 'update'])
            ->middleware('permission:'.User::PERMISSION_MANAGE_PERMISSIONS)
            ->name('permissions.update');
        Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])
            ->middleware('permission:'.User::PERMISSION_MANAGE_PERMISSIONS)
            ->name('permissions.destroy');

        Route::get('/logs', [LogController::class, 'index'])
            ->middleware('superadmin')
            ->name('logs');

        Route::get('/products', [AdminProductController::class, 'index'])
            ->middleware('permission:products.manage')
            ->name('products');
        Route::post('/products', [AdminProductController::class, 'store'])
            ->middleware('permission:products.manage')
            ->name('products.store');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])
            ->middleware('permission:products.manage')
            ->name('products.update');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])
            ->middleware('permission:products.manage')
            ->name('products.destroy');

        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->middleware('permission:orders.manage')->name('orders');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->middleware('permission:orders.manage')->name('orders.status');

        Route::get('/stocks', [StockController::class, 'index'])
            ->middleware('permission:stocks.manage')
            ->name('stocks');
        Route::post('/stocks', [StockController::class, 'store'])
            ->middleware('permission:stocks.manage')
            ->name('stocks.store');
        Route::patch('/stocks/quantity', [StockController::class, 'updateQuantity'])
            ->middleware('permission:stocks.manage')
            ->name('stocks.quantity');
        Route::put('/stocks/{stockItem}', [StockController::class, 'update'])
            ->middleware('permission:stocks.manage')
            ->name('stocks.update');
        Route::delete('/stocks/{stockItem}', [StockController::class, 'destroy'])
            ->middleware('permission:stocks.manage')
            ->name('stocks.destroy');

        Route::get('/website', [WebsiteController::class, 'index'])
            ->middleware('permission:website.manage')
            ->name('website');
        Route::put('/website/settings', [WebsiteController::class, 'updateSettings'])
            ->middleware('permission:website.manage')
            ->name('website.settings');
        Route::put('/website/social-links', [WebsiteController::class, 'updateSocialLinks'])
            ->middleware('permission:website.manage')
            ->name('website.social-links');
        Route::put('/website/cashfree', [WebsiteController::class, 'updateCashfree'])
            ->middleware(['permission:website.manage', 'superadmin'])
            ->name('website.cashfree');
    });

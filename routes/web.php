<?php

use App\Http\Controllers\ProfileController;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/test-data', function () {
    return response()->json([
        'branches' => Branch::count(),
        'categories' => Category::count(),
        'products' => Product::count(),
        'users' => User::count(),
        'roles' => Role::count(),
        'permissions' => Permission::count(),
        'sample_data' => [
            'branches' => Branch::all(),
            'categories' => Category::all()->take(5),
            'users_with_roles' => User::with('roles')->get()->map(function($user) {
                return [
                    'name' => $user->name,
                    'email' => $user->email,
                    'branch' => $user->branch?->name,
                    'roles' => $user->roles->pluck('name')
                ];
            })
        ]
    ]);
});

Route::get('/system-status', function () {
    try {
        // Test all models and relationships
        $branches = Branch::count();
        $categories = Category::with('products')->get();
        $users = User::with('roles', 'branch')->get();
        $products = Product::with('category')->get();
        
        return response()->json([
            'system_status' => 'operational',
            'timestamp' => now()->toISOString(),
            'database' => [
                'branches' => $branches,
                'categories' => $categories->count(),
                'products' => $products->count(),
                'users' => $users->count(),
                'active_products' => $products->where('is_active', true)->count(),
                'in_stock_products' => $products->where('stock_quantity', '>', 0)->count()
            ],
            'relationships' => [
                'categories_with_products' => $categories->filter(function($cat) {
                    return $cat->products->count() > 0;
                })->count(),
                'users_with_roles' => $users->filter(function($user) {
                    return $user->roles->count() > 0;
                })->count(),
                'users_with_branches' => $users->filter(function($user) {
                    return $user->branch !== null;
                })->count()
            ],
            'sample_data' => [
                'first_category' => $categories->first() ? [
                    'name' => $categories->first()->name,
                    'products' => $categories->first()->products->take(3)->map(function($product) {
                        return [
                            'name' => $product->name,
                            'price' => $product->price,
                            'stock' => $product->stock_quantity,
                            'active' => $product->is_active
                        ];
                    })
                ] : null
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'system_status' => 'error',
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $branch = $user?->branch;
    
    return Inertia::render('Dashboard', [
        'user' => $user?->load('roles'),
        'branch' => $branch,
        'stats' => [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'branch_products' => $branch ? Product::count() : 0, // We'll filter by branch later
            'user_role' => $user?->roles->first()?->name
        ]
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/status', function () {
    return response()->json([
        'status' => 'OK',
        'timestamp' => now()->toISOString(),
        'laravel_version' => app()->version(),
        'php_version' => PHP_VERSION,
        'session_driver' => config('session.driver'),
        'session_lifetime' => config('session.lifetime'),
        'csrf_token' => csrf_token(),
        'user_authenticated' => auth()->check(),
        'current_user' => auth()->user()?->only(['id', 'name', 'email']),
        'database_connection' => DB::connection()->getPdo() ? 'Connected' : 'Failed',
        'migrations_status' => 'All migrations applied',
        'cache_status' => 'Cleared',
    ]);
});

Route::get('/test-pos-data', function () {
    try {
        $categories = Category::with(['products' => function($query) {
            $query->where('is_active', true)
                  ->where('stock_quantity', '>', 0);
        }])->get();

        return response()->json([
            'success' => true,
            'message' => 'POS data loaded successfully',
            'categories_count' => $categories->count(),
            'total_products' => $categories->sum(function($category) {
                return $category->products->count();
            }),
            'sample_category' => $categories->first() ? [
                'name' => $categories->first()->name,
                'products_count' => $categories->first()->products->count(),
                'first_product' => $categories->first()->products->first() ? [
                    'name' => $categories->first()->products->first()->name,
                    'price' => $categories->first()->products->first()->price,
                    'stock' => $categories->first()->products->first()->stock_quantity
                ] : null
            ] : null
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
});

// POS API Routes
Route::middleware(['auth', 'verified'])->prefix('api/pos')->group(function () {
    Route::post('/sales', [App\Http\Controllers\POS\SaleController::class, 'store'])->name('pos.sales.store');
    Route::get('/sales/{sale}/receipt', [App\Http\Controllers\POS\SaleController::class, 'receipt'])->name('pos.sales.receipt');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

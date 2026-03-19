<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

// Public Portfolio
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');

// Serve storage files for flat deployment structure
// (storage symlink conflicts with actual storage directory)
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);

    if (!file_exists($filePath)) {
        abort(404);
    }

    $mimeType = mime_content_type($filePath);

    return response()->file($filePath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('storage.serve');

// Admin Auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Panel (auth protected)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('photos', PhotoController::class)->except(['show']);
    Route::resource('categories', CategoryController::class);
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

// ============================================================
// DEPLOYMENT HELPER - Access via: yourdomain.com/deploy-setup
// DELETE THIS ROUTE AFTER DEPLOYMENT IS COMPLETE!
// ============================================================
Route::get('/deploy-setup', function () {
    $output = '<html><head><title>Deploy Setup</title>'
        . '<style>body{font-family:Arial,sans-serif;max-width:800px;margin:40px auto;padding:20px;background:#0a0b0f;color:#e4e4e7;}'
        . 'h1{color:#a78bfa;}h2{color:#f59e0b;margin-top:30px;}.ok{color:#22c55e;}.err{color:#ef4444;}'
        . 'a{display:inline-block;margin:8px 4px;padding:10px 20px;background:#a78bfa;color:#fff;text-decoration:none;border-radius:8px;}'
        . 'a:hover{background:#8b5cf6;}.warn{background:#1a1b2e;border:1px solid #f59e0b;padding:12px;border-radius:8px;margin:16px 0;}</style></head><body>';
    $output .= '<h1>🚀 Deploy Setup Panel</h1>';
    $output .= '<div class="warn">⚠️ <strong>HAPUS route ini dari routes/web.php setelah deploy selesai!</strong></div>';

    $step = request('step');

    if (!$step) {
        $output .= '<h2>Pilih langkah:</h2>';
        $output .= '<a href="?step=migrate">1. Buat Tabel Database (Migrate)</a><br>';
        $output .= '<a href="?step=seed">2. Isi Data Awal (Seed)</a><br>';
        $output .= '<a href="?step=storage">3. Link Folder Media (Storage Link)</a><br>';
        $output .= '<a href="?step=permission">4. Fix Permission</a><br>';
        $output .= '<a href="?step=all">⚡ Jalankan Semua Sekaligus</a><br>';
        $output .= '<h2>Status:</h2>';

        // Check DB connection
        try {
            \Illuminate\Support\Facades\DB::connection()->getPdo();
            $output .= '<p class="ok">✅ Database Connected: ' . config('database.connections.mysql.database') . '</p>';
        } catch (\Exception $e) {
            $output .= '<p class="err">❌ Database Error: ' . $e->getMessage() . '</p>';
        }

        // Check storage link
        if (file_exists(public_path('storage'))) {
            $output .= '<p class="ok">✅ Storage Link Active</p>';
        } else {
            $output .= '<p class="err">❌ Storage Link Belum Dibuat</p>';
        }

        // Check tables
        try {
            $tables = \Illuminate\Support\Facades\DB::select('SHOW TABLES');
            $output .= '<p class="ok">✅ Tables: ' . count($tables) . '</p>';
        } catch (\Exception $e) {
            $output .= '<p class="err">❌ Tables: belum ada</p>';
        }
    }

    if ($step === 'migrate' || $step === 'all') {
        $output .= '<h2>📦 Running Migrations...</h2>';
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $result = \Illuminate\Support\Facades\Artisan::output();
            $output .= '<pre class="ok">' . $result . '</pre>';
        } catch (\Exception $e) {
            $output .= '<p class="err">❌ ' . $e->getMessage() . '</p>';
        }
    }

    if ($step === 'seed' || $step === 'all') {
        $output .= '<h2>🌱 Running Seeder...</h2>';
        try {
            \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
            $result = \Illuminate\Support\Facades\Artisan::output();
            $output .= '<pre class="ok">' . ($result ?: 'Seeder completed!') . '</pre>';
        } catch (\Exception $e) {
            $output .= '<p class="err">❌ ' . $e->getMessage() . '</p>';
        }
    }

    if ($step === 'storage' || $step === 'all') {
        $output .= '<h2>🔗 Creating Storage Link...</h2>';
        try {
            \Illuminate\Support\Facades\Artisan::call('storage:link');
            $output .= '<p class="ok">✅ Storage Linked!</p>';
        } catch (\Exception $e) {
            // Manual symlink fallback
            $target = storage_path('app/public');
            $link = public_path('storage');
            if (!file_exists($link)) {
                @symlink($target, $link);
                if (file_exists($link)) {
                    $output .= '<p class="ok">✅ Storage Linked (manual)!</p>';
                } else {
                    $output .= '<p class="err">❌ ' . $e->getMessage() . '</p>';
                }
            } else {
                $output .= '<p class="ok">✅ Storage Link already exists!</p>';
            }
        }
    }

    if ($step === 'permission' || $step === 'all') {
        $output .= '<h2>🔑 Fixing Permissions...</h2>';
        try {
            @chmod(storage_path(), 0775);
            @chmod(base_path('bootstrap/cache'), 0775);
            $dirs = ['storage/app', 'storage/app/public', 'storage/app/public/photos',
                     'storage/app/public/videos', 'storage/app/public/thumbnails',
                     'storage/app/public/profile', 'storage/app/public/showreel',
                     'storage/app/public/cv', 'storage/framework',
                     'storage/framework/cache', 'storage/framework/sessions',
                     'storage/framework/views', 'storage/logs'];
            foreach ($dirs as $dir) {
                $path = base_path($dir);
                if (!file_exists($path)) {
                    @mkdir($path, 0775, true);
                }
                @chmod($path, 0775);
            }
            $output .= '<p class="ok">✅ Permissions Fixed!</p>';
        } catch (\Exception $e) {
            $output .= '<p class="err">❌ ' . $e->getMessage() . '</p>';
        }
    }

    if ($step) {
        $output .= '<br><a href="?">← Kembali ke Menu</a>';
    }

    $output .= '</body></html>';
    return $output;
});

<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function() {
    $designController = new \App\Http\Controllers\DesignController();
    $designs = $designController->getPublicDesigns();
    
    $settingsController = new \App\Http\Controllers\SettingsController();
    $settings = $settingsController->getPublicSettings();
    
    return view('yasin-tahlil', compact('designs', 'settings'));
})->name('home');

// Test Upload Route (temporary for debugging)
Route::get('/test-upload', function() {
    $storage = \Illuminate\Support\Facades\Storage::disk('public');
    $designs_path = 'designs';
    
    $info = [
        'storage_path' => storage_path('app/public'),
        'designs_folder_exists' => $storage->exists($designs_path),
        'designs_folder_path' => storage_path('app/public/' . $designs_path),
        'can_write' => is_writable(storage_path('app/public')),
        'public_link_exists' => file_exists(public_path('storage')),
        'public_link_target' => readlink(public_path('storage')),
    ];
    
    return response()->json($info);
});

Route::get('/test-designs', function() {
    $controller = new \App\Http\Controllers\DesignController();
    $designs = $controller->getPublicDesigns();
    
    return response()->json([
        'designs_count' => count($designs),
        'designs' => $designs,
        'json_file_exists' => file_exists(storage_path('app/designs.json')),
        'json_path' => storage_path('app/designs.json'),
    ]);
});

// Simple upload test form
Route::get('/test-upload-form', function() {
    return '
    <!DOCTYPE html>
    <html>
    <head><title>Test Upload</title></head>
    <body style="padding: 50px; font-family: Arial;">
        <h2>Test Upload Gambar</h2>
        <form action="/test-upload-submit" method="POST" enctype="multipart/form-data">
            '.csrf_field().'
            <input type="file" name="image" accept="image/*" required><br><br>
            <button type="submit" style="padding: 10px 20px; background: #0d9488; color: white; border: none; border-radius: 5px; cursor: pointer;">Upload Test</button>
        </form>
    </body>
    </html>
    ';
});

Route::post('/test-upload-submit', function(\Illuminate\Http\Request $request) {
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = 'test_' . time() . '.' . $file->getClientOriginalExtension();
        
        $destinationPath = storage_path('app/public/designs');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
        
        $file->move($destinationPath, $filename);
        
        return 'File uploaded successfully!<br>Path: ' . $destinationPath . '/' . $filename . '<br><a href="/test-upload-form">Upload Again</a><br><a href="/admin/designs">Go to Admin</a>';
    }
    
    return 'No file uploaded!';
});

// Order Form
Route::view('/order', 'order-form')->name('order.form');
Route::post('/order/submit', function(\Illuminate\Http\Request $request) {
    // Handle order submission
    // For now, just redirect with success message
    return redirect()->route('home')->with('success', 'Pesanan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda via WhatsApp.');
})->name('order.submit');

// Authentication Routes
Route::view('/login', 'login')->name('login');
Route::post('/login', function(\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    
    // Check admin credentials
    if ($credentials['email'] === 'adminocean@gmail.com' && $credentials['password'] === 'admin123') {
        session([
            'admin_logged_in' => true,
            'admin_email' => $credentials['email'],
            'admin_name' => 'Admin Ocean',
        ]);
        return redirect()->route('admin.dashboard');
    }
    
    return back()->withErrors([
        'email' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
    ])->withInput();
})->name('login.post');

Route::post('/logout', function() {
    session()->flush();
    return redirect()->route('home');
})->name('logout');

Route::view('/register', 'register')->name('register');
Route::post('/register', function() {
    // Handle register logic here
    return redirect()->route('login');
})->name('register.post');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function() {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        return view('admin.dashboard');
    })->name('dashboard');
    
    // Orders Management
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.orders.index');
        })->name('index');
        
        Route::get('/{id}', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.orders.show');
        })->name('show');
        
        Route::post('/', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            // Store new order
            return redirect()->route('admin.orders.index');
        })->name('store');
        
        Route::put('/{id}', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            // Update order
            return redirect()->route('admin.orders.show', $id);
        })->name('update');
        
        Route::delete('/{id}', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            // Delete order
            return redirect()->route('admin.orders.index');
        })->name('destroy');
    });
    
    // Products Management
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.products.index');
        })->name('index');
        
        Route::get('/create', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.products.create');
        })->name('create');
        
        Route::post('/', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            // Store new product
            return redirect()->route('admin.products.index');
        })->name('store');
        
        Route::get('/{id}', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.products.show');
        })->name('show');
        
        Route::get('/{id}/edit', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.products.edit');
        })->name('edit');
        
        Route::put('/{id}', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            // Update product
            return redirect()->route('admin.products.show', $id);
        })->name('update');
        
        Route::delete('/{id}', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            // Delete product
            return redirect()->route('admin.products.index');
        })->name('destroy');
    });
    
    // Customers Management
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.customers.index');
        })->name('index');
        
        Route::get('/{id}', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.customers.show');
        })->name('show');
        
        Route::put('/{id}', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            // Update customer
            return redirect()->route('admin.customers.show', $id);
        })->name('update');
        
        Route::delete('/{id}', function($id) {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            // Delete customer
            return redirect()->route('admin.customers.index');
        })->name('destroy');
    });
    
    // Designs Management (Cover Designs)
    Route::prefix('designs')->name('designs.')->group(function () {
        Route::get('/', [\App\Http\Controllers\DesignController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\DesignController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\DesignController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\DesignController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\DesignController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\DesignController::class, 'destroy'])->name('destroy');
    });
    
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.reports.index');
        })->name('index');
        
        Route::get('/sales', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.reports.sales');
        })->name('sales');
        
        Route::get('/customers', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.reports.customers');
        })->name('customers');
        
        Route::get('/products', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            return view('admin.reports.products');
        })->name('products');
        
        Route::get('/export', function() {
            if (!session('admin_logged_in')) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            // Export report logic
            return response()->download('report.pdf');
        })->name('export');
    });
    
    // Settings
    Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings');
    
    Route::post('/settings', [\App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
    
});

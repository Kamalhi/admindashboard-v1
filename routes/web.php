<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;

// route login-daftar
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// End rout login-daftar



// Route::get('/', function () {
//     return view('pages.dashboard');
// });

Route::get('/', [DashboardController::class, 'index']);

Route::resource('produk', ProductController::class);

// Route::get('/produk', function(){
//     return view('pages.produk');
// });

Route::get('/transaksi', function(){
    return view('pages.transaksi');
});

Route::get('/pelanggan', function(){
    return view('pages.pelanggan');
});

Route::get('/laporan', function(){
    return view('pages.laporan');
});

Route::get('/pengaturan', function(){
    return view('pages.settings');
});

Route::get('/bantuan', function(){
    return view('pages.help');
});


Route::get('/login', function(){
    return redirect('/');
})->name('login');
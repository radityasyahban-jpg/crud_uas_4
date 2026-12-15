<?php

use Illuminate\Support\Facades\Route;
use App\Models\Workshop;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\WorkshopPdfController;

// Halaman Utama Publik
Route::get('/', function () {
    $workshops = Workshop::latest()->get();
    return view('home', compact('workshops'));
})->name('home');

// Halaman Login
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.process');

Route::middleware('auth')->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::get('/admin/workshops/pdf', [WorkshopPdfController::class, 'export'])
        ->name('workshops.pdf');

    Route::resource('/admin/workshops', WorkshopController::class)
        ->names('workshops');
});

// SEMENTARA: hapus route ini setelah berhasil login
Route::get('/buat-admin-sekali', function () {
    try {
        $user = \App\Models\User::where('username', 'admin')->first() ?? new \App\Models\User();
        $user->forceFill(['username' => 'admin', 'password' => \Illuminate\Support\Facades\Hash::make('admin12345')]);

        foreach (['name' => 'Admin', 'email' => 'admin@gmail.com'] as $kolom => $nilai) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', $kolom)) {
                $user->forceFill([$kolom => $nilai]);
            }
        }

Route::get('/cek-admin', function () {
    $u = \App\Models\User::where('username', 'admin')->first();
    if (!$u) return 'User admin TIDAK ADA. Total user: ' . \App\Models\User::count();

    $cocok = \Illuminate\Support\Facades\Hash::check('admin12345', $u->password) ? 'YA' : 'TIDAK';
    $attempt = \Illuminate\Support\Facades\Auth::attempt(['username' => 'admin', 'password' => 'admin12345']) ? 'BERHASIL' : 'GAGAL';
    $model = config('auth.providers.users.model');

    return "User ada. Password cocok: $cocok | Auth::attempt: $attempt | Model auth: $model";
});

        $user->save();
        return 'Admin dibuat';
    } catch (\Throwable $e) {
        return 'Error: ' . $e->getMessage();
    }
});


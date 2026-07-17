<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;

// ===================== LOGIN =====================

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login']);


// ===================== REGISTER =====================

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function () {
    dd('Data register berhasil dikirim ke route POST!');
});


// ===================== USER =====================

Route::get('/dashboard', function () {
    return view('user.dashboard');
});

Route::get('/arsip', function () {
    return view('user.arsip');
});

Route::get('/upload', function () {
    return view('user.upload');
});

Route::get('/laporan', function () {
    return view('user.laporan');
});


// ===================== ADMIN =====================

Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/detailsurat', function () {
        return view('admin.detailsurat');
    })->name('admin.detailsurat');

    Route::get('/admin/arsipsurat', function () {
        return view('admin.arsipsurat');
    })->name('admin.arsipsurat');

    Route::get('/admin/laporan', function () {
        return view('admin.laporan');
    })->name('admin.laporan');

    Route::get('/admin/kelolauser', function () {
        return view('admin.kelolauser');
    })->name('admin.kelolauser');

    Route::get('/admin/tambahnrp', function () {
        return view('admin.tambahnrp');
    })->name('admin.tambahnrp');

    Route::get('/admin/logaktivitas', function () {
        return view('admin.logaktivitas');
    })->name('admin.logaktivitas');

});
// ===================== LOGOUT =====================

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login');

})->name('logout');
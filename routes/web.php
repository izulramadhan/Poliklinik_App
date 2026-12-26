<?php

use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\ObatStockController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\PoliController as AdminPoliController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;
use App\Http\Controllers\Pasien\PoliController;
use App\Http\Controllers\Pasien\RiwayatPoliController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'createRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegistration'])->middleware('throttle:6,1')->name('register.store');
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/dashboard', fn (Request $request) => redirect()->route(match ($request->user()->role) {
    'admin' => 'admin.dashboard',
    'dokter' => 'dokter.dashboard',
    default => 'pasien.dashboard',
}))->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profil/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->middleware('throttle:6,1')->name('profile.password.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/export/{resource}/{format}', ExportController::class)
        ->whereIn('resource', ['polis', 'dokter', 'pasien', 'obat'])
        ->whereIn('format', ['excel', 'pdf'])
        ->name('admin.exports.download');
    Route::resource('polis', AdminPoliController::class)->except('show')->parameters(['polis' => 'poli']);
    Route::resource('dokter', DokterController::class)->except('show');
    Route::resource('pasien', PasienController::class)->except('show');
    Route::get('/obat/{obat}/stok', [ObatStockController::class, 'index'])->name('obat.stock.index');
    Route::post('/obat/{obat}/stok', [ObatStockController::class, 'store'])->name('obat.stock.store');
    Route::resource('obat', ObatController::class)->except('show');
});

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'pasien'])->name('pasien.dashboard');
    Route::get('/daftar', [PoliController::class, 'get'])->name('pasien.daftar');
    Route::post('/daftar', [PoliController::class, 'submit'])->name('pasien.daftar.submit');
    Route::get('/riwayat-poli', [RiwayatPoliController::class, 'index'])->name('pasien.riwayat-poli.index');
    Route::get('/riwayat-poli/{id}', [RiwayatPoliController::class, 'show'])->whereNumber('id')->name('pasien.riwayat-poli.show');
});

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'dokter'])->name('dokter.dashboard');
    Route::resource('jadwal-periksa', JadwalPeriksaController::class)->except('show')
        ->parameters(['jadwal-periksa' => 'jadwal_periksa']);
    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])->name('periksa-pasien.index');
    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])->name('periksa-pasien.store');
    Route::get('/periksa-pasien/{id}', [PeriksaPasienController::class, 'create'])->whereNumber('id')->name('periksa-pasien.create');
    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])->name('riwayat-pasien.index');
    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])->whereNumber('id')->name('riwayat-pasien.show');
});

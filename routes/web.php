<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KontestanController as AdminKontestanController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PemilihController as AdminPemilihController;
use App\Http\Controllers\Admin\PeriodeVotingController as AdminPeriodeController;
use App\Http\Controllers\Pemilih\HomeController as PemilihHomeController;
use App\Http\Controllers\Pemilih\KlasemenController as PemilihKlasemenController;
use App\Http\Controllers\Pemilih\VotingController as PemilihVotingController;
use App\Http\Controllers\ProfileController;
use App\Interfaces\PeriodeVotingInterface;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function (PeriodeVotingInterface $periodeRepo) {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'periodeAktif' => $periodeRepo->getPeriodeAktif(),
    ]);
})->name('home');

// Rute Khusus Administrator
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
    Route::resource('kontestan', AdminKontestanController::class)->except(['show']);
    Route::get('pemilih', [AdminPemilihController::class, 'index'])->name('pemilih.index');
    Route::delete('pemilih/{user}', [AdminPemilihController::class, 'destroy'])->name('pemilih.destroy');
    Route::get('periode', [AdminPeriodeController::class, 'index'])->name('periode.index');
    Route::post('periode', [AdminPeriodeController::class, 'store'])->name('periode.store');
    Route::put('periode/{periode}', [AdminPeriodeController::class, 'update'])->name('periode.update');
    Route::patch('periode/{periode}/toggle', [AdminPeriodeController::class, 'toggleStatus'])->name('periode.toggle');
    Route::get('laporan/excel', [AdminLaporanController::class, 'exportExcel'])->name('laporan.excel');
    Route::get('laporan/pdf', [AdminLaporanController::class, 'exportPdf'])->name('laporan.pdf');
});

// Rute Khusus Pemilih
Route::middleware(['auth', 'role:pemilih'])->prefix('pemilih')->name('pemilih.')->group(function () {
    Route::get('/', [PemilihHomeController::class, 'index'])->name('index');
    Route::get('/kontestan/{id}', [PemilihHomeController::class, 'show'])->name('kontestan.show');
    Route::post('/voting', [PemilihVotingController::class, 'store'])->name('voting.store');
    Route::get('/klasemen', [PemilihKlasemenController::class, 'index'])->name('klasemen');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

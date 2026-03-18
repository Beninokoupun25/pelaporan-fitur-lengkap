<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Masyarakat\DashboardController as MasyarakatDashboard;
use App\Http\Controllers\Masyarakat\LaporanController as MasyarakatLaporan;
use App\Http\Controllers\Masyarakat\ProfileController as MasyarakatProfile;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\StatistikController as AdminStatistik;
use App\Http\Controllers\Admin\MapController as AdminMapController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboard;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporan;
use App\Http\Controllers\Petugas\PenangananController as PetugasPenanganan;
use App\Http\Controllers\Petugas\ProfileController as PetugasProfile;
use App\Http\Controllers\MapController;
use App\Http\Controllers\NotifikasiController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===========================================
// PUBLIC ROUTES (TIDAK PERLU LOGIN)
// ===========================================

// Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public Map Routes
Route::prefix('map')->name('map.')->group(function () {
    Route::get('/', [MapController::class, 'index'])->name('index');
    Route::get('/get-laporan', [MapController::class, 'getLaporan'])->name('get-laporan');
    Route::get('/get-laporan-by-status', [MapController::class, 'getLaporanByStatus'])->name('get-laporan-by-status');
    Route::get('/laporan/{id}', [MapController::class, 'getLaporanDetail'])->name('laporan-detail');
    Route::get('/heatmap', [MapController::class, 'getHeatmap'])->name('heatmap');
    Route::get('/statistik', [MapController::class, 'getStatistik'])->name('statistik');
});

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Forgot Password Routes (MENGGUNAKAN CONTROLLER)
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])
    ->middleware('guest')
    ->name('password.update');

// ===========================================
// PROTECTED ROUTES (HARUS LOGIN)
// ===========================================
Route::middleware(['auth'])->group(function () {
    
    // ===========================================
    // NOTIFIKASI ROUTES - UNTUK SEMUA USER
    // ===========================================
    Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
        Route::get('/', [NotifikasiController::class, 'index'])->name('index');
        Route::get('/recent', [NotifikasiController::class, 'getRecent'])->name('recent');
        Route::get('/count', [NotifikasiController::class, 'getUnreadCount'])->name('count');
        Route::get('/{id}', [NotifikasiController::class, 'show'])->name('show');
        Route::post('/{id}/read', [NotifikasiController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [NotifikasiController::class, 'markAllAsRead'])->name('read-all');
        Route::delete('/{id}', [NotifikasiController::class, 'destroy'])->name('destroy');
        Route::delete('/read/delete-all', [NotifikasiController::class, 'deleteAllRead'])->name('delete-all-read');
    });
    
    // Email Verification Routes
    Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
    
    // Dashboard berdasarkan role
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->isPetugas()) {
            return redirect()->route('petugas.dashboard');
        } else {
            return redirect()->route('masyarakat.dashboard');
        }
    })->name('dashboard');
    
        // masyarakat
    Route::prefix('masyarakat')->name('masyarakat.')->middleware(['auth', 'role:masyarakat'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [MasyarakatDashboard::class, 'index'])->name('dashboard');
        
        // Profile Routes
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/',                [MasyarakatProfile::class, 'index'])->name('index');
            Route::get('/edit',            [MasyarakatProfile::class, 'edit'])->name('edit');
            Route::put('/update',          [MasyarakatProfile::class, 'update'])->name('update');
            Route::get('/change-password', [MasyarakatProfile::class, 'changePasswordForm'])->name('change-password');
            Route::put('/change-password', [MasyarakatProfile::class, 'changePassword'])->name('change-password.update'); // ← nama berbeda
            Route::delete('/delete',       [MasyarakatProfile::class, 'delete'])->name('delete');
            Route::post('/upload-foto',    [MasyarakatProfile::class, 'uploadFoto'])->name('upload-foto');
            Route::delete('/remove-foto',  [MasyarakatProfile::class, 'removeFoto'])->name('remove-foto');
            Route::get('/activity-chart',  [MasyarakatProfile::class, 'getActivityChart'])->name('activity-chart');
        });
        
        // Laporan
        Route::resource('laporan', MasyarakatLaporan::class)->except(['edit', 'update', 'destroy']);
        Route::get('/laporan-json', [MasyarakatLaporan::class, 'getLaporanJson'])->name('laporan.json');
        Route::get('/laporan/{id}/track', [MasyarakatLaporan::class, 'track'])->name('laporan.track');
        Route::get('/laporan/{id}/cancel', [MasyarakatLaporan::class, 'cancel'])->name('laporan.cancel');
    });
    
    // admin
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::get('/dashboard/realtime', [AdminDashboard::class, 'getRealtimeData'])->name('dashboard.realtime');
        Route::get('/dashboard/laporan-json', [AdminDashboard::class, 'getLaporanJson'])->name('dashboard.laporan-json');
        Route::get('/laporan', [AdminLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{id}', [AdminLaporan::class, 'show'])->name('laporan.show');
        Route::put('/laporan/{id}/verifikasi', [AdminLaporan::class, 'verifikasi'])->name('laporan.verifikasi');
        Route::delete('/laporan/{id}', [AdminLaporan::class, 'destroy'])->name('laporan.destroy');
        Route::post('/laporan/{id}/assign', [AdminLaporan::class, 'assignPetugas'])->name('laporan.assign');
        Route::post('/laporan/bulk-verify', [AdminLaporan::class, 'bulkVerify'])->name('laporan.bulk-verify');
        Route::post('/laporan/bulk-delete', [AdminLaporan::class, 'bulkDelete'])->name('laporan.bulk-delete');
        Route::get('/get-petugas', [AdminLaporan::class, 'getPetugasList'])->name('get-petugas');
        Route::get('/laporan-map/get', [AdminLaporan::class, 'getLaporanMap'])->name('laporan.map');
        Route::get('/statistik/get', [AdminLaporan::class, 'getStatistik'])->name('statistik.get');
        
        // User Management
        Route::resource('user', AdminUser::class);
        Route::post('/user/bulk-delete', [AdminUser::class, 'bulkDelete'])->name('user.bulk-delete');
        Route::post('/user/{id}/verify-email', [AdminUser::class, 'verifyEmail'])->name('user.verify-email');
        Route::post('/user/{id}/reset-password', [AdminUser::class, 'resetPassword'])->name('user.reset-password');

        
        // Statistik
        Route::get('/statistik', [AdminStatistik::class, 'index'])->name('statistik.index');
        Route::get('/statistik/realtime', [AdminStatistik::class, 'getRealtime'])->name('statistik.realtime');
        Route::get('/statistik/per-bulan', [AdminStatistik::class, 'getPerBulan'])->name('statistik.per-bulan');
        Route::get('/statistik/per-status', [AdminStatistik::class, 'getPerStatus'])->name('statistik.per-status');
        
        // Map Admin
        Route::prefix('map')->name('map.')->group(function () {
            Route::get('/', [AdminMapController::class, 'index'])->name('index');
            Route::get('/get-laporan', [AdminMapController::class, 'getLaporan'])->name('get-laporan');
        });
        
        // Profile Admin
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/',                [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('index');
            Route::get('/edit',            [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('edit');
            Route::put('/update',          [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('update');
            Route::get('/change-password', [App\Http\Controllers\Admin\ProfileController::class, 'changePasswordForm'])->name('change-password');
            Route::put('/change-password', [App\Http\Controllers\Admin\ProfileController::class, 'changePassword'])->name('change-password.update');
            Route::delete('/remove-foto',  [App\Http\Controllers\Admin\ProfileController::class, 'removeFoto'])->name('remove-foto'); 
        });
    });
    
    // ===========================================
    // PETUGAS ROUTES - LENGKAP
    // ===========================================
    Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [PetugasDashboard::class, 'index'])->name('dashboard');
        Route::get('/dashboard/realtime', [PetugasDashboard::class, 'getRealtimeData'])->name('dashboard.realtime');
        // statistik
        Route::get('/statistik', [PetugasDashboard::class, 'statistik'])->name('statistik');
        // Laporan
        Route::get('/laporan', [PetugasLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{id}', [PetugasLaporan::class, 'show'])->name('laporan.show');
        Route::get('/laporan/{id}/proses', [PetugasLaporan::class, 'proses'])->name('laporan.proses');
        Route::get('/laporan-json', [PetugasLaporan::class, 'getLaporanJson'])->name('laporan.json');
        
        // Penanganan
        Route::get('/penanganan', [PetugasPenanganan::class, 'index'])->name('penanganan.index');
        Route::get('/penanganan/create/{laporan_id}', [PetugasPenanganan::class, 'create'])->name('penanganan.create');
        Route::post('/penanganan/store/{laporan_id}', [PetugasPenanganan::class, 'store'])->name('penanganan.store');
        Route::get('/penanganan/{id}', [PetugasPenanganan::class, 'show'])->name('penanganan.show');
        Route::put('/penanganan/{id}/selesai', [PetugasPenanganan::class, 'selesai'])->name('penanganan.selesai');
        Route::get('/penanganan/{id}/edit', [PetugasPenanganan::class, 'edit'])->name('penanganan.edit');
        Route::put('/penanganan/{id}/update', [PetugasPenanganan::class, 'update'])->name('penanganan.update');

        
                // Profile Petugas
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/',                [PetugasProfile::class, 'index'])->name('index');
            Route::get('/edit',            [PetugasProfile::class, 'edit'])->name('edit');
            Route::put('/update',          [PetugasProfile::class, 'update'])->name('update');
            Route::get('/change-password', [PetugasProfile::class, 'changePasswordForm'])->name('change-password');
            Route::put('/change-password', [PetugasProfile::class, 'changePassword'])->name('change-password.update'); // ← nama berbeda
            Route::post('/upload-foto',    [PetugasProfile::class, 'uploadFoto'])->name('upload-foto');
            Route::delete('/remove-foto',  [PetugasProfile::class, 'removeFoto'])->name('remove-foto');
        });
    });
});

// ===========================================
// TEST ROUTES (HANYA UNTUK DEVELOPMENT)
// ===========================================
if (app()->environment('local')) {
    Route::get('/test-notifikasi', function() {
        $user = App\Models\User::first();
        App\Models\Notifikasi::create([
            'user_id' => $user->id,
            'judul' => 'Test Notifikasi',
            'pesan' => 'Ini adalah notifikasi test',
            'tipe' => 'sistem'
        ]);
        return 'Notifikasi test berhasil dibuat!';
    });
}

Route::middleware(['auth'])->group(function () {

    // Halaman daftar notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    // Tandai satu notifikasi dibaca
    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'tandaiDibaca'])
        ->name('notifikasi.baca');

    // Tandai semua dibaca
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'tandaiSemuaDibaca'])
        ->name('notifikasi.baca-semua');

    // Hapus satu notifikasi
    Route::delete('/notifikasi/{notifikasi}', [NotifikasiController::class, 'hapus'])
        ->name('notifikasi.hapus');

    // Hapus semua yang sudah dibaca
    Route::delete('/notifikasi/hapus-dibaca', [NotifikasiController::class, 'hapusSudahDibaca'])
        ->name('notifikasi.hapus-dibaca');

    // AJAX: polling jumlah + 5 notif terbaru belum dibaca
    Route::get('/notifikasi/polling', [NotifikasiController::class, 'jumlahBelumDibaca'])
        ->name('notifikasi.polling');
});

// ===========================================
// FALLBACK ROUTE (404)
// ===========================================
Route::fallback(function () {
    return view('errors.404');
});
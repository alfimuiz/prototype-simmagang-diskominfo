<?php

use App\Enums\UserRole;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DivisiController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\LogbookController as AdminLogbookController;
use App\Http\Controllers\Admin\LokasiMagangController;
use App\Http\Controllers\Admin\PenempatanMagangController;
use App\Http\Controllers\Admin\PengajuanMagangController as AdminPengajuanMagangController;
use App\Http\Controllers\Admin\PenilaianController as AdminPenilaianController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\LaporanController as DosenLaporanController;
use App\Http\Controllers\Dosen\PenilaianController as DosenPenilaianController;
use App\Http\Controllers\Mahasiswa\AbsensiController as MahasiswaAbsensiController;
use App\Http\Controllers\Mahasiswa\CertificateController as MahasiswaCertificateController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\LaporanController as MahasiswaLaporanController;
use App\Http\Controllers\Mahasiswa\LogbookController as MahasiswaLogbookController;
use App\Http\Controllers\Mahasiswa\PengajuanMagangController as MahasiswaPengajuanMagangController;
use App\Http\Controllers\Mahasiswa\PenilaianController as MahasiswaPenilaianController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\Pembimbing\LaporanController as PembimbingLaporanController;
use App\Http\Controllers\Pembimbing\PenilaianController as PembimbingPenilaianController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/certificate/verify/{token}', CertificateVerificationController::class)
    ->name('certificates.verify');

Route::get('/dashboard', DashboardRedirectController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/dashboard', AdminDashboardController::class)
        ->middleware('role:'.UserRole::Admin->value)
        ->name('admin.dashboard');

    Route::middleware('role:'.UserRole::Admin->value)
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('divisi', DivisiController::class)->except('show');
            Route::resource('periode', PeriodeController::class)->except('show');
            Route::resource('lokasi-magang', LokasiMagangController::class)->except('show');

            Route::get('pengajuan', [AdminPengajuanMagangController::class, 'index'])->name('pengajuan.index');
            Route::patch('pengajuan/{pengajuan}/approve', [AdminPengajuanMagangController::class, 'approve'])->name('pengajuan.approve');
            Route::patch('pengajuan/{pengajuan}/reject', [AdminPengajuanMagangController::class, 'reject'])->name('pengajuan.reject');

            Route::get('penempatan', [PenempatanMagangController::class, 'index'])->name('penempatan.index');
            Route::get('pengajuan/{pengajuan}/penempatan/create', [PenempatanMagangController::class, 'create'])->name('penempatan.create');
            Route::post('pengajuan/{pengajuan}/penempatan', [PenempatanMagangController::class, 'store'])->name('penempatan.store');

            Route::get('absensi', [AdminAbsensiController::class, 'index'])->name('absensi.index');
            Route::get('absensi/print', [AdminAbsensiController::class, 'print'])->name('absensi.print');
            Route::get('absensi/export/pdf', [AdminAbsensiController::class, 'exportPdf'])->name('absensi.export.pdf');
            Route::get('logbook', [AdminLogbookController::class, 'index'])->name('logbook.index');
            Route::patch('logbook/{logbook}/approve', [AdminLogbookController::class, 'approve'])->name('logbook.approve');
            Route::patch('logbook/{logbook}/reject', [AdminLogbookController::class, 'reject'])->name('logbook.reject');
            Route::get('laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
            Route::get('laporan/export/pdf', [AdminLaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
            Route::patch('laporan/{laporan}/approve', [AdminLaporanController::class, 'approve'])->name('laporan.approve');
            Route::patch('laporan/{laporan}/reject', [AdminLaporanController::class, 'reject'])->name('laporan.reject');
            Route::get('penilaian', [AdminPenilaianController::class, 'index'])->name('penilaian.index');
            Route::get('penilaian/export/pdf', [AdminPenilaianController::class, 'exportPdf'])->name('penilaian.export.pdf');
            Route::get('certificates', [AdminCertificateController::class, 'index'])->name('certificates.index');
            Route::post('certificates/{mahasiswa}', [AdminCertificateController::class, 'store'])->name('certificates.store');
            Route::get('certificates/{certificate}', [AdminCertificateController::class, 'show'])->name('certificates.show');
            Route::get('certificates/{certificate}/preview', [AdminCertificateController::class, 'preview'])->name('certificates.preview');
            Route::get('certificates/{certificate}/download', [AdminCertificateController::class, 'download'])->name('certificates.download');
            Route::patch('certificates/{certificate}/regenerate', [AdminCertificateController::class, 'regenerate'])->name('certificates.regenerate');
            Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');
        });

    Route::get('/mahasiswa/dashboard', MahasiswaDashboardController::class)
        ->middleware('role:'.UserRole::Mahasiswa->value)
        ->name('mahasiswa.dashboard');

    Route::middleware('role:'.UserRole::Mahasiswa->value)
        ->prefix('mahasiswa')
        ->name('mahasiswa.')
        ->group(function () {
            Route::get('pengajuan', [MahasiswaPengajuanMagangController::class, 'index'])->name('pengajuan.index');
            Route::get('pengajuan/create', [MahasiswaPengajuanMagangController::class, 'create'])->name('pengajuan.create');
            Route::post('pengajuan', [MahasiswaPengajuanMagangController::class, 'store'])->name('pengajuan.store');

            Route::get('absensi', [MahasiswaAbsensiController::class, 'index'])->name('absensi.index');
            Route::get('absensi/print', [MahasiswaAbsensiController::class, 'print'])->name('absensi.print');
            Route::get('absensi/export/pdf', [MahasiswaAbsensiController::class, 'exportPdf'])->name('absensi.export.pdf');
            Route::post('absensi/check-in', [MahasiswaAbsensiController::class, 'checkIn'])->name('absensi.checkin');
            Route::post('absensi/check-out', [MahasiswaAbsensiController::class, 'checkOut'])->name('absensi.checkout');
            Route::get('logbook', [MahasiswaLogbookController::class, 'index'])->name('logbook.index');
            Route::get('logbook/create', [MahasiswaLogbookController::class, 'create'])->name('logbook.create');
            Route::post('logbook', [MahasiswaLogbookController::class, 'store'])->name('logbook.store');
            Route::get('laporan', [MahasiswaLaporanController::class, 'index'])->name('laporan.index');
            Route::get('laporan/create', [MahasiswaLaporanController::class, 'create'])->name('laporan.create');
            Route::post('laporan', [MahasiswaLaporanController::class, 'store'])->name('laporan.store');
            Route::get('penilaian', [MahasiswaPenilaianController::class, 'index'])->name('penilaian.index');
            Route::get('certificates', [MahasiswaCertificateController::class, 'index'])->name('certificates.index');
            Route::get('certificates/{certificate}', [MahasiswaCertificateController::class, 'show'])->name('certificates.show');
            Route::get('certificates/{certificate}/preview', [MahasiswaCertificateController::class, 'preview'])->name('certificates.preview');
            Route::get('certificates/{certificate}/download', [MahasiswaCertificateController::class, 'download'])->name('certificates.download');
        });

    Route::get('/dosen/dashboard', DosenDashboardController::class)
        ->middleware('role:'.UserRole::DosenPembimbing->value)
        ->name('dosen.dashboard');

    Route::middleware('role:'.UserRole::DosenPembimbing->value)
        ->prefix('dosen')
        ->name('dosen.')
        ->group(function () {
            Route::get('laporan', [DosenLaporanController::class, 'index'])->name('laporan.index');
            Route::get('laporan/export/pdf', [DosenLaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
            Route::get('penilaian', [DosenPenilaianController::class, 'index'])->name('penilaian.index');
            Route::patch('penilaian/{mahasiswa}', [DosenPenilaianController::class, 'update'])->name('penilaian.update');
        });

    Route::get('/pembimbing/dashboard', PembimbingDashboardController::class)
        ->middleware('role:'.UserRole::PembimbingLapangan->value)
        ->name('pembimbing.dashboard');

    Route::middleware('role:'.UserRole::PembimbingLapangan->value)
        ->prefix('pembimbing')
        ->name('pembimbing.')
        ->group(function () {
            Route::get('laporan', [PembimbingLaporanController::class, 'index'])->name('laporan.index');
            Route::get('laporan/export/pdf', [PembimbingLaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
            Route::get('penilaian', [PembimbingPenilaianController::class, 'index'])->name('penilaian.index');
            Route::patch('penilaian/{mahasiswa}', [PembimbingPenilaianController::class, 'update'])->name('penilaian.update');
        });
});

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

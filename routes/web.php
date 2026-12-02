<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use App\Livewire\AdminSekolah\ManageUsers;
use App\Livewire\AdminSekolah\ManageClasses;
use App\Modules\Classroom\Models\Kelas;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Livewire\AdminSekolah\ManageCalendar;
use App\Livewire\AdminSekolah\LearningProgress;
use App\Livewire\AdminSekolah\ManageProfile;

// Halaman Utama langsung menampilkan Login
Route::get('/', function () {
    return view('auth.login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

//route admin-sekolah

Route::middleware(['auth'])->prefix('admin-sekolah')->name('admin-sekolah.')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $schoolId = $user->school_id ?? $user->tenant_id ?? 1;
        $userCol = Schema::hasColumn('users', 'school_id') ? 'school_id' : 'tenant_id';

        $totalGuru = User::where($userCol, $schoolId)->where('role', 'teacher')->count();
        $guruBaruBulanIni = User::where($userCol, $schoolId)
            ->where('role', 'teacher')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalSiswa = User::where($userCol, $schoolId)->where('role', 'student')->count();
        $siswaBaruBulanIni = User::where($userCol, $schoolId)
            ->where('role', 'student')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalKelas = Kelas::where('school_id', $schoolId)->count();
        $kelasBaruBulanIni = Kelas::where('school_id', $schoolId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $progresKelas = Kelas::where('school_id', $schoolId)
            ->orderBy('nama', 'asc')
            ->take(5)
            ->get();

        $aktivitasTerbaru = User::where($userCol, $schoolId)
            ->whereIn('role', ['teacher', 'student'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin-sekolah.dashboard', compact(
            'totalGuru',
            'guruBaruBulanIni',
            'totalSiswa',
            'siswaBaruBulanIni',
            'totalKelas',
            'kelasBaruBulanIni',
            'progresKelas',
            'aktivitasTerbaru'
        ));
    })->name('dashboard');

    Route::get('/users', ManageUsers::class)->name('users');
    Route::get('/classes', ManageClasses::class)->name('classes'); // arahkan ke halaman/komponen kelas

    Route::get('/kalender-akademik', function () {
        return view('admin-sekolah.dashboard');
    })->name('kalender-akademik.index');

    Route::get('/profile', function () {
        return view('admin-sekolah.profile');
    })->name('profile');

    Route::get('/kalender-akademik', ManageCalendar::class)->name('kalender-akademik.index');

     Route::get('/progres-belajar', LearningProgress::class)->name('progres');

     Route::get('/profile', ManageProfile::class)->name('profile');
});


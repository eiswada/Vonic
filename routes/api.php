<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PollingController;
use App\Http\Controllers\Api\NotifikasiController;

// Cron endpoint untuk memicu reminder H-1 & auto-close polling (07.00 WIB)
Route::get('/cron/polling-reminder', function (Request $request) {
    $expected = (string) env('CRON_SECRET', '');
    $provided = (string) ($request->header('X-Cron-Secret') ?: $request->query('secret', ''));

    if ($expected === '' || $provided === '' || ! hash_equals($expected, $provided)) {
        return response()->json([
            'success' => false,
            'message' => 'Forbidden.',
        ], 403);
    }

    Artisan::call('notif:polling-reminder');

    return response()->json([
        'success' => true,
        'message' => 'Polling reminder executed.',
        'output'  => trim(Artisan::output()),
    ]);
});

Route::post('/login', [AuthController::class, 'loginUser']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

// Route publik
Route::get('/polling', [PollingController::class, 'index']);
Route::get('/polling/aktif', [PollingController::class, 'aktif']);
Route::get('/polling/{id}/pilihan', [PollingController::class, 'pilihan'])->whereNumber('id');
Route::get('/polling/{id}/hasil', [PollingController::class, 'hasil'])->whereNumber('id');
Route::get('/polling/{id}', [PollingController::class, 'show'])->whereNumber('id');

// Route yang membutuhkan autentikasi
Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureUserAktif::class])->group(function () {

    // User
    Route::post('/polling/{id}/vote', [PollingController::class, 'vote'])->whereNumber('id');
    Route::get('/riwayat-voting', [PollingController::class, 'riwayat']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/profile', [AuthController::class, 'updateProfile']);

    // Notifikasi (User & Admin)
    Route::get('/notifikasi', [NotifikasiController::class, 'index']);
    Route::post('/notifikasi/read-all', [NotifikasiController::class, 'markReadAll']);
    Route::post('/notifikasi/bulk-delete', [NotifikasiController::class, 'bulkDelete']);
    Route::delete('/notifikasi', [NotifikasiController::class, 'destroyAll']);
    Route::post('/notifikasi/{id}/read', [NotifikasiController::class, 'markRead']);
    Route::delete('/notifikasi/{id}', [NotifikasiController::class, 'destroy']);
});

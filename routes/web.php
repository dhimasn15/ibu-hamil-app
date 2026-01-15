<?php

use Revolution\Google\Sheets\Facades\Sheets;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\IbuHamilController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BackupController;

use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\LoginLogController;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\IbuHamil;

use App\Http\Controllers\Auth\LoginQrController;

Route::get('/login-qr', [LoginQrController::class, 'show'])->name('login.qr');
Route::post('/login-qr', [LoginQrController::class, 'process'])->name('login.qr.process');



Route::get('/', function () {
    $ibuHamils = IbuHamil::paginate(10); // atau ambil semua jika perlu
    $ibuHamilsAll = IbuHamil::all();

    return view('welcome', compact('ibuHamils', 'ibuHamilsAll'));
})->name('welcome');




Route::get('/qr-verify/{token}', function ($token) {
    $user = User::where('email', 'admin@example.com')->first(); // bisa diganti dinamis

    if (!$user) {
        return "User tidak ditemukan.";
    }

    Cache::put("qr_token_$token", $user->id, now()->addMinute());
    return "Berhasil login, silakan kembali ke komputer.";
})->name('qr.verify');

Route::get('/check-qr-token', function (Request $request) {
    $userId = Cache::get("qr_token_" . $request->token);

    if ($userId) {
        Auth::loginUsingId($userId);
        Cache::forget("qr_token_" . $request->token);
        return ['authenticated' => true];
    }

    return ['authenticated' => false];
});


Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
// 🔓 Dipindahkan keluar dari middleware
Route::get('/register-user', [RegisterUserController::class, 'showForm'])->name('register.user.form');
Route::post('/register-user', [RegisterUserController::class, 'store'])->name('register.user.store');


Auth::routes([
    'register' => false
]);

// ✅ Group route yg membutuhkan login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ibu-hamil/search', [IbuHamilController::class, 'search'])->name('ibu-hamil.search');
    Route::get('/ibu-hamil/export-pdf', [IbuHamilController::class, 'exportPDF'])->name('ibu-hamil.exportPDF');
    Route::resource('ibu-hamil', IbuHamilController::class);
    Route::get('/backup', [BackupController::class, 'exportToSheet'])->name('backup.export');
});

// ✅ Uji Google Sheets (opsional, hapus setelah selesai tes)
Route::get('/test-google-sheets', function () {
    $spreadsheetId = env('GOOGLE_SHEET_ID');
    $sheetName = env('GOOGLE_SHEET_NAME', 'Sheet1');

    $data = Sheets::spreadsheet($spreadsheetId)
                  ->sheet($sheetName)
                  ->get();

    return response()->json($data);
});


Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');



Route::middleware(['auth'])->group(function () {
    Route::get('/login-logs', [LoginLogController::class, 'index'])->name('login.logs');
});

Route::get('/login-logs', [LoginLogController::class, 'index'])->name('login-logs.index');

// web.php
Route::get('/scan-detail/{id}', [IbuHamilController::class, 'scanView'])->name('ibu-hamil.scan');

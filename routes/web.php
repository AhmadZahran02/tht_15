<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CommentController;


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| TICKET ROUTES (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // INI WAJIB (4.3 jalan di sini)
    Route::get('/tickets', [TicketController::class, 'index']);

    // FORM CREATE
    Route::get('/tickets/create', [TicketController::class, 'create']);

    // SIMPAN DATA
    Route::post('/tickets', [TicketController::class, 'store']);

    // UPDATE STATUS (ADMIN)
    Route::post('/tickets/{ticket}/status',
        [TicketController::class, 'updateStatus']
    );

    // detail tiket + komentar
    Route::get('/tickets/{ticket}', [TicketController::class, 'show']);

    // simpan komentar
    Route::post('/tickets/{ticket}/comments',
        [CommentController::class, 'store']
    );

});

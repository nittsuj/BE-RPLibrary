<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\BorrowingController;
use App\Http\Middleware\AdminMiddleware;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/profile/avatar', [AuthController::class, 'updateAvatar']);
    
    // Books - Public for authenticated users to view
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{book}', [BookController::class, 'show']);
    
    // Borrowings - Users can borrow and see their own history
    Route::post('/borrowings', [BorrowingController::class, 'store']);
    Route::get('/borrowings', [BorrowingController::class, 'index']);
    
    // Admin Only
    Route::middleware(AdminMiddleware::class)->group(function () {
        Route::post('/books', [BookController::class, 'store']);
        Route::match(['put', 'patch'], '/books/{book}', [BookController::class, 'update']);
        Route::delete('/books/{book}', [BookController::class, 'destroy']);
        Route::post('/books/{book}/cover', [BookController::class, 'uploadCover']);
        
        Route::apiResource('tags', TagController::class);
        
        Route::put('/borrowings/{borrowing}/return', [BorrowingController::class, 'confirmReturn']);
    });
});

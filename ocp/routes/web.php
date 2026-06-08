<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return redirect('/login');
});



Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);

});



Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');



Route::middleware('auth')->group(function () {

    // 📄 Documents (admin + employé)
    Route::get('/documents', [DocumentController::class, 'index']);

});



Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });

    
    Route::post('/documents', [DocumentController::class, 'store']);
    Route::get('/documents/edit/{id}', [DocumentController::class, 'edit']);
    Route::post('/documents/update/{id}', [DocumentController::class, 'update']);
    Route::delete('/documents/{id}', [DocumentController::class, 'destroy']);

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::get('/categories/edit/{id}', [CategoryController::class, 'edit']);
    Route::post('/categories/update/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/edit/{id}', [UserController::class, 'edit']);
    Route::post('/users/update/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

   
    Route::get('/stats', [DocumentController::class, 'stats']);

});
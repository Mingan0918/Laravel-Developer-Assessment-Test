<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 1. Excel 导出路由 (必须放在 resource 之前)
Route::get('users/export', [UserController::class, 'export'])->name('users.export');

// 2. 批量删除路由 (必须放在 resource 之前)
Route::post('users/mass-delete', [UserController::class, 'massDelete'])->name('users.mass-delete');

// 3. 基础 CRUD 路由 (index, store, update, destroy 等)
Route::resource('users', UserController::class);
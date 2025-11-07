<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CartMountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseTypeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebHookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReimbursementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['pong' => true]);
});

Route::post('/login', [AuthController::class, 'auth']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class,'logout']);
    Route::get('/expense-types', [ExpenseTypeController::class,'index']);
    Route::post('/expense-types', [ExpenseTypeController::class,'store']);

    // Reembolsos
    Route::post('/reimbursements', [ReimbursementController::class,'store']);
    Route::get('/reimbursements/my-requests', [ReimbursementController::class,'myRequests']);

    // Gestores:
    Route::get('/reimbursements/pending', [ReimbursementController::class,'pending']);
    Route::get('/reimbursements/history', [ReimbursementController::class,'history']);
    Route::post('/reimbursements/{reimbursement}/approve', [ReimbursementController::class,'approve']);

    // Esta deve ficar por último
    Route::get('/reimbursements/{reimbursement}', [ReimbursementController::class,'show']);

});

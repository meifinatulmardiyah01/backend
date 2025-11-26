<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Products
    Route::apiResource('products', ProductController::class);
    Route::get('products/search/{query}', [ProductController::class, 'search']);

    // Transactions
    Route::apiResource('transactions', TransactionController::class);
    Route::get('transactions/held', [TransactionController::class, 'held']);
    Route::post('transactions/{transaction}/recall', [TransactionController::class, 'recall']);

    // Reports
    Route::get('reports/sales', function () {
        // Simple sales report
        $totalSales = \App\Models\Transaction::where('status', 'completed')->sum('total');
        $topProduct = \App\Models\Product::withCount('transactions')->orderBy('transactions_count', 'desc')->first();
        return response()->json([
            'total_sales' => $totalSales,
            'top_product' => $topProduct,
        ]);
    });

    // Recommendations
    Route::get('recommendations/{productId}', function ($productId) {
        $recommendations = \App\Models\Recommendation::where('product_id', $productId)
            ->with('recommendedProduct')
            ->orderBy('weight', 'desc')
            ->get();
        return $recommendations->pluck('recommendedProduct');
    });
});
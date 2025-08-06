<?php 

// use App\Http\Controllers\OrderGraphQLController;
// use App\Http\Controllers\OrdersController;
// use App\Http\Controllers\ShopifyController;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\ShopifyGraphQLController;

// Route::get('/yoode-dev/orders', [OrderGraphQLController::class, 'getAllOrders'])->name('orders.index');
// Route::get('/yoode-dev-orders/{id}', [OrderGraphQLController::class, 'getOrderById'])->name('orders.show');
// Route::post('/orders/{id}/fulfill', [OrderGraphQLController::class, 'fulfillLineItem'])->name('orders.fulfillLineItem');

// Route::get('/yoode/orders', [OrderGraphQLController::class, 'getAllOrders'])->name('yoode.orders');
// Route::get('/yoode-orders/{id}', [OrderGraphQLController::class, 'getOrderById'])->name('yoode.orderDetail');
// Route::post('/orders/{id}/fulfill', [OrderGraphQLController::class, 'fulfillLineItem'])->name('yoode.fulfillLineItem'); 


use App\Http\Controllers\OrderGraphQLController;
use App\Http\Controllers\YoodeMerOrderController;
use Illuminate\Support\Facades\Route;

Route::view('/','index')->name('index');

Route::get('/yoode-dev/orders', [OrderGraphQLController::class, 'getAllOrders'])->name('yoodedev.orders');
Route::get('/yoode-dev-orders/{id}', [OrderGraphQLController::class, 'getOrderById'])->name('yoodedev.orderDetails');
Route::post('/yoode-dev-orders/{id}/fulfill', [OrderGraphQLController::class, 'fulfillLineItem'])->name('yoodedev.fulfillLineItem');

Route::get('/yoode/orders', [YoodeMerOrderController::class, 'getAllOrders'])->name('yoode.orders');
Route::get('/yoode-orders/{id}', [YoodeMerOrderController::class, 'getOrderById'])->name('yoode.orderDetails');
Route::post('/yoode-orders/{id}/fulfill', [YoodeMerOrderController::class, 'fulfillLineItem'])->name('yoode.fulfillLineItem');
















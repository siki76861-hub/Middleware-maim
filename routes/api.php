<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

Route::get('/ping', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working',
    ]);
});

Route::post('/contact', function () {
    return response()->json([
        'success' => true,
        'message' => 'Contact request accepted',
    ]);
})->middleware('throttle:5,1');

Route::get('/signed-link', function () {
    return response()->json([
        'success' => true,
        'signed_url' => URL::signedRoute('download.report'),
    ]);
});

Route::get('/download-report', function () {
    return response()->json([
        'success' => true,
        'message' => 'Signed URL verified successfully',
    ]);
})->middleware('signed')->name('download.report');

Route::get('/custom-middleware-demo', function () {
    return response()->json([
        'success' => true,
        'message' => 'Custom middleware passed successfully',
    ]);
})->middleware('api.key');

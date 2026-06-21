<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FrontendController;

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

Route::get('/cars', [FrontendController::class, 'getCars']);
Route::get('/cab-types', [FrontendController::class, 'getCabTypes']);
Route::post('/calculate-route', [FrontendController::class, 'calculateRoute']);
Route::get('/geocode', [FrontendController::class, 'geocode']);

// Contact message
Route::post('/contact', [FrontendController::class, 'submitContactMessage']);

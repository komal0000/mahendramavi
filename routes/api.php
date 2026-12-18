<?php

use App\Http\Controllers\Api\DataController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', UserController::class);



Route::get('levels',[DataController::class,'classes']);
Route::match(['GET','POST'],'students',[DataController::class,'getStudent']);
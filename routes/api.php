<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\controllers\NoticeCarController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\modellController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/cities', [NoticeCarController::class, 'showCities']);
Route::post('/brands', [modellController::class, 'showmodels']);

Route::group([
    "controller"=>UserController::class
], function(){
    Route::post("/sendsignupCode", "sendsignupCode");
    Route::post("/deleteCode", "deletCode");
    Route::post("/checkCode", "checkCode");
    Route::post("/sendLoginCode", "sendLoginCode");
    Route::post("/loginWithCode", "checkLoginCode");
    Route::post("/loginWithPass", "checkLoginPass");
    Route::post("/checkCreateRole", "checkCreateRole");
    Route::post("/checkIsUser", "checkIsUser");
});

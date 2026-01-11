<?php

use App\Http\Controllers\TeacherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
Route::post('/TeacherCreate',[TeacherController::class,'store']);
Route::get('/Teacher/show/{id}',[TeacherController::class,'show']);
Route::delete('/Teacher/delete/{id}',[TeacherController::class,'destroy']);
Route::put('/Teacher/update/{id}',[TeacherController::class,'update']);
Route::get('/Teacher/all',[TeacherController::class,'index']);

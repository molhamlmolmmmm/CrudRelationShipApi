<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\WriterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Route as RoutingRoute;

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
// writer crud
Route::post('/Writer/create',[WriterController::class,'store']);
Route::get('/Writer/show/{id}',[WriterController::class,'show']);
Route::delete('/Writer/delete/{id}',[WriterController::class,'destroy']);
Route::put('/Writer/update/{id}',[WriterController::class,'update']);
Route::get('/Writer/all',[WriterController::class,'index']);

//news crud
Route::delete('/news/destroyone/{id}',[NewsController::class,'destroyone']);
Route::delete('/news/destroyall/{id}',[NewsController::class,'destroyall']);
Route::post('/news/create/{id}',[NewsController::class,'store']);
Route::get('/news/allNewsForOneWriter/{id}',[NewsController::class,'allNewsForOneWriter']);
Route::get('/news/allNewsForAllWriters',[NewsController::class,'allNewsForAllWriters']);
Route::put('/news/update/{id}',[NewsController::class,'update']);



<?php

use App\Http\Controllers\AsController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseTeacherController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\WriterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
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


Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);


Route::middleware(['auth:sanctum'])->group(function(){
     Route::post('/logout',[AuthController::class,'logout']);
    Route::post('/TeacherCreate',[TeacherController::class,'store']);
    Route::get('/Teacher/show',[TeacherController::class,'show']);
    Route::delete('/Teacher/delete/',[TeacherController::class,'destroy']);
    Route::put('/Teacher/update/',[TeacherController::class,'update']);
    Route::get('/Teacher/all',[TeacherController::class,'index']);
    // Route::post('/logout',[AuthController::class,'logout']);
    // Route::middleware(['validate'])->post('/TeacherCreate',[TeacherController::class,'store']);
    // Route::get('/Teacher/show/{id}',[TeacherController::class,'show']);
    // Route::delete('/Teacher/delete/{id}',[TeacherController::class,'destroy']);
    // Route::put('/Teacher/update/{id}',[TeacherController::class,'update']);
    // Route::get('/Teacher/all',[TeacherController::class,'index']);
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

    //crud course
    Route::post('/course/create',[CourseController::class,'store']);
    Route::get('/course/show/{id}',[CourseController::class,'show']);
    Route::get('/course/all',[CourseController::class,'index']);
    Route::delete('/course/delete/{id}',[CourseController::class,'destroy']);
    Route::put('/course/update/{id}',[CourseController::class,'update']);


    //crud courseTeacher

    Route::post('/CourseTeacher/create/{id}',[CourseTeacherController::class,'store']);
    Route::get('/CourseTeacher/show/{id}',[CourseTeacherController::class,'show']);
    Route::get('/CourseTeacher/all',[CourseTeacherController::class,'ShowAllCoursesForAllTeacher']);
    Route::delete('/CourseTeacher/delete/{id}',[CourseTeacherController::class,'destroy']);
    Route::put('/CourseTeacher/update/{id}',[CourseTeacherController::class,'update']);

    //crud post with auth
    Route::post('/post/create/',[PostController::class,'store']);

});

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use Illuminate\Routing\Route as RoutingRoute;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/hello', function () {
    return response()->json([
        'message' => 'سلام',
        'name' => 'Ali',
    ]);
});




Route::post('/admin/register', [AdminController::class, 'register']);
Route::post('/admin/login', [AdminController::class, 'login']);



Route::middleware('auth:santcum')->group(function ()  {
    Route::post('/products' ,[ProductController::class , 'store' ]);
    Route::put('/products/{id}', [ProductController::class , 'update']);
    Route::delete('products/{id}' , [ProductController::class , 'destroy']);
    
});
use App\Http\Controllers\SchoolController;

Route::post('/students', [SchoolController::class, 'addStudent']);


Route::post('/classes', [SchoolController::class, 'addClass']);


Route::post('/classes/add-student', [SchoolController::class, 'addStudentToClass']);


Route::get('/classes/{id}/students', [SchoolController::class, 'getClassStudents']);


Route::get('/students/{id}/classes', [SchoolController::class, 'getStudentClasses']);

<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);
Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('user', [UserController::class, 'getUser']);
    Route::get('users', [UserController::class, 'getallUsers']);
    Route::get('users/profile', [UserController::class, 'getUserProfile']);
    Route::get('users/tasks', [UserController::class, 'getUserTasks']);

    Route::apiResource('profiles', ProfileController::class);
    Route::apiResource('tasks', TaskController::class);

    Route::prefix('tasks')->group(function () {
        Route::get('/{taskId}/user', [TaskController::class, 'getTaskUser']);
        Route::post('/{taskId}/categories', [TaskController::class, 'addCategoriesToTask']);
        Route::get('/{taskId}/categories', [TaskController::class, 'getTaskCategories']);
        Route::get('/all', [TaskController::class, 'allTasksForAdmin'])->middleware('CheckUser');
        Route::get('/ordered', [TaskController::class, 'getTaskByOrdered']);
        Route::post('/{taskId}/favorite', [TaskController::class, 'addToFavorite']);
        Route::delete('/{taskId}/favorite', [TaskController::class, 'removeFromFavorite']);
        Route::get('/favorite', [TaskController::class, 'gatFavorites']);
    });

    Route::apiResource('categories', CategoryController::class);
    Route::get('categories/{taskId}/tasks', [CategoryController::class, 'getCategoriesTasks']);
});

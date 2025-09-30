<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\admincontroller;
use App\Http\Controllers\TasksController;
use App\Http\Controllers\usercontroller;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);




Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});




// admin routes

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin-connected', [admincontroller::class, 'getAdminConnected']);
    Route::get('/all-users', [admincontroller::class, 'getAllUsers']);
    Route::put('/update-user/{id}', [admincontroller::class, 'updateUser']);
    Route::delete('/delete-user/{id}', [admincontroller::class, 'deleteUser']);
    Route::post('/create-user', [admincontroller::class, 'createUser']);
});



// task routes 

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/create-task', [TasksController::class, 'CreateTask']);
    Route::get('/all-tasks', [TasksController::class, 'getAllTasks']);
    Route::put('/update-tasks/{id}', [TasksController::class, 'updateTask']);
    Route::delete('/delete-tasks/{id}', [TasksController::class, 'deleteTask']);
    
});







Route::middleware(['auth:sanctum', 'role:user'])->group(function () {
    Route::get('/user-connected', [usercontroller::class, 'getUserConnected']);
    Route::post('user/create-task', [userController::class, 'CreateOwnTask']);
    Route::get('user/all-tasks', [userController::class, 'getOwnTasks']);
    Route::put('user/update-tasks/{id}', [TasksController::class, 'updateTask']);
    Route::delete('user/delete-tasks/{id}', [TasksController::class, 'deleteTask']);
    
    
});
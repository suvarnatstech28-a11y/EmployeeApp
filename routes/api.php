<?php
use App\Http\Controllers\API\UserController;
use Illuminate\Http\Request;

Route::middleware('auth:sanctum')->get('/users-with-company', [UserController::class,'index']);

<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;

// ======================= USERS =======================
Route::apiResource('users', UserController::class)->only(['index','store','show']);

// ======================= PROFILES =======================
Route::apiResource('profiles', ProfileController::class)->only(['index','store','show']);

// ======================= ROLES =======================
Route::apiResource('roles', RoleController::class)->only(['index','store','show']);

// ======================= DOCTORS =======================
Route::apiResource('doctors', DoctorController::class)->only(['index','store','show']);

// ======================= APPOINTMENTS =======================
Route::apiResource('appointments', AppointmentController::class)->only(['index','store','show']);

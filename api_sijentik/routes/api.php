<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardKaderController;

Route::post('/register',[UserController::class,'register']);
Route::post('/login',[UserController::class,'login']);
Route::get('/users/pending',[UserController::class,'pending']);
Route::get('/users',[UserController::class,'allUsers']);
Route::get('/users/kader',[UserController::class,'kader']);
Route::get('/users/kader/approved',[UserController::class,'kaderApproved']);
Route::get('/users/pending',[UserController::class,'pending']);
Route::get('/users/{id}',[UserController::class,'detail']);
Route::put('/users/{id}',[UserController::class,'update']);
Route::post('/users/approve/{id}',[UserController::class,'approve']);
Route::post('/users/reject/{id}',[UserController::class,'reject']);
Route::get('/profile', [UserController::class, 'profile']);
Route::post('/upload-photo', [UserController::class, 'uploadPhoto']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);

//cek email
Route::post('RequestOtp', [UserController::class, 'RequestOtp']);
Route::post('/send-otp', [OtpController::class, 'sendOtp']);
Route::post('/verify-otp', [OtpController::class, 'verifyOtp']);
Route::post('/reset-password', [UserController::class, 'resetPassword']);

//laporan
Route::get('/laporan', [LaporanController::class,'index']); // petugas
Route::get('/laporan-user', [LaporanController::class,'laporanUser']); // history user
Route::post('/laporan', [LaporanController::class,'store']);
Route::get('/laporan/{id}', [LaporanController::class,'show']);
Route::patch('/laporan/{id}/status', [LaporanController::class,'updateStatus']);
Route::delete('/laporan/{id}', [LaporanController::class,'destroy']);
Route::get('/dashboard-petugas', [DashboardController::class, 'index']);
Route::get('/dashboard/{id}', [DashboardController::class, 'dashboardKader']);
Route::get('/laporan/user/{id}', [LaporanController::class, 'laporanByUser']);

//verifikasi kader
Route::get('/kader/pending', [UserController::class,'pending']);
Route::post('/kader/approve/{id}', [UserController::class,'approve']);
Route::post('/kader/reject/{id}', [UserController::class,'reject']);

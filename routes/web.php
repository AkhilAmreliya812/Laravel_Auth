<?php

use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('dashbord',[UserController::class,'dashbord'])->name('dashbord');
    Route::get('userInfo',[UserController::class,'userInfo'])->name('userInfo');
    Route::get('profile',[UserController::class,'profile'])->name('profile');
    Route::get('deleteUser/{id}',[UserController::class,'deleteUser'])->name('deleteUser');
});
Route::get('register',[UserController::class,'register'])->name('register');
Route::post('register',[UserController::class,'registerUser'])->name('registerUser');

Route::get('/',[UserController::class,'login'])->name('/');
Route::post('login',[UserController::class,'loginUser'])->name('loginUser');
Route::get('logout',[UserController::class,'logout'])->name('logout');

Route::get('forgotPassword',[ForgotPasswordController::class,'forgotPassword'])->name('forgotPassword');
Route::post('sentResetLink',[ForgotPasswordController::class,'sentResetLink'])->name('sentResetLink');
Route::get('resetPassword/{token}',[ResetPasswordController::class,'resetPasswordForm'])->name('resetPassword');
Route::post('resetPassword',[ResetPasswordController::class,'resetPassword'])->name('resetPasswordSumbit');

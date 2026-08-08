<?php

use App\Http\Controllers\Api\Auth\OwnerAuth\OwnerAuthController;
use App\Http\Controllers\Api\Auth\UserAuth\AuthController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\ImagePropertyController;
use App\Http\Controllers\PropertyRequestController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(AuthController::class)->prefix('user')->group(function(){

    Route::post('register', 'register');
    Route::post('login',  'login');
    Route::delete('logout', 'logout')
    ->middleware('auth:sanctum');
    Route::post('forgot-password' , 'forgot_password');
    Route::post('reset-password' , 'reset_password');


});
Route::post('owner/register' , [OwnerAuthController::class, 'register']);



Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/home');
})->middleware(['auth', 'signed'])->name('verification.verify');


Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::middleware(['auth:sanctum' , 'role:owner'])->group(function(){

    Route::apiResource('property',PropertyController::class);
    Route::apiResource('property.images',ImagePropertyController::class);

});

Route::middleware(['auth:sanctum' , 'role:user'])->group(function(){
    Route::get('list/properties' , [PropertyRequestController::class , 'allProperties']);
    Route::get('list/requests' , [PropertyRequestController::class , 'allRequests']);
    Route::post('create/requset' , [PropertyRequestController::class , 'requests']);


});




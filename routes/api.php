<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LagnaController;

Route::get('/email/verify/{id}/{hash}', function (Request $request)  {
    // dd($request->id);
    $user = User::find($request->id);
    // dd($user);
    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    if (!hash_equals((string)$request->hash, sha1($user->getEmailForVerification()))) {
        return response()->json(['message' => 'Invalid verification link'], 400);
    }

    if ($user->hasVerifiedEmail()) {
        return response()->json(['message' => 'Email already verified'], 200);
    }

    $user->markEmailAsVerified();

    return response()->json(['message' => 'Email verified successfully'], 200);

})->middleware('signed')
  ->name('verification.verify');
Route::post('/email/resend', function (Request $request) {
    if ($request->user()->hasVerifiedEmail()) {
        return response()->json(['message' => 'Already verified']);
    }
    $request->user()->sendEmailVerificationNotification();

    return response()->json(['message' => 'Verification link sent']);
})->middleware(['auth:sanctum', 'throttle:6,1'])->name('verification.send');

Route::prefix('/lagna')->middleware(['auth:sanctum','verified'])->group(function () {
    Route::get('/',[LagnaController::class,'index']);
    Route::post('/add',[LagnaController::class,'store']);
    Route::put('/edit',[LagnaController::class,'update']);
    Route::delete('/delete',[LagnaController::class,'deleteLagna']);
});

Route::prefix('/candidate')->group(function () {
    Route::get('/',[CandidateController::class,'index']);
    Route::post('/add',[CandidateController::class,'store']);
    Route::put('/edit',[CandidateController::class,'update']);
    Route::delete('/delete',[CandidateController::class,'delete']);
});

Route::prefix('/user')->group(function () {
    Route::post('/login',[UserController::class,'login']);
    Route::post('/logout',[AuthController::class,'logout']) ;
    Route::get('/',[UserController::class,'index']) ;
    Route::post('/add',[UserController::class,'store']);
    Route::put('/edit',[UserController::class,'update']) ;
    Route::delete('/delete',[UserController::class,'delete']) ;
});

Route::prefix('/admin')->group(function () {
    Route::post('/login',[AdminController::class,'login']);
    Route::get('/',[AdminController::class,'index']);
    Route::post('/add',[AdminController::class,'store']);
    Route::put('/edit',[AdminController::class,'update']);
    Route::delete('/delete',[AdminController::class,'delete']);
});
Route::prefix('/vote')->group(function () {
    Route::get('/',[VoteController::class,'index']);
    Route::post('/add',[VoteController::class,'store']);
});


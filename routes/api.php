<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;




Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::prefix('auth')->group(function () {
    // Public routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    // JWT protected routes
    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
});
Route::group([

    'middleware' => 'api',

], function ($router) {
    ////Post
  Route::get('posts',[PostController::class,'index']);
  Route::post('post',[PostController::class,'store']);
  Route::get('post/{id}',[PostController::class,'show']);
  Route::put('post/{id}',[PostController::class,'update']); 
  Route::delete('post/{id}',[PostController::class,'destroy']);

  //Commment
    Route::get('comment/{id}',[CommentController::class,'show']);
    Route::post('comment/{id}',[CommentController::class,'store']);
    Route::put('comment/{id}',[CommentController::class,'update']);
    Route::delete('comment/{id}',[CommentController::class,'destroy']);

  //Like
      Route::get('GetLike/{id}',[LikeController::class,'getLikes']);
      Route::post('toggleLike/{id}',[LikeController::class,'toggleLike']);


}); 
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CampaignController;

Route::middleware('api.security')->group(function () {

  // Auth (pakai user_id)
  Route::post('/register', [AuthController::class, 'register']);
  Route::post('/login', [AuthController::class, 'login']);

  // Campaign create butuh user_id
  Route::middleware('auth.userid')->group(function () {
    Route::post('/campaign/create', [CampaignController::class, 'create']);
  });

  // Public list + detail (tetap butuh api.security)
  Route::post('/campaign/list', [CampaignController::class, 'list']);
  Route::post('/campaign/detail', [CampaignController::class, 'detail']);
});

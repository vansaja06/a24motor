<?php

use App\Http\Controllers\Api\AdminAuthController;
use Illuminate\Support\Facades\Route;

Route::post('/admin/register', [AdminAuthController::class, 'register']);
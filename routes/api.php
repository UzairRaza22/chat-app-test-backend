<?php

use App\Http\Controllers\TestMessageController;
use Illuminate\Support\Facades\Route;

Route::post('/message', [TestMessageController::class, 'store']);
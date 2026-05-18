<?php

use App\Http\Controllers\FeedbackController;
use Illuminate\Support\Facades\Route;

Route::get('/feedback', [FeedbackController::class, 'apiIndex']);

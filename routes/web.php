<?php

use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'index']);
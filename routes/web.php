<?php

use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('restaurants.index'));

Route::resource('restaurants', RestaurantController::class);

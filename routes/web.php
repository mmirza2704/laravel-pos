<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;//import class controller
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.dashboard');
});


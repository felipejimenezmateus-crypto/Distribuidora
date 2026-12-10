<?php

use App\Http\Controllers\CatalogoWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoWebController::class, 'index']);

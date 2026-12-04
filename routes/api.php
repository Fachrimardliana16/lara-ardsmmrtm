<?php

use Illuminate\Support\Facades\Route;

Route::any('/v1/{any?}', function () {
    require public_path('api/index.php');
})->where('any', '.*');

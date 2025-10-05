<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $box = "Esrat";
    return view('welcome', compact("box"));
});

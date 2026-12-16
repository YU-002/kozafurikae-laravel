<?php

use Illuminate\Support\Facades\Route;

Route::get('/patients', function () {
    return view('patients.index');
});

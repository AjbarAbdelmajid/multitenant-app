<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $tenant = app('currentTenant');
    return "Welcome to {$tenant->name}!";
});

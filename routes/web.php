<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/projects/jr-marketing-pos-system', function () {
    return view('projects.jr-marketing-pos-system');
})->name('projects.jr-marketing-pos-system');

Route::get('/projects/hhma-sri-lanka-website', function () {
    return view('projects.hhma-sri-lanka-website');
})->name('projects.hhma-sri-lanka-website');

Route::get('/projects/food-delivery-platform', function () {
    return view('projects.food-delivery-platform');
})->name('projects.food-delivery-platform');

<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sitemap.xml', function () {
    $appUrl = rtrim(config('app.url'), '/');
    $baseUrl = str_contains($appUrl, 'localhost')
        ? request()->getSchemeAndHttpHost()
        : $appUrl;

    $urls = [
        ['loc' => $baseUrl . '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
        ['loc' => $baseUrl . '/#about', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/#experience', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/#skills', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/#services', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/#projects', 'changefreq' => 'monthly', 'priority' => '0.9'],
        ['loc' => $baseUrl . '/#contact', 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['loc' => $baseUrl . '/projects/hhma-sri-lanka-website', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/projects/jr-marketing-pos-system', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/projects/food-delivery-platform', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ];

    return response()
        ->view('sitemap', [
            'urls' => $urls,
            'lastmod' => now()->toDateString(),
        ])
        ->header('Content-Type', 'application/xml');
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

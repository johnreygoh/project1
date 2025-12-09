<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return Inertia::render('Dashboard');
});

Route::get('/home', function () {
    return Inertia::render('Home');
});

Route::get('/content', function () {
    return Inertia::render('Content');
});

Route::get('/about', function () {
    return Inertia::render('About');
});

Route::get('/services', function () {
    return Inertia::render('Services');
});

Route::get('/contactus', function () {
    return Inertia::render('Contactus');
});

// Route::get('/page1', function () {
//     return Inertia::render('page1');
// });
Route::get('/page1', [TestController::class, 'page1']);
Route::post('/page2', [TestController::class, 'page2']);

//Route::get('/page1', ['TestController@page1']);
//Route::post('/page2', ['TestController@page2']);
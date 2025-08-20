<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
});
Route::get('/about', function () {
    return view('/frontend/about');
});

Route::get('/services', function () {
    return view('/frontend/services');
});
Route::get('/contact', function () {
    return view('/frontend/contact');
});
Route::get('/blog', function () {
    return view('/frontend/blog');
});
Route::get('/blog/{slug}', function ($slug) {
    return view('/frontend/blog-post', ['slug' => $slug]);
});
Route::get('/portfolio', function () {
    return view('/frontend/portfolio');
});
Route::get('/team', function () {
    return view('/frontend/team');
});
Route::get('/careers', function () {
    return view('/frontend/careers');
});




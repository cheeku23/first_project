<?php

use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Route ::get('/new', function(){

//     return view('new');
// })->name('new');


Route::get('/', [WebController::class, "newPage"])->name('new');

// Route::get('/about', function () {
//     return view('about');
// })->name('about');




Route::get('/contactPage', [WebController::class, "contactPage"])->name('contact');

Route::get('/aboutPage', [WebController::class, 'aboutPage' ])->name('about');

Route::get('/servicesPage', [WebController::class, 'servicesPage'] )->name('services');
// Route::get('/contact', function () {
//     return view('contact');
// })->name('contact');    cl
// Route::get('/services', function () {
//     return view('services');
// })->name('services');
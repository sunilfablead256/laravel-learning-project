<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello',function (){
    return "Hello, Welcome to laravel 12";
}
);

// Route::get('/about', function () {
//     return 'This is About page';
// });

Route::get('/about',[PageController::class, 'about']);
Route::get("/products",[PageController::class, 'index']);
Route::get("/home",[PageController::class,'home']);

Route::get('/users/{name?}',function($name='Guest'){
    return "Hello " . $name;
});
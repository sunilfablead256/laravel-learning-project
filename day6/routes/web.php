<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/students',function(){
//     return "all students";
// });

Route::post('/students',function(){
    return "new student created";
});
Route::put('/students/1',function(){
    return "student updated succefully";
});
Route::patch('/students/1',function(){
    return "student updated partially succefully";
});
Route::delete('/students/1',function(){
    return "student delete successfully";
});

// routing parameter
Route::get('/students/{id}',function($id){
    return "your student id is : ". $id;
});

// routing parameter with optional
Route::get('/users/{name?}',function($name = 'Ghost'){
    return "your name is : ". $name;
});

//named route
Route::get('/students',function(){
    return "all students";
})->name('students.index');

Route::get('/home',function(){
    return view('home');
});

//route groups

Route::prefix('admin')->group(function (){
    Route::get('/dashboard', function () {
        return 'Admin Dashboard';
    });

    Route::get('/users', function () {
        return 'Admin Users';
    });

    Route::get('/settings', function () {
        return 'Admin Settings';
    });
});


Route::get('/notes',function(){
    return view('notes');
})->name('notes.index');

Route::get('/notes/create',function(){
    return "note created";
})->name('notes.create');


Route::prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/profile', function () {
            return 'Student Profile';
        })->name('profile');

        Route::get('/courses', function () {
            return 'Student Courses';
        })->name('courses');
});
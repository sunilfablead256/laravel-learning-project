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

//display all note or index route
Route::get('/notes',function(){
    return view('notes');
})->name('notes.index');

//create from route
Route::get('/notes/create',function(){
    return "Note form created";
})->name('notes.create');

// store or save note
Route::post('/notes/create',function(){
    return "note created";
})->name('notes.store');

// single note show route
Route::get('/notes/{id}', function ($id) {
    return "Displaying Note ID: $id";
})->name('notes.show');

//edit a note route
Route::get('/notes/{id}/edit', function ($id) {
    return "you are editing Note ID: $id";
})->name('notes.edit');

//updated a note route
Route::put('/notes/{id}', function ($id) {
    return "Note ID: $id is updated";
})->name('notes.update');

// delete a note route
Route::delete('/notes/{id}', function ($id) {
    return "Note ID: $id is delted sucesssfully";
})->name('notes.delete');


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
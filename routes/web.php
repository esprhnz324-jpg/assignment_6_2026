<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Problem 1 route
Route::get('/student/{id}/{name}', function($id, $name){
    return view('student', ['id'=>$id, 'name'=>$name]);
});

// Problem 2 route
Route::get('/course/{course}/{year?}', function($course, $year = ''){
    return view('course', ['course'=>$course, 'year'=>$year]);
});

// Problem 3 route
Route::get('/ojt/{companyName}/{city}/{allowance?}', function($companyName, $city, $allowance = ''){
    return view('ojt', ['companyName'=>$companyName, 'city'=>$city, 'allowance'=>$allowance]);
});

// Problem 4 route
Route::get('/event/{workshop}/{name}/{year}', function($workshop, $name, $year){
    return view('event', ['workshop'=>$workshop, 'name'=>$name, 'year'=>$year]);
});

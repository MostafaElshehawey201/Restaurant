<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendaceController;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(EmployeeController::class)->group(function(){
    Route::get('PageCreateNewEmployee' ,'PageCreateNewEmployee' )->name('PageCreateNewEmployee');
    Route::post('CreateNewEmployee' , 'CreateNewEmployee')->name('CreateNewEmployee');
});
Route::controller(AttendaceController::class)->group(function(){
    Route::get('attendaceCheck' , "attendaceCheck")->name("attendaceCheck");
    Route::get("PageCheckIne" ,"PageCheckIne" )->name("PageCheckIne");
    Route::post('PageCheckOut' , 'PageCheckOut')->name('PageCheckOut');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});



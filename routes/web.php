<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::name('user.')->group(function () {
   Route::view('/private', 'private')->middleware('auth')->name('private');

    Route::get('register', function () {
        if(Auth::check()){
            return redirect('user.private');
        }
        return view('register');
    })->name('register');

   Route::get('login', function () {
       if (Auth::check()) {
           return redirect('user.private');
       }
       return view('login');
   })->name('login');

   Route::post('login', []);

   Route::get('logout', []);
});


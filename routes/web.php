<?php

use App\Http\Controllers\categorycontroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userscontroller;
use App\Http\Controllers\admincontroller;

/*Route::resource('category',categorycontroller::class)->middleware('auth');
Route::get('register',[userscontroller::class,'register']);
Route::post('register',[userscontroller::class,'registerrequest']);
//Route::get('login',[userscontroller::class,'login'])->name('login');*/
//Route::post('login',[userscontroller::class,'loginrequest']);



Route::get('admin',function(){
    return view('login');
});

Route::post('admin',[admincontroller::class,'loginrequest']);
 Route::get('show/{id}',[admincontroller::class,'readPdf']);
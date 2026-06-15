<?php
   use Illuminate\Support\Facades\Route;

   use App\Http\Controllers\Api\adminController;

      
    Route::post('login',[admincontroller::class,'loginrequest']);
    Route::post('add',[admincontroller::class,'add']);
    Route::put('edit',[admincontroller::class,'update']);
    Route::post('delete',[admincontroller::class,'delete']);
    Route::post('date',[admincontroller::class,'date']);
    Route::post('store_inst',[admincontroller::class,'store_inst']);
        Route::get('show/{id}',[admincontroller::class,'show']);


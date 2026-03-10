<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('welcome');
});

Route::get("/consultar",function(){
   $user = new App\Models\User();
   return dd($user->all());
});

Route::get("/insertar",function(){
    $user = new App\Models\User();
    $user->email = "cvxeamil@mail.com";
    $user->name = "Juan";
    $user->password = "mypassword";
    $user->save();
    return dd($user);
});
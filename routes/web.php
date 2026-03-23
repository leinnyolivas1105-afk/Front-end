
<?php
use Illuminate\Support\Facades\Route;


Route::view('/login','login')->name('login');
Route::view('/clientes_admin','clientes_admin')->name('clientes_admin');
Route::view('/clientes','clientes')->name('clientes');
Route::view('/añadir','añadir')->name('añadir');
Route::view('/usuarios','usuarios')->name('usuarios');



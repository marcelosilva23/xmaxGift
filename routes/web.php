<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GiftController;

Route::get('/', function () {
    return view('utils.home');
})->name ('utils.home');

//resource já cria as 7 rotas que são criadas automaticamente quando criamos o controller
//se user o ::get terei que criar rota por rota
//já tem o name automático
Route::resource('gifts', GiftController::class);

Route::fallback(function() {
    return view('utils.fallback');
})->name('utils.fallback');

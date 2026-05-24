<?php
use App\Http\Controllers\PublicController;
use App\Http\Controllers\CharactersController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class , "homepage"])->name("homepage") ;

Route::get("/Characters",[CharactersController::class,"general"])->name("general");

Route::get("/aboutme/{id}",[CharactersController::class,"detail"])->name("detail");
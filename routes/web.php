<?php

use App\Http\Controllers\PublicControler;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicControler::class, "home"])->name ("home");
Route::get("/card-index", [PublicControler::class, "card_index"])->name("card_index");
Route::get("/card-index/detail-card/{id}", [PublicControler::class, "detail_card"])->name("detail_card");
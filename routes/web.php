<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\PointOfSale;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[PointOfSale::class] );

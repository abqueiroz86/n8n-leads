<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/leads', function () {
//     return view('leads');
// });

Route::get('/leads', [LeadController::class, 'index'])->name('lead.index');
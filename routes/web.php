<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('contact', [HomeController::class, 'contact'])->name('contact.index');
Route::get('thanks', [HomeController::class, 'thanks'])->name('contact.thanks');

Route::post('send-email', [HomeController::class, 'sendEmail'])->name('contact.sendEmail');
<?php

use App\Http\Controllers\BlogDBN_Controller;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogDBN_Controller::class, 'index'])->name('blog.index');
Route::get('/post/{post}', [BlogDBN_Controller::class, 'show'])->name('blog.show');

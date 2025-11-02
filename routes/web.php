<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MailController;
use Illuminate\Support\Facades\Route;

 
Route::get('/', function () {

    if (session()->has('mail')) {
        return redirect()->route('mail.index');  
    }
    
});

Route::prefix('mail')->as('mail.')->group(function () {
      
    Route::get('/', function () {
        if (session()->has('mail')) {
            return redirect()->route('mail.index');
        }else{
             return redirect()->route('mail.login');
        }
         
      
    })->name('home');
    Route::middleware('guest.mail')->group(function () {
        Route::get('login', [AuthController::class, 'index'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.post');
    });

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::middleware('mail.access')->group(function () {
        Route::get('index', [MailController::class, 'index'])->name('index');  
        Route::get('compose', [MailController::class, 'compose'])->name('compose');
        Route::post('send', [MailController::class, 'send'])->name('send');
        Route::get('reply/{uid}', [MailController::class, 'reply'])->name('reply');
        Route::get('forward/{uid}', [MailController::class, 'forward'])->name('forward');
        Route::get('folder/{folder}', [MailController::class, 'getFolderMessages'])->name('folder');
    });

});

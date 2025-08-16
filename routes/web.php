<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthorController;

//  Route::get('/', function () {
//      return redirect('/login');
//  });

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['middleware'=> 'auth'], function(){
    Route::get('/',[HomeController::class, 'index'])->name('index');


    Route::group(['prefix'=>'author', 'as' => 'author.'], function(){
        Route::get('/show',[AuthorController::class, 'show'])->name('show');
        Route::post('/store', [AuthorController::class, 'store'])->name('store');
        Route::get('/{author_id}/edit', [AuthorController::class, 'edit'])->name('edit');
        Route::patch('/{author_id}/update', [AuthorController::class, 'update'])->name('update');
        Route::get('/{author_id}/delete', [AuthorController::class, 'delete'])->name('delete');
        Route::delete('/{author_id}/destroy', [AuthorController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix'=>'book', 'as' => 'book.'], function(){
        Route::get('/index', [BookController::class, 'index'])->name('index');
        Route::post('/store', [BookController::class, 'store'])->name('store');
        Route::get('/{book_id}/edit', [BookController::class, 'edit'])->name('edit');
        Route::patch('/{book_id}/update', [BookController::class, 'update'])->name('update');
        Route::get('/{book_id}/delete',[BookController::class, 'delete'])->name('delete');
        Route::delete('/{book_id}/destroy', [BookController::class, 'destroy'])->name('destroy');
        Route::get('/{book_id}/show', [BookController::class, 'show'])->name('show');
    });
    
});
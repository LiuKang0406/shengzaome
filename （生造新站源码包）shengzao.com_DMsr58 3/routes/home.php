<?php

use Illuminate\Support\Facades\Route;

// Frontend - Pure English (single language mode)
Route::group(array('prefix'=>'/','namespace'=>'Home\Home',"middleware"=>["CheckWebState", "SetLocale:en"]),function(){
    Route::get('/',                         'HomeController@index')             ->name('index.index');
    Route::post('/idxmessage',              'MessageindexController@create')    ->name('idxmessage.create');
    Route::get('/{category}',               'CategoryController@details')       ->where('category', '[a-z]+')                               ->name('category.details');
    Route::get('/{category}/{aid}.html',    'ArticleController@details')        ->where('aid', '[0-9]+')    ->where('category', '[a-z]+')   ->name('article.details');
});

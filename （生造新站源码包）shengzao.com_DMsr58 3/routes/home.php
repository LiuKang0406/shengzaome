<?php

use Illuminate\Support\Facades\Route;

// Frontend - Pure English (single language mode)
Route::group(array('prefix'=>'/','namespace'=>'Home\Home',"middleware"=>["CheckWebState", "SetLocale:en"]),function(){

    // ===== SEO: sitemap 路由必须在 {category} 通配符之前 =====
    Route::get('sitemap.xml', 'SitemapController@xml')->name('sitemap.xml');
    Route::get('sitemap-video.xml', 'SitemapController@videoXml')->name('sitemap.video');
    Route::get('sitemap.txt', 'SitemapController@txt')->name('sitemap.txt');

    // ===== 正常前端路由 =====
    Route::get('/',                         'HomeController@index')             ->name('index.index');
    Route::get('thank-you',                 'HomeController@thankYou')           ->name('thankyou');
    Route::post('/idxmessage',              'MessageindexController@create')    ->name('idxmessage.create');
    Route::get('/{category}',               'CategoryController@details')       ->where('category', '[a-z]+')                               ->name('category.details');
    Route::get('/{category}/{aid}.html',    'ArticleController@details')        ->where('aid', '[0-9]+')    ->where('category', '[a-z]+')   ->name('article.details');
    Route::get('/{category}/{aid}.html',    'ArticleController@details')        ->where('aid', '[A-Za-z0-9_-]+')    ->where('category', '[a-z]+')   ->name('article.slug');
});

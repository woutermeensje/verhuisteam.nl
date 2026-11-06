<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

foreach (['diensten', 'tarieven', 'over-ons', 'contact'] as $page) {
    Route::view('/'.$page, 'pages.'.$page)->name($page);
}

// Oude links blijven bruikbaar; accounts en aanvragen lopen via Inhuren.com.
Route::permanentRedirect('/informatie-aanvragen', config('site.platform.information'));
Route::permanentRedirect('/inloggen', config('site.platform.login'));
Route::permanentRedirect('/aanmelden', 'https://inhuren.com/aanmelden');
Route::permanentRedirect('/registreren', 'https://inhuren.com/registreren');
Route::permanentRedirect('/opdracht-plaatsen', 'https://inhuren.com/klus-plaatsen');
Route::permanentRedirect('/sitemap_index.xml', '/sitemap.xml');

Route::get('/sitemap.xml', fn () => response()
    ->view('sitemap')
    ->header('Content-Type', 'application/xml; charset=UTF-8')
)->name('sitemap');

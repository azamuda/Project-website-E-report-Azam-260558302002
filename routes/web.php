<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome', [
    'initialPage' => 'landing',
    'initialLoggedIn' => false,
    'initialRole' => 'warga',
]))->name('home');

Route::get('/login', fn () => view('welcome', [
    'initialPage' => 'login',
    'initialLoggedIn' => false,
    'initialRole' => 'warga',
]))->name('login');

Route::get('/register', fn () => view('welcome', [
    'initialPage' => 'register',
    'initialLoggedIn' => false,
    'initialRole' => 'warga',
]))->name('register');

Route::get('/warga/dashboard', fn () => view('welcome', [
    'initialPage' => 'warga-dashboard',
    'initialLoggedIn' => true,
    'initialRole' => 'warga',
]))->name('warga.dashboard');

Route::get('/admin/dashboard', fn () => view('welcome', [
    'initialPage' => 'admin-dashboard',
    'initialLoggedIn' => true,
    'initialRole' => 'admin',
]))->name('admin.dashboard');

<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\Login;
use App\Http\Controllers\Member;
use App\Http\Controllers\Post;
use App\Http\Controllers\LocalizationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[Controller::class,'home'])->name('home');

Route::get('/home',[Controller::class,'home'])->name('home');

Route::get('/team-eleven',[Controller::class,'teameleven'])->name('team-eleven');

Route::get('/blog-eleven',[Controller::class,'blogeleven'])->name('blog-eleven');

// Route::get('/post/{idpost}',[Controller::class,'viewpost'])->name('post');

Route::get('/post/{slug}',[Controller::class,'viewpost'])->name('post');

Route::get('/services-eleven',[Controller::class,'serviceseleven'])->name('services-eleven');

Route::get('/clientes-eleven',[Controller::class,'clienteseleven'])->name('clientes-eleven');

Route::get('/cliente-eleven/{cliente}',[Controller::class,'viewclient'])->name('cliente-eleven');

Route::get('login', [Login::class, 'ingresar'])->name('login');

Route::post('inicia-sesion', [Login::class, 'login'])->name('inicia-sesion');

Route::get('/logout', [Login::class, 'logout'])->name('logout');

Route::get('/panel/nuevo-post', [Post::class,'index'])->middleware('auth')->name('nuevo-post');

Route::get('/panel/lista-post', [Post::class,'list_post'])->middleware('auth')->name('lista-post');

Route::get('/panel/edit-post/{id}', [Post::class,'edit_post'])->middleware('auth')->name('edit-post');

Route::get('/panel/nuevo-miembro', [Member::class,'new_member'])->middleware('auth')->name('nuevo-miembro');

Route::get('/panel/lista-miembros', [Member::class,'list_members'])->middleware('auth')->name('lista-miembros');

Route::get('/panel/edit-miembro/{id}', [Member::class,'edit_member'])->middleware('auth')->name('edit-miembro');

Route::get('lang/{locale}', [LocalizationController::class, 'switchLanguage']);
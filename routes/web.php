<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;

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

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::controller(ThemeController::class)->name("theme.")->group(function(){
     Route::get('/','index')->name('index');
     Route::get('/home','home')->name('home')->middleware(['auth', 'verified','role:user']);
     
  
});

Route::controller(AdminController::class)->name('admin.')->group(function(){
      Route::get('/admin_panel','panel')->name('panel')->middleware(['auth', 'verified','role:admin']);

});
Route::resource('car', CarController::class)->middleware(['auth', 'verified','role:admin']);
Route::controller(RatingController::class)->name('car.')->middleware(['auth', 'verified','role:admin'])->group(function(){
      Route::get('/ratings','index')->name('ratings');
});

Route::controller(RentController::class)->name("rent.")->middleware(['auth', 'verified','role:user'])->group(function(){
Route::get('/upload_id','upload_id')->name('upload_id');
Route::get('/send_email','sendRentEmail')->name('email');


});
require __DIR__.'/auth.php';

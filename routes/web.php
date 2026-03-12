<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
 //   return view('welcome');
//});

Route::get('/',[HomeController::class,'index']);


Route::get('/room_details/{id}',[HomeController::class,'room_details']);


Route::match(['get','post'],'/add_room/{id}',[HomeController::class,'add_room']);

Route::match(['get','post'],'/contact',[HomeController::class,'contact']);

Route::get('/our_rooms',[HomeController::class,'our_rooms']);


Route::get('/hotel_gallary',[HomeController::class,'hotel_gallary']);

Route::get('/contact_us',[HomeController::class,'contact_us']);




//admin rouytes

Route::get('/home',
[AdminController::class,'index'])->middleware(['auth', 'admin']);


Route::get('/create_room',
[AdminController::class,'create_room'])->middleware(['auth', 'admin']);


Route::match(['get','post'],'/add_room',
[AdminController::class,'add_room'])->middleware(['auth', 'admin']);


Route::get('/view_room',
[AdminController::class,'view_room'])->middleware(['auth', 'admin']);


Route::get('/delete_room/{id}',
[AdminController::class,'delete_room'])->middleware(['auth', 'admin']);


Route::get('/update_room/{id}',
[AdminController::class,'update_room'])->middleware(['auth', 'admin']);


Route::match(['get','post'],'/edit_room/{id}',
[AdminController::class,'edit_room'])->middleware(['auth', 'admin']);


Route::get('/bookings',
[AdminController::class,'bookings'])->middleware(['auth', 'admin']);


Route::get('/delete_booking/{id}',
[AdminController::class,'delete_booking'])->middleware(['auth', 'admin']);

Route::get('/approve_booking/{id}',
[AdminController::class,'approve_booking'])->middleware(['auth', 'admin']);
Route::get('/reject_booking/{id}',
[AdminController::class,'reject_booking'])->middleware(['auth', 'admin']);

Route::get('/view_gallary',
[AdminController::class,'view_gallary'])->middleware(['auth', 'admin']);
Route::match(['get','post'],'/upload_gallary',
[AdminController::class,'upload_gallary'])->middleware(['auth', 'admin']);

Route::get('/delete_gallary/{id}',
[AdminController::class,'delete_gallary'])->middleware(['auth', 'admin']);


Route::get('/all_message',
[AdminController::class,'all_message'])->middleware(['auth', 'admin']);


Route::get('/send_mail/{id}',
[AdminController::class,'send_mail'])->middleware(['auth', 'admin']);


Route::match(['get','post'],'/mail/{id}',
[AdminController::class,'mail'])->middleware(['auth', 'admin']);


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; //similar to require_once etc.
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\LotController;
use App\Http\Controllers\ActivityController;


Route::get('/', function () {
     return redirect()->route('login');
});

Route::middleware('guest')->group(function (){
     Route::get('/login', [AuthController::class, 'showLogin' ])
          ->name('login');
     Route::post('/login', [AuthController::class, 'login' ]);
});


Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsActive::class])->group(function(){
     Route::get('/account/session-status', function () {
          return response()->noContent();
     })->name('account.session-status');

     Route::post('/logout', [AuthController::class, 'logout'])
          ->name('logout');

     Route::get('/dashboard', [DashboardController::class, 'index'])
          ->name('dashboard');
     Route::get('/dashboard/data', [DashboardController::class, 'data'])
          ->name('dashboard.data');

     Route::get('/change-password', [AuthController::class, 'showChangePassword'])
          ->name('password.change');
     Route::post('/change-password', [AuthController::class, 'changePassword'])
          ->name('password.update');
     Route::get('/profile', [ProfileController::class, 'index'])
          ->name('profile');
     Route::put('/profile', [ProfileController::class, 'update'])
          ->name('profile.update');
     Route::get('/map', [MapController::class, 'index'])
          ->name('map.index');
     Route::get('/create', [MapController::class, 'create'])
          ->name('map.create-lot');
     Route::post('/lots', [LotController::class, 'store'])
          ->name('lots.store');
     Route::get('/map/lots', [LotController::class, 'mapLots'])
          ->name('map.lots');
     Route::put('/map/lots/{lot}', [LotController::class, 'update'])
          ->name('lots.update');
     Route::get('/lots', [LotController::class, 'index'])
          ->name('lots.index');
     Route::get('/activities', fn () => redirect()->route('activities.calendar'))
          ->name('activities.home');
     Route::get('/activities/list', [ActivityController::class, 'index'])
          ->name('activities.index');
     Route::get('/activities/calendar', [ActivityController::class, 'calendar'])
          ->name('activities.calendar');
     Route::get('/activities/create', [ActivityController::class, 'create'])
          ->name('activities.create');
     Route::get('/activities/{activity}', [ActivityController::class, 'show'])
          ->name('activities.show');
     Route::post('/activities', [ActivityController::class, 'store',])
          ->name('activities.store');
     Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])
          ->name('activities.edit');
     Route::put('/activities/{activity}', [ActivityController::class, 'update'])
          ->name('activities.update');
     Route::post(
     '/map/lots/{lot}/viewpoints',
     [LotController::class, 'storeViewpoint']
     )->name('lots.viewpoints.store');

     Route::delete(
     '/map/lots/{lot}/viewpoints/{viewpoint}',
     [LotController::class, 'destroyViewpoint']
     )->name('lots.viewpoints.destroy');
     Route::patch('/activities/{activity}/complete', [ActivityController::class, 'complete'])
          ->name('activities.complete');
     Route::patch('/activities/{activity}/cancel', [ActivityController::class, 'cancel'])
          ->name('activities.cancel');

     Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])
          ->name('activities.destroy');

     Route::middleware('admin')->group(function(){
          Route::get('/users/create', [UserController::class, 'create'])
               ->name('users.create');
          Route::post('/users', [UserController::class, 'store'])
               ->name('users.store');
          Route::get('/users', [UserController::class, 'index'])
               ->name('users.index');
          Route::post('/users/{user}/reset-password', [AuthController::class, 'resetPassword'])
               ->name('users.reset-password');
          Route::get('/users/{user}/edit', [UserController::class, 'edit'])
               ->name('users.edit');
          Route::put('/users/{user}', [UserController::class, 'update'])
               ->name('users.update');
          Route::delete('/users/{user}', [UserController::class, 'delete'])
               ->name('users.delete');
          Route::delete('/map/lots/{lot}', [MapController::class, 'destroy'])
               ->name('map.lots.destroy');
     });
});


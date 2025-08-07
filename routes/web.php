<?php

use App\Livewire\Admin\BookingLivewire;
use App\Livewire\Admin\CategoriesLivewire;
use App\Livewire\Admin\DashboardLivewire;
use App\Livewire\Admin\DestinationLivewire;
use App\Livewire\Admin\LaporanLivewire;
use App\Livewire\Admin\ModalPackageLivewire;
use App\Livewire\Admin\PackageLivewire;
use App\Livewire\Admin\ShowBookingLivewire;
use App\Livewire\Admin\ShowPackageLivewire;
use App\Livewire\Admin\ShowUserLivewire;
use App\Livewire\Admin\StaffLivewire;
use App\Livewire\Admin\UserProfileLivewire;
use App\Livewire\Auth\AuthLivewire;
use App\Livewire\User\UserPageLivewire;
use App\Models\User;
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

Route::get('/', UserPageLivewire::class);

Route::middleware('guest')->group(function () {
    Route::get('/login', AuthLivewire::class)->name('login');
    Route::post('/loginProses', AuthLivewire::class)->name('loginProses');
    // Route::get('/register', AuthLivewire::class)->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', AuthLivewire::class)->name('logout');
    Route::get('/dashboard', DashboardLivewire::class)->name('dashboard');
    route::get('/categories', CategoriesLivewire::class)->name('categori');
    route::get('/destination', DestinationLivewire::class)->name('destination');
    route::get('/package', PackageLivewire::class)->name('package');
    route::get('/staff', StaffLivewire::class)->name('staff');
    route::get('/show-package/{id}', ShowPackageLivewire::class)->name('show-package');
    route::get('/user', UserProfileLivewire::class)->name('user');
    route::get('/show-user/{id}', ShowUserLivewire::class)->name('show-user');
    route::get('/booking', BookingLivewire::class)->name('booking');
    route::get('/laporan', LaporanLivewire::class)->name('laporan');
    route::get('/show-booking/{id}', ShowBookingLivewire::class)->name('show-booking');
});

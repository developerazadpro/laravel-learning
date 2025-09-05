<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SingleActionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Jobs\SendWelcomeMail;
use App\Mail\TestEmail;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SendNewOrderMail;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Schedule::command('telescope:prune --hours=48')->daily();

Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Custom routes
Route::get('/admin-only', function() {
    return 'Welcome Admin!';
})->middleware('is_admin');

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/single-action', SingleActionController::class);

// Route::get('/login', [LoginController::class, 'login'])->name('login');
// Route::post('/login', [LoginController::class, 'handleLogin'])->name('login.submit');

Route::get('/file', [FileController::class, 'file'])->name('file');
Route::post('/file', [FileController::class, 'fileUpload'])->name('file.upload');
Route::get('/file/delete', [FileController::class, 'fileDelete'])->name('file.delete');
Route::get('/file/download', [FileController::class, 'fileDownload'])->name('file.download');

Route::get('/profile', [ProfileController::class, 'index']);
Route::get('/profile/admin', [ProfileController::class, 'adminArea']);
Route::get('/profile/public/{username}', [ProfileController::class, 'publicProfile']);

Route::get('/send-mail', function() {
    Mail::to('azi.fiftytwo@gmail.com')->send(new TestEmail('John', 'https://laravel.com'));
    return 'Email sent (check Mailtrap inbox)';
});

Route::get('/send-welcome-mail', function() {
    SendWelcomeMail::dispatch();
    return 'Email sent (check Mailtrap inbox)';
});

// this email would be sent from observer
/* Route::get('/orders/create', function() {
    SendNewOrderMail::dispatch();
    return 'New Order placed (check Mailtrap inbox)';
}); */
Route::get('/orders/create', [OrderController::class, 'store'])->name('orders.store');

// event-listener
Route::get('/user/create', [RegisterController::class, 'store'])->name('user.store');


// Protected routes
Route::group(['middleware' => 'auth'], function () {
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/update/{order}', [OrderController::class, 'update'])->name('orders.update');

    // Customers
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
});

Route::fallback(function(){
    return 'page not found';
});

Route::get('/locale/{locale}', function (Request $request, $localle) {
    Session::put('locale', $localle);
    return redirect()->back();
})->name('locale');

// Laravel Breeze includes this via `routes/auth.php`
require __DIR__.'/auth.php';

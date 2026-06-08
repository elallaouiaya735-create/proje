<?php

use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('welcome');
// });



use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\AdminAuthController;
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
Route::middleware('admin.auth')->group(function () {
// صفحة الكتب المستعارة ولم تُرجع بعد
Route::get('/borrowed/not-returned', [BorrowingController::class, 'notReturned'])
    ->name('borrowed.notReturned');



/*
|--------------------------------------------------------------------------
| SEARCH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/books/search', [BookController::class, 'searchPage'])
    ->name('books.search.page');

Route::get('/books/search/results', [BookController::class, 'search'])
    ->name('books.search');

/*
|--------------------------------------------------------------------------
| BOOK ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [BookController::class, 'index'])
    ->name('books.index');

Route::get('/books/create', [BookController::class, 'create'])
    ->name('books.create');

Route::post('/books/store', [BookController::class, 'store'])
    ->name('books.store');

// EDIT
Route::get('/books/{book}/edit', [BookController::class, 'edit'])
    ->name('books.edit');

// UPDATE
Route::put('/books/{book}/update', [BookController::class, 'update'])
    ->name('books.update');

// SHOW (ALWAYS LAST)
Route::get('/books/{book}', [BookController::class, 'show'])
    ->name('books.show');


/*
|--------------------------------------------------------------------------
| BORROWING ROUTES
|--------------------------------------------------------------------------
*/

Route::post('/borrow', [BorrowingController::class, 'store'])
    ->name('borrow.store');

Route::put('/borrow/return/{borrowing}', [BorrowingController::class, 'returnBook'])
    ->name('borrow.return');

    // DELETE BOOK
Route::delete('/books/{book}/delete', [BookController::class, 'destroy'])
    ->name('books.delete');
});

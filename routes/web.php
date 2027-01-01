<?php

use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\backend\AdminController;
use App\Http\Controllers\backend\CategoryController;
use App\Http\Controllers\backend\ProductController;
use App\Http\Controllers\backend\NewsController;
use App\Http\Controllers\backend\BannerController;
use App\Http\Controllers\backend\IntroduceController;
// frontend
use App\Http\Controllers\frontend\NewsController as FrontendNewsController;
use App\Http\Controllers\frontend\ContactController;
use App\Http\Controllers\frontend\CategoryProductController;
//end frontend
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UploadController;
use App\Models\Contact;
use App\Http\Controllers\ImageCkEditorController;
Route::get('/admin/login', [AdminController::class, 'login'])->name('login');
Route::post('/admin/login', [AdminController::class, 'check_login'])->name('check_login');

Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
  Route::get('/', [AdminController::class, 'index'])->name('admin.index');
  Route::get('/dashboard', [AdminController::class, 'showdashboard'])->name('dashboard');
  Route::get('/introduce', [IntroduceController::class, 'index'])->name('introduce.index');
  Route::get('/introduce/edit', [IntroduceController::class, 'edit'])->name('introduce.edit');
  Route::post('/introduce/update', [IntroduceController::class, 'update'])->name('introduce.update');
  Route::get('/contacts', [AdminController::class, 'contacts'])->name('admin.contacts');
  Route::get('/contacts/delete/{id}', [AdminController::class, 'deleteContact'])->name('delete.contact');

  // News CRUD routes
  Route::resource('news', NewsController::class);
  Route::resource('banners', BannerController::class);

  Route::resource('categories', CategoryController::class);
  Route::resource('products', ProductController::class);
  //URL xóa hình ảnh khác của sản phẩm
  Route::get('products/destroy-image/{id}', [ProductController::class, 'destroyImage'])->name('other.destroyImage');
  Route::post('/upload-image', [ImageCkEditorController::class, 'upload'])->name('editor.upload');
});


// frontend
Auth::routes();
Route::group(['prefix' => ''], function () {
  Route::get('/', [HomeController::class, 'index'])->name('home.index');
  // Route::get('/', [UploadController::class, 'index'])->name('home.index');
  // Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
  // Route::post('/upload/delete/{id}', [UploadController::class, 'destroy'])->name('upload.destroy');
  // Route::get('/upload/view/{id}', [UploadController::class, 'show'])->name('upload.show');
  // Route::get('/upload/download/{id}', [UploadController::class, 'download'])->name('uploads.download');
  
  
  
  Route::get('/lien-he',[ContactController::class, 'index'])->name('contact.index');
  
  Route::get('/danh-muc/{category:slug}', [CategoryProductController::class, 'category'])->name('home.category');
  Route::get('/san-pham/{product:slug}', [CategoryProductController::class, 'product'])->name('home.product');
  Route::post('/lien-he',[ContactController::class,'createContact'])->name('contact.create');

  // News Frontend Routes
  Route::prefix('tin-tuc')->name('frontend.news.')->group(function () {
    Route::get('/', [FrontendNewsController::class, 'index'])->name('index');
    Route::get('/{slug}', [FrontendNewsController::class, 'show'])->name('show');
  });
});

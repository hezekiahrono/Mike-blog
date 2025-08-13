<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\RoleController;

use App\Http\Controllers\UserController;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreCommentController;
use App\Http\Controllers\DeleteCommentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\StorageController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\SaveEventController;
use App\Http\Controllers\AttendingController;
use App\Models\Country;
use App\Models\City;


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

Route::get('/', [App\Http\Controllers\PostsController::class, 'display']);

Route::get('/countries/{country}', function(Country $country){

    return response()->json($country->cities);

});


Auth::routes();


Route::get('/home', [HomeController::class, 'index'])->name('home');





//routes with permission and role fumctionality using spatie
Route::group(['middleware' => ['auth']], function() {
    

    Route::resource('roles', RoleController::class);

    Route::resource('users', UserController::class);

    Route::resource('products', ProductController::class);
    
   
    });

    


Route::group(['middleware'=>['auth']], function(){
Route::controller(LoginController::class)->group(function(){
// Route::get('login','index')->name('login');
// Route::get('registration','registration')->name('register');
Route::get('logout','logout')->name('logout');
Route::post('validate_registration','validate_registration')->name('regist.validate_registration');
Route::post('validate_login','validate_login')->name('regist.validate_login');
Route::get('dashboard','dashboard')->name('admin');
Route::get('test','test')->name('share');


Route::get('/category', 'App\Http\Controllers\CategoryController@index');
Route::get('/single', 'App\Http\Controllers\SingleController@index');
Route::get('/contact', 'App\Http\Controllers\ContactController@index');

Route::get('/admin', [App\Http\Controllers\PostsController::class, 'index']);

Route::get('/admin/{id}/edit', [App\Http\Controllers\PostsController::class, 'edit']);


Route::put('/admin/{id}/edit', [App\Http\Controllers\PostsController::class, 'update']);
Route::get('/admin/{id}/delete', [App\Http\Controllers\PostsController::class, 'destroy']);
Route::get('/admin/create', [App\Http\Controllers\PostsController::class, 'create']);
Route::post('/admin/create', [App\Http\Controllers\PostsController::class, 'store']);
//Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);
Route::get('/dashboard', [App\Http\Controllers\LoginController::class, 'dashboard']);
Route::get('/main', [App\Http\Controllers\DashboardController::class, 'display']);
Route::get('/common', [App\Http\Controllers\DashboardController::class, 'test']);


Route::get('/technology', [App\Http\Controllers\TechnologyController::class, 'index']);
Route::get('/technology/create', [App\Http\Controllers\TechnologyController::class, 'create']);
Route::post('/technology/post', [App\Http\Controllers\TechnologyController::class, 'store']);
Route::get('/technology/{id}/edit', [App\Http\Controllers\TechnologyController::class, 'edit']);
Route::put('/technology/{id}/update', [App\Http\Controllers\TechnologyController::class, 'update']);

Route::get('/technology/{id}/delete', [App\Http\Controllers\TechnologyController::class, 'destroy']);


Route::get('/business', [App\Http\Controllers\BusinessController::class, 'index']);
Route::get('/business/create', [App\Http\Controllers\BusinessController::class, 'create']);
Route::post('/business/post', [App\Http\Controllers\BusinessController::class, 'store']);
Route::get('/business/{id}/edit', [App\Http\Controllers\BusinessController::class, 'edit']);
Route::put('/business/{id}/update', [App\Http\Controllers\BusinessController::class, 'update']);

Route::get('/business/{id}/delete', [App\Http\Controllers\BusinessController::class, 'destroy']);


Route::get('/entertainment', [App\Http\Controllers\EntertainmentController::class, 'index']);
Route::get('/entertainment/create', [App\Http\Controllers\EntertainmentController::class, 'create']);
Route::post('/entertainment/post', [App\Http\Controllers\EntertainmentController::class, 'store']);
Route::get('/entertainment/{id}/edit', [App\Http\Controllers\EntertainmentController::class, 'edit']);
Route::put('/entertainment/{id}/update', [App\Http\Controllers\EntertainmentController::class, 'update']);

Route::get('/entertainment/{id}/delete', [App\Http\Controllers\EntertainmentController::class, 'destroy']);



Route::get('/sport', [App\Http\Controllers\SportController::class, 'index']);
Route::get('/sport/create', [App\Http\Controllers\SportController::class, 'create']);
Route::post('/sport/post', [App\Http\Controllers\SportController::class, 'store']);
Route::get('/sport/{id}/edit', [App\Http\Controllers\SportController::class, 'edit']);
Route::put('/sport/{id}/update', [App\Http\Controllers\SportController::class, 'update']);

Route::get('/sport/{id}/delete', [App\Http\Controllers\SportController::class, 'destroy']);


Route::get('/image', [App\Http\Controllers\ImageController::class, 'index']);
Route::get('/image/create', [App\Http\Controllers\ImageController::class, 'create']);
Route::post('/image/post', [App\Http\Controllers\ImageController::class, 'store']);
Route::get('/image/{id}/edit', [App\Http\Controllers\ImageController::class, 'edit']);
Route::put('/image/{id}/update', [App\Http\Controllers\ImageController::class, 'update']);
Route::get('/image/{id}/delete', [App\Http\Controllers\ImageController::class, 'destroy']);

Route::resource('/events', EventController::class);

Route::post('/api/fetch-city',[EventController::class,'fatchCity']);
Route::get('get-plans/{id}',[EventController::class,'getPlans']);
Route::post('/events/post', [EventController::class, 'store']);
Route::get('/events/{id}/delete', [EventController::class, 'destroy']);
Route::get('/events/{id}/edit', [EventController::class, 'edit']);
Route::put('/events/{id}/update', [App\Http\Controllers\EventController::class, 'update']);


Route::resource('/galleries', GalleryController::class);
Route::get('/galleries/create', [GalleryController::class, 'create']);
Route::post('/galleries/post', [GalleryController::class, 'store']);
Route::get('/galleries/{id}/edit', [GalleryController::class, 'edit']);
Route::get('/galleries/{id}/delete', [GalleryController::class, 'destroy']);




Route::delete('/events/{id}/comments/{comment}', DeleteCommentController::class)->name('events.comments.destroy');
Route::post('/events/{event}/like', [LikeController::class, 'toggle'])->name('events.like');
Route::post('/events/{event}/save', [SaveEventController::class, 'toggle'])->name('events.save');
Route::post('/events/{event}/attending', [AttendingController::class, 'toggle'])->name('events.attendings');
Route::post('/events/{event}/comments', [StoreCommentController::class, 'store'])->name('events.comments.store');




});
 
});
Route::get('/testing/category', [App\Http\Controllers\PostsController::class, 'category']);
Route::get('/sports/entcategory', [App\Http\Controllers\SportController::class, 'category']);
Route::get('/ent/entcategory', [App\Http\Controllers\EntertainmentController::class, 'category']);
Route::get('/business/busicategory', [App\Http\Controllers\BusinessController::class, 'category']);
Route::get('/admin/techcategory', [App\Http\Controllers\TechnologyController::class, 'category']);
Route::get('/event/eventcategory', [App\Http\Controllers\EventController::class, 'category']);

Route::get('/admin/{id}/show', [App\Http\Controllers\PostsController::class, 'show']);
Route::get('/entertainment/{id}/show', [App\Http\Controllers\EntertainmentController::class, 'show']);
Route::get('/business/{id}/show', [App\Http\Controllers\BusinessController::class, 'show']);
Route::get('/technology/{id}/show', [App\Http\Controllers\TechnologyController::class, 'show']);
Route::get('/sport/{id}/show', [App\Http\Controllers\SportController::class, 'show']);
Route::get('/events/{id}/show', [App\Http\Controllers\EventController::class, 'show'])->name('events.show');
Route::post('/events/{id}/like', [App\Http\Controllers\EventController::class, 'like']);
Route::delete('/events/{id}/unlike', [App\Http\Controllers\EventController::class, 'unlike']);
Route::get('/villas', [App\Http\Controllers\VillaController::class, 'index']);








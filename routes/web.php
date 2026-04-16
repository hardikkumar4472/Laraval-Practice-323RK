<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TempController;
use App\Http\Controllers\project1controller;
use App\Http\Controllers\project2controller;
use Illuminate\Http\Request;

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

Route::get('/', function () {
    return view('welcome', ['sitename' => 'My Website testing']);
});
Route::get('/basic', function () {
    return view('basic');
});

Route::get('/user/{name}/{age}', function ($name, $age) {
    return view('user_info', [
        'name' => $name,
        'age' => $age,
        'sitename' => 'My Website'
    ]);
});

Route::get('/user/details', function () {
    $name = 'Hardik';
    $age = 21;
    return view('user', [
        'name' => $name,
        'age' => $age,
        'sitename' => 'My Website'
    ]);
});
Route::get('/response',function(){
    return response("Hello world")
    ->header('Content-Type', 'text/plain')
    ->header('X-Header-One', 'Header Value');
});
Route::get('/cookies',function(){
    return response('Cookie-added')->cookie('username','Hardik');
});
Route::get('/redirect', function () {
    return redirect('/json');
});
Route::get('/json',function(){
    return response()->json([
        'name' => 'hardik',
        'age' => '21'
    ]);
});
Route::get('/controller',[UserController::class,'index']);
Route::get('/admin',[AdminController::class,'index']);
Route::get('/student/{id}/{name}',[StudentController::class,'show']);
Route::get('/login',function(){
    return redirect()->route('dashboard');
});
Route::get('/dashboard',function(){
    return response('Welcome to dashboard');
})->name('dashboard');

Route::resource('product', ProductController::class);
Route::get('/hello',function(){
    return response('Hello World');
});
Route::get('/testing',function(){
    return view('test',['name'=>'Hardik', 'version'=>'testing']);
});
Route::get('/requestmethod',function(Request $request){
    return $request->method();
});
Route::get('/requesturl',function(Request $request){
    return $request->url();
});
Route::get('/ip',function(Request $request){
    return $request->ip();
});
Route::get('/path',function(Request $request){
    return $request->path();
});
Route::any('/any',function(){
    return "for all method";
});
Route::get('/sum',function(){
    $a=5;
    $b=6;
    return $a+$b;
});
Route::get('/student1/{id}/{name}/{course}', [TempController::class, 'show']);
Route::get('/project1/{id}',[project1controller::class,'show']);
Route::get('/project2',[project2controller::class,'show']);
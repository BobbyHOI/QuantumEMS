<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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
    return view('welcome');
});

Route::get('/admin', function () {
    return view('admin.employees');
});


Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/employees', 'EmployeesController@index')->name('admin.employees.index');
Route::get('/employees/create', 'EmployeesController@create')->name('admin.employees.create');
Route::post('/employees', 'EmployeesController@store')->name('admin.employees.store');
Route::get('/employees/{user}', 'EmployeesController@show')->name('admin.employees.show');
Route::get('/employees/{user}/edit', 'EmployeesController@edit')->name('admin.employees.edit');
Route::patch('/employees/{user}/update', 'EmployeesController@update')->name('admin.employees.update');


Route::get('/employeesNew', 'EmployeesController@indexNew')->name('admin.employees.indexNew');

Route::get('/profile/{user}', 'ProfilesController@show')->name('admin.profile.show');
Route::get('/profile/{user}/edit', 'ProfilesController@edit')->name('admin.profile.edit');
Route::patch('/profile/{user}', 'ProfilesController@update')->name('admin.profile.update');

Route::post('/work-week', 'WorkWeekController@store')->name('admin.work-week.store');
Route::get('/work-week', 'WorkWeekController@index')->name('admin.work-week.index');
Route::get('/work-week/create', 'WorkWeekController@create')->name('admin.work-week.create');

Route::get('/leave-types', 'LeaveTypesController@index')->name('admin.leave-types.index');
Route::post('/leave-types', 'LeaveTypesController@store')->name('admin.leave-types.store');
Route::get('/leave-types/create', 'LeaveTypesController@create')->name('admin.leave-types.create');

Route::post('/leave', 'LeavesController@store')->name('admin.leave.store');
Route::get('/leaves', 'LeavesController@index')->name('admin.leaves.index');
Route::get('/leave/create', 'LeavesController@create')->name('admin.leave.create');
Route::get('/leave/details/{leave}', 'LeavesController@details')->name('admin.leave.details');
Route::get('/leaves/{user}', 'LeavesController@show')->name('admin.leaves.show');
Route::get('/leave/{user}/edit', 'LeavesController@edit')->name('admin.leave.edit');

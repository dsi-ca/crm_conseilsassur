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

Route::get('/', function () {
    return view('auth.login');
});

Route::controller(App\Http\Controllers\IndexController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::get('/dashboard-console', 'dashboardConsole')->name('dashboard.console');
});

Route::controller(App\Http\Controllers\UserController::class)->group(function () {
    Route::get('/list-user', 'listUser')->name('list.user');
    Route::get('/list-equipe', 'listTeam')->name('list.equipe');
    Route::get('/add-user', 'addUser')->name('add.user');
});

Route::controller(App\Http\Controllers\OpportunityController::class)->group(function () {
    Route::get('/liste_opportunities', 'listOpportunity')->name('list.opportunity');
    Route::get('/nouvelle_opportunite', 'createOpportunity')->name('create.opportunity');
    Route::get('/edit_opportunite/{id?}', 'editOpportunity')->name('edit.opportunity');
    Route::get('/list_opportunity_remonter', 'opportunityGoBackup')->name('opportunity.gobackup');
    Route::post('/add_opportunity', 'saveOpportunity')->name('save.opportunity');
    Route::post('/update_opportunity/{id}', 'updateOpportunity')->name('update.opportunity');
});

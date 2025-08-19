<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Data\OrderController;
use App\Http\Controllers\Personil\UserController;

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

// Login Form
Route::get('/', [LoginController::class, 'index'])->name('login');

// Auth route
Route::prefix('auth')->as('auth.')->group(function () {
    Route::post('/authenticate', [LoginController::class, 'authenticate'])->name('authenticate');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Administrator
Route::group(['middleware' => ['auth'],'prefix' => 'administrator', 'as' => 'admin.'], function(){

    // Dashboard
    Route::group(['namespace' => 'App\Http\Controllers\Dashboard','prefix' => 'dashboard', 'as' => 'dashboard.'], function(){
        Route::get('/','DashboardController@index')->name('index');
        Route::get('/tasks/priority-data','DashboardController@getTasksByPriority')->name('priority');
    });

        // Data
    Route::group(['namespace' => 'App\Http\Controllers\Data','prefix' => 'data', 'as' => 'data.'], function(){
        
        // Kriteria
        Route::get('kriteria', 'KriteriaController@index')->name('kriteria.index');
        Route::get('kriteria/create', 'KriteriaController@create')->name('kriteria.create');
        Route::post('kriteria', 'KriteriaController@store')->name('kriteria.store');
        Route::get('kriteria/{id}/edit', 'KriteriaController@edit')->name('kriteria.edit');
        Route::put('kriteria/{id}', 'KriteriaController@update')->name('kriteria.update');
        Route::delete('/kriteria/{id}', 'KriteriaController@destroy')->name('kriteria.destroy');

        // Alternatif
        Route::get('alternatif', 'AlternatifController@index')->name('alternatif.index');
        Route::get('alternatif/create', 'AlternatifController@create')->name('alternatif.create');
        Route::post('alternatif', 'AlternatifController@store')->name('alternatif.store');
        Route::get('alternatif/{id}/edit', 'AlternatifController@edit')->name('alternatif.edit');
        Route::put('alternatif/{id}', 'AlternatifController@update')->name('alternatif.update');
        Route::delete('/alternatif/{id}', 'AlternatifController@destroy')->name('alternatif.destroy');

        // Penilaian
        Route::get('penilaian', 'NilaiController@index')->name('penilaian.index');
        Route::post('penilaian/bulkstore', 'NilaiController@bulkStore')->name('penilaian.bulkstore');
        Route::delete('/penilaian/{id}', 'NilaiController@destroy')->name('penilaian.destroy');

        // Perhitungan
        Route::get('perhitungan', 'PerhitunganController@index')->name('perhitungan.index');

        // hasil perhitungan
        Route::get('hasil_perhitungan', 'HasilPerhitunganController@index')->name('perhitungan.result');

        // exportpdf
        Route::get('exportpdf', 'HasilPerhitunganController@exportPdf')->name('perhitungan.pdf');

        // Data Repeat Order CRM
        Route::get('repeat_order', 'RepeatOrderController@index')->name('repeat_order.index');
        Route::get('repeat_order/create', 'RepeatOrderController@create')->name('repeat_order.create');
        Route::post('repeat_order', 'RepeatOrderController@store')->name('repeat_order.store');
        Route::get('repeat_order/export', 'RepeatOrderController@exportExcel')->name('repeat_order.export');
        Route::get('repeat_order/{id}', 'RepeatOrderController@show')->name('repeat_order.show');
        Route::get('repeat_order/{id}/edit', 'RepeatOrderController@edit')->name('repeat_order.edit');
        Route::put('repeat_order/{id}', 'RepeatOrderController@update')->name('repeat_order.update');
        Route::put('/repeat_order/approval/{id}', 'RepeatOrderController@approve')->name('repeat_order.approve');
        Route::put('/repeat_order/{id}/unapprove', 'RepeatOrderController@unapprove')->name('repeat_order.unapprove');
        Route::delete('/repeat_order/{id}', 'RepeatOrderController@destroy')->name('repeat_order.destroy');

        // Data Finance
        Route::get('finance', 'FinanceController@index')->name('finance.index');
        Route::get('finance/export', 'FinanceController@exportExcel')->name('finance.export');
        Route::get('finance/{id}/order_cs', 'FinanceController@showCs')->name('finance.showCs');
        Route::get('finance/{id}/order_crm', 'FinanceController@showCrm')->name('finance.showCrm');
        // Untuk approve Order (CS)
        Route::put('/finance/approval/{id}', 'FinanceController@approveOrder')->name('finance.approve');
        Route::put('/finance/{id}/unapprove', 'FinanceController@unapproveOrder')->name('finance.unapprove');
        // Untuk approve RepeatOrder (CRM)
        Route::put('/finance/repeat_order/approval/{id}', 'FinanceController@approveRepeatOrder')->name('finance.repeat_order.approve');
        Route::put('/finance/repeat_order/{id}/unapprove', 'FinanceController@unapproveRepeatOrder')->name('finance.repeat_order.unapprove');

        // Data Inputer
        Route::get('inputer', 'DataInputerController@index')->name('inputer.index');
        Route::get('inputer/export', 'DataInputerController@exportExcel')->name('inputer.export');
        Route::post('inputer/import', 'DataInputerController@importExcel')->name('inputer.import');
        Route::get('inputer/{id}/order_cs', 'DataInputerController@showCs')->name('inputer.showCs');
        Route::get('inputer/{id}/order_crm', 'DataInputerController@showCrm')->name('inputer.showCrm');
                // Untuk approve Order (CS)
        Route::put('/inputer/approval/{id}', 'DataInputerController@approveOrder')->name('inputer.approve');
        Route::put('/inputer/{id}/unapprove', 'DataInputerController@unapproveOrder')->name('inputer.unapprove');
        // Untuk approve RepeatOrder (CRM)
        Route::put('/repeat_order/approval/{id}', 'DataInputerController@approveRepeatOrder')->name('inputer.repeat_order.approve');
        Route::put('/repeat_order/{id}/unapprove', 'DataInputerController@unapproveRepeatOrder')->name('inputer.repeat_order.unapprove');
    });

        // Data Master
    Route::group(['middleware' => ['role:admin|operator'],'namespace' => 'App\Http\Controllers\Master','prefix' => 'master', 'as' => 'master.'], function(){
        //Master Promo
        Route::get('promo', 'MasterPromoController@index')->name('promo.index');
        Route::get('promo/create', 'MasterPromoController@create')->name('promo.create');
        Route::post('promo', 'MasterPromoController@store')->name('promo.store');
        Route::get('promo/{id}/edit', 'MasterPromoController@edit')->name('promo.edit');
        Route::put('promo/{id}', 'MasterPromoController@update')->name('promo.update');
        Route::delete('promo/{id}', 'MasterPromoController@destroy')->name('promo.destroy');

        //Master Sku
        Route::get('sku', 'MasterSkuController@index')->name('sku.index');
        Route::get('sku/create', 'MasterSkuController@create')->name('sku.create');
        Route::post('sku', 'MasterSkuController@store')->name('sku.store');
        Route::get('sku/{id}/edit', 'MasterSkuController@edit')->name('sku.edit');
        Route::put('sku/{id}', 'MasterSkuController@update')->name('sku.update');
        Route::delete('sku/{id}', 'MasterSkuController@destroy')->name('sku.destroy');

        //Master ADV
        Route::get('adv', 'MasterAdvController@index')->name('adv.index');
        Route::get('adv/create', 'MasterAdvController@create')->name('adv.create');
        Route::post('adv', 'MasterAdvController@store')->name('adv.store');
        Route::get('adv/{id}/edit', 'MasterAdvController@edit')->name('adv.edit');
        Route::put('adv/{id}', 'MasterAdvController@update')->name('adv.update');
        Route::delete('adv/{id}', 'MasterAdvController@destroy')->name('adv.destroy');

        // Master Status
        Route::get('status', 'MasterStatusApprovalController@index')->name('status.index');
        Route::get('status/create', 'MasterStatusApprovalController@create')->name('status.create');
        Route::post('status', 'MasterStatusApprovalController@store')->name('status.store');
        Route::get('status/{id}/edit', 'MasterStatusApprovalController@edit')->name('status.edit');
        Route::put('status/{id}', 'MasterStatusApprovalController@update')->name('status.update');
        Route::delete('status/{id}', 'MasterStatusApprovalController@destroy')->name('status.destroy');
    });

   // Personil (PEGAWAI)
    Route::group(['middleware' => ['role:admin|operator'],'namespace' => 'App\Http\Controllers\Personil','prefix' => 'personil', 'as' => 'personil.'], function(){
        // Profil
        Route::get('profil','ProfileController@index')->name('profil.index');
        Route::get('profil/form','ProfileController@form')->name('profil.form');
        Route::put('profil/update','ProfileController@update')->name('profil.update');

        // User
        Route::resource('user',UserController::class);
    });
});
require __DIR__.'/auth.php';

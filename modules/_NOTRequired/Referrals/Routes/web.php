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

Route::group(['namespace' => 'Modules\Referrals\Http\Controllers'], function () {
    Route::prefix('referrals')->group(function() {
        Route::get('/', 'ReferralController@index');
        Route::get('/referrallink', 'ReferralController@proccessReferralLink')->name('referrals.referrallink');
    });    
});

Route::group([
    'middleware' =>[ 'web', 'auth', 'impersonate'],
    'namespace' => 'Modules\Referrals\Http\Controllers'
],function() {
    Route::prefix('referrals')->group(function() {
        Route::get('/list', 'ReferralController@index')->name('referrals.index');
        Route::post('/joinreferralprogram', 'ReferralController@joinToReferralProgram')->name('referrals.joinreferralprogram');
    });

    Route::prefix('referrals_account_type')->group(function() {
        Route::get('/list', 'ReferralAccountTypesController@index')->name('referrals_account_type.index');
        Route::get('/create', 'ReferralAccountTypesController@create')->name('referrals_account_type.create');
        Route::post('/store', 'ReferralAccountTypesController@store')->name('referrals_account_type.store');
        Route::get('/edit/{id}', 'ReferralAccountTypesController@edit')->name('referrals_account_type.edit');
        Route::put('/update/{id}', 'ReferralAccountTypesController@update')->name('referrals_account_type.update');
    });

    Route::prefix('referrals_accounts')->group(function() {
        Route::get('/list', 'ReferralAccountsDataController@index')->name('referrals_accounts.index');        
        Route::post('/store', 'ReferralAccountsDataController@store')->name('referrals_accounts.store');        
        Route::post('/update/{id}', 'ReferralAccountsDataController@update')->name('referrals_accounts.update');
        Route::delete('/delete/{id}', 'ReferralAccountsDataController@destroy')->name('referrals_accounts.destroy');
    });

    Route::prefix('referrals_settings')->group(function() {
        Route::get('/list', 'GlobalSettingsController@index')->name('referrals_settings.index');
        Route::post('/list', 'GlobalSettingsController@store')->name('referrals_settings.store');
    });

    Route::prefix('referrals_accounts_balances')->group(function() {
        Route::get('/list', 'ReferralsAccountBalancesController@index')->name('referrals_accounts_balances.index');
        Route::post('/store', 'ReferralsAccountBalancesController@store')->name('referrals_accounts_balances.store');
        Route::put('/update/{id}', 'ReferralsAccountBalancesController@update')->name('referrals_accounts_balances.update');
    });

    Route::prefix('referrals_withdraws')->group(function() {
        Route::get('/list', 'ReferralsWithdrawsController@index')->name('referrals_withdraws.index');
        Route::post('/store', 'ReferralsWithdrawsController@store')->name('referrals_withdraws.store');
        Route::get('/edit/{id}', 'ReferralsWithdrawsController@edit')->name('referrals_withdraws.edit');
        Route::put('/update/{id}', 'ReferralsWithdrawsController@update')->name('referrals_withdraws.update');
        Route::get('/show/{id}', 'ReferralsWithdrawsController@show')->name('referrals_withdraws.show');

    });
    

});

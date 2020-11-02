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
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/bulk-mailer', 'DashboardController@bulkMailerPage')->name('bulkmailer');

Route::post('/bulk-mailer', 'DashboardController@sendBulkMail')->name('spoofmailer');

Route::get('/spoof-mailer', 'DashboardController@spoofMailerPage');

Route::post('/spoof-mailer', 'DashboardController@sendspoofMail');


Route::get('/spoof-caller', 'SpoofCallerController@spoofCallerPage');

Route::post('/spoof-caller', 'DashboardController@sendspoofCaller');


Route::get('/spoof-sms', 'SpoofSmSController@spoofSmSPage');

Route::post('/spoof-sms', 'DashboardController@sendspoofSms');


Route::get('/cookie-heist', 'DashboardController@cookiePage');

Route::post('/cookie-heist', 'DashboardController@submitCookie');


Route::get('/email-extractor', 'EmailExtractorController@extractPage');

Route::get('/fetch-emails', 'EmailExtractorController@fetchEmails');

Route::post('/email-extractor', 'EmailExtractorController@extract');

Route::get('/delete/extracts', 'EmailExtractorController@delete');


Route::get('/atpay', 'XSSController@atPay');

Route::get('/xss-payload', 'XSSController@index');

Route::get('/virus-payload', 'VirusController@index');

Route::get('/account', 'AccountController@index');

Route::post('/security', 'AccountController@updateSec');

Route::get('/refer/{referral_id}', 'ReferralController@create')->middleware('refer');

Route::post('/trackUser', 'UserTrackController@trackUser')->name('trackUser');


Route::get('/t/{pixel}', 'UserTrackController@open')->name('mailTracker')->middleware('auth');


Route::get('/ransomware', 'RansomWareController@ransomWare')->middleware('auth');


// Route::post('/publicKeys', 'RansomWareController@createRSAKeys'); ..moved to api route

// Route::post('/enc-fernet_key', 'RansomWareController@updateFernet'); ..moved to api route


// Route::post('/ispaid', 'RansomWareController@isPaid'); ..moved to api route


// Route::post('/isdecrypted', 'RansomWareController@decrypted'); ..moved to api route


Route::get('/markpaid/{id}', 'RansomWareController@paid')->name('markPaid')->middleware('auth');

Route::get('/mark-unpaid/{id}', 'RansomWareController@notPaid')->name('notPaid')->middleware('auth');


Route::get('/mozilla', 'PhishController@mozilla');

Route::get('/chrome', 'PhishController@chrome');
// Route::get('/all', 'RansomWareController@all');



 
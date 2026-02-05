<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolePermissionController;
use Mews\Captcha\Facades\Captcha;

use Illuminate\Support\Facades\Schema;

//======================================= CAPTCHA =============================================
// Rute ini mengikuti pola yang diharapkan helper `captcha_src()`,
// yaitu /captcha/{config?}, sehingga URL seperti
// http://localhost:8000/captcha/default?... akan mengembalikan gambar.
Route::get('captcha/{config?}', function ($config = 'default') {
    return Captcha::create($config);
})->name('captcha');

//======================================= LOGIN AND REGISTER =============================================

Route::get('/login', 'App\Http\Controllers\Ctrl@login')->name('login');
Route::post('/logindata', 'App\Http\Controllers\Ctrl@loginact');

// forget password email
Route::get('/forgetpassword','App\Http\Controllers\Ctrl@forgetPassword');
Route::post('/forgetpassword', 'App\Http\Controllers\Ctrl@forgetPasswordSend');

// forget password whatsapp

Route::get('/forgot-password', [ForgotPasswordController::class, 'index']);
Route::post('/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp']);
Route::post('/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp']);
Route::post('/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword']);


Route::get('/forgot-password','App\Http\Controllers\Ctrl@forgetphone');
Route::post('/forgot-password/send-otp', 'App\Http\Controllers\Ctrl@sendOtp');
Route::post('/forgot-password/verify-otp', 'App\Http\Controllers\Ctrl@verifyForm');
Route::get('/forgot-password/reset', 'App\Http\Controllers\Ctrl@showResetForm');
Route::post('/forgot-password/reset', 'App\Http\Controllers\Ctrl@resetPasswordwhatsapp');


// reset password
Route::get('/resetpassword/{token}', 'App\Http\Controllers\Ctrl@resetPassword');
Route::post('/resetpassword', 'App\Http\Controllers\Ctrl@resetPasswordAct');    
Route::get('/process-email-password', 'App\Http\Controllers\Ctrl@loadresetemail');
Route::post('/resend-password-email', 'App\Http\Controllers\Ctrl@resendPasswordEmail');

Route::get('/register', 'App\Http\Controllers\Ctrl@regis');
Route::post('/registerdata', 'App\Http\Controllers\Ctrl@registact');
Route::get('/verification', 'App\Http\Controllers\Ctrl@verification');
Route::post('/resend-activation', 'App\Http\Controllers\Ctrl@resendActivation');
Route::get('/activate/{token}', 'App\Http\Controllers\Ctrl@activate');


Route::middleware(['auth','sync.role'])->group(function () {
    Route::get('/accessmanagement', [RolePermissionController::class, 'index'])
        ->name('access.management');

    Route::post('/accessmanagement/update', [RolePermissionController::class, 'update'])
        ->name('access.management.update');
});



  Route::get('/support/cs', 'App\Http\Controllers\Ctrl@supportCs');
    Route::post('/support/cs/messages/{ticketid}', 'App\Http\Controllers\Ctrl@sendCsMessage');
    Route::post('/support/cs/close/{ticketid}', 'App\Http\Controllers\Ctrl@closeTicket');

Route::get('/logout', 'App\Http\Controllers\Ctrl@logout');

Route::get('/setting', 'App\Http\Controllers\Ctrl@setting');
Route::post('/websiteupdate', 'App\Http\Controllers\Ctrl@updatesetting');
Route::get('/restore', 'App\Http\Controllers\Ctrl@restore');

Route::middleware(['auth', 'sync.role'])->group(function () {
    Route::get('/activitylog', 'App\Http\Controllers\Ctrl@activity');
});

Route::get('/activitylogs', 'App\Http\Controllers\Ctrl@adminlogs');


Route::get('/home', 'App\Http\Controllers\Ctrl@home');
Route::get('/sales/chart', 'App\Http\Controllers\Ctrl@salesChart');


Route::get('/profile', 'App\Http\Controllers\Ctrl@profile');

Route::get('/account', 'App\Http\Controllers\Ctrl@account');



Route::get('/support', 'App\Http\Controllers\Ctrl@support');
Route::post('/support/ticket', 'App\Http\Controllers\Ctrl@createTicket');
Route::post('/support/messages/{ticketid}', 'App\Http\Controllers\Ctrl@sendUserMessage');

Route::middleware(['auth', 'sync.role'])->group(function () {
    Route::get('/userdata', 'App\Http\Controllers\Ctrl@userdata');
    Route::get('/users/export', 'App\Http\Controllers\Ctrl@exportUsers');
    Route::post('/users/import', 'App\Http\Controllers\Ctrl@importUsers');
    Route::get('/userdata/search', 'App\Http\Controllers\Ctrl@userdataJson');
    Route::get('/deleteuser/{id}', 'App\Http\Controllers\Ctrl@deleteuser');
    Route::post('/resetpassword/{id}', 'App\Http\Controllers\Ctrl@resetpass');

});


    Route::get('/editpassword/{id}', 'App\Http\Controllers\Ctrl@editpassword');
    Route::get('/editusers/{id}', 'App\Http\Controllers\Ctrl@edituser');
    Route::post('/updateuser/{id}', 'App\Http\Controllers\Ctrl@updateuser');

Route::get('/cart', 'App\Http\Controllers\Ctrl@cart');
Route::post('/addcart', 'App\Http\Controllers\Ctrl@store');
Route::get('/removecart/{id}', 'App\Http\Controllers\Ctrl@remove');

Route::get('/checkout', 'App\Http\Controllers\Ctrl@checkout');
Route::post('/payment', 'App\Http\Controllers\Ctrl@pay');

Route::get('/historytransaction', 'App\Http\Controllers\Ctrl@historytransaction');
Route::get('/historytransaction/search', 'App\Http\Controllers\Ctrl@historytransactionsearch');
Route::get('/detailhistory/{id}', 'App\Http\Controllers\Ctrl@historydetail');
Route::post('/finishorder/{id}', 'App\Http\Controllers\Ctrl@finishOrder');

Route::get('/report', 'App\Http\Controllers\Ctrl@report');
Route::get('/report/search', 'App\Http\Controllers\Ctrl@reports');
Route::get('/printmonthlyreport', 'App\Http\Controllers\Ctrl@monthreport');
Route::get('/pdfmonthlyreport', 'App\Http\Controllers\Ctrl@pdfmonth');
Route::get('/excelmonthlyreport', 'App\Http\Controllers\Ctrl@excelmonth');

Route::get('/daily', 'App\Http\Controllers\Ctrl@daily');
Route::get('/daily/search', 'App\Http\Controllers\Ctrl@dailys');
Route::get('/dailyreport', 'App\Http\Controllers\Ctrl@dailyreport');
Route::get('/pdfdailyreport', 'App\Http\Controllers\Ctrl@pdfdaily');
Route::get('/exceldailyreport', 'App\Http\Controllers\Ctrl@exceldaily');

Route::get('/promotions/fetch-menus', 'App\Http\Controllers\Ctrl@fetchMenuPartial');
Route::get('/promotions', 'App\Http\Controllers\Ctrl@promotion');
Route::get('/promotions/search', 'App\Http\Controllers\Ctrl@searchMenu');
Route::get('/promotions/export', 'App\Http\Controllers\Ctrl@exportPromotions');
Route::post('/promotions/import', 'App\Http\Controllers\Ctrl@importPromotions');
Route::get('/addpromotion', 'App\Http\Controllers\Ctrl@addpromo');
Route::get('/editpromotion/{name}', 'App\Http\Controllers\Ctrl@editpromo');
Route::post('/savepromotion/{name}', 'App\Http\Controllers\Ctrl@savepromo');
Route::post('/savepromotions', 'App\Http\Controllers\Ctrl@savepromoadd');
Route::delete('/deletepromotion/{name}', 'App\Http\Controllers\Ctrl@deletepromo');
Route::get('/restore/promotion/{name}', 'App\Http\Controllers\Ctrl@restorePromotion');
Route::get('/restore/promotion/{name}/delete', 'App\Http\Controllers\Ctrl@forceDeletePromotion');

Route::get('/menu', 'App\Http\Controllers\Ctrl@menudata');
Route::get('/menu/detail/{id}', 'App\Http\Controllers\Ctrl@detailmenudata');
Route::post('/menu/detail/{id}/review', 'App\Http\Controllers\Ctrl@submitReview');
Route::get('/menu/filter', 'App\Http\Controllers\Ctrl@menufilter');
Route::get('/menu/search', 'App\Http\Controllers\Ctrl@searchMenu');
Route::get('/menu/export', 'App\Http\Controllers\Ctrl@exportMenu');
Route::post('/menu/import', 'App\Http\Controllers\Ctrl@importMenu');
Route::get('/insertmenu', 'App\Http\Controllers\Ctrl@inputmenu');
Route::get('/editmenu/{id}', 'App\Http\Controllers\Ctrl@editmenu');
Route::post('/savemenu/{id}', 'App\Http\Controllers\Ctrl@savemenu');
Route::get('/deletemenu/{id}', 'App\Http\Controllers\Ctrl@deletemenu');
Route::get('/restore/menu/{id}', 'App\Http\Controllers\Ctrl@restoreMenu');
Route::get('/restore/menu/{id}/delete', 'App\Http\Controllers\Ctrl@forceDeleteMenu');
Route::get('/restore/user/{id}', 'App\Http\Controllers\Ctrl@restoreUser');
Route::get('/restore/user/{id}/delete', 'App\Http\Controllers\Ctrl@forceDeleteUser');

Route::get('/courier/orders', 'App\Http\Controllers\Ctrl@courierOrders');
Route::post('/courier/accept/{id}', 'App\Http\Controllers\Ctrl@acceptStatus');	

Route::get('/courier/myorders', 'App\Http\Controllers\Ctrl@myOrders');
Route::post('/courier/status/{id}', 'App\Http\Controllers\Ctrl@updateStatus');  
Route::post('/courier/delivered/{orderid}', 'App\Http\Controllers\Ctrl@deliverOrder');

// Backup Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/backup', [App\Http\Controllers\BackupController::class, 'index']);
    Route::post('/backup/create', [App\Http\Controllers\BackupController::class, 'create']);
    Route::post('/backup/upload', [App\Http\Controllers\BackupController::class, 'upload']);
    Route::get('/backup/download/{filename}', [App\Http\Controllers\BackupController::class, 'download']);
    Route::post('/backup/delete/{filename}', [App\Http\Controllers\BackupController::class, 'delete']);
    Route::post('/backup/restore/{filename}', [App\Http\Controllers\BackupController::class, 'restore']);
});

Route::fallback(function () {
    return response()->view('errorpaage', [], 404);
});

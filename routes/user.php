<?php

use App\Http\Controllers\BinaryTreeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DynamicCompressionController;

/*
|--------------------------------------------------------------------------
| Start User Area
|--------------------------------------------------------------------------
 */

Route::name('user.')->group(function () {
    Route::get('/login', 'Auth\LoginController@showLoginForm')->name('login');
    Route::post('/login', 'Auth\LoginController@login');
    Route::get('logout', 'Auth\LoginController@logout')->name('logout');

    Route::get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
    Route::post('register', 'Auth\RegisterController@register')->middleware('regStatus');
    Route::post('check-user', 'Auth\RegisterController@checkUser')->name('checkUser');

    Route::get('password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
    Route::post('password/email', 'Auth\ForgotPasswordController@sendResetCodeEmail')->name('password.email');
    Route::get('password/code-verify', 'Auth\ForgotPasswordController@codeVerify')->name('password.code.verify');
    Route::post('password/reset', 'Auth\ResetPasswordController@reset')->name('password.update');
    Route::get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');
    Route::post('password/verify-code', 'Auth\ForgotPasswordController@verifyCode')->name('password.verify.code');
});

Route::name('user.')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('authorization', 'AuthorizationController@authorizeForm')->name('authorization');
        Route::get('resend-verify/{type}', 'AuthorizationController@sendVerifyCode')->name('send.verify.code');
        Route::post('verify-email', 'AuthorizationController@emailVerification')->name('verify.email');
        Route::post('verify-sms', 'AuthorizationController@smsVerification')->name('verify.sms');
        Route::post('verify-g2fa', 'AuthorizationController@g2faVerification')->name('go2fa.verify');

        Route::middleware(['checkStatus'])->group(function () {
            Route::get('dashboard', 'UserController@home')->name('home');

            Route::get('profile-setting', 'UserController@profile')->name('profile.setting');
            Route::post('profile-setting', 'UserController@submitProfile');
            Route::get('change-password', 'UserController@changePassword')->name('password.setting');
            Route::post('change-password', 'UserController@submitPassword');

            //2FA
            Route::get('twofactor', 'UserController@show2faForm')->name('twofactor');
            Route::post('twofactor/enable', 'UserController@create2fa')->name('twofactor.enable');
            Route::post('twofactor/disable', 'UserController@disable2fa')->name('twofactor.disable');

            // Deposit
            Route::any('/deposit', 'Gateway\PaymentController@deposit')->name('deposit');
            Route::post('deposit/insert', 'Gateway\PaymentController@depositInsert')->name('deposit.insert');
            Route::get('deposit/preview', 'Gateway\PaymentController@depositPreview')->name('deposit.preview');
            Route::get('deposit/confirm', 'Gateway\PaymentController@depositConfirm')->name('deposit.confirm');
            Route::get('deposit/manual', 'Gateway\PaymentController@manualDepositConfirm')->name('deposit.manual.confirm');
            Route::post('deposit/manual', 'Gateway\PaymentController@manualDepositUpdate')->name('deposit.manual.update');
            Route::any('deposit/history', 'UserController@depositHistory')->name('deposit.history');

            // Withdraw
            Route::get('/withdraw', 'UserController@withdrawMoney')->name('withdraw');
            Route::post('/withdraw', 'UserController@withdrawStore')->name('withdraw.money');
            Route::get('/withdraw/preview', 'UserController@withdrawPreview')->name('withdraw.preview');
            Route::post('/withdraw/preview', 'UserController@withdrawSubmit')->name('withdraw.submit');
            Route::get('/withdraw/history', 'UserController@withdrawLog')->name('withdraw.history');

            Route::get('plan', [UserController::class,'plans'])->name('plans');
            Route::post('plan', [UserController::class,'planStore'])->name('plan.purchase');

            // Route::get('/tree/{user?}', 'UserController@binaryTree')->name('binary.tree');
            Route::get('/tree/{user?}', 'BinaryTreeController@binaryTree')->name('binary.tree');
            Route::get('/tree/new-user/reg/{placement}/{position}', 'BinaryTreeController@newUserRegistration')->name('binary.new-user');
            Route::get('/binary-tree-branches',[BinaryTreeController::class,'moreTree'])->name('binary-branches');         
            Route::get('/test/tree/{user?}', 'UserController@testBinaryTree')->name('test.binary.tree');
            Route::get('transactions', 'UserController@transactions')->name('transactions');
            Route::get('bv-logs', 'UserController@bvLogs')->name('bv.log');
            Route::get('referrals', 'UserController@referrals')->name('referrals');
            Route::get('referral-commission', 'UserController@referralCommission')->name('referral.commission');
            Route::get('binary-commission', 'UserController@binaryCommission')->name('binary.commission');
            //binary summery
            Route::get('binary-summery', 'UserController@binarySummery')->name('binary.summery');
            //Recharge
            Route::controller(DynamicCompressionController::class)->prefix('boards')->group(function(){
                Route::get('/', 'index')->name('dynamic-compression');
                Route::get('/load-more', 'LoadMore')->name('dynamic-compression.load-more');
                Route::get('/{slug}', 'stage')->name('dynamic-compression.stage');
            });
             //Route::get('boards', 'UserController@boardStracture')->name('board.stracture'); ///tsk
            // Route::get('boards', 'DynamicCompressionController@index')->name('dynamic-compression'); ///tsk
            // Route::get('load-more', 'DynamicCompressionController@LoadMore')->name('dynamic-compression.load-more'); ///tsk
            Route::get('recharge', 'UserController@recharge')->name('recharge');
            Route::post('recharge', 'UserController@rechargePin');
            // Route::get('/{slug}', 'DynamicCompressionController@stage')->name('dynamic-compression.stage'); ///tsk
            Route::get('product/list', 'UserController@product')->name('product');
            Route::get('product/details/{id}', 'UserController@productDetails')->name('product.details');
            Route::post('product/order', 'UserController@order')->name('product.order');
            Route::post('product/claim/order', 'UserController@claimProduct')->name('product.claim.order');
            Route::get('order/details', 'UserController@orderDetails')->name('order.details');
            Route::get('order/manage', 'UserController@orderManage')->name('order.manage');
            Route::get('used', 'UserController@usedPin')->name('pin.used');
            Route::get('order/manage-details/{id}', 'UserController@manageDetails')->name('order.manage.details');
            Route::post('order/rejected/{id}', 'UserController@rejected')->name('order.rejected');
            Route::post('order/approved/{id}', 'UserController@approved')->name('order.approved');
            //Transfer balance
            Route::get('transfer-balance', 'UserController@transferBalance')->name('balance.transfer');
            Route::post('transfer-balance', 'UserController@transferConfirm');
            //Transfer PIN
            // Route::get('transfer-pin', 'UserController@transferPin')->name('pin.transfer');
            // Route::post('transfer-pin', 'UserController@transferPinConfirm');

            Route::get('transferred/pin', 'UserController@transferredPin')->name('transferred.pin');
            Route::get('received/pin', 'UserController@receivedPin')->name('received.pin');

            //add-position-wise-user//

            Route::post('add-position-wise', 'UserController@createUser')->name('add.position');
        });
    });
});

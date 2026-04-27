<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Start Admin Area
|--------------------------------------------------------------------------
 */

Route::namespace('Auth')->group(function () {
    Route::get('/', 'LoginController@showLoginForm')->name('login');
    Route::post('/', 'LoginController@login')->name('login');
    Route::get('logout', 'LoginController@logout')->name('logout');
    // Admin Password Reset
    Route::get('password/reset', 'ForgotPasswordController@showLinkRequestForm')->name('password.reset');
    Route::post('password/email', 'ForgotPasswordController@sendResetCodeEmail')->name('password.email');
    Route::get('password/code-verify', 'ForgotPasswordController@codeVerify')->name('password.code.verify');
    Route::post('password/verify-code', 'ForgotPasswordController@verifyCode')->name('password.verify.code');
    Route::get('password/reset/{token}', 'ResetPasswordController@showResetForm')->name('password.reset.form');
    Route::post('password/reset/change', 'ResetPasswordController@reset')->name('password.change');
});

Route::middleware(['admin'])->group(function () {
    Route::get('dashboard', 'AdminController@dashboard')->name('dashboard');
    Route::get('profile', 'AdminController@profile')->name('profile');
    Route::post('profile', 'AdminController@profileUpdate')->name('profile.update');
    Route::post('password', 'AdminController@passwordUpdate')->name('password.update');

    //Notification
    Route::get('notifications', 'AdminController@notifications')->name('notify');
    Route::get('notification/read/{id}', 'AdminController@notificationRead')->name('notification.read');
    Route::get('notifications/read-all', 'AdminController@readAll')->name('notifications.readAll');

    //Report Bugs
    Route::get('system-support', 'SystemController@support')->name('system.support');
    Route::get('system-info', 'SystemController@systemInfo')->name('system.info');
    Route::get('system-server-info', 'SystemController@systemServerInfo')->name('system.server.info');
    Route::get('system-optimize', 'SystemController@optimize')->name('system.optimize');
    Route::get('system-optimize-clear', 'SystemController@optimizeClear')->name('system.optimize.clear');
    Route::get('system-database-backup', 'SystemController@databaseBackup')->name('system.database.backup');

    //Plans
    Route::middleware('permission:2')->get('plan', 'PlanController@index')->name('plan.index');
    Route::middleware('permission:2.1')->post('plan/store', 'PlanController@store')->name('plan.store');
    Route::middleware('permission:2.2')->post('plan/update/{id}', 'PlanController@update')->name('plan.update');
    Route::post('plan/status/{id}', 'PlanController@status')->name('plan.status');

    // Users Manager
    Route::middleware('permission:5')->get('users', 'ManageUsersController@allUsers')->name('users.all');
    Route::middleware('permission:5.1')->get('users/active', 'ManageUsersController@activeUsers')->name('users.active');
    Route::middleware('permission:5.2')->get('users/banned', 'ManageUsersController@bannedUsers')->name('users.banned');
    Route::middleware('permission:5.3')->get('users/email-verified', 'ManageUsersController@emailVerifiedUsers')->name('users.email.verified');
    Route::middleware('permission:5.3')->get('users/email-unverified', 'ManageUsersController@emailUnverifiedUsers')->name('users.email.unverified');
    Route::middleware('permission:5.4')->get('users/sms-unverified', 'ManageUsersController@smsUnverifiedUsers')->name('users.sms.unverified');
    Route::middleware('permission:5.4')->get('users/sms-verified', 'ManageUsersController@smsVerifiedUsers')->name('users.sms.verified');
    Route::middleware('permission:5.5')->get('users/with-balance', 'ManageUsersController@usersWithBalance')->name('users.with.balance');
    Route::middleware('permission:5.6')->get('users/free', 'ManageUsersController@usersFree')->name('users.free');
    Route::middleware('permission:5.9')->get('users/never-sponsor', 'ManageUsersController@neverSponsor')->name('users.never.sponsor');
    Route::get('user/stockiest', 'ManageUsersController@stockiest')->name('users.stockiest');
    Route::post('user/stockiest/{id}', 'ManageUsersController@makeStockiest')->name('user.makeStockiest');

    Route::get('users/{scope}/search', 'ManageUsersController@search')->name('users.search');
    Route::middleware('permission:5.8')->get('user/detail/{id}', 'ManageUsersController@detail')->name('users.detail');
    Route::middleware('permission:5.8.1')->post('user/update/{id}', 'ManageUsersController@update')->name('users.update');
    Route::middleware('permission:5.8.2')->post('user/add-sub-balance/{id}', 'ManageUsersController@addSubBalance')->name('users.add.sub.balance');
    Route::middleware(['permission:5.8.6', 'permission:5.8.7'])->post('user/add-sub-bv/{id}', 'ManageUsersController@addSubBv')->name('users.add.sub.bv');
    Route::middleware('permission:5.8.5')->get('user/send-notification/{id}', 'ManageUsersController@showNotificationSingleForm')->name('users.notification.single');
    Route::middleware('permission:5.8.5')->post('user/send-notification/{id}', 'ManageUsersController@sendNotificationSingle')->name('users.notification.single');
    Route::middleware('permission:5.8.4')->get('user/login/{id}', 'ManageUsersController@login')->name('users.login');
    Route::get('user/transactions/{id}', 'ManageUsersController@transactions')->name('users.transactions');
    Route::get('user/deposits/{id}', 'ManageUsersController@deposits')->name('users.deposits');
    Route::get('user/withdrawals/{id}', 'ManageUsersController@withdrawals')->name('users.withdrawals');
    // Login History
    Route::get('users/login/history/{id}', 'ManageUsersController@userLoginHistory')->name('users.login.history.single');

    Route::middleware('permission:5.7')->get('users/send-notification', 'ManageUsersController@showNotificationAllForm')->name('users.notification.all');
    Route::middleware('permission:5.7')->post('users/send-notification', 'ManageUsersController@sendNotificationAll');
    Route::get('users/notification-log/{id}', 'ManageUsersController@notificationLog')->name('users.notification.log');

    // Subscriber
    Route::middleware('permission:13')->get('subscriber', 'SubscriberController@index')->name('subscriber.index');
    Route::middleware('permission:13.1')->get('subscriber/send-email', 'SubscriberController@sendEmailForm')->name('subscriber.sendEmail');
    Route::middleware('permission:13.2')->post('subscriber/remove', 'SubscriberController@remove')->name('subscriber.remove');
    Route::middleware('permission:13.1')->post('subscriber/send-email', 'SubscriberController@sendEmail')->name('subscriber.sendEmail');

    //Order History

    Route::name('order.')->prefix('order')->group(function () {
        Route::get('/', 'OrderController@index')->name('index');
        Route::get('pending', 'OrderController@pending')->name('pending');
        Route::get('rejected', 'OrderController@rejected')->name('rejected');
        Route::get('completed', 'OrderController@completed')->name('completed');
    });

    Route::name('board.')->prefix('board')->middleware('permission:3')->group(function () {
        Route::get('/', 'BoardController@index')->name('index');
        Route::post('create/{id?}', 'BoardController@create')->name('create');
        Route::delete('delete/{id}', 'BoardController@deleteBoard')->name('delete');
        Route::middleware('permission:3.4')->post('status/{id?}', 'BoardController@status')->name('status');
        Route::middleware('permission:3.3')->get('bonus/{id?}', 'BoardController@bonus')->name('bonus');
        Route::middleware('permission:3.3')->post('bonus/store/{id?}', 'BoardController@bonusStore')->name('bonus.store');
    });
    //Recharge Pin
    Route::middleware('permission:4')->name('recharge.')->prefix('recharge')->group(function () {
        Route::middleware('permission:4')->get('/', 'RechargeController@index')->name('index');
        Route::middleware('permission:4.2')->get('used', 'RechargeController@used')->name('used');
        Route::middleware('permission:4.3')->get('unused', 'RechargeController@unused')->name('unused');
        Route::middleware('permission:4.1')->post('create', 'RechargeController@create')->name('create');
    });
    //Role Controller

    Route::name('role.')->prefix('role')->group(function () {
        Route::middleware('permission:99')->get('/', 'RoleController@index')->name('index');
        Route::middleware('permission:99')->get('create/{id?}', 'RoleController@create')->name('create');
        Route::middleware('permission:99')->post('store/{id?}', 'RoleController@store')->name('store');
        Route::middleware('permission:99')->get('staff', 'RoleController@staff')->name('staff');
        Route::middleware('permission:99')->post('assign/{id}', 'RoleController@assign')->name('assign');

        Route::post('staff/save/{id?}', 'RoleController@saveStaff')->name('staff.save');
    });

    //Manage product
    Route::name('product.')->prefix('product')->group(function () {
        Route::middleware('permission:10')->get('/', 'ProductController@index')->name('index');
        Route::middleware('permission:10.1')->get('create/{id?}', 'ProductController@create')->name('create');
        Route::middleware('permission:10.2')->get('active', 'ProductController@active')->name('active');
        Route::middleware('permission:10.2')->get('inactive', 'ProductController@inactive')->name('inactive');
        Route::middleware('permission:10.1')->post('store/{id?}', 'ProductController@store')->name('store');
        Route::middleware('permission:10.2')->post('status/{id}', 'ProductController@status')->name('status');
    });

    // Deposit Gateway
    Route::name('gateway.')->prefix('gateway')->group(function () {
        // Automatic Gateway
        Route::middleware('permission:6')->get('automatic', 'AutomaticGatewayController@index')->name('automatic.index');
        Route::middleware('permission:6.1')->post('automatic/configure/{id}', 'AutomaticGatewayController@configure')->name('automatic.configure');
        Route::get('automatic/currency/{id}', 'AutomaticGatewayController@currency')->name('automatic.currency');
        Route::middleware('permission:6.2')->post('automatic/currency/add', 'AutomaticGatewayController@currencyAdd')->name('automatic.currency.add');
        Route::middleware('permission:6.7')->post('automatic/currency/update/{id}', 'AutomaticGatewayController@currencyUpdate')->name('automatic.currency.update');
        Route::middleware('permission:6.8')->post('automatic/currency/remove/{id}', 'AutomaticGatewayController@currencyUpdateRemove')->name('automatic.currency.remove');

        // Manual Methods
        Route::middleware('permission:6.3')->get('manual', 'ManualGatewayController@index')->name('manual.index');
        Route::middleware('permission:6.4')->post('manual/new', 'ManualGatewayController@store')->name('manual.store');
        Route::middleware('permission:6.5')->post('manual/update/{id}', 'ManualGatewayController@update')->name('manual.update');
        Route::middleware('permission:6.6')->post('manual/activate', 'ManualGatewayController@activate')->name('manual.activate');
        Route::middleware('permission:6.6')->post('manual/deactivate', 'ManualGatewayController@deactivate')->name('manual.deactivate');
    });

    // DEPOSIT SYSTEM
    Route::name('deposit.')->prefix('deposit')->group(function () {
        Route::middleware('permission:7')->get('/', 'DepositController@deposit')->name('list');
        Route::middleware('permission:7.1')->get('pending', 'DepositController@pending')->name('pending');
        Route::middleware('permission:7.4')->get('rejected', 'DepositController@rejected')->name('rejected');
        Route::middleware('permission:7.3')->get('successful', 'DepositController@successful')->name('successful');
        Route::middleware('permission:7.7')->get('details/{id}', 'DepositController@details')->name('details');

        Route::middleware('permission:7.7.1')->post('reject', 'DepositController@reject')->name('reject');
        Route::middleware('permission:7.7.2')->post('approve', 'DepositController@approve')->name('approve');
        Route::get('via/{method}/{type?}', 'DepositController@depositViaMethod')->name('method');
        Route::get('/{scope}/search', 'DepositController@search')->name('search');
    });

    // WITHDRAW SYSTEM
    Route::name('withdraw.')->prefix('withdraw')->group(function () {
        Route::middleware('permission:9.2')->get('pending', 'WithdrawalController@pending')->name('pending');
        Route::middleware('permission:9.3')->get('approved', 'WithdrawalController@approved')->name('approved');
        Route::middleware('permission:9.4')->get('rejected', 'WithdrawalController@rejected')->name('rejected');
        Route::middleware('permission:9.5')->get('log', 'WithdrawalController@log')->name('log');
        Route::get('via/{method_id}/{type?}', 'WithdrawalController@logViaMethod')->name('method');
        Route::get('{scope}/search', 'WithdrawalController@search')->name('search');
        Route::middleware('permission:9.6')->get('details/{id}', 'WithdrawalController@details')->name('details');
        Route::middleware('permission:9.6.1')->post('approve', 'WithdrawalController@approve')->name('approve');
        Route::middleware('permission:9.6.2')->post('reject', 'WithdrawalController@reject')->name('reject');
    });
    // Withdraw Method
    Route::name('withdrawal.method.')->prefix('withdrawal/method')->group(function () {
        Route::middleware('permission:8')->get('', 'WithdrawMethodController@methods')->name('index');
        Route::middleware('permission:8.1')->post('create', 'WithdrawMethodController@store')->name('store');
        Route::middleware('permission:8.2')->post('edit/{id}', 'WithdrawMethodController@update')->name('update');
        Route::middleware('permission:8.3')->post('activate', 'WithdrawMethodController@activate')->name('activate');
        Route::middleware('permission:8.3')->post('deactivate', 'WithdrawMethodController@deactivate')->name('deactivate');
    });

    // Report
    Route::middleware('permission:12')->get('report/transaction', 'ReportController@transaction')->name('report.transaction');
    Route::get('report/export', 'ReportController@exportTransaction')->name('report.export-transaction');
    Route::get('report/transaction/search', 'ReportController@transactionSearch')->name('report.transaction.search');
    Route::middleware('permission:12.3')->get('report/login/history', 'ReportController@loginHistory')->name('report.login.history');
    Route::get('report/login/ipHistory/{ip}', 'ReportController@loginIpHistory')->name('report.login.ipHistory');
    Route::middleware('permission:12.6')->get('report/email/history', 'ReportController@emailHistory')->name('report.email.history');
    Route::get('report/email/detail/{id}', 'ReportController@emailDetails')->name('report.email.details');
    Route::middleware('permission:12.6')->get('report/sms/history', 'ReportController@smsHistory')->name('report.sms.history');
    Route::middleware('permission:12.7')->get('report/telegram/history', 'ReportController@telegramHistory')->name('report.telegram.history');
    Route::middleware('permission:12.1')->get('referral-commission', 'ReportController@referralCommission')->name('report.referral.commission');
    Route::middleware('permission:12.2')->get('tree-commission', 'ReportController@treeCommission')->name('report.tree.commission');

    // Admin Support
    Route::middleware('permission:11.4')->get('tickets', 'SupportTicketController@tickets')->name('ticket');
    Route::middleware('permission:11.1')->get('tickets/pending', 'SupportTicketController@pendingTicket')->name('ticket.pending');
    Route::middleware('permission:11.2')->get('tickets/closed', 'SupportTicketController@closedTicket')->name('ticket.closed');
    Route::middleware('permission:11.3')->get('tickets/answered', 'SupportTicketController@answeredTicket')->name('ticket.answered');
    Route::middleware('permission:11.5')->get('tickets/view/{id}', 'SupportTicketController@ticketReply')->name('ticket.view');
    Route::middleware('permission:11.5.1')->post('ticket/reply/{id}', 'SupportTicketController@ticketReplySend')->name('ticket.reply');
    Route::get('ticket/download/{ticket}', 'SupportTicketController@ticketDownload')->name('ticket.download');
    Route::post('ticket/delete', 'SupportTicketController@ticketDelete')->name('ticket.delete');

    //extension Update
    Route::middleware('permission:17')->get('extension/templates', 'ExtensionController@templates')->name('extension.templates');
    Route::middleware('permission:17.1')->get('extension/active-template/{template}', 'ExtensionController@activeTemplate')->name('extension.active.template');
    Route::middleware('permission:17.2')->get('extension/plugins', 'ExtensionController@plugins')->name('extension.plugins');
    Route::middleware('permission:17.3')->get('extension/upload', 'ExtensionController@upload')->name('extension.upload');
    Route::middleware('permission:17.3')->post('extension/upload', 'ExtensionController@uploadSubmit');

    Route::name('setting.')->prefix('setting')->group(function () {

        // Language Manager
        Route::middleware('permission:14.10')->get('language', 'LanguageController@langManage')->name('language.manage');
        Route::middleware('permission:14.11')->post('language', 'LanguageController@langStore')->name('language.manage.store');
        Route::middleware('permission:14.17')->post('language/delete/{id}', 'LanguageController@langDel')->name('language.manage.del');
        Route::middleware('permission:14.12')->post('language/update/{id}', 'LanguageController@langUpdate')->name('language.manage.update');
        Route::get('language/edit/{id}', 'LanguageController@langEdit')->name('language.key');
        Route::post('language/import', 'LanguageController@langImport')->name('language.importLang');
        Route::post('language/store/key/{id}', 'LanguageController@storeLanguageJson')->name('language.store.key');
        Route::post('language/delete/key/{id}', 'LanguageController@deleteLanguageJson')->name('language.delete.key');
        Route::post('language/update/key/{id}', 'LanguageController@updateLanguageJson')->name('language.update.key');

        // General Setting
        Route::middleware('permission:14')->get('general', 'GeneralSettingController@index')->name('index');
        Route::middleware('permission:14.1')->post('general', 'GeneralSettingController@update')->name('update');

        // Logo-Icon
        Route::middleware('permission:14.2')->get('logo-icon', 'GeneralSettingController@logoIcon')->name('logo.icon');
        Route::middleware('permission:14.3')->post('logo-icon', 'GeneralSettingController@logoIconUpdate')->name('logo.icon');

        //Custom CSS
        Route::middleware('permission:14.13')->get('custom-assets', 'GeneralSettingController@customAssets')->name('custom.assets');
        Route::middleware('permission:14.14')->post('custom-css', 'GeneralSettingController@customCssSubmit')->name('custom.css');
        Route::middleware('permission:14.18')->post('custom-js', 'GeneralSettingController@customJsSubmit')->name('custom.js');

        //Cookie
        Route::middleware('permission:14.6')->get('cookie', 'GeneralSettingController@cookie')->name('cookie');
        Route::middleware('permission:14.7')->post('cookie', 'GeneralSettingController@cookieSubmit');

        // SEO
        Route::middleware('permission:14.4')->get('seo', 'FrontendController@seoEdit')->name('seo');

        //Captcha
        Route::middleware('permission:14.8')->get('captcha', 'GeneralSettingController@captcha')->name('captcha');
        Route::middleware('permission:14.9')->post('captcha', 'GeneralSettingController@captchaUpdate');

        //Matching bonus
        Route::middleware('permission:14.15')->get('matching-bonus', 'GeneralSettingController@matchingBonus')->name('matching.bonus');
        Route::middleware('permission:14.16')->post('matching-bonus', 'GeneralSettingController@matchingBonusUpdate');

    });

    //Notification Setting
    Route::name('notification.')->prefix('notification')->group(function () {
        //Template Setting
        Route::middleware('permission:15')->get('global', 'NotificationController@global')->name('global');
        Route::middleware('permission:15.1')->post('global/update', 'NotificationController@globalUpdate')->name('global.update');
        Route::get('templates', 'NotificationController@templates')->name('templates');
        Route::get('template/edit/{id}', 'NotificationController@templateEdit')->name('template.edit');
        Route::post('template/update/{id}', 'NotificationController@templateUpdate')->name('template.update');

        //Email Setting
        Route::middleware('permission:15.2')->get('email/setting', 'NotificationController@emailSetting')->name('email.setting');
        Route::middleware('permission:15.3')->post('email/setting', 'NotificationController@emailSettingUpdate');
        Route::post('email/test', 'NotificationController@emailTest')->name('email.test');

        //SMS Setting
        Route::middleware('permission:15.4')->get('sms/setting', 'NotificationController@smsSetting')->name('sms.setting');
        Route::middleware('permission:15.5')->post('sms/setting', 'NotificationController@smsSettingUpdate');
        Route::post('sms/test', 'NotificationController@smsTest')->name('sms.test');

        //Telegram Setting
        Route::middleware('permission:15.6')->get('telegram/setting', 'NotificationController@telegramSetting')->name('telegram.setting');
        Route::middleware('permission:15.7')->post('telegram/setting', 'NotificationController@telegramSettingUpdate');
        Route::post('telegram/test', 'NotificationController@telegramTest')->name('telegram.test');
    });

    // Frontend
    Route::name('frontend.')->prefix('frontend')->group(function () {

        Route::middleware('permission:16.2.1')->get('frontend-sections/{key}', 'FrontendController@frontendSections')->name('sections');
        Route::post('frontend-content/{key}', 'FrontendController@frontendContent')->name('sections.content');
        Route::get('frontend-element/{key}/{id?}', 'FrontendController@frontendElement')->name('sections.element');
        Route::post('remove', 'FrontendController@remove')->name('remove');

        // Page Builder
        Route::middleware('permission:16.1')->get('manage-pages', 'PageBuilderController@managePages')->name('manage.pages');
        Route::middleware('permission:16.1.1')->post('manage-pages', 'PageBuilderController@managePagesSave')->name('manage.pages.save');
        Route::post('manage-pages/update', 'PageBuilderController@managePagesUpdate')->name('manage.pages.update');
        Route::middleware('permission:16.1.3')->post('manage-pages/delete', 'PageBuilderController@managePagesDelete')->name('manage.pages.delete');
        Route::middleware('permission:16.2')->get('manage-sections', 'PageBuilderController@allSection')->name('manage.section.all');
        Route::middleware('permission:16.1.2')->get('manage-section/{id}', 'PageBuilderController@manageSection')->name('manage.section');
        Route::post('manage-section/{id}', 'PageBuilderController@manageSectionUpdate')->name('manage.section.update');
    });
});

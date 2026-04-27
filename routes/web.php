<?php

use App\Console\Commands\BinaryMatchingCmd;
use App\Console\Commands\DynamicCompressionStageCompletionHelper;
use App\Lib\Mlm;
use App\Models\User;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\TicketController;
use App\Models\BinaryJob;
use App\Models\BinaryPointHistory;
use App\Models\BinaryTeamHistory;
use App\Models\DownlineHelper;
use App\Models\DynamicCompression;
use App\Models\DynamicComprSetting;
use App\Models\Plan;
use App\Models\UserExtra;
use App\Services\AutomaticUserPlacementService;
use App\Services\CommissionService;
use App\Services\DynamicCompressionImportService;
use App\Services\DynamicCompressionService;
use Illuminate\Support\Facades\DB;

Route::get('/user-data-updator',function () {
    $test = new BinaryMatchingCmd();
    return $test->binaryWalletUpdator();
    // return DynamicCompressionService::stageQualificationChecker();
    return DynamicCompressionImportService::stageQualificationCheckerNewAlt2();
    // return 'Here';
    User::truncate();
    DynamicCompression::truncate();
    BinaryJob::truncate();
    BinaryPointHistory::truncate();
    BinaryTeamHistory::truncate();
    DownlineHelper::truncate();

    // $rows = DB::table('users_')->take(8000)->where('id', '>', 6131)->orderBy('id', 'ASC')->get();
    $rows = DB::table('users_')->take(18000)->where('id', '>', 0)->orderBy('id', 'ASC')->get();

    foreach ($rows as $row) {
        DB::beginTransaction();
        try {
            $refCheck = DB::table('users_')->select('id', 'username')
                ->where('id', $row->ref_id)
                ->first();
            $placementCheck = DB::table('users_')->select('id', 'username')
                ->where('id', $row->pos_id)
                ->first();

            $referral = $refCheck->username ?? null;
            $placement = $placementCheck->username ?? null;
            $position = ($row->position == 2) ? 'right' : (($row->position == 1) ? 'left' : null);
            
            // Convert stdClass to an array and append new properties
            $rowArray = (array) $row;
            $rowArray['referral'] = $referral;
            $rowArray['placement'] = $placement;
            $rowArray['position'] = $position;

            $user = User::create($rowArray);
            $user->id = $row->id;
            $user->save();

            UserExtra::updateBinaryTeam($user, $user, 10);

            $userExtra = UserExtra::where('user_id', $user->id)->first();
            if ($userExtra) {
                $userExtra->update([
                    'left_team_bv' => $userExtra->bv_left,
                    'right_team_bv' => $userExtra->bv_right,
                ]);
            }

            $dynamicSetting = DynamicComprSetting::first();

            $row = DynamicCompression::create([
                'user_id' => $user->id,
                'username' => $user->username,
                'dynamic_compr_settings_id' => $dynamicSetting->id,
                'placement' => $placement,
                'placement_origin' => $placement,
                'position' => $position
            ]);

            DynamicCompressionService::temporarilyDownlineHelper($row);

            DB::commit();
        } 
        catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }


    return 'Completed';
});

Route::get('/test-bonus',function () {
    $binary = new BinaryMatchingCmd();
    $dynamicCompr = new DynamicCompressionStageCompletionHelper();

    $binary->handle();
    $dynamicCompr->handle();

    return 'cron job completed successfully';

    $commissionService = new CommissionService();
     return $commissionService->binaryBonusPV(50);
    // $user = User::find(2);
    // return UserExtra::updateBinaryTeamBV($user, 30, $user, 50);
    // return $bonus->directReferralCommission($user, $plan, $general);
    return 50; //UserExtra::updateBinaryTeamBVPurchase($user, 30, $user, $take = 50);
});

Route::get('/export',[ExportController::class,'index']);

Route::get('/clear', function () {
    // $user = User::find(83);
    // Mlm::trackingBoard($user);
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
});

Route::get('check/user', function () {
    $user = App\Models\User::find(25);
    while (true) {
        $reference = $user->positioner;
        if (!$reference) {
            break;
        }


        $treeUserCount = [];

        $firstLayers = User::where('pos_id', $reference->id)->get();

        $treeUserCount[1] = $firstLayers->count();

        if ($treeUserCount[1]) {
            $secondLayers = User::whereIn('pos_id', $firstLayers->pluck('id')->toArray())->get();
        }

        $treeUserCount[2] = isset($secondLayers) ? $secondLayers->count() : 0;

        if ($treeUserCount[2]) {
            $thirdLayers = User::whereIn('pos_id', $secondLayers->pluck('id')->toArray())->get();
        }

        $treeUserCount[3] = isset($thirdLayers) ? $thirdLayers->count() : 0;

        // $treeCount = self::treeUserCount($reference);

        $treeCount = $treeUserCount;


        $currentBoard = App\Models\Board::where('id', $reference->board_id)->first();
        $nextBoard    = App\Models\Board::where('status', 1)->where('id', '>', $reference->board_id)->first();


        if ($reference->board_id == 1) {
            $maxUsersCount    = pow(2, $currentBoard->matrix);
            $directRefByBoard = self::refByBoard($reference, 1);

            if ($maxUsersCount == $treeCount[$currentBoard->matrix] && $directRefByBoard) {
                $reference->board_id = $nextBoard->id;
                $reference->commission_wallet += $currentBoard->board_bonus;
                $reference->last_board_bonus = $currentBoard->id;
                // $reference->save();

                // self::createTransaction($reference, $currentBoard->board_bonus, 'Bonus for ' . $currentBoard->name);
            }
        } else {
            $maxUsersCount = pow(2, $currentBoard->matrix);

            if ($maxUsersCount == $treeCount[$currentBoard->matrix]) {
                // $directRefByBoard = self::refByBoard($reference, $currentBoard->id);

                $left  = User::where('ref_id', $reference->id)->where('board_id', '>=', $currentBoard->id)->where('position', 1)->count();
                $right = User::where('ref_id', $reference->id)->where('board_id', '>=', $currentBoard->id)->where('position', 2)->count();

                $directRefByBoard =  $left >= 1 && $right >= 1;


                if ($directRefByBoard && $reference->last_board_bonus != $currentBoard->id) {
                    $reference->commission_wallet += $currentBoard->board_bonus;
                    $reference->last_board_bonus = $currentBoard->id;
                    // $reference->save();
                    // self::createTransaction($reference, $currentBoard->board_bonus, 'Bonus for ' . $currentBoard->name);
                }

                $maxNoOfBonus   = $currentBoard->matrix;
                $bonusNextLevel = $reference->bonus_taken + 1;


                // $currentBoardUserByLevel = self::treeUserCountByBoard($reference, $currentBoard->id, $bonusNextLevel);


                $firstLayers = User::where('pos_id', $reference->id)->where('board_id', '>=', $currentBoard->id)->get();


                if ($bonusNextLevel == 1) {
                    $currentBoardUserByLevel =  count($firstLayers);
                }

                if (count($firstLayers)) {
                    $secondLayers = User::whereIn('pos_id', $firstLayers->pluck('id')->toArray())->where('board_id', '>=', $currentBoard->id)->get();
                }

                if ($bonusNextLevel == 2) {
                    $currentBoardUserByLevel = isset($secondLayers) ? count($secondLayers) : 0;
                }

                if (count($secondLayers)) {
                    $threeLayers = User::whereIn('pos_id', $secondLayers->pluck('id')->toArray())->where('board_id', '>=', $currentBoard->id)->get();
                }

                dd($bonusNextLevel <= $maxNoOfBonus && $currentBoardUserByLevel == pow(2, $bonusNextLevel), $bonusNextLevel, $maxNoOfBonus, pow(2, $bonusNextLevel), $currentBoardUserByLevel);

                if ($bonusNextLevel <= $maxNoOfBonus && $currentBoardUserByLevel == pow(2, $bonusNextLevel)) {
                    $reference->bonus_taken = $bonusNextLevel;
                    $reference->commission_wallet += $currentBoard->bonus[$bonusNextLevel];
                    // $reference->save();

                    // self::createTransaction($reference, $currentBoard->bonus[$bonusNextLevel], 'Bonus for tree user come to my board');

                    if ($bonusNextLevel >= $maxNoOfBonus && $directRefByBoard && $nextBoard) {
                        $reference->board_id    = $nextBoard->id;
                        $reference->bonus_taken = 0;
                        $reference->commission_wallet += $nextBoard->board_bonus;
                        $reference->last_board_bonus = $nextBoard->id;
                        // $reference->save();
                        // self::createTransaction($reference, $nextBoard->board_bonus, 'Bonus for ' . $nextBoard->name);
                    }
                }
            }
        }

        $user = $reference;
    }
});

 Route::get('cron', 'CronController@cron')->name('cron');
Route::controller(SiteController::class)->group(function () {  
    Route::get('/check/referral', 'CheckUsername')->name('check.referral');
    Route::post('/get/user/position', 'userPosition')->name('get.user.position');
    Route::get('/check/recharge/pin', 'checkRechargePin')->name('check.recharge.pin');
});


Route::namespace('Gateway')->prefix('ipn')->name('ipn.')->group(function () {
    // Route::post('paypal', 'Paypal\ProcessController@ipn')->name('Paypal');
    // Route::get('paypal-sdk', 'PaypalSdk\ProcessController@ipn')->name('PaypalSdk');
    // Route::post('perfect-money', 'PerfectMoney\ProcessController@ipn')->name('PerfectMoney');
    // Route::post('stripe', 'Stripe\ProcessController@ipn')->name('Stripe');
    // Route::post('stripe-js', 'StripeJs\ProcessController@ipn')->name('StripeJs');
    // Route::post('stripe-v3', 'StripeV3\ProcessController@ipn')->name('StripeV3');
    // Route::post('skrill', 'Skrill\ProcessController@ipn')->name('Skrill');
    // Route::post('paytm', 'Paytm\ProcessController@ipn')->name('Paytm');
    // Route::post('payeer', 'Payeer\ProcessController@ipn')->name('Payeer');
    // Route::post('paystack', 'Paystack\ProcessController@ipn')->name('Paystack');
    // Route::post('voguepay', 'Voguepay\ProcessController@ipn')->name('Voguepay');
    // Route::get('flutterwave/{trx}/{type}', 'Flutterwave\ProcessController@ipn')->name('Flutterwave');
    // Route::post('razorpay', 'Razorpay\ProcessController@ipn')->name('Razorpay');
    // Route::post('instamojo', 'Instamojo\ProcessController@ipn')->name('Instamojo');
    // Route::get('blockchain', 'Blockchain\ProcessController@ipn')->name('Blockchain');
    // Route::get('blockio', 'Blockio\ProcessController@ipn')->name('Blockio');
    // Route::post('coinpayments', 'Coinpayments\ProcessController@ipn')->name('Coinpayments');
    // Route::post('coinpayments-fiat', 'Coinpayments_fiat\ProcessController@ipn')->name('CoinpaymentsFiat');
    // Route::post('coingate', 'Coingate\ProcessController@ipn')->name('Coingate');
    // Route::post('coinbase-commerce', 'CoinbaseCommerce\ProcessController@ipn')->name('CoinbaseCommerce');
    // Route::get('mollie', 'Mollie\ProcessController@ipn')->name('Mollie');
    // Route::post('cashmaal', 'Cashmaal\ProcessController@ipn')->name('Cashmaal');
    // Route::post('authorize-net', 'AuthorizeNet\ProcessController@ipn')->name('AuthorizeNet');
    // Route::post('2check-out', 'TwoCheckOut\ProcessController@ipn')->name('TwoCheckOut');
    // Route::post('mercado-pago', 'MercadoPago\ProcessController@ipn')->name('MercadoPago');
});

// User Support Ticket
Route::controller(TicketController::class)->prefix('ticket')->group(function () {
    Route::get('/', 'supportTicket')->name('ticket');
    Route::get('/new', 'openSupportTicket')->name('ticket.open');
    Route::post('/create', 'storeSupportTicket')->name('ticket.store');
    Route::get('/view/{ticket}', 'viewTicket')->name('ticket.view');
    Route::post('/reply/{ticket}', 'replyTicket')->name('ticket.reply');
    Route::get('/download/{ticket}', 'ticketDownload')->name('ticket.download');
});



Route::controller(SiteController::class)->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('blogs', 'blogs')->name('blogs');
    Route::get('blog/{id}/{slug}', 'blogDetails')->name('blog.details');
    Route::get('our-products', 'products')->name('our-products');
    Route::get('product-details/{id}', 'productDetails')->name('product-details');

    Route::get('placeholder-image/{size}', 'placeholderImage')->name('placeholder.image');

    Route::get('policy/{slug}/{id}', 'policyPages')->name('policy.pages');

    Route::post('/subscribe', 'subscribe')->name('subscribe');

    Route::post('check/referral', 'checkUsername')->name('check.referral');
    Route::post('get/user/position', 'userPosition')->name('get.user.position');

    Route::get('plans', 'plans')->name('plans');

    Route::get('/page/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
});

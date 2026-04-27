<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Plan;
use App\Models\User;
use App\Models\Package;
use App\Models\UserExtra;
use App\Models\UserWallet;
use App\Models\Transaction;
use App\Models\BinaryWallet;
use App\Models\IncomeWallet;
use App\Models\CommissionLog;

use App\Models\Configuration;
use App\Models\GeneralSetting;
use function Laravel\Prompts\select;

class CommissionService
{
    function __construct() {}

    // Create matching bonus if right_bv and left_bv are 100 or "binary_min_point" and above
    function binaryBonusBV($take = 50)
    {
        return; // new update
        /* $config = GeneralSetting::first();
        $minBV = $config->binary_min_point;
        $inQuery = UserExtra::select(
                'user_extras.*', 
                'plans.binary_perc', 
                'plans.daily_match',
                'plans.id as plan_id'
            )
            ->whereRaw("
                left_bv > 0 AND left_bv >= $config->binary_min_point AND
                right_bv > 0 AND right_bv >= $config->binary_min_point
            ")
            ->join('users', 'users.id', 'user_extras.user_id')
            ->join('plans', 'plans.id', 'users.plan_id');


        $timesRun = ceil($inQuery->count() / $take);
        $ran = 0;
        
        while ($ran <= $timesRun) {
            $offset = ($take * $ran);
            $rows = $inQuery->take($take)->offset($offset)->get();
            foreach ($rows as $row) {
                $left = $row->left_bv;
                $right = $row->right_bv;

                if ($minBV == 0) {
                    $minBV = ($left > $right) ? $right : $left;
                }

                // Create matching bonus
                while (($left >= $minBV && $right >= $minBV)) {
                    $bonus = ($config->binary_min_point * $row->binary_perc) / 100;
                    if ($bonus) {
                        $remark = 'Binary Matching Bonus - BV';
                        $this->bonusCreditor($row, $bonus, $remark);

                        $left -= $minBV;
                        $right -= $minBV;
                    }
                }

                // Update BVs after creating matching bonus
                UserExtra::where('user_id', $row->user_id)->update([
                    'left_bv' => $left,
                    'right_bv' => $right,
                ]);
            }

            set_time_limit(60 * 60);
            $ran++;
        } */

        return true;
    }

    // Create matching bonus if right_pv and left_pv are 100 or "binary_min_point" and above
    /* function binaryBonusPV($take = 50)
    {
        $config = GeneralSetting::first();
        $minBV = $config->binary_min_point;

        if (!$minBV) return;

        $dailyTransactions = Transaction::where('created_at', 'like', date("Y-m-d") . "%")
            ->where('type', 'binary')
            ->get()
            ->groupBy('user_id');

        UserExtra::select('user_extras.*', 'plans.binary_perc', 'plans.daily_match', 'plans.id as plan_id')
            ->whereRaw("
                left_pv > 0 AND left_pv >= $minBV AND
                right_pv > 0 AND right_pv >= $minBV
            ")
            ->join('users', 'users.id', 'user_extras.user_id')
            ->join('plans', 'plans.id', 'users.plan_id')
            ->chunk($take, function ($rows) use ($config, $minBV) {
                foreach ($rows as $row) {
                    $left = $row->left_pv;
                    $right = $row->right_pv;
                    
                    $forToday = Transaction::where(['user_id' => $row->user_id, 'type' => 'binary'])
                    ->where('created_at', 'like', date("Y-m-d") . "%")
                    ->count();

                    while (($left >= $minBV && $right >= $minBV) && $row->daily_match > $forToday) {
                        $bonus = ($minBV * $row->binary_perc) / 100;
                        if ($bonus > 0) {
                            $remark = 'Binary Matching Bonus - PV';
                            $this->bonusCreditor($row, $bonus, $remark);

                            $left -= $minBV;
                            $right -= $minBV;
                            $forToday++;
                        }
                    }

                    UserExtra::where('id', $row->id)->update([
                        'left_pv' => $left,
                        'right_pv' => $right,
                    ]);
                }
            });

        return [
            'status' => 'success',
            'message' => 'Binary bonus processing completed',
        ];
    } */

    function binaryBonusPV($take=999)
    {
        return; // new update
        $config = GeneralSetting::first();
        $minBV = $config->binary_min_point;

        if ($minBV < 1) return;

        $rows = UserExtra::take($take)
            ->select(
                'user_extras.*', 
                'plans.binary_perc', 
                'plans.daily_match', 
                'plans.id as plan_id'
            )
            ->whereRaw("
                left_pv >= $config->binary_min_point AND
                right_pv >= $config->binary_min_point AND
                plans.binary_perc > 0
            ")
            ->join('users', 'users.id', 'user_extras.user_id')
            ->join('plans', 'plans.id', 'users.plan_id')
            ->get();

        foreach ($rows as $row) {
            $left = $row->left_pv;
            $right = $row->right_pv;

            $forToday = Transaction::where(['user_id' => $row->user_id, 'type' => 'binary'])
                ->where('created_at', 'like', date("Y-m-d") . "%")
                ->whereNull('matrix_stage_id')
                ->count();

            // Create matching bonus
            while (($left >= $minBV && $right >= $minBV) && $row->daily_match > $forToday) {
                $bonus = ($minBV * $row->binary_perc) / 100;
                if ($bonus > 0) {
                    $remark = 'Binary Matching Bonus - PV';
                    $user = User::where('id',$row->user_id)->first();
                    $user->commission_wallet += $bonus;
                    $user->save();

                    $trx = getTrx();
                    Transaction::create([
                        'user_id'      => $user->id,
                        'amount'       => $bonus,
                        'post_balance' => $user->commission_wallet,
                        'charge'       => 0,
                        'trx_type'     => '+',
                        'details'      => $remark,
                        'trx'          => $trx
                    ]);

                    CommissionLog::create([
                        'user_id'      => $user->id,
                        // 'from_user_id' => $user->id,
                        'amount'       => $bonus,
                        'post_balance' => $user->commission_wallet,
                        'trx'          => $trx,
                        'remark'       => $remark,
                        'title'        => 'Binary match commission',
                        'details'      => 'Binary match commission'
                    ]);

                    notify($user, 'BINARY_COMMISSION', [
                        'amount'       => showAmount($bonus),
                        'username'     => $user->username,
                        'currency'     => $config->cur_text,
                        'post_balance' => $user->balance,
                    ]);
                    
                    $left -= $minBV;
                    $right -= $minBV;
                    $forToday++;
                }            
            }

            // Update PVs after creating matching bonus
            if($forToday >= $row->daily_match && $config->flush_caping == "enabled"){
                $left = 0;
                $right = 0;
            }

            UserExtra::where('id', $row->id)->update([
                'left_pv' => $left,
                'right_pv' => $right,
            ]);
        } 
        
        return;
    }

    private function bonusCreditor($binaryData, $bonus, $remark) 
    {
        $user = User::select('commission_wallet','balance')->where('id',$binaryData->user_id)->first();
        $trix = getTrx();

        CommissionLog::create([
            'user_id'      => $binaryData->user_id,
            'amount'       => $bonus,
            'post_balance' => $user->commission_wallet,
            'trx'          => $trix,
            'remark'       => 'binary_match_commission',
            'title'        => 'Binary match commission',
            'details'      => 'Binary match commission'
        ]);

        $transaction = new Transaction();
        $transaction->user_id      = $binaryData->user_id;
        $transaction->amount       = $bonus;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = 0;
        $transaction->trx_type     = '+';
        $transaction->type     = 'binary';
        $transaction->details      = $remark;
        $transaction->remark      = $remark;
        $transaction->trx          = $trix;
        $transaction->save();

        $user->commission_wallet += $bonus;
        $user->save();

        return;
    }
    
     // Referral Bonus for referral uplines (Using Referral)
    function directReferralCommission($user, $plan, $general, $upgradePrice=0)
    {
        $trx =  getTrx();

        // return $user->username;
        $commissionArray = explode('|', $plan->referral_commission);
        
        $uplines = User::uplines($user->username, count($commissionArray));
        if (count($uplines) < 1 || count($commissionArray) < 1) return false;

        // Add the buyer in front of the uplines array
        $transactions = [];
        $commissions = [];
        for ($i = 0; $i < count($uplines); $i++) {
            if (isset($uplines[$i])) {
                $upline = $uplines[$i];
               
                if (isset($commissionArray[$i])) {
                    $perc = (float) $commissionArray[$i];
                    $bonus = ($perc * ($upgradePrice ?: $plan->price)) / 100;
                    if ($bonus) {
                        $referer = User::find($upline->id);
                        $referer->commission_wallet += $bonus;
                        $referer->save();

                        $transactions[] = [
                            'user_id'      => $upline->id,
                            'amount'       => $bonus,
                            'post_balance' => $referer->commission_wallet,
                            'charge'       => 0,
                            'trx_type'     => '+',
                            'details'      => 'Referral commission from ' . $user->username,
                            'trx'          => $trx,
                            'created_at'   => Carbon::now()->toDateString(),
                        ];

                        $commissions[] = [
                            'user_id'      => $upline->id,
                            'from_user_id' => $user->id,
                            'amount'       => $bonus,
                            'post_balance' => $referer->commission_wallet,
                            'trx'          => $trx,
                            'remark'       => 'referral_commission',
                            'title'        => 'Referral commission',
                            'details'      => 'Referral commission from ' . $user->username,
                            'created_at'   => Carbon::now()->toDateString(),
                        ];

                        notify($referer, 'REFERRAL_COMMISSION', [
                            'amount'       => showAmount($bonus),
                            'username'     => $user->username,
                            'currency'     => $general->cur_text,
                            'post_balance' => $referer->balance,
                        ]);
                        $user = $referer;
                    }
                }
            }
            set_time_limit(60 * 60);
        }

        if (!empty($transactions)) {
            Transaction::insert($transactions);
            CommissionLog::insert($commissions);
        }
        return false;
    }

    // Purchase Bonus for uplines
    function purchaseCommission($user, $amount, $general)
    {
        $trx =  getTrx();

        // return $user->username;
        $commissionArray = explode('|', $general->upline_commission);
        
        $uplines = User::uplines($user->username, count($commissionArray));
        if (count($uplines) < 1 || count($commissionArray) < 1) return false;

        // Add the buyer in front of the uplines array
        $transactions = [];
        for ($i = 0; $i < count($uplines); $i++) {
            if (isset($uplines[$i])) {
                $upline = $uplines[$i];
               
                if (isset($commissionArray[$i])) {
                    $perc = (float) $commissionArray[$i];
                    $bonus = ($perc * $amount) / 100;
                    $referer = User::find($upline->id);
                    $referer->commission_wallet += $bonus;
                    $referer->save();

                    $transactions[] = [
                        'user_id'      => $upline->id,
                        'amount'       => $bonus,
                        'post_balance' => $referer->commission_wallet,
                        'charge'       => 0,
                        'trx_type'     => '+',
                        'details'      => 'Purchased Commission From ' . $user->username,
                        'trx'          => $trx,
                        'remark'       => 'purchased_commission',
                        'created_at'   => now(),
                    ];
                    $commissions[] = [
                        'user_id'      => $upline->id,
                        'from_user_id' => $user->id,
                        'amount'       => $bonus,
                        'post_balance' => $referer->commission_wallet,
                        'trx'          => $trx,
                        'remark'       => 'purchased_commission',
                        'title'        => 'Purchased_commission',
                        'details'      => 'purchased commission from ' . $user->username,
                        'created_at'   => Carbon::now()->toDateString(),
                    ];

                    notify($referer, 'PURCHASED_COMMISSION', [
                        'amount'       => showAmount($bonus),
                        'username'     => $user->username,
                        'currency'     => $general->cur_text,
                        'post_balance' => $referer->balance,
                    ]);
                    $user = $referer;
                }
            }
        }

        if (!empty($transactions)) {
            Transaction::insert($transactions);
            CommissionLog::insert($commissions);
        }
        
        return false;
    }

   
}

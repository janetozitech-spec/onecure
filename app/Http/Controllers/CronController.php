<?php

namespace App\Http\Controllers;

use App\Lib\Mlm;
use App\Models\Transaction;
use App\Models\UserExtra;

class CronController extends Controller {
    public function cron() {
        // Not needed anymore
        return;
        
        $mlm                = new Mlm();
        $general            = $mlm->setting;
        $general->last_cron = now()->toDateTimeString();
        $general->save();
        
        return 0;

        $check = $mlm->checkTime();
        if (!$check) {
            return 0;
        }

        $general->last_paid = now()->toDateString();
        $general->save();

        $eligibleUsers = UserExtra::where('bv_left', '>=', $general->total_bv)->where('bv_right', '>=', $general->total_bv)->cursor();
        foreach ($eligibleUsers as $uex) {
            $user = $uex->user;

            //get BV and bonus
            $weak   = $uex->bv_left < $uex->bv_right ? $uex->bv_left : $uex->bv_right;
            $weaker = $weak < $general->max_bv ? $weak : $general->max_bv;
            $pair   = intval($weaker / $general->total_bv);
            $bonus  = $pair * $general->bv_price;
            if ($bonus <= 0) {
                continue;
            }
            $paidBv = $pair * $general->total_bv;

            // $user->balance += $bonus;
            $user->commission_wallet += $bonus;
            $user->save();

            //create transaction
            $transaction               = new Transaction();
            $transaction->user_id      = $user->id;
            $transaction->amount       = $bonus;
            $transaction->post_balance = $user->commission_wallet;
            $transaction->charge       = 0;
            $transaction->trx_type     = '+';
            $transaction->details      = 'Paid ' . $bonus . ' ' . $general->cur_text . ' For ' . $paidBv . ' BV.';
            $transaction->trx          = getTrx();
            $transaction->remark       = 'bv_bonus';
            $transaction->save();

            $mlm->updateUserBv($uex, $paidBv, $weak, $bonus);

            notify($user, 'MATCHING_BONUS', [
                'amount'       => showAmount($bonus),
                'paid_bv'      => $paidBv,
                'currency'     => $general->cur_text,
                'post_balance' => showAmount($user->commission_wallet),
            ]);
        }
    }
}

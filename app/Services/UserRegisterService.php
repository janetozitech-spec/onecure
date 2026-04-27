<?php

namespace App\Services;

use App\Models\UserExtra;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\Log;

class UserRegisterService
{
    

    public static function userRegistrationHelper($user, $plan, $general=null, $upgradePrice=0, $upgradePV=0, $upgradeBV=0)
    {
        $commissionService = new CommissionService();
        // $userExtras          = new UserExtra();
        // $userExtras->user_id = $user->id;
        // $userExtras->save();
        UserExtra::updateBinaryTeam($user, $user, 10);
        UserExtra::updateBinaryTeamPV($user, $upgradePV ?: $plan->pv, $user, 10);
        UserExtra::updateBinaryPricePV($user, $upgradePrice ?: $plan->price, $user, 10);
        UserExtra::updateBinaryTeamBV($user, $upgradeBV ?: $plan->bv, $user, 10);
        $commissionService->directReferralCommission($user, $plan, $general, $upgradePrice);
        $commissionService->binaryBonusBV(10);
        $commissionService->binaryBonusPV(10);

        return;
    }

  



}
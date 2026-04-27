<?php

namespace App\Services;

use App\Models\Configuration;
use App\Models\DynamicCompression;
use App\Models\DynamicComprSetting;
use App\Models\GeneralSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AutomaticUserPlacementService
{
    /**
     * Class constructor.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public static function addToPlacement($parentUsername, $newUser, $position=null)
    {
        $parentInfo = User::select('id', 'username', 'placement', 'position', 'auto_placement')
            ->where('username', $parentUsername)->first();

        if (!$parentInfo) {
            return self::dynamicInsert($parentUsername, $newUser->username, $newUser, null);
        }

        if (strtolower($position) == 'left') {
            // continue auto placement on left full team
            $legtUpdate = self::binaryLegsUpdateNew($parentInfo->username, $newUser->username, 'left');
                
            if ($legtUpdate == 2) {
                $leftUser = User::where(['placement' => $parentUsername, 'position' => 'left'])->first();
                return self::evenAutoPlacement($leftUser->username, $newUser->username);
            }     
        }
        else if (strtolower($position) == 'right') {
            // continue auto placement on right full team
            $legtUpdate = self::binaryLegsUpdateNew($parentInfo->username, $newUser->username, 'right');
    
            if ($legtUpdate == 2) {
                $rightUser = User::where(['placement' => $parentUsername, 'position' => 'right'])->first();
                return self::evenAutoPlacement($rightUser->username, $newUser->username);
            }
        }
        else {
            if ($parentInfo->auto_placement == 'far_left') {
                // continue auto placement left-ward
                return self::leftRightWardAutoPlacement($parentInfo->username, $newUser->username, 'left');
            }
            else if ($parentInfo->auto_placement == 'far_right') {
                // continue auto placement right-ward
                return self::leftRightWardAutoPlacement($parentInfo->username, $newUser->username, 'right');
            }
            else if ($parentInfo->auto_placement == 'full_left') {
                // continue auto placement on left full team
                $legtUpdate = self::binaryLegsUpdateNew($parentInfo->username, $newUser->username, 'left');
    
                if ($legtUpdate == 2) {
                    $leftUser = User::where(['placement' => $parentUsername, 'position' => 'left'])->first();
                    return self::evenAutoPlacement($leftUser->username, $newUser->username);
                }
            }
            else if ($parentInfo->auto_placement == 'full_right') {
                // continue auto placement on right full team
                $legtUpdate = self::binaryLegsUpdateNew($parentInfo->username, $newUser->username, 'right');
    
                if ($legtUpdate == 2) {
                    $rightUser = User::where(['placement' => $parentUsername, 'position' => 'right'])->first();
                    return self::evenAutoPlacement($rightUser->username, $newUser->username);
                }
            }
            else {
                // 'even' auto placement
                return self::evenAutoPlacement($parentInfo->username, $newUser->username);
            }
        }

        return true;
    }

    private static function leftRightWardAutoPlacement($parentUsername, $newUsername, $position)
    {
        $take = 20;
        $downlineCnt = User::downlinesByPositionWardOptimized($parentUsername, $position, $take, 0, true);
        if ($downlineCnt < 1) {
            $legsUpdate = self::binaryLegsUpdateNew($parentUsername, $newUsername, $position);
            if ($legsUpdate != 2) {
                return true;
            }
        }

        $timesRun = ceil($downlineCnt / $take);
        $rank = 0;

        while ($rank <= $timesRun) {
            $offset = ($take * $rank);
            $downlines = User::downlinesByPositionWardOptimized($parentUsername, $position, $take, $offset);

            foreach ($downlines as $downline) {
                $legsUpdate = self::binaryLegsUpdateNew($downline->username, $newUsername, $position);

                if ($legsUpdate != 2) {
                    $rank =  1 + $timesRun;
                    return true;
                }
            }

            $rank++;

            set_time_limit(300);
        }
    }

    private static function evenAutoPlacement($parentUsername, $newUsername)
    {        
        $legsUpdate = self::binaryLegsUpdate($parentUsername, $newUsername);
        if (count($legsUpdate) != 2) return true;
        
        $downlineCnt = User::downlinesByPlacementCnt($parentUsername);
        $take = 20;
        $timesRun = ceil($downlineCnt / $take);
        $rank = 0;

        while ($rank <= $timesRun) {
            $offset = ($take * $rank);
            $downlines = User::downlinesByPlacement($parentUsername, $take, $offset);

            foreach ($downlines as $downline) {
                $legsUpdate = self::binaryLegsUpdate($downline->username, $newUsername);

                if (count($legsUpdate) != 2) {
                    $rank =  1 + $timesRun;
                    return true;
                }
            }

            $rank++;

            set_time_limit(300);
        }
    }

    private static function binaryLegsUpdate($parentUsername, $newUsername, $position=null)
    {
        $results = User::select('id', 'username', 'placement', 'position')
            ->where('placement', $parentUsername)
            ->get();

        if (count($results) == 0) {
            if (!$position) {
                $position = 'left';
            }
            
            $update = self::updateUserPlacement($parentUsername, $newUsername, $position);
            
            return [$update] ?: [];
        }
        else if (count($results) == 1) {
            $position = 'right';
            if ($results[0]->position == 'right') {
                $position = 'left';
            }
            
            $update = self::updateUserPlacement($parentUsername, $newUsername, $position);

            return [$update] ?: [];
        }

        return $results;
    }

    private static function binaryLegsUpdateNew($parentUsername, $newUsername, $position)
    {
        $results = User::select('id', 'username', 'placement', 'position')
            ->where(['placement' => $parentUsername, 'position' => $position])
            ->first();

        if (!$results) {
            $update = self::updateUserPlacement($parentUsername, $newUsername, $position);
            
            return $update ?: 0;
        }

        return 2;
    }

    static function updateUserPlacement($parentUsername, $newUsername, $position)
    {
        $newUser = User::select('id', 'placement')->where('username', $newUsername)->first();
        if (!$newUser || $newUser->placement) return false;
        
        $update = User::where('username', $newUsername)->update([
            'placement' => $parentUsername,
            'position' => $position,
        ]);

        if ($update) {
            self::dynamicInsert($parentUsername, $newUsername, $newUser, $position);
        }

        return $update ?? false;
    }

    private static function dynamicInsert($parentUsername, $newUsername, $newUser, $position) 
    {
        $config = GeneralSetting::first();
        if (strtolower($config->dynamic_compression) == 'enabled') {
            $dynamicSetting = DynamicComprSetting::first();

            if (!$dynamicSetting) return;

            $row = DynamicCompression::create([
                'user_id' => $newUser->id,
                'username' => $newUsername,
                'dynamic_compr_settings_id' => $dynamicSetting->id,
                'placement' => $parentUsername,
                'placement_origin' => $parentUsername,
                'position' => $position
            ]);

            DynamicCompressionService::temporarilyDownlineHelper($row); //  Temp.

            DynamicCompressionService::rewardHandler($parentUsername, $row, $dynamicSetting, $config);
            DynamicCompressionService::dynamicCompressionPlacer($parentUsername);
        }

        return;
    }



}

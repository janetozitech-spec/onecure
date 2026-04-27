<?php

namespace App\Services;

use App\Models\DownlineHelper;
use App\Models\DynamicCompression;
use App\Models\DynamicComprSetting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DynamicCompressionServiceOLD
{
    public static function dynamicCompressionPlacer($username)
    {
        $take = 500;
        $dynamicSettings = DynamicComprSetting::all();
        $uplinesTotal = DynamicCompression::uplinesByPlacementStage($username, 1, $take, 0, true);
        
        foreach ($dynamicSettings as $dynamicSetting) {
            $ran = 0;
            do {
                $offset = ($take * $ran);
                $uplines = DynamicCompression::uplinesByPlacementStage($username, 1, $take, $offset);
                foreach ($uplines as $upline) {
                    if (!$upline) continue;

                    // Counts downlines of $upline->username in the current stage ($dynamicSetting->id)
                    // Basically, this is to check if $upline->username has completed the current stage 
                    $countDownlinesOnStage = DynamicCompression::countDownlinesStageLevel(
                        $upline->username, $dynamicSetting->id, $dynamicSetting->matrix, 14, 0, true
                    );

                    if ($countDownlinesOnStage >= $dynamicSetting->member_count) {
                        // $upline completed the current stage, propare to move to next stage
                        self::promoteUserToNextStage($upline, $dynamicSetting);
                    }
                }
                
                $ran++;
                $control = ($uplinesTotal > ($ran * $take));
                
            } while ($control);
        }

        // Handle qualified users who missed automatic upgrade to the next stage
        // self::stageQualificationChecker();
        self::stageQualificationCheckerNew();

        return [$uplines, $dynamicSetting];
    }

    private static function promoteUserToNextStage($upline, $currentSetting)
    {
        $nextStageSetting = DynamicComprSetting::where('id', '>', $currentSetting->id)->orderBy('id', 'ASC')->first();
        // Checks if already in this stage
        $existingRow = DynamicCompression::where([
            'username' => $upline->username, 
            'dynamic_compr_settings_id' => $nextStageSetting->id ?? 9
        ])->exists();
        
        if (!$existingRow && $nextStageSetting) {
            self::promotionControl($upline, $nextStageSetting, $currentSetting);
        }

        return false;
    }

    private static function promotionControl($upline, $nextStageSetting, $currentSetting)
    {
        // return self::findNextUpline($upline, $nextStageSetting, $currentSetting);
        [$foundUpline, $position] = self::findNextUpline($upline, $nextStageSetting);
        $position = $position ?? $upline->position;

        // DB::beginTransaction();
        try {
            if (isset($foundUpline->username)) {
                // Check if position is vacant
                $uplinePositionVacant = DynamicCompression::select('username')->where([
                    'placement' => $foundUpline->username,
                    'dynamic_compr_settings_id' => $nextStageSetting->id,
                    'position' => $position
                ])->first();

                if ($uplinePositionVacant) {
                    $row = self::addToPlacement($uplinePositionVacant->username, $upline, $nextStageSetting, $position);

                    // DB::commit();

                    return $row;
                }
            }
            else {
                // Find stage root user
                $findTemporaryRootUser = DynamicCompression::select('username', 'position')
                    ->whereRaw("
                        dynamic_compr_settings_id=$nextStageSetting->id AND 
                        placement IS NULL
                    ")
                    ->first();

                if ($findTemporaryRootUser) {
                    $position = $position ?? $findTemporaryRootUser->position;
                    
                    // Check if root stage user position is vacant
                    $uplinePositionVacant = DynamicCompression::where([
                        'placement' => $findTemporaryRootUser->username,
                        'dynamic_compr_settings_id' => $nextStageSetting->id,
                        'position' => $position
                    ])->first();


                    if ($uplinePositionVacant) {

                        $row = self::addToPlacement($uplinePositionVacant->username, $upline, $nextStageSetting, $position);
                    }
                    else {
                        return 'else';
                        $row = self::updatePlacement($findTemporaryRootUser->username, $upline, $nextStageSetting, $position);
                    }

                    // DB::commit();

                    return $row;
                }
            }

            $parentUsername = isset($foundUpline->username) ? $foundUpline->username : null;
            $row = self::updatePlacement($parentUsername, $upline, $nextStageSetting, $position);

            // DB::commit();

            return $row;
        } 
        catch (\Exception $e) {
            // DB::rollBack();
            return $e;
        }
    }

    private static function findNextUpline($upline, $nextStageSetting)
    {
        $take = 999;
        $uplinesCnt = DynamicCompression::uplinesByPlacementStage($upline->placement, 1, $take, 0, true);
        $ran = 0;
        $position = $upline->position;
        $originalPalcement = [$upline->placement_origin];

        do {
            $offset = ($take * $ran);
            $uplines = DynamicCompression::uplinesByPlacementStage($upline->placement, 1, $take, $offset);

            $i = 0;
            // Help to find upline consistent with the previous stage
            foreach ($uplines as $activeUpline) {
                if (isset($uplines[$i-1])) {
                    $position = $uplines[$i-1]->position;
                }
                array_push($originalPalcement, $activeUpline->placement_origin);

                $activeUplineMaxStage = DynamicCompression::where('username', $activeUpline->username)
                    ->max('dynamic_compr_settings_id');
                
                if ($activeUplineMaxStage >= $nextStageSetting->id) {
                    $verifyUplinePosition = DynamicCompression::where([
                        'placement' => $activeUpline->username,
                        'dynamic_compr_settings_id' => $nextStageSetting->id
                    ])->get();

                    /* if (
                        count($verifyUplinePosition) < 2 && 
                        strtolower($upline->placement) == strtolower($activeUpline->username)
                    ) {
                        return [$activeUpline, $position];
                    } */

                    if (count($verifyUplinePosition) < 2 && in_array($upline->placement, $originalPalcement)) {
                        return [$activeUpline, $position];
                    }
                }
                
                $i++;
            }
            
            // Help to find upline who's not consistent with the previous stage
            $reversedUplines = collect($uplines)->reverse()->values();
            foreach ($reversedUplines->all() as $activeUpline) {
                if (isset($reversedUplines->all()[$i-1])) {
                    $position = $reversedUplines->all()[$i-1]->position;
                }
                
                $activeUplineMaxStage = DynamicCompression::where('username', $activeUpline->username)
                    ->max('dynamic_compr_settings_id');
                
                if ($activeUplineMaxStage >= $nextStageSetting->id) {
                    $verifyUplinePosition = DynamicCompression::where([
                        'placement' => $activeUpline->username,
                        'dynamic_compr_settings_id' => $nextStageSetting->id
                    ])->get();

                    /* if (count($verifyUplinePosition) < $nextStageSetting->id) {
                        return [$activeUpline, $position];
                    } */

                    if (count($verifyUplinePosition) < 2) {
                        return [$activeUpline, $position];
                    }
                }
                
                $i++;
            }

            if (($ran * $take) >= $uplinesCnt) {
                return [null, null];
            }

            set_time_limit(300);

            $ran++;

            $control = ($uplinesCnt > ($ran * $take));
        } 
        while ($control);

        return [null, null];
    }

    static function rewardHandler($uplineUsername, $newMember, $dynamicS)
    {
        // Three related bonuses implementation        
        if ($dynamicS) {
            // $uplines = DynamicCompression::uplinesByPlacementStage($uplineUsername, $dynamicS->id, $dynamicS->matrix, 0);

            // Bonus stage new member - All upline within the stage limit
            // self::stageNewMemberBonus($uplines, $dynamicS, $newMember);
            
            // Bonus on level completion
            // self::levelCompletionBonus($uplines, $dynamicS, $newMember);

            // Bonus on stage completion
            // self::stageCompletionBonus($uplines, $dynamicS, $newMember);
        }

        return;
    }

    private static function stageNewMemberBonus($uplines, $dynamicS, $newMember)
    {
        foreach ($uplines as $upline) {
            $type = 'state_new_member';
            $existRow = Transaction::where([
                'user_id' => $upline->user_id,
                'matrix_stage_id' => $dynamicS->id,
                'matrix_type' => $type,
                'payer_id' => $newMember->user_id
            ])->first();

            if (!$existRow) {
                $remark = $dynamicS->name .' member upgrade bonus';
                $bonus = $dynamicS->bonus_per_member;
                self::bonusReward($bonus, $upline, $dynamicS, $newMember, $type, $remark);
            }
        }
    }

    static function levelCompletionBonus($uplines, $dynamicS, $newMember)
    {
        foreach ($uplines as $upline) {
            $levels = [];
            for ($level=1; $level <= $dynamicS->matrix; $level++) {
                $levels[] = $level;
                $counts = DynamicCompression::countDownlinesStageLevel($upline->username, $dynamicS->id, $level,100,0,true);
                if ($level == 1 && $counts >= 2) {
                    self::levelCompletionHelper($upline, $dynamicS, $newMember, $level);
                }
                else if($level == 2 && $counts >= 6) {
                    self::levelCompletionHelper($upline, $dynamicS, $newMember, $level);
                }
                else if($level == 3 && $counts >= 14) {
                    self::levelCompletionHelper($upline, $dynamicS, $newMember, $level);
                }
            }
        }

        return;
    }

    private static function levelCompletionHelper($upline, $dynamicS, $newMember, $level)
    {
        $type = 'level_completion';
        $existRow = Transaction::where([
            'user_id' => $upline->user_id,
            'matrix_stage_id' => $dynamicS->id,
            'matrix_type' => $type,
            'matrix_stage_level' => $level
        ])->exists();

        if (!$existRow) {
            $bonusData = explode('|', $dynamicS->level_bonus);
            $bonus = isset($bonusData[$level-1]) ? $bonusData[$level-1] : 0;
            $remark = $dynamicS->name .' stage level '.$level.' completion bonus';
            self::bonusReward($bonus, $upline, $dynamicS, $newMember, $type, $remark, $level);
        }

        return;
    }

    private static function stageCompletionBonus($uplines, $dynamicS, $newMember)
    {
        foreach ($uplines as $upline) {
            for ($level = 1; $level <= $dynamicS->matrix; $level++) {
                $downlines = DynamicCompression::userDownlinersPlacement(
                    $upline->username, $dynamicS->id, $level, 14
                );

                $type = 'stage_completion';
                $stageCompletion = false;
                if ($level == 1 && count($downlines['user']) == 2 && $dynamicS->matrix == 1) {
                    $stageCompletion = true;
                }
                else if ($level == 2 && count($downlines['user']) == 4 && $dynamicS->matrix == 2) {
                    $stageCompletion = true;
                }
                else if ($level == 3  && count($downlines['user']) == 8 && $dynamicS->matrix == 3) {
                    $stageCompletion = true;
                }

                if ($stageCompletion) {
                    $existRow = Transaction::where([
                        'user_id' => $upline->user_id,
                        'matrix_stage_id' => $dynamicS->id,
                        'matrix_type' => $type
                    ])->first();

                    if (!$existRow) {
                        $bonus = $dynamicS->bonus_per_stage;
                        $remark = $dynamicS->name .' matrix stage completion bonus';
                        self::bonusReward($bonus, $upline, $dynamicS, $newMember, $type, $remark, $level);
                    }
                }
            }
        }
    }

    private static function bonusReward($bonus, $upline, $dynamicS, $newMember, $type, $remark, $level=null)
    {
        if (!$bonus) return false;

        DB::beginTransaction();
        try {
            Transaction::create([
                'user_id' => $upline->user_id,
                'type' => 'binary',
                'amount' => $bonus,
                'board_id' => $dynamicS->id,
                'matrix_stage_id' => $dynamicS->id,
                'trx_type' => '+',
                'trx' =>  getTrx(),
                'matrix_type' => $type,
                'payer_id' => $newMember->user_id,
                'remark' => $remark,
                'details' => $remark,
                'bonus_level' => $level ?? 0,
                'matrix_stage_level' => $level,
            ]);
    
            $user = User::where('id', $upline->user_id)->first();    
            $user->commission_wallet += $bonus;
            $user->save();            

            DB::commit();
            
            return true;
        } 
        catch (\Exception $e) {
            return $e;
            DB::rollBack();
        }

        return false;
    }

    private static function addToPlacement($parentUsername, $newUser, $nextStageSetting, $position)
    {
        try {
            $data = self::binaryLegsUpdate($parentUsername, $newUser, $nextStageSetting, $position);
            if ($data['success']) return $data['row'];

            $success = false;

            $take = 999;
            // $downlineCnt = DynamicCompression::downlinesByStage($parentUsername, 1, $take, 0, true);
            $downlineCnt = DynamicCompression::downlinesByStage($parentUsername, $nextStageSetting->id, $take, 0, true);
            $rank = 0;

            do {
                $offset = ($take * $rank);
                // $downlines = DynamicCompression::downlinesByStage($parentUsername, 1, $take, $offset);
                $downlines = DynamicCompression::downlinesByStage($parentUsername, $nextStageSetting->id, $take, $offset);

                foreach ($downlines as $downline) {
                    $downlineMaxStage = DynamicCompression::where('username', $downline->username)
                        ->max('dynamic_compr_settings_id');
                    
                    if ($downlineMaxStage >= $nextStageSetting->id) {
                        $data = self::binaryLegsUpdate($downline->username, $newUser, $nextStageSetting, $position);

                        $success = $data['success'];
                        if ($success) return $data['row'];
                    }
                }

                if (($rank * $take) >= $downlineCnt) {
                    return false;
                }

                set_time_limit(300);

                $rank++;
            } 
            while (!$success);

            return true;
        } 
        catch (\Exception $e) {
            return $e;
        }
    }

    private static function binaryLegsUpdate($parentUsername, $newUser, $nextStageSetting, $position)
    {
        $results = DynamicCompression::where([
            'placement' => $parentUsername, 
            'dynamic_compr_settings_id' => $nextStageSetting->id
        ])
        ->get();

        if (count($results) == 0) {
            $row = self::updatePlacement($parentUsername, $newUser, $nextStageSetting, $position);
            return [
                'success' => true,
                'row' => $row,
            ];
        }
        else if (count($results) == 1) {
            $position = 'right';
            if ($results[0]->position == 'right') {
                $position = 'left';
            }

            $row = self::updatePlacement($parentUsername, $newUser, $nextStageSetting, $position);
            return [
                'success' => true,
                'row' => $row,
            ];
        }

        return [
            'success' => false,
            'row' => null,
        ];
    }

    private static function updatePlacement($parentUsername, $newUser, $nextStageSetting, $position)
    {
        $row = DynamicCompression::create([
            'user_id' => $newUser->user_id,
            'username' => $newUser->username,
            'dynamic_compr_settings_id' => $nextStageSetting->id,
            'placement' => $parentUsername,
            'placement_origin' => $newUser->placement,
            'position' => $position
        ]);

        if ($row) {
            DownlineHelper::where('username', $newUser->username)->delete();
        }

        // DynamicCompressionService::rewardHandler($parentUsername, $row, $nextStageSetting);

        self::temporarilyDownlineHelper($row);

        return $row;
    }

    static function temporarilyDownlineHelper($row)
    {
        $stage = DynamicComprSetting::find($row->dynamic_compr_settings_id);
        $uplines = DynamicCompression::uplinesByPlacementStage($row->placement, $stage->id, $stage->matrix);

        foreach ($uplines as $upline) {
            DownlineHelper::customUpdate($upline->username, $stage->id);
        }
    }

    static function stageQualificationChecker()
    {
        $stages = DynamicComprSetting::all();
        $take = 500;
        foreach ($stages as $stage) {
            $ran = 0;
            do {
                $offset = $take * $ran;
                $nextStage = DynamicComprSetting::select('id')
                    ->where('id', '>', $stage->id)
                    ->orderBy('id', 'ASC')
                    ->first();

                if (!$nextStage) continue;
                
                $users = DynamicCompression::qualifiedForNextStage($stage->id, $nextStage->id, $stage->matrix, 4, $take, $offset);
                
                foreach ($users as $user) {
                    $countDownlines = DynamicCompression::getDownlinesByLevelAndStage($user->username, $stage->id, $stage->matrix, true);

                    $getMaxStage = DynamicCompression::where('username', $user->username)
                    ->max('dynamic_compr_settings_id');
                    
                    if ($countDownlines == $stage->member_count && $getMaxStage < $nextStage->id) {
                        $userData = DynamicCompression::where([
                            'username' => $user->username,
                            'dynamic_compr_settings_id' => $stage->id
                        ])->first();

                        self::promotionControl($userData, $nextStage, $stage);
                    }
                }

                $ran++;
                $counts = count($users);
            } while ($counts);
        }

        return;
    }

    public static function stageQualificationCheckerNew()
    {
        $stages = DynamicComprSetting::where('id', '>', 1)->get();
        $take = 500;
        foreach ($stages as $stage) {
            $ran = 0;
            do {
                $offset = $take * $ran;
                $nextStage = DynamicComprSetting::select('id')
                    ->where('id', '>', $stage->id)
                    ->orderBy('id', 'ASC')
                    ->first();

                if (!$nextStage) continue;
                
                $targetCount = 2 * (pow(2, $stage->matrix) - 1);
                $rows = DownlineHelper::take($take)
                    ->offset($offset)
                    ->where([
                        'current_stage' => $stage->id,
                        ['downline_counts', '>=', $targetCount]
                    ])
                    ->get();
                    
                foreach ($rows as $row) {

                    $countDownlines = DynamicCompression::getDownlinesByLevelAndStage($row->username, $stage->id, $stage->matrix, true);

                    $getMaxStage = DynamicCompression::where('username', $row->username)
                    ->max('dynamic_compr_settings_id');

                    if ($countDownlines == $stage->member_count && $getMaxStage < $nextStage->id) {
                        $userData = DynamicCompression::where([
                            'username' => $row->username,
                            'dynamic_compr_settings_id' => $stage->id
                        ])->first();

                        $row = self::promotionControl($userData, $nextStage, $stage);

                        if ($row) {
                            $row->delete();
                        }
                    }
                }

                $ran++;
                $counts = count($rows);
            } while ($counts);
        }

        return;
    }

}
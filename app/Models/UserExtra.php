<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserExtra extends Model
{
    protected $fillable = [
        "user_id",
        "left_team",
        "right_team",
        "left_bv",
        "right_bv",
        "left_team_bv",
        "right_team_bv",
        "right_pv",
        "left_pv",
        "left_team_pv",
        "right_team_pv",
        "plan_left_team_bv",
        "plan_right_team_bv",
        "order_bv",
        "bv_right",
        "bv_left",
        "free_left",
        "free_right",
        "paid_left",
        "paid_right",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function updateBinaryTeam($user, $actor, $take = 50)
    {
        $uplines = User::uplinesByPlacement($user->username, $take);            
        set_time_limit(60 * 60);

        $prePosition = $user->position;
        foreach ($uplines as $upline) {
            $uplineUpdate = self::where('user_id', $upline->id)->first();
            $column = $prePosition ? $prePosition . '_team' : null;
            $prePosition = isset($upline->position) ? $upline->position : null;
            $prevTeam = 0;
           
            try {
                if ($uplineUpdate && $column) {
                    $prevTeam = $uplineUpdate->$column;
                    $uplineUpdate->increment($column);
                    $uplineUpdate->save();
                } else if ($column) {
                    self::create([
                        'user_id' => $upline->id,
                        $column => 1,
                    ]);
                }
    
                // New - Create points history
                $prevColumn = 'before_' . $column;
                $row = BinaryTeamHistory::create([
                    'user_id' => $upline->id,
                    $prevColumn => $prevTeam,
                    $column => $prevTeam + 1
                ]);

                if (isset($actor->id)) {
                    $row->actor_id = $actor->id;
                    $row->save();
                }
            } 
            catch (\Exception $e) {
                return $e;
            }
        }

        if (count($uplines) >= $take) {
            $lastUpline = end($uplines);
            BinaryJob::create(['type' => 'user', 'stop_at' => $lastUpline->username]);
        }

        return;
    }

    public static function updateBinaryTeamBVPurchase($user, $binaryPoint, $actor, $take = 50)
    {
        $uplines = User::uplinesByPlacement($user->username, $take);

        $prePosition = $user->position;
        foreach ($uplines as $upline) {
            $uplineUpdate = self::where('user_id', $upline->id)->first();
            //$columnMatch = $prePosition ?  'bv_'.$prePosition : null;
            $columnTeam = $prePosition ? $prePosition . '_team_bv' : null;
            $prevPoints = 0;
            
            if ($uplineUpdate) {
                $prevPoints = $uplineUpdate->$columnTeam;
                //$uplineUpdate->$columnMatch = $uplineUpdate->$columnMatch + $binaryPoint;
                $uplineUpdate->$columnTeam = $uplineUpdate->$columnTeam + $binaryPoint;
                $uplineUpdate->save();
            }
            else if ($columnTeam) {
                $uplineUpdate = self::create([
                    'user_id' => $upline->id,
                    // $columnMatch => $binaryPoint,
                     $columnTeam => $binaryPoint,
                ]);
            }

            // New - Create points history
            $prevColumn = 'before_' . $columnTeam;
            $row = BinaryPointHistory::create([
                'user_id' => $upline->id,
                $prevColumn => $prevPoints,
                $columnTeam => $prevPoints + $binaryPoint,
            ]);

            if (isset($actor->id)) {
                $row->actor_id = $actor->id;
                $row->save();
            }
            if (isset($actor->username)) {
                $row->remark = 'BV from ' . $actor->username;
                $row->save();
            }

            $prePosition = $upline->position;
        }

        if (count($uplines) >= $take) {
            $lastUpline = end($uplines);
            BinaryJob::create([
                'type' => 'order_bv',
                'bv' => $binaryPoint,
                'stop_at' => $lastUpline->username,
                'actor' => $actor->username,
            ]);
        }

        return;
    }
    public static function updateBinaryTeamBV($user, $binaryPoint, $actor, $take = 50)
    {
      
        $uplines = User::uplinesByPlacement($user->username, $take);

        $prePosition = $user->position;
        foreach ($uplines as $upline) {
            $uplineUpdate = self::where('user_id', $upline->id)->first();
            // $columnMatch = $prePosition ? $prePosition . '_bv' : null;
            $columnTeam = $prePosition ? 'plan_'.$prePosition . '_team_bv' : null;
            $prevPoints = 0;
            
            if ($uplineUpdate) {
                $uplineUpdate->$columnTeam = $uplineUpdate->$columnTeam + $binaryPoint;
                $uplineUpdate->save();
            }
            else if ($columnTeam) {
                $uplineUpdate = self::create([
                    'user_id' => $upline->id,
                    $columnTeam => $binaryPoint,
                ]);
            }

            // New - Create points history
            $prevColumn = 'before_' . $columnTeam;
            $row = BinaryPointHistory::create([
                'user_id' => $upline->id,
                $prevColumn => $prevPoints,
                $columnTeam => $prevPoints + $binaryPoint,
                'remark' => 'New Plan BV: ' . $binaryPoint
            ]);

            if (isset($actor->id)) {
                $row->actor_id = $actor->id;
                $row->save();
            }
         
            $prePosition = $upline->position;
            set_time_limit(60 * 60);
        }

        if (count($uplines) >= $take) {
            $lastUpline = end($uplines);
            BinaryJob::create([
                'type' => 'bv',
                'bv' => $binaryPoint,
                'stop_at' => $lastUpline->username,
                'actor' => $actor->username,
            ]);
        }

        return;
    }

    public static function updateBinaryTeamPV($user, $binaryPoint, $actor, $take = 50)
    {
        $uplines = User::uplinesByPlacement($user->username, $take);

        $prePosition = $user->position;
        foreach ($uplines as $upline) {
            $uplineUpdate = self::where('user_id', $upline->id)->first();
            $columnTeam = $prePosition ? $prePosition . '_team_pv' : null;
            $prevPoints = 0;
            
            if ($uplineUpdate) {
                // $prevPoints = $uplineUpdate->$columnMatch;
                // $uplineUpdate->$columnMatch = $uplineUpdate->$columnMatch + $binaryPoint;
                $uplineUpdate->$columnTeam = $uplineUpdate->$columnTeam + $binaryPoint;
                $uplineUpdate->save();
            }
            else if ($columnTeam) {
                $uplineUpdate = self::create([
                    'user_id' => $upline->id,
                    // $columnMatch => $binaryPoint,
                    $columnTeam => $binaryPoint,
                ]);
            }

            // New - Create points history
            $prevColumn = 'before_' . $columnTeam;
            $row = BinaryPointHistory::create([
                'user_id' => $upline->id,
                $prevColumn => $prevPoints,
                $columnTeam => $prevPoints + $binaryPoint,
                'remark' => 'New PV points: ' . $binaryPoint
            ]);

            if (isset($actor->id)) {
                $row->actor_id = $actor->id;
                $row->save();
            }
         
            $prePosition = $upline->position;
            set_time_limit(60 * 60);
        }

        if (count($uplines) >= $take) {
            $lastUpline = end($uplines);
            BinaryJob::create([
                'type' => 'pv',
                'bv' => $binaryPoint,
                'stop_at' => $lastUpline->username,
                'actor' => $actor->username,
            ]);
        }

        return;
    }

    public static function updateBinaryPricePV($user, $binaryPoint, $actor, $take = 50)
    {
        $general = GeneralSetting::first();
        if (isset($general->binary_depth) && $general->binary_depth) {
            $take = $general->binary_depth;
        }

        $uplines = User::uplinesByPlacement($user->username, $take);

        $prePosition = $user->position;
        foreach ($uplines as $upline) {
            $uplineUpdate = self::where('user_id', $upline->id)->first();
            $columnMatch = $prePosition ? $prePosition . '_pv' : null;
            $prevPoints = 0;
            
            if ($uplineUpdate) {
                $prevPoints = $uplineUpdate->$columnMatch;
                $uplineUpdate->$columnMatch = $uplineUpdate->$columnMatch + $binaryPoint;
                $uplineUpdate->save();
            }
            else if ($columnMatch) {
                $uplineUpdate = self::create([
                    'user_id' => $upline->id,
                    $columnMatch => $binaryPoint,
                ]);
            }

            // New - Create points history
            $prevColumn = 'before_' . $columnMatch;
            BinaryPointHistory::create([
                'user_id' => $upline->id,
                'actor_id' => $actor->id,
                $prevColumn => $prevPoints,
                'remark' => 'New PV points: ' . $binaryPoint
            ]);
         
            $prePosition = $upline->position;
            set_time_limit(60 * 60);
        }

        if (count($uplines) >= $take && !(!isset($general->binary_depth) || !$general->binary_depth)) {
            $lastUpline = end($uplines);
            BinaryJob::create([
                'type' => 'pv',
                'bv' => $binaryPoint,
                'stop_at' => $lastUpline->username,
                'actor' => $actor->username,
            ]);
        }

        return;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class DynamicCompression extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'username',
        'dynamic_compr_settings_id',
        'placement',
        'placement_origin',
        'position'
    ];

    // function binary_wallet(): HasOne
    // {
    //    // return $this->hasOne(BinaryWallet::class, 'user_id', 'user_id');
    //     return $this->hasOne(BinaryWallet::class, 'user_id', 'user_id');
    // }
    function userExtra(): HasOne
    {
       // return $this->hasOne(BinaryWallet::class, 'user_id', 'user_id');
        return $this->hasOne(UserExtra::class, 'user_id', 'user_id');
    }

    public function fullname()
    {
        return $this->first_name . " " . $this->last_name;
    }

    public static function uplinesByPlacementStage($username, $stage, $take = 100, $offset = 0, $countOnly = false)
    {
        $query = '
            WITH RECURSIVE cte (id, user_id, username, dynamic_compr_settings_id, placement, placement_origin, position) as (
                SELECT     id, user_id, username, dynamic_compr_settings_id, placement, placement_origin, position
                FROM       dynamic_compressions
                WHERE      username = ? AND dynamic_compr_settings_id = ?
                UNION ALL
                SELECT     u.id, u.user_id, u.username, u.dynamic_compr_settings_id, u.placement, u.placement_origin, u.position
                FROM       dynamic_compressions u
                INNER JOIN cte ON u.username = cte.placement AND u.dynamic_compr_settings_id = cte.dynamic_compr_settings_id
            )
        ';

        if ($countOnly) {
            $query .= ' SELECT COUNT(*) AS total FROM cte';
            $results = DB::select($query, [$username, $stage]);
            return $results[0]->total ?? 0;
        } else {
            $query .= ' SELECT * FROM cte LIMIT ? OFFSET ?';
            $results = DB::select($query, [$username, $stage, $take, $offset]);
            return $results;
        }
    }

    public static function downlinesByStage($username, $stage, $take = 100, $offset = 0, $countOnly = false)
    {
        $query = '
            WITH RECURSIVE cte (id, user_id, username, dynamic_compr_settings_id, placement, placement_origin, position) as (
                SELECT     id, user_id, username, dynamic_compr_settings_id, placement, placement_origin, position
                FROM       dynamic_compressions
                WHERE      placement = ? AND dynamic_compr_settings_id = ?
                UNION ALL
                SELECT     u.id, u.user_id, u.username, u.dynamic_compr_settings_id, u.placement, u.placement_origin, u.position
                FROM       dynamic_compressions u
                INNER JOIN cte ON u.placement = cte.username AND u.dynamic_compr_settings_id = cte.dynamic_compr_settings_id
            )
        ';

        if ($countOnly) {
            $query .= ' SELECT COUNT(*) AS total FROM cte';
            $results = DB::select($query, [$username, $stage]);
            return $results[0]->total ?? 0;
        } else {
            $query .= ' SELECT * FROM cte LIMIT ? OFFSET ?';
            $results = DB::select($query, [$username, $stage, $take, $offset]);
            return $results;
        }
    }

    public static function userDownlinersPlacement($userName, $stage, $level = 1, $limit = 1)
    {
        $recruiters = [$userName];
        for ($i = 1; $i <= $level; $i++) {
            $perPage = ($i == $level) ? $limit : 14;
            $downlines = self::userGeneologyOptimised($recruiters, $stage, $perPage);
            $recruiters = $downlines['user'];
        }

        return $downlines;
    }

    private static function userGeneologyOptimised(array $recruiters = [], $stage = 1, $perPage = 14)
    {
        $downlines['user'] = DynamicCompression::select('username')
            ->where('dynamic_compr_settings_id', $stage)
            ->whereIn('placement', $recruiters)
            ->orderBy('id', 'DESC')
            ->take($perPage)
            ->pluck('username')
            ->toArray();

        return $downlines;
    }

    public static function countDownlinesStageLevel($username, $stage, $depth, $take=100, $offset=0, $countOnly=false)
    {
        $query = "
            WITH RECURSIVE team_cte AS (
                SELECT
                id, user_id, username, dynamic_compr_settings_id, placement, placement_origin, position, 1 as level
                FROM dynamic_compressions
                WHERE placement = ? AND dynamic_compr_settings_id = ?

                UNION ALL

                SELECT
                dc.id, dc.user_id, dc.username, dc.dynamic_compr_settings_id, dc.placement, dc.placement_origin, dc.position, cte.level + 1
                FROM dynamic_compressions dc
                INNER JOIN team_cte cte ON dc.placement = cte.username
                WHERE cte.level < ? AND dc.dynamic_compr_settings_id = ?
            )
        ";

        if ($countOnly) {
            $query .= ' SELECT COUNT(*) AS total FROM team_cte';
            $results = DB::select($query, [$username, $stage, $depth, $stage]);
            return $results[0]->total ?? 0;
        } else {
            $query .= ' SELECT * FROM team_cte LIMIT ? OFFSET ?';
            $results = DB::select($query, [$username, $stage, $depth, $stage, $take, $offset]);
            return $results;
        }
    }

    /* static function qualifiedForNextStage($currentStage, $nextStage, $maxLevel=3, $targetCount=14, $take=100, $offset=0) 
    {
        $users = DB::select("
            WITH RECURSIVE downline_cte AS (
                SELECT
                    id, username, placement, dynamic_compr_settings_id, position, 1 AS level
                FROM
                    dynamic_compressions
                WHERE
                    dynamic_compr_settings_id = ?

                UNION ALL

                SELECT
                    dc.id, dc.username, dc.placement, dc.dynamic_compr_settings_id, dc.position, cte.level + 1
                FROM
                    dynamic_compressions dc
                INNER JOIN downline_cte cte ON dc.placement = cte.username
                WHERE
                    dc.dynamic_compr_settings_id = ?
                    AND cte.level < ?
            )
            SELECT
                root.username,
                COUNT(downline_cte.id) AS total_downlines
            FROM
                dynamic_compressions root
            LEFT JOIN downline_cte ON downline_cte.placement = root.username
            WHERE
                root.dynamic_compr_settings_id = ?
                AND NOT EXISTS (
                    SELECT 1
                    FROM dynamic_compressions next_stage
                    WHERE next_stage.dynamic_compr_settings_id = ?
                    AND next_stage.username = root.username
                )
            GROUP BY
                root.username
            HAVING
                total_downlines >= ?
            LIMIT ? OFFSET ?
        ", [
            $currentStage, 
            $currentStage, 
            $maxLevel, 
            $currentStage, 
            $nextStage, 
            $targetCount,
            $take,
            $offset
        ]);

        return $users;
    } */

    static function qualifiedForNextStage($currentStage, $nextStage, $maxLevel = 3, $targetCount = 14, $take = 100, $offset = 0)
    {
        $users = DB::select("
            WITH RECURSIVE downline_cte AS (
                SELECT
                    id,
                    username,
                    placement,
                    dynamic_compr_settings_id,
                    position,
                    1 AS level
                FROM
                    dynamic_compressions
                WHERE
                    dynamic_compr_settings_id = ?

                UNION ALL

                SELECT
                    dc.id,
                    dc.username,
                    dc.placement,
                    dc.dynamic_compr_settings_id,
                    dc.position,
                    cte.level + 1
                FROM
                    dynamic_compressions dc
                INNER JOIN downline_cte cte ON dc.placement = cte.username
                WHERE
                    dc.dynamic_compr_settings_id = ?
                    AND cte.level < ?
            )
            SELECT
                root.username,
                COUNT(downline_cte.id) AS total_downlines
            FROM
                dynamic_compressions root
            LEFT JOIN downline_cte ON downline_cte.placement = root.username
            WHERE
                root.dynamic_compr_settings_id = ?
                AND NOT EXISTS (
                    SELECT 1
                    FROM dynamic_compressions next_stage
                    WHERE next_stage.dynamic_compr_settings_id = ?
                    AND next_stage.username = root.username
                )
            GROUP BY
                root.username
            HAVING
                COUNT(downline_cte.id) >= ?
            LIMIT ? OFFSET ?
        ", [
            $currentStage,
            $currentStage,
            $maxLevel,
            $currentStage,
            $nextStage,
            $targetCount,
            $take,
            $offset
        ]);

        return $users;
    }


    public static function getDownlinesByLevelAndStage($username, $stage, $maxLevel, $countOnly=false)
    {
        $query = "
            WITH RECURSIVE downline_cte AS (
                SELECT
                    id, username, placement, dynamic_compr_settings_id, position, 1 AS level
                FROM
                    dynamic_compressions
                WHERE
                    placement = ? AND dynamic_compr_settings_id = ?

                UNION ALL

                SELECT
                    dc.id, dc.username, dc.placement, dc.dynamic_compr_settings_id, dc.position, cte.level + 1
                FROM
                    dynamic_compressions dc
                INNER JOIN downline_cte cte ON dc.placement = cte.username
                WHERE
                    dc.dynamic_compr_settings_id = ?
                    AND cte.level < ?
            )
        ";

        if ($countOnly) {
            $query .= ' SELECT COUNT(*) AS total FROM downline_cte';
            $results = DB::select($query, [$username, $stage, $stage, $maxLevel]);

            return $results[0]->total ?? 0;
        } 
        else {
            $query .= " SELECT `username`, `placement`, `dynamic_compr_settings_id`, `position`, `level`
            FROM downline_cte";

            $results = DB::select($query, [$username, $stage, $stage, $maxLevel]);

            return $results;
        }
    }


}

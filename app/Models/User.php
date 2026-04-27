<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $fillable = [
        "unique_id",
        "ref_id",
        "referral",
        "pos_id",
        "auto_placement",
        "placement",
        "position",
        "plan_id",
        "plan_price",
        "rem_plan_price",
        "board_id",
        "last_board_bonus",
        "bonus_taken",
        "stockiest",
        "stockiest_code",
        "stockiest_user_id",
        "position",
        "firstname",
        "lastname",
        "username",
        "password",
        "email",
        "country_code",
        "mobile",
        "telegram_username",
        "balance",
        "commission_wallet",
        "bv_amount",
        "image",
        "address",
        'status',
        'ev',
        'sv',
        'ts',
        'tv',
        'updated_'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public static function downlinesByPlacement($username, $take = 100, $offset = 0)
    {
        $results = DB::select('
            WITH RECURSIVE cte (id, username, placement, referral, position, auto_placement, image) as (
                SELECT     id, username, placement, referral, position, auto_placement, image
                FROM       users
                WHERE      placement = "' . $username . '"
                UNION ALL
                SELECT     u.id, u.username, u.placement, u.referral, u.position, u.auto_placement, u.image
                FROM       users u
                INNER JOIN cte ON u.placement = cte.username
            )
            SELECT * From cte
            LIMIT ' . $take . '
            OFFSET ' . $offset . '
        ');

        return $results;
    }

    public static function downlinesByPlacementCnt($username)
    {
        $results = DB::select('
            WITH RECURSIVE cte (id, username) as (
                SELECT     id, username
                FROM       users
                WHERE      placement = "' . $username . '"
                UNION ALL
                SELECT     u.id, u.username
                FROM       users u
                INNER JOIN cte ON u.placement = cte.username
            )
            SELECT COUNT(*) AS total From cte
        ');

        return $results[0]->total;
    }

    public static function userDownlinersPlacement($userName, $level = 1, $limit = 1)
    {
        $recruiters = [$userName];
        for ($i = 1; $i <= $level; $i++) {
            $perPage = ($i == $level) ? $limit : 14;
            $downlines = self::userGeneologyOptimised($recruiters, $perPage);
            $recruiters = $downlines['user'];
        }

        return $downlines;
    }

    private static function userGeneologyOptimised(array $recruiters = [], $perPage = 14)
    {
        $downlines['user'] = User::select('username')
                                ->whereIn('placement', $recruiters)
                                ->orderBy('id', 'DESC')
                                ->take($perPage)
                                ->pluck('username')
                                ->toArray();

        return $downlines;
    }
    
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'address'           => 'object',
        'ver_code_send_at'  => 'datetime',
    ];

    public function loginLogs()
    {
        return $this->hasMany(UserLogin::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class)->orderBy('id', 'desc');
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class)->where('status', '!=', 0);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class)->where('status', '!=', 0);
    }

    public function userExtra()
    {
        return $this->hasOne(UserExtra::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function referrer()
    {
        return $this->belongsTo(self::class, 'ref_id');
    }

    public function positioner()
    {
        return $this->belongsTo(self::class, 'pos_id');
    }

    public function board()
    {
        return $this->belongsTo(Board::class, 'board_id');
    }

    public function commissions()
    {
        return $this->hasMany(CommissionLog::class);
    }

    // SCOPES

    public function getFullnameAttribute()
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    public function scopeActive()
    {
        return $this->where('status', 1);
    }

    public function scopeBanned()
    {
        return $this->where('status', 0);
    }

    public function scopeEmailUnverified()
    {
        return $this->where('ev', 0);
    }

    public function scopeSmsUnverified()
    {
        return $this->where('sv', 0);
    }
    public function scopeEmailVerified()
    {
        return $this->where('ev', 1);
    }

    public function scopeSmsVerified()
    {
        return $this->where('sv', 1);
    }

    public static function uplinesByPlacementCnt($pos_id)
    {
        $user = User::select('pos_id')->where('id', $pos_id)->first();
        if (!$user) return null;
        $res = DB::select('
            WITH RECURSIVE cte (id, username, pos_id) as (
                SELECT     id, username, pos_id
                FROM       users
                WHERE      username = "' . $user->pos_id . '"
                UNION ALL
                SELECT     u.id, u.username, u.pos_id
                FROM       users u
                INNER JOIN cte ON u.username = cte.pos_id
            )
            SELECT COUNT(*) AS total From cte
        ');

        return $res[0]->total;
    }

    // public static function uplinesByPlacement($pos_id, $take = 100, $offset = 0)
    // {
    //     $user = User::select('placement')->where('id', $pos_id)->first();
    //     if (!$user) return null;
    //     $res = DB::select('
    //         WITH RECURSIVE cte (id, username, ref_id, pos_id) as (
    //             SELECT     id, username, ref_id, pos_id
    //             FROM       users
    //             WHERE      id = "' . $user->pos_id . '"
    //             UNION ALL
    //             SELECT     u.id, u.username, u.ref_id, u.pos_id
    //             FROM       users u
    //             INNER JOIN cte ON u.id = cte.pos_id
    //         )
    //         SELECT * FROM cte
    //         LIMIT ' . $take . '
    //         OFFSET ' . $offset . '
    //     ');
    //     return $res;
    // }
    
    public static function uplinesByPlacement($username, $take = 100, $offset = 0)
    {
        $user = User::select('placement')->where('username', $username)->first();
        if (!$user) return null;
        $res = DB::select('
            WITH RECURSIVE cte (id, username, referral, placement, position, auto_placement) as (
                SELECT     id, username, referral, placement, position, auto_placement
                FROM       users
                WHERE      username = "' . $user->placement . '"
                UNION ALL
                SELECT     u.id, u.username, u.referral, u.placement, u.position, u.auto_placement
                FROM       users u
                INNER JOIN cte ON u.username = cte.placement
            )
            SELECT * FROM cte
            LIMIT ' . $take . '
            OFFSET ' . $offset . '
        ');

        return $res;
    }

    
    public static function uplines($username, $take = 100, $offset = 0)
    {
        $user = User::select('referral')->where('username', $username)->first();
        if (!$user || !$user->referral) return [];
        $res = DB::select('
            WITH RECURSIVE cte (`id`, `username`, `referral`, `commission_wallet`) as (
                SELECT     id, username, referral, commission_wallet
                FROM       users
                WHERE      username = "' . $user->referral . '"
                UNION ALL
                SELECT     u.id, u.username, u.referral, u.commission_wallet
                FROM       users u
                INNER JOIN cte ON u.username = cte.referral
            )
            SELECT * FROM cte
            LIMIT ' . $take . '
            OFFSET ' . $offset . '
        ');
        return $res;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BinaryPointHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'actor_id',
        'before_left_bv',
        'before_right_bv',
        'left_bv',
        'right_bv',

        'before_plan_left_team_bv',
        'before_plan_right_team_bv',
        'plan_left_team_bv',
        'plan_right_team_bv',

        'before_left_team_pv',
        'before_right_team_pv',       

        'before_left_team_pv',
        'before_right_team_pv',
        'left_team_pv',
        'right_team_pv',

        'before_left_pv',
        'before_right_pv',       
        'left_pv',
        'right_pv',
        
        'remark',
    ];
}

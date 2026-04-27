<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'board_id',
        'bonus_level',
        'amount',
        'charge',
        'post_balance',
        'trx_type',
        'trx',
        'remark',
        'details',
        'matrix_stage_id',
        'matrix_type',
        'payer_id',
        'matrix_stage_level'
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function payer()
    {
        return $this->belongsTo(User::class,'payer_id');
    }

}

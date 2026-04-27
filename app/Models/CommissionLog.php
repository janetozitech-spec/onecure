<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionLog extends Model
{
    protected $fillable = [
        'user_id',
        'from_user_id',
        'amount',
        'post_balance',
        'trx',
        'title',
        'remark',
        'details',
    ];

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

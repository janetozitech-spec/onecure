<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BinaryJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'bv',
        'actual_bv',
        'order_type',
        'stop_at',
        'actor'
    ];
}

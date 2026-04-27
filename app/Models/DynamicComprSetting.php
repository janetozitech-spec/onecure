<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DynamicComprSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_slug',
        'matrix',
        'member_count',
        'bonus_per_member',
        'bonus_per_stage',
        'level_bonus'
    ];
}

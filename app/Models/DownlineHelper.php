<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DownlineHelper extends Model
{
    use HasFactory;

    protected $fillable = [
        'username',
        'current_stage',
        'downline_counts'
    ];

    static function customUpdate($username, $stage)
    {
        $row = DownlineHelper::where('username', $username)->first();
        if ($row) {
            if($row->current_stage == $stage){
                $row->downline_counts++;
                $row->save();
                
                return;
            }
            else{
                $row->delete();
            }
        }

        return DownlineHelper::create([
            'username' => $username,
            'current_stage' => $stage,
            'downline_counts' => 1,
        ]);
    }
}

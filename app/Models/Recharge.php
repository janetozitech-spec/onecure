<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recharge extends Model {

    public function user() {
        return $this->belongsTo(User::class, 'used_by', 'id');
    }

    public function scopeUsed($query) {
        return $query->where('status', 1)->where('used_by', '>', 0);
    }

    public function scopeUnused($query) {
        return $query->where('used_by', 0)->where('status', 0);
    }
}

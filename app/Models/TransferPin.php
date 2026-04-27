<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferPin extends Model {
    use HasFactory;

    public function sender() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function receiver() {
        return $this->belongsTo(User::class, 'receiver_id');
    }
    public function recharge() {
        return $this->belongsTo(Recharge::class, 'pin_id');
    }
}

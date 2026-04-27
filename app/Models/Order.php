<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

	public function scopePending($query)
	{
		return $query->where('status', 0);
	}

	public function scopeRejected($query)
	{
		return $query->where('status', 9);
	}

	public function scopeCompleted($query)
	{
		return $query->where('status', 1);
	}

	public function orderby()
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function product()
	{
		return $this->belongsTo(Product::class);
	}

	public function soldby()
	{
		return $this->belongsTo(User::class, 'stockiest_id');
	}
}

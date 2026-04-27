<?php

namespace App\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
	use Searchable;


	protected $casts = ['permissions' => 'array'];

	public function scopeActive($query)
	{
		return $query->where('status', 1);
	}
	public function staffs()
	{
		return $this->hasMany(Admin::class);
	}

	public function statusBadge(): Attribute
	{
		return new Attribute(
			get: fn () => $this->badgeData(),
		);
	}

	public function badgeData()
	{
		$html = '';
		if ($this->status) {
			$html = '<span><span class="badge badge--success">' . trans('Enable') . '</span>';
		} else {
			$html = '<span class="badge badge--danger">' . trans('Disabled') . '</span>';
		}
		return $html;
	}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Board extends Model
{


    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'bonus' => 'array',
    ];

    public function statusBadge(): Attribute
    {
        return new Attribute(
            function () {
                $html = '';
                if ($this->status) {
                    $html = '<span class="badge badge--success">' . trans('Active') . '</span>';
                } else {
                    $html = '<span class="badge badge--danger">' . trans('Inactive') . '</span>';
                }
                return $html;
            }
        );
    }
}

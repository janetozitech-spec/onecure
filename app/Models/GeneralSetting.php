<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{

    protected $fillable = [
        "sitename",
        "cur_text",
        "cur_sym",
        "email_from",
        "email_template",
        "sms_from",
        "sms_body",
        "telegram_body",
        "base_color",
        "secondary_color",
        "mail_config",
        "sms_config",
        "infobip",
        "message_bird",
        "nexmo",
        "sms_broadcast",
        "twilio",
        "text_magic",
        "body",
        "name",
        "sms_from",
        "message",
        "toSSID",
        "telegram_config",
        "name",
        "bot_token",
        "ev",
        "direct_referral",
        "en",
        "sv",
        "sn",
        "tn",
        "force_ssl",
        "secure_password",
        "agree",
        "registration",
        "active_template",
        "sys_version",
        "type",
        "message",
        "body",
        "notice",
        "version",
        "number",
        "url",
        "details",
        "execute",
        "bal_trans_fixed_charge",
        "bal_trans_per_charge",
        "bv_price",
        "total_bv",
        "max_bv",
        "direct_buyer",
        "upline_commission",
        "binary_bonus_perc",
        "binary_min_point",
        "binary_depth",
        "flush_caping",
        "unilevel_depth",
        "second_upliner",
        "cary_flash",
        "matching_bonus_time",
        "matching_when",
        "last_paid",
        "last_cron",
        "user_prefix",
    ];
    
    protected $casts = [
        'mail_config' => 'object',
        'sms_config' => 'object',
        'telegram_config' => 'object',
        'sys_version'=>'object'
    ];

    public function scopeSitename($query, $pageTitle)
    {
        $pageTitle = empty($pageTitle) ? '' : ' - ' . $pageTitle;
        return $this->sitename . $pageTitle;
    }

    protected static function boot()
    {
        parent::boot();
        static::saved(function(){
            \Cache::forget('GeneralSetting');
        });
    }
}

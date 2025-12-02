<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiSetting extends Model
{
    use HasFactory;

    protected $table = 'ai_settings';

    protected $fillable = [
        'user_id',
        'auto_reply_enabled',
        'rent_reminders_enabled',
        'payment_followups_enabled',
        'maintenance_auto_response',
        'reminder_days_before',
        'preferred_reminder_time',
    ];

    protected $casts = [
        'auto_reply_enabled'        => 'boolean',
        'rent_reminders_enabled'    => 'boolean',
        'payment_followups_enabled' => 'boolean',
        'maintenance_auto_response' => 'boolean',
        'reminder_days_before'      => 'integer',
        'preferred_reminder_time'   => 'datetime:H:i',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

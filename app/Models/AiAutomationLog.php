<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiAutomationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'automation_type',   // rent_reminder, payment_followup, maintenance_response, general_inquiry
        'user_id',           // recipient
        'triggered_by',      // landlord / system
        'input_data',
        'ai_response',
        'status',            // pending, completed, failed
        'executed_at',
    ];

    protected $casts = [
        'executed_at' => 'datetime',
    ];

    public function user()
    {
        // recipient
        return $this->belongsTo(User::class, 'user_id');
    }

    public function triggeredBy()
    {
        // who triggered the automation
        return $this->belongsTo(User::class, 'triggered_by');
    }
}

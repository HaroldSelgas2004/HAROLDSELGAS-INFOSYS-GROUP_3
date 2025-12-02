<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'amount',
        'month_year',
        'due_date',
        'paid_date',
        'status',          // Paid, Pending, Overdue
        'payment_method',
        'transaction_id',
        'receipt_url',     // legacy / optional
        'notes',
        'receipt_path',    // stored file path (public disk)
    ];

    protected $casts = [
        'due_date'  => 'datetime',
        'paid_date' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    // scopes
    public function scopeForTenant($query, int $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'Paid');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'Overdue');
    }

    /**
     * Accessor so Blade can use $payment->receipt_url
     * consistently even if underlying column is "receipt_path".
     */
    public function getReceiptUrlAttribute(): ?string
    {
        if (!$this->receipt_path) {
            return null;
        }

        return asset('storage/' . ltrim($this->receipt_path, '/'));
    }

    /**
     * Optional convenience accessor for description.
     * Landlord table will still compose description with month_year,
     * but this is handy if you ever need it.
     */
    public function getDescriptionAttribute(): string
    {
        $base = 'Rent Payment';
        return $this->month_year ? $base . ' - ' . $this->month_year : $base;
    }
}

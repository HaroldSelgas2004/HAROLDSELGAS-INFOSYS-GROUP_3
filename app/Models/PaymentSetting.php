<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class PaymentSetting extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * (Optional: only needed if your table name is NOT "payment_settings")
     */
    // protected $table = 'payment_settings';

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'landlord_id',
        'gcash_number',
        'gcash_qr_path',
        'maya_number',
        'maya_qr_path',
    ];

    /**
     * Casts.
     */
    protected $casts = [
        'landlord_id' => 'integer',
    ];

    /**
     * Relationship: this payment setting belongs to a landlord (User with role = landlord).
     */
    public function landlord()
    {
        // landlord_id references users.id
        return $this->belongsTo(User::class, 'landlord_id');
    }

    /**
     * Convenience accessor: full URL to GCash QR image.
     *
     * Usage in Blade:
     *   optional($paymentSettings)->gcash_qr_url
     */
    public function getGcashQrUrlAttribute(): ?string
    {
        if (!$this->gcash_qr_path) {
            return null;
        }

        return asset('storage/' . ltrim($this->gcash_qr_path, '/'));
    }

    /**
     * Convenience accessor: full URL to Maya QR image.
     *
     * Usage in Blade:
     *   optional($paymentSettings)->maya_qr_url
     */
    public function getMayaQrUrlAttribute(): ?string
    {
        if (!$this->maya_qr_path) {
            return null;
        }

        return asset('storage/' . ltrim($this->maya_qr_path, '/'));
    }
}

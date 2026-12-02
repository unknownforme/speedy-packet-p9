<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Package extends Model
{
    protected $fillable = [
        'tracking_number',
        'company_name',
        'sender_id',
        'sender_email',
        'receiver_id',
        'receiver_email',
        'receiver_street',
        'receiver_city',
        'receiver_house_number',
        'receiver_house_number_suffix',
        'shipping_method_id',
        'weight_grams',
        'length_cm',
        'width_cm',
        'height_cm',
        'shipping_cost_cents',
        'current_status',
        'destination_province',
        'destination_street',
        'house_number',
        'house_number_suffix',
        'assigned_to_user_id'
    ];

    protected $casts = [
        'tracking_number' => 'integer',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(PackageStatusHistory::class);
    }

    public function packageReturn(): HasOne
    {
        return $this->hasOne(PackageReturn::class);
    }

    /**
     * Determine the package type based on weight.
     */
    public function getPackageTypeAttribute(): string
    {
        if ($this->weight_grams > 2000 || $this->length_cm > 50 || $this->width_cm > 50 || $this->height_cm > 50) {
            return 'Large';
        } elseif ($this->weight_grams > 500 || $this->length_cm > 30 || $this->width_cm > 30 || $this->height_cm > 30) {
            return 'Medium';
        } else {
            return 'Small';
        }
    }

    /**
     * Returns the QR code URL for the tracking number.
     */
    public function getQrCodeUrlAttribute(): string
    {
        return "/qr-code/{$this->tracking_number}";
    }
}

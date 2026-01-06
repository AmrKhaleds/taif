<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'payment_method',
        'country_pricing_id',
        'governorate',
        'address',
        'service_id',
        'total_amount'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function countryPricing()
    {
        return $this->belongsTo(CountryPricing::class);
    }

    public function getPaymentMethodNameAttribute()
    {
        return $this->payment_method === 'cod' ? 'الدفع عند الاستلام' : 'الدفع كليك';
    }
}

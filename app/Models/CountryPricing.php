<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryPricing extends Model
{
    protected $fillable = [
        'country_name',
        'country_code',
        'price'
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public static function getCountryByCode($code)
    {
        return self::where('country_code', $code)->first();
    }
}

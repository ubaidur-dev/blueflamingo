<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'user_id',
        'vendor_id',
        'name',
        'email',
        'customer_name',
        'customer_email',
        'billing_city',
        'billing_state',
        'billing_postal_code',
        'billing_country',
        'order_number',
        'subtotal',
        'shipping_cost',
        'tax_amount',
        'total_amount',
        'country_id',
        'state_id',
        'city_id',
        'status',
        'payment_method',
        'payment_id',
        'address',
        'phone'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}

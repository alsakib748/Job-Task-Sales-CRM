<?php

namespace App\Models;

use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Model;

class CustomerPurchaseHistory extends Model
{
    protected $fillable = [
        'customer_id',
        'sale_id',
        'purchase_date',
        'amount',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'amount' => 'decimal:2',
    ];


    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }


    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}

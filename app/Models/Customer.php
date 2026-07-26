<?php

namespace App\Models;

use App\Models\CustomerAssignment;
use App\Models\CustomerPurchaseHistory;
use App\Models\Promotion;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{

    use HasFactory;

    protected $fillable = [
        'customer_code',
        'name',
        'email',
        'phone',
        'address',
        'birth_date',
        'purchase_count',
        'last_purchase_at',
        'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'last_purchase_at' => 'datetime',
    ];


    public function sales()
    {
        return $this->hasMany(Sale::class);
    }


    public function customerAssignment()
    {
        return $this->hasOne(CustomerAssignment::class);
    }


    public function customerPurchaseHistories()
    {
        return $this->hasMany(CustomerPurchaseHistory::class);
    }


    public function promotions()
    {
        return $this->belongsToMany(Promotion::class, 'promotion_customer')
            ->withPivot('sent_at')
            ->withTimestamps();
    }

}

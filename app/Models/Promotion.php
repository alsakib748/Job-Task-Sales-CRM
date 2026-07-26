<?php

namespace App\Models;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'title',
        'message',
        'type',
        'status',
    ];

    /**
     * Get all customers associated with the promotion.
     */
    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'promotion_customer')
            ->withPivot('sent_at')
            ->withTimestamps();
    }
}

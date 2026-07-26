<?php

namespace App\Models;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Model;

class KpiLog extends Model
{
    protected $fillable = [
        'employee_id',
        'customer_id',
        'sale_id',
        'points',
        'remarks',
    ];


    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }


    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }


    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
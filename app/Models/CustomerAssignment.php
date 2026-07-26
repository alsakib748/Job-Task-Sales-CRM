<?php

namespace App\Models;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CustomerAssignment extends Model
{
    protected $fillable = [
        'customer_id',
        'employee_id',
        'assigned_by',
        'assigned_at',
        'status',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
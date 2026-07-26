<?php

namespace App\Models;

use App\Models\Branch;
use App\Models\CustomerAssignment;
use App\Models\KpiLog;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{

    use HasFactory;

    protected $fillable = [
        'user_id',
        'branch_id',
        'employee_code',
        'phone',
        'address',
        'designation',
        'joining_date',
        'status',
    ];

    protected $casts = [
        'joining_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function customerAssignments()
    {
        return $this->hasMany(CustomerAssignment::class);
    }

    public function kpiLogs()
    {
        return $this->hasMany(KpiLog::class);
    }

}
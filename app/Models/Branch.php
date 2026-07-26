<?php

namespace App\Models;

use App\Models\BranchInventory;
use App\Models\Employee;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{

    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'phone',
        'email',
        'address',
        'status',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function branchInventories()
    {
        return $this->hasMany(BranchInventory::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

}

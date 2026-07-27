<?php

namespace App\Models;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\SaleItem;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'invoice_no',
        'customer_id',
        'employee_id',
        'branch_id',
        'subtotal',
        'discount',
        'tax',
        'grand_total',
        'payment_status',
        'payment_method',
        'sale_date',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'sale_date' => 'date',
    ];


    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }


    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }


    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }


    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }


    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }


    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
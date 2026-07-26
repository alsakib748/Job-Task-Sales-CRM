<?php

namespace App\Models;

use App\Models\BranchInventory;
use App\Models\SaleItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'description',
        'barcode',
        'price',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];


    public function branchInventories()
    {
        return $this->hasMany(BranchInventory::class);
    }


    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
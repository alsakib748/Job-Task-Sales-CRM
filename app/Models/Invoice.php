<?php

namespace App\Models;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'sale_id',
        'invoice_no',
        'file_path',
        'emailed_at',
    ];

    protected $casts = [
        'emailed_at' => 'datetime',
    ];


    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}

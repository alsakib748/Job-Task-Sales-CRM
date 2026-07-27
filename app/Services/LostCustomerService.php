<?php

namespace App\Services;

use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LostCustomerService
{
    public function __construct(protected Customer $customer)
    {
    }

    public function getLostCustomers(): Collection
    {
        $cutoff = Carbon::now()->subDays(90);
        return $this->customer
            ->where('status', '!=', 'lost')
            ->where(function ($query) use ($cutoff) {
                $query->whereNull('last_purchase_at')
                    ->orWhere('last_purchase_at', '<', $cutoff);
            })
            ->get();
    }


    public function markAsLost(array $ids): int
    {
        return $this->customer->whereIn('id', $ids)->update(['status' => 'lost']);
    }
}

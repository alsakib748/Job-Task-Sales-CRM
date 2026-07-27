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

    /**
     * Get customers who haven't purchased in a given number of days.
     */
    public function getInactiveForDays(int $days = 90): Collection
    {
        $cutoff = Carbon::now()->subDays($days);

        return $this->customer
            ->where('status', '!=', 'lost') // can include 'active' & 'inactive'
            ->where(function ($query) use ($cutoff) {
                $query->whereNull('last_purchase_at')
                    ->orWhere('last_purchase_at', '<', $cutoff);
            })
            ->get();
    }

    /**
     * Mark customers as lost if they haven't purchased for over a year.
     */
    public function markAsLost(): int
    {
        $cutoff = Carbon::now()->subYear();

        return $this->customer
            ->where('status', '!=', 'lost')
            ->where(function ($query) use ($cutoff) {
                $query->whereNull('last_purchase_at')
                    ->orWhere('last_purchase_at', '<', $cutoff);
            })
            ->update(['status' => 'lost']);
    }

    /**
     * Attempt to re-engage lost customers (e.g., send promotion).
     */
    public function reEngage(Collection $customers): void
    {
        // Example: Assign to a specific employee or send campaign
        // Integrate with PromotionService later
    }
}
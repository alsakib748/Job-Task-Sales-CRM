<?php

namespace App\Services;

use App\Models\Promotion;
use App\Models\Customer;
use Illuminate\Support\Facades\Mail;
use App\Mail\PromotionMail;

class PromotionService
{
    /**
     * Create a promotion and send emails to selected customers.
     */
    public function sendPromotion(array $data): Promotion
    {
        $promotion = Promotion::create([
            'title' => $data['title'],
            'message' => $data['message'],
            'type' => $data['type'] ?? 'email',
            'status' => 'active',
        ]);

        $customers = Customer::whereIn('id', $data['customer_ids'])->get();

        foreach ($customers as $customer) {
            // Send email (Mailtrap catches it)
            Mail::to($customer->email)->send(new PromotionMail($customer, $data['message']));

            // Attach customer to promotion with sent_at
            $promotion->customers()->attach($customer->id, ['sent_at' => now()]);
        }

        return $promotion;
    }

    /**
     * Get all promotions with customer count.
     */
    public function getAll()
    {
        return Promotion::withCount('customers')->latest()->get();
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\Promotion\SendPromotionRequest;
use App\Services\LostCustomerService;
use App\Services\PromotionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function __construct(
        protected PromotionService $promotionService,
        protected LostCustomerService $lostCustomerService
    ) {
    }

    /**
     * List all promotions.
     */
    public function index()
    {
        $promotions = $this->promotionService->getAll();
        return view('admin.promotion.index', compact('promotions'));
    }

    /**
     * Show form to send promotion to lost customers.
     */
    public function create()
    {
        $lostCustomers = $this->lostCustomerService->getLostCustomers();
        return view('admin.promotion.create', compact('lostCustomers'));
    }

    /**
     * Send the promotion.
     */
    public function store(SendPromotionRequest $request): RedirectResponse
    {
        $this->promotionService->sendPromotion($request->validated());

        return redirect()->route('promotion.index')
            ->with('success', 'Promotion sent successfully.');
    }
}
<?php

namespace App\Traits;

use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Request;

trait HandleException
{
    public function handleOrderStatusException()
    {
        if (Request::is('api/*')) {
            throw new HttpResponseException(response()->json([
                'message' => __('not_allow'),
            ], 400));
        }

        throw ValidationException::withMessages([
            'state' => [__('not_allow')],
        ]);
    }

    public function handleNotEnoughMoneyException($currentBalance, $requiredAmount)
    {
        $shortfallAmount = $requiredAmount - $currentBalance;
        $requiredAmount = format_price($requiredAmount);
        $currentBalance = format_price($currentBalance);
        $shortfallAmount = format_price($shortfallAmount);
        if (Request::is('api/*')) {
            throw new HttpResponseException(response()->json([
                'message' => __('total_amount_is') . " {$requiredAmount}. " . __('current_balance_is') . " {$currentBalance}. " . __('deposit_please') . " {$shortfallAmount} " . __('to_process_order'),
            ], 400));
        }

        throw ValidationException::withMessages([
            'state' => [__('total_amount_is') . " {$requiredAmount}. " . __('current_balance_is') . " {$currentBalance}. " . __('deposit_please') . " {$shortfallAmount} " . __('to_process_order')],
        ]);
    }

    public function handleTransactionStatusException()
    {
        if (Request::is('api/*')) {
            throw new HttpResponseException(response()->json([
                'message' => __('not_allow'),
            ], 400));
        }

        throw ValidationException::withMessages([
            'state' => [__('not_allow')],
        ]);
    }

    public function handleNoEmployeeException()
    {
        if (Request::is('api/*')) {
            throw new HttpResponseException(response()->json([
                'message' => __('no_employee'),
            ], 400));
        }

        throw ValidationException::withMessages([
            'state' => [__('no_employee')],
        ]);
    }
}

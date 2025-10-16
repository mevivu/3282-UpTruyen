<?php

namespace App\States\OrderFood;

interface OrderFoodState
{
    public function waiting_for_restaurant_confirmation();
    public function confirm_by_restaurant();
    public function preparing_by_restaurant();
    public function ready_for_delivery();
    public function delivered_by_restaurant();
    public function cancel_by_restaurant();
}

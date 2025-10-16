<?php

namespace App\States\Order;

interface OrderState
{
    public function no_status();
    public function pending();
    public function order_confirmed();
    public function on_the_way();
    public function arrived();
    public function processing();
    public function completed();
    public function cancelled();
    public function price_inquiry();
    public function waiting_for_staff();
    public function delivery_arrived();
}

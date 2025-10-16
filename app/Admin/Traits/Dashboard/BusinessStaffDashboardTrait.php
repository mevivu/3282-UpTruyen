<?php

namespace App\Admin\Traits\Dashboard;

use App\Enums\Order\OrderStatus;
use App\Models\Customer;
use App\Models\Order;
use Carbon\Carbon;

trait BusinessStaffDashboardTrait
{
    protected function handleBusinessStaffDashboard($admin, array $data)
    {
        if ($admin->roles->contains('name', 'businessStaff')) {
            $adminId = auth('admin')->id();

            $fromDate = request('from_date') ? Carbon::parse(request('from_date'))->startOfDay() : null;
            $toDate = request('to_date') ? Carbon::parse(request('to_date'))->endOfDay() : Carbon::now()->endOfDay();

            $newCustomersQuery = Customer::where('admin_id', $adminId);
            if ($fromDate) {
                $newCustomersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $newCustomersQuery->where('created_at', '<=', $toDate);
            }
            $newCustomersCount = $newCustomersQuery->count();

            $pendingOrdersQuery = Order::where('admin_id', $adminId)->where('status', 'pending');
            if ($fromDate) {
                $pendingOrdersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $pendingOrdersQuery->where('created_at', '<=', $toDate);
            }
            $pendingOrdersCount = $pendingOrdersQuery->count();

            $approvedOrdersQuery = Order::where('admin_id', $adminId)->where('status', OrderStatus::Processing->value);
            if ($fromDate) {
                $approvedOrdersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $approvedOrdersQuery->where('created_at', '<=', $toDate);
            }
            $approvedOrdersCount = $approvedOrdersQuery->count();

            $rejectedOrdersQuery = Order::where('admin_id', $adminId)->where('status', OrderStatus::Rejected->value);
            if ($fromDate) {
                $rejectedOrdersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $rejectedOrdersQuery->where('created_at', '<=', $toDate);
            }
            $rejectedOrdersCount = $rejectedOrdersQuery->count();

            $completedOrdersQuery = Order::where('admin_id', $adminId)->where('status', OrderStatus::Completed->value);
            if ($fromDate) {
                $completedOrdersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $completedOrdersQuery->where('created_at', '<=', $toDate);
            }
            $completedOrdersCount = $completedOrdersQuery->count();

            $totalCommissionQuery = Order::where('admin_id', $adminId)->whereIn('status', [OrderStatus::Completed->value, OrderStatus::Processing->value]);
            if ($fromDate) {
                $totalCommissionQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $totalCommissionQuery->where('created_at', '<=', $toDate);
            }
            $totalCommissionAmount = $totalCommissionQuery->sum('commission');

            $unpaidCommissionQuery = Order::where('admin_id', $adminId)->whereIn('status', [OrderStatus::Pending->value]);
            if ($fromDate) {
                $unpaidCommissionQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $unpaidCommissionQuery->where('created_at', '<=', $toDate);
            }
            $unpaidCommissionAmount = $unpaidCommissionQuery->sum('commission');

            $paidCommissionQuery = Order::where('admin_id', $adminId)->whereIn('status', [OrderStatus::Completed->value, OrderStatus::Processing->value]);
            if ($fromDate) {
                $paidCommissionQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $paidCommissionQuery->where('created_at', '<=', $toDate);
            }
            $paidCommissionCount = $paidCommissionQuery->count();

            $unpaidCommissionQuery = Order::where('admin_id', $adminId)->whereIn('status', [OrderStatus::Rejected->value, OrderStatus::Pending->value]);
            if ($fromDate) {
                $unpaidCommissionQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $unpaidCommissionQuery->where('created_at', '<=', $toDate);
            }
            $unpaidCommissionCount = $unpaidCommissionQuery->count();

            $ordersQuery = Order::where('admin_id', $adminId);
            if ($fromDate) {
                $ordersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $ordersQuery->where('created_at', '<=', $toDate);
            }
            $orders = $ordersQuery->get();

            $data = [
                'newCustomersCount' => $newCustomersCount,
                'totalCommissionAmount' => $totalCommissionAmount,
                'unpaidCommissionAmount' => $unpaidCommissionAmount,
                'orderStatusCount' => [$approvedOrdersCount, $completedOrdersCount, $rejectedOrdersCount, $pendingOrdersCount],
                'commissionCount' => [$paidCommissionCount, $unpaidCommissionCount],
                'fromDate' => $fromDate,
                'toDate' => $toDate,
                'orders' => $orders,
                'notAsignOrderTask' => isset($data['notAsignOrderTask']) ? $data['notAsignOrderTask'] : [],
            ];


            return view($this->view['businessStaff'], compact('data'));
        }

        return null;
    }
}

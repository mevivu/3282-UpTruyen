<?php

namespace App\Enums\Role;


use App\Admin\Support\Enum;

enum Role: string
{
    use Enum;

    case Customer = "customer";

    case SupperAdmin = "superAdmin";

    case BusinessAdmin = "businessAdmin";
    case BusinessManager = "businessManager";
    case BusinessStaff = "businessStaff";
    case Production = "production";
    case Warehouse = "warehouse";
    case RAndD = "rnd";
    case Accounting = "accounting";
    
    case Hotel = "hotel";
    case Store = "store";
    case Restaurant = "restaurant";
    case Driver = "driver";
    case RestaurantEmployee = "restaurantEmployee";

    public function badge(): string
    {
        return match ($this) {
            Role::Customer => 'bg-green-lt',

            Role::SupperAdmin => 'bg-pink-lt',

            Role::BusinessAdmin => 'bg-cyan-lt',
            Role::BusinessStaff => 'bg-gray-lt',
            Role::BusinessManager => 'bg-red-lt',
            Role::Production => 'bg-yellow-lt',
            Role::Warehouse => 'bg-violet-lt',
            Role::RAndD => 'bg-blue-lt',
            Role::Accounting => 'bg-orange-lt',

            Role::Driver => 'bg-red-lt',
            Role::Hotel => 'bg-blue-lt',
            Role::Store => 'bg-orange-lt',
            Role::Restaurant => 'bg-yellow-lt',
            Role::RestaurantEmployee => 'bg-yellow-lt'
        };
    }
}

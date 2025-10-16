<?php

namespace App\Enums\Employee;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;


final class EmployeeType extends Enum implements LocalizedEnum
{
    const Sale = "sale";
    const Business = "business";
    const Production = "production";
    const Warehouse = "warehouse";
    const RAndD = "r_and_d";
    const Accounting = "accounting";

}

<?php

namespace App\Admin\View\Components;

use Illuminate\View\Component;
use App\Models\Employee;
use App\Enums\Employee\EmployeeGender;

class EmployeeSearch extends Component
{

    public $name;
    public $value;
    public $businessID;
    public $businessService;
    public $required;
    public $employeeInfo;


    public function __construct($name = '', $value = null, $businessID = null, $businessService = null, $required = null)
    {
        $this->name = $name;
        $this->value = $value;
        $this->businessID = $businessID;
        $this->businessService = $businessService;
        $this->required = $required;

        if ($this->value != null && is_numeric($this->value) && $this->value > 0) {
            $employee = Employee::find($this->value);
            if ($employee != null) {

                $arrNameEmployeeGender = EmployeeGender::asSelectArray();
                switch ($employee->employee_gender) {
                    case 0:
                        $gender_label = $arrNameEmployeeGender[0];
                        break;
                    case 1:
                        $gender_label = $arrNameEmployeeGender[1];
                        break;
                    case 2:
                        $gender_label = $arrNameEmployeeGender[2];
                        break;
                    default:
                        $gender_label = $arrNameEmployeeGender[0];
                        break;
                }

                if ($employee->employee_birthday != null) {
                    $timestampBirthday = strtotime($employee->employee_birthday);
                    $birthday_label = date('d/m/Y', $timestampBirthday);
                } else {
                    $birthday_label = "Chưa có";
                }
                if ($employee->employee_avatar != null) {
                    $avatar_label = asset($employee->employee_avatar);
                } else {
                    $avatar_label = asset('public/admin/assets/images/noavatar.jpg');
                }

                $this->employeeInfo = [
                    'id' => $employee->id,
                    'name' => $employee->fullname,
                    'phone' => $employee->employee_phone,
                    'email' => $employee->employee_email,
                    'address' => $employee->employee_address,
                    'gender' => $gender_label,
                    'birthday' => $birthday_label,
                    'avatar' => $avatar_label
                ];
                $this->employeeInfo = [
                    'id' => 'Chưa có',
                    'name' => 'Chưa có',
                    'phone' => 'Chưa có',
                    'email' => 'Chưa có',
                    'address' => 'Chưa có',
                    'gender' => 'Chưa có',
                    'birthday' => 'Chưa có',
                    'avatar' => asset('public/admin/assets/images/noavatar.jpg')
                ];
            }
        } else {
            $this->employeeInfo = [
                'id' => 'Chưa có',
                'name' => 'Chưa có',
                'phone' => 'Chưa có',
                'email' => 'Chưa có',
                'address' => 'Chưa có',
                'gender' => 'Chưa có',
                'birthday' => 'Chưa có',
                'avatar' => asset('public/admin/assets/images/noavatar.jpg')
            ];
        }
    }


    public function render()
    {
        return view('components.employee-search');
    }
}

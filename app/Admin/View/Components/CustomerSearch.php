<?php

namespace App\Admin\View\Components;

use Illuminate\View\Component;
use App\Models\Customer;
use App\Enums\Customer\CustomerGender;

class CustomerSearch extends Component
{
    
    public $name;
    public $value;
    public $businessID;
    public $required;
    public $customerInfo;
    
    
    public function __construct($name = '', $value = null, $businessID = null, $required = null)
    {
        //
        $this->name = $name;
        $this->value = $value;
        $this->businessID = $businessID;
        $this->required = $required;

        if( $this->value != null && is_numeric($this->value) && $this->value > 0 ) {
            $customer = Customer::find($this->value);
            if($customer != null ) {

                $arrNameCustomerGender = CustomerGender::asSelectArray();
                switch ($customer->customer_gender) {
                    case 0:
                        $gender_label = $arrNameCustomerGender[0];
                        break;
                    case 1:
                        $gender_label = $arrNameCustomerGender[1];
                        break;
                    case 2:
                        $gender_label = $arrNameCustomerGender[2];
                        break;
                    default:
                        $gender_label = $arrNameCustomerGender[0];
                        break;
                }
                
                if($customer->customer_birthday != null ) {
                    $timestampBirthday = strtotime($customer->customer_birthday);
                    $birthday_label = date('d/m/Y', $timestampBirthday);
                } else {
                    $birthday_label = "Chưa có";
                }

                $this->customerInfo = [
                    'id' => $customer->id,
                    'name' => $customer->customer_lastname.' '.$customer->customer_firstname,
                    'phone' => $customer->customer_phone,
                    'email' => $customer->customer_email,
                    'address' => $customer->customer_address,
                    'gender' => $gender_label,
                    'birthday' => $birthday_label,
                    'avatar' => $customer->customer_avatar
                ];
            } else {
                $this->customerInfo = [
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
            $this->customerInfo = [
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
        return view('components.customer-search');
    }
}
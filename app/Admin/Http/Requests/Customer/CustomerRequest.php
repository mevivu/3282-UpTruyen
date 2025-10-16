<?php

namespace App\Admin\Http\Requests\Customer;

use App\Admin\Http\Requests\BaseRequest;
use App\Enums\Customer\CustomerCategory;
use BenSampo\Enum\Rules\EnumValue;
use App\Enums\Customer\CustomerGender;

class CustomerRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'password' => ['required', 'string', 'confirmed'],
            'admin_id' => ['nullable', 'exists:App\Models\Admin,id'],
            'customer_lastname' => ['required', 'string'],
            'customer_firstname' => ['required', 'string'],
            'customer_phone' => ['nullable', 'unique:App\Models\Customer,customer_phone'],
            'customer_email' => ['nullable', 'email', 'unique:App\Models\Customer,customer_email'],
            'customer_address' => ['nullable', 'string'],
            'customer_birthday' => ['nullable', 'date'],
            'customer_gender' => ['nullable', new EnumValue(CustomerGender::class, false)],
            'customer_category_id' => ['nullable', 'exists:App\Models\CustomerCategory,id'],
            'customer_avatar' => ['nullable', 'string'],
            'province_id' => ['nullable', 'exists:App\Models\Province,id'],
            'ward_id' => ['nullable', 'exists:App\Models\Ward,id'],
            'vehicle_type_id' => ['nullable', 'exists:App\Models\VehicleType,id'],
            'quotation_price' => ['nullable', 'numeric'],
            'is_first_approach' => ['nullable'],
            'is_quotation_sent' => ['nullable'],
            'is_car_viewed' => ['nullable'],
            'note' => ['nullable', 'string'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Customer,id'],

            'password' => ['nullable', 'string', 'confirmed'],

            'admin_id' => ['nullable', 'exists:App\Models\Admin,id'],
            'customer_lastname' => ['required', 'string'],
            'customer_firstname' => ['required', 'string'],
            'customer_phone' => ['nullable', 'unique:App\Models\Customer,customer_phone,' . $this->id],
            'customer_email' => ['nullable', 'email', 'unique:App\Models\Customer,customer_email,' . $this->id],
            'customer_address' => ['nullable', 'string'],
            'customer_birthday' => ['nullable', 'date'],
            'customer_gender' => ['nullable', new EnumValue(CustomerGender::class, false)],
            'customer_category_id' => ['nullable', 'exists:App\Models\CustomerCategory,id'],
            'customer_avatar' => ['nullable', 'string'],
            'province_id' => ['nullable', 'exists:App\Models\Province,id'],
            'ward_id' => ['nullable', 'exists:App\Models\Ward,id'],

            'vehicle_type_id' => ['nullable', 'exists:App\Models\VehicleType,id'],
            'quotation_price' => ['nullable', 'numeric'],
            'is_first_approach' => ['nullable'],
            'is_quotation_sent' => ['nullable'],
            'is_car_viewed' => ['nullable'],
            'note' => ['nullable', 'string'],
            'new_approach_note' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Tên đăng nhập là bắt buộc.',
            'username.string' => 'Tên đăng nhập phải là chuỗi ký tự.',
            'username.unique' => 'Tên đăng nhập đã được sử dụng.',

            'password.required' => 'Mật khẩu là bắt buộc.',
            'password.string' => 'Mật khẩu phải là chuỗi ký tự.',

            'customer_lastname.required' => 'Họ khách hàng là bắt buộc.',
            'customer_lastname.string' => 'Họ khách hàng phải là chuỗi ký tự.',

            'customer_firstname.required' => 'Tên khách hàng là bắt buộc.',
            'customer_firstname.string' => 'Tên khách hàng phải là chuỗi ký tự.',

            'customer_phone.regex' => 'Số điện thoại không đúng định dạng.',
            'customer_phone.unique' => 'Số điện thoại đã được sử dụng.',

            'customer_email.email' => 'Email không đúng định dạng.',
            'customer_email.unique' => 'Email đã được sử dụng.',

            'customer_address.string' => 'Địa chỉ phải là chuỗi ký tự.',

            'customer_birthday.date' => 'Ngày sinh không hợp lệ.',

            'customer_gender.enum_value' => 'Giới tính không hợp lệ.',

            'customer_avatar.string' => 'Ảnh đại diện không hợp lệ.',

            'customer_category_id.exists' => 'Loại khách hàng không tồn tại.',

            'province_id.exists' => 'Tỉnh/Thành phố không tồn tại.',
            'ward_id.exists' => 'Phường/Xã không tồn tại.',

            'id.required' => 'ID khách hàng là bắt buộc.',
            'id.exists' => 'Khách hàng không tồn tại.',

            'vehicle_type_id.exists' => 'Loại xe không tồn tại.',
            'quotation_price.numeric' => 'Báo giá không hợp lệ.',
            'approaches.array' => 'Lần tiếp cận không hợp lệ.',
            'status.enum_value' => 'Trạng thái không hợp lệ.',
            'note.string' => 'Ghi chú không hợp lệ.',
        ];
    }
}

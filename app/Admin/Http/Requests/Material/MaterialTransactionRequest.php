<?php

namespace App\Admin\Http\Requests\Material;

use App\Admin\Http\Requests\BaseRequest;

class MaterialTransactionRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'supplier_id' => ['nullable', 'exists:App\Models\Supplier,id'],
            'customer_id' => ['nullable', 'exists:App\Models\Customer,id'],
            'type' => ['required', 'in:import,export'],
            'note' => ['nullable', 'string'],
            'total' => ['required', 'numeric', 'min:0'],
            'material_transaction_detail' => ['required', 'array'],
            'payment_status' => ['nullable'],
            'payment_method' => ['nullable'],
            'payment_proof' => ['nullable', 'string'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\MaterialTransaction,id'],
            'supplier_id' => ['nullable', 'exists:App\Models\Supplier,id'],
            'customer_id' => ['nullable', 'exists:App\Models\Customer,id'],
            'status' => ['nullable'],
            'note' => ['nullable', 'string'],
            'total' => ['required', 'numeric', 'min:0'],

            'material_transaction_detail' => ['required', 'array'],
            'payment_status' => ['nullable'],
            'payment_method' => ['nullable'],
            'payment_proof' => ['nullable', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'type.in' => __('invalid_transaction_type'),
            'items.required' => __('items_required'),
            'items.*.material_id.distinct' => __('duplicate_material_not_allowed'),
            'items.*.quantity.min' => __('quantity_must_be_positive'),
        ];
    }
}

<tr @class([
    'item-material',
    'material-' . $material_transaction_detail['material_id'],
]) data-material-id="{{ $material_transaction_detail['material_id'] }}">
    <td class="align-middle text-center">
        <span class="remove-item-material cursor-pointer" data-id="{{ $material_transaction_detail->id }}"><i
                class="ti ti-x"></i></span>
        <x-input type="hidden" name="material_transaction_detail[id][]" :value="$material_transaction_detail->id" />
        <x-input type="hidden" name="material_transaction_detail[material_id][]" :value="$material_transaction_detail['material_id']" />
    </td>
    <td class="align-middle text-center">
        <div class="d-flex align-items-center">
            <img src="{{ $material_transaction_detail->material->avatar ? asset($material_transaction_detail->material->avatar) : asset('public/admin/assets/images/no-image.png') }}"
                alt="{{ $material_transaction_detail->material->name }}" class="avatar avatar-sm me-2 rounded">
            <x-link :href="route('admin.material.edit', $material_transaction_detail->material_id)" :title="$material_transaction_detail->material->name" />
        </div>
    </td>
    <td class="text-center">
        <x-input type="number" name="material_transaction_detail[quantity][]" :value="$material_transaction_detail->quantity" min="1"
            autocomplete="off" :data-parsley-number-message="__('Trường này phải là số.')" :data-parsley-min-message="__('Giá trị phải lớn hơn 1.')" />
    </td>
    <td class="unit-price align-middle text-center">{{ format_price($material_transaction_detail->unit_price) }}</td>
    <td class="total-price align-middle text-center">
        {{ format_price($material_transaction_detail->unit_price * $material_transaction_detail->quantity) }}</td>
    <x-input type="hidden" name="material_transaction_detail[unit_price][]" :value="$material_transaction_detail->unit_price" />
    <x-input type="hidden" name="material_transaction_detail[total_price][]" :value="$material_transaction_detail->total_price" />
</tr>

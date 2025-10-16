<tr @class(['item-material', 'material-' . $material->id])>
    <td class="align-middle text-center">
        <span class="remove-item-material cursor-pointer"><i class="ti ti-x"></i></span>
        <x-input type="hidden" name="material_transaction_detail[id][]" value="0" />
        <x-input type="hidden" name="material_transaction_detail[material_id][]" :value="$material->id" />
    </td>
    <td class="align-middle text-center">
        <div class="d-flex align-items-center">
            <img src="{{ $material->avatar ? asset($material->avatar) : asset('public/admin/assets/images/no-image.png') }}"
                alt="{{ $material->name }}" class="avatar avatar-sm me-2 rounded">
            <x-link :href="route('admin.material.edit', $material->id)" :title="$material->name" />
        </div>
    </td>
    <td class="text-center align-middle">
        <x-input type="number" name="material_transaction_detail[quantity][]" value="1" min="1"
            autocomplete="off" />
    </td>
    <td class="unit-price align-middle text-center">
        {{ format_price($material->import_price) }}</td>
    <td class="total-price align-middle text-center">
        {{ format_price($material->import_price) }}</td>
    <x-input type="hidden" name="material_transaction_detail[unit_price][]" :value="$material->import_price" />
    <x-input type="hidden" name="material_transaction_detail[total_price][]" :value="$material->import_price" />
</tr>

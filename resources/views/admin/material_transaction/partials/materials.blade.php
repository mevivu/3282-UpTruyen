<button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalAddMaterial">
    <i class="ti ti-plus"></i> {{ __('Thêm vật tư') }}
</button>
<table id="tableMaterial" class="table-transparent table-responsive mb-0 table">
    <thead>
        <tr>
            <th class="text-center" style="width: 5%;">{{ __('Hành động') }}</th>
            <th style="width: 40%;">{{ __('Vật tư') }}</th>
            <th class="text-center" style="width: 15%;">{{ __('Số lượng') }}</th>
            <th class="text-center" style="width: 20%;">{{ __('Đơn giá') }}</th>
            <th class="text-center" style="width: 20%;">{{ __('Tổng tiền') }}</th>
        </tr>
    </thead>
    <tbody>
        @each('admin.material_transaction.partials.item-material', $instance->items ?? [], 'material_transaction_detail', 'admin.material_transaction.partials.no-item-material')
    </tbody>
</table>
@include('admin.material_transaction.partials.total', [
    'total' => $instance->total ?? 0,
])

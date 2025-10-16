<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Vật tư') }}</h2>
        </div>
        <div class="row card-body">
            @if ($instance->isBelowWarning())
                <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                    <i class="ti ti-alert-triangle me-2"></i>
                    <div>
                        {{ __('Cảnh báo: Số lượng vật tư hiện tại (:stock) đã dưới mức tối thiểu (:min_warning)!', [
                            'stock' => $instance->stock,
                            'min_warning' => $instance->warning_level,
                        ]) }}
                    </div>
                </div>
            @endif
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-package"></i> {{ __('Tên Vật tư') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên Vật tư') }}" :required="true" :value="$instance->name" />
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-category"></i> {{ __('Danh mục') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="category_id" :label="__('Danh mục')" :required="true">
                    @foreach ($categories as $category)
                        <x-select-option :option="$instance->category_id" :value="$category->id" :title="$category->name" />
                    @endforeach
                </x-select>
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-box"></i> {{ __('Đơn vị') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="unit" :label="__('Đơn vị')" :required="true">
                    @foreach ($units as $unit)
                        <x-select-option :option="$instance->unit" :value="$unit->name . ' (' . $unit->symbol . ')'" :title="$unit->name . ' (' . $unit->symbol . ')'" />
                    @endforeach
                </x-select>
            </div>
            <div class="mb-3 col-md-6">
                <label class="control-label"><i class="ti ti-currency-dollar"></i> {{ __('Số lượng tồn') }}:</label>
                <x-input readonly :label="__('Số lượng tồn')" :required="true" :value="$instance->stock" />
            </div>
            <div class="mb-3 col-md-6">
                <label class="control-label"><i class="ti ti-currency-dollar"></i>
                    {{ __('Số lượng tối thiểu nhận cảnh báo') }}:</label>
                <x-input name="warning_level" placeholder="{{ __('Số lượng tối thiểu nhận cảnh báo') }}"
                    :required="true" :value="$instance->warning_level" />
            </div>
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-currency-dollar"></i> {{ __('Đơn giá') }}:</label>
                <x-input-price id="unit_price" name="unit_price" :label="__('Đơn giá')" :required="true"
                    :value="$instance->unit_price" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-currency-dollar"></i> {{ __('Giá nhập') }}:</label>
                <x-input-price id="import_price" name="import_price" :label="__('Giá nhập')" :required="true"
                    :value="$instance->import_price" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Mô tả') }}:</label>
                <x-textarea rows="3" name="description" placeholder="{{ __('Mô tả') }}">
                    {{ $instance->description }}
                </x-textarea>
            </div>
        </div>
    </div>

    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" id="material-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark active" id="import-history-tab" data-bs-toggle="tab"
                    data-bs-target="#import-history" type="button" role="tab" aria-controls="import-history"
                    aria-selected="false">
                    <i class="ti ti-download"></i> {{ __('Lịch sử nhập') }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark" id="export-history-tab" data-bs-toggle="tab"
                    data-bs-target="#export-history" type="button" role="tab" aria-controls="export-history"
                    aria-selected="false">
                    <i class="ti ti-upload"></i> {{ __('Lịch sử xuất') }}
                </button>
            </li>
        </ul>
    </div>
    <div class="tab-content p-3" id="material-tabs-content">
        {{-- Import History Tab --}}
        <div class="tab-pane fade show active" id="import-history" role="tabpanel" aria-labelledby="import-history-tab">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('Ngày nhập') }}</th>
                            <th>{{ __('Số lượng') }}</th>
                            <th>{{ __('Đơn giá') }}</th>
                            <th>{{ __('Tổng tiền') }}</th>
                            <th>{{ __('Người tạo') }}</th>
                            <th>{{ __('Ghi chú') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instance->import_items as $item)
                            <tr>
                                <td>{{ optional($item->transaction)->created_at ? $item->transaction->created_at->format('d/m/Y H:i') : '' }}
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->unit_price) }}</td>
                                <td>{{ number_format($item->total_price) }}</td>
                                <td>{{ optional($item->transaction->creator)->fullname ?? '' }}</td>
                                <td>{{ $item->transaction->note ?? '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">{{ __('Không có dữ liệu') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        {{-- Export History Tab --}}
        <div class="tab-pane fade" id="export-history" role="tabpanel" aria-labelledby="export-history-tab">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('Ngày xuất') }}</th>
                            <th>{{ __('Số lượng') }}</th>
                            <th>{{ __('Đơn giá') }}</th>
                            <th>{{ __('Tổng tiền') }}</th>
                            <th>{{ __('Người tạo') }}</th>
                            <th>{{ __('Ghi chú') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instance->export_items as $item)
                            <tr>
                                <td>{{ optional($item->transaction)->created_at ? $item->transaction->created_at->format('d/m/Y H:i') : '' }}
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->unit_price) }}</td>
                                <td>{{ number_format($item->total_price) }}</td>
                                <td>{{ optional($item->transaction->creator)->fullname ?? '' }}</td>
                                <td>{{ $item->transaction->note ?? '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">{{ __('Không có dữ liệu') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Xe') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-truck"></i> {{ __('Tên Xe') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="name" placeholder="{{ __('Tên Xe') }}" :required="true" :value="old('name') ?: $instance->name" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-user"></i> {{ __('Khách hàng') }}: <span
                        class="text-danger">*</span></label>
                <x-select name="customer_id" id="customer_id" class="select2-bs5-ajax"
                    data-url="{{ route('admin.search.select.customer') }}">
                    @if ($instance->customer_id)
                        <x-select-option :option="$instance->customer_id" :value="$instance->customer_id" :title="$instance->customer->full_name" />
                    @endif
                </x-select>
            </div>

            <!-- vehicle type -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-category"></i>
                        {{ __('Loại xe') }}:</label>
                    <x-select style="width: 100%" name="vehicle_type_id" id="vehicle_type_id" class="select2-bs5-ajax"
                        :required="true" data-url="{{ route('admin.search.select.vehicleType') }}">
                        @if (!empty($instance->vehicle_type_id))
                            <x-select-option :option="$instance->vehicle_type_id" :value="$instance->vehicle_type_id" :title="'Loại phương tiện: ' . $instance->vehicle_type->name" />
                        @endif
                    </x-select>
                </div>
            </div>

            <!-- brand -->
            <div class="col-6">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-brand-toyota"></i>
                        {{ __('Thương hiệu') }}:</label>
                    <x-select style="width: 100%" name="brand_id" id="brand_id" class="select2-bs5-ajax"
                        :required="true" data-url="{{ route('admin.search.select.brand') }}">
                        @if (!empty($instance->brand_id))
                            <x-select-option :option="$instance->brand_id" :value="$instance->brand_id" :title="'Thương hiệu: ' . $instance->brand->name" />
                        @endif
                    </x-select>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="control-label"><i class="ti ti-palette"></i> {{ __('Màu sắc') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="color" placeholder="{{ __('Màu sắc') }}" :required="true" :value="old('color') ?: $instance->color" />
            </div>

            <div class="col-md-4 mb-3">
                <label class="control-label"><i class="ti ti-calendar"></i> {{ __('Năm sản xuất') }}: <span
                        class="text-danger">*</span></label>
                <x-input class="year-input" name="manufacture_year" placeholder="{{ __('Năm sản xuất') }}"
                    :required="true" :value="old('manufacture_year') ?: $instance->manufacture_year" />
            </div>

            <div class="col-md-4 mb-3">
                <label class="control-label"><i class="ti ti-cash-banknote"></i> {{ __('Giá bán') }}: <span
                        class="text-danger">*</span></label>
                <x-input-price id="price" name="price" placeholder="{{ __('Giá bán') }}" :required="true"
                    :value="$instance->price" />
            </div>

            <div class="col-md-6 mb-3">
                <label class="control-label"><i class="ti ti-id-badge"></i> {{ __('Số khung') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="vin" placeholder="{{ __('Số khung') }}" :required="true" :value="$instance->vin" />
            </div>

            <div class="col-md-6 mb-3">
                <label class="control-label"><i class="ti ti-license"></i> {{ __('Biển số') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="license_plate" placeholder="{{ __('Biển số') }}" :required="true"
                    :value="$instance->license_plate" />
            </div>

            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <h3 class="fw-bold mb-0">{{ __('Danh sách thùng xe') }}</h3>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.vehicle_box.template', $instance->id) }}"
                        class="btn btn-outline-secondary btn-sm">
                        ⬇️ {{ __('Tải file mẫu') }}
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <input id="vehicle-box-file" type="file" accept=".csv,.xlsx,.xls"
                            class="form-control form-control-sm" />
                        <button id="vehicle-box-import-btn" type="button" class="btn btn-outline-primary btn-sm">
                            ⬆️ {{ __('Nhập Excel') }}
                        </button>
                    </div>
                </div>
            </div>
            @push('custom-js')
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const importBtn = document.getElementById('vehicle-box-import-btn');
                        const fileInput = document.getElementById('vehicle-box-file');
                        if (!importBtn || !fileInput) return;
                        importBtn.addEventListener('click', function() {
                            const files = fileInput.files;
                            if (!files || files.length === 0) {
                                return window.toastr ? toastr.error('{{ __('Vui lòng chọn file') }}') : alert(
                                    '{{ __('Vui lòng chọn file') }}');
                            }
                            const overlay = document.createElement('div');
                            overlay.setAttribute('id', 'vehicle-box-import-overlay');
                            overlay.setAttribute('style', `
                                 position: fixed;
                                 inset: 0;
                                 background: rgba(0, 0, 0, 0.35);
                                 display: flex;
                                 align-items: center;
                                 justify-content: center;
                                 z-index: 9999;
                             `);
                            overlay.innerHTML = `
                                 <div style="background: #fff; padding: 14px 18px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,.1); display:flex; align-items:center; gap:10px;">
                                     <span class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true"></span>
                                     <span>{{ __('Đang xử lý...') }}</span>
                                 </div>
                             `;
                            document.body.appendChild(overlay);
                            const formData = new FormData();
                            formData.append('file', files[0]);
                            fetch(`{{ route('admin.vehicle_box.import', $instance->id) }}`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: formData
                            }).then(async (res) => {
                                if (res.ok) {
                                    window.location.reload();
                                } else {
                                    const data = await res.json().catch(() => ({}));
                                    const msg = data.message || '{{ __('fail') }}';
                                    window.toastr ? toastr.error(msg) : alert(msg);
                                    showToastify('warning', 'Cảnh báo',
                                        'Vật tư này đã được thêm',
                                        2000
                                    );
                                }
                            }).catch(() => {
                                window.toastr ? toastr.error('{{ __('fail') }}') : alert(
                                    '{{ __('fail') }}');
                            }).finally(() => {
                                const existing = document.getElementById('vehicle-box-import-overlay');
                                if (existing) existing.remove();
                            });
                        });
                    });
                </script>
            @endpush
            <div class="card-body p-2">
                @php($boxes = $instance->vehicle_boxes ?? collect())
                @if ($boxes->count())
                    <ul class="list-group">
                        @foreach ($boxes as $box)
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center {{ $box->is_active ? 'list-group-item-success' : 'list-group-item-secondary' }}">
                                <div>
                                    <strong>{{ $box->name }}</strong>
                                    <div class="text-muted small">{{ $box->description }}</div>
                                    @if (!$box->is_active)
                                        <small class="badge bg-secondary">{{ __('inactive') }}</small>
                                    @endif
                                </div>
                                <div class="d-flex gap-2 align-items-center">
                                    <span class="text-end">{{ format_price($box->price) }}</span>
                                    <a href="{{ route('admin.vehicle_box.edit', $box->id) }}"
                                        class="btn btn-primary btn-sm">{{ __('edit') }}</a>
                                    <x-button.modal-delete class="btn btn-danger btn-sm"
                                        data-route="{{ route('admin.vehicle_box.delete', [$instance->id, $box->id]) }}"
                                        :title="__('delete')" />
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">{{ __('empty') }}</p>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.vehicle_box.create', $instance->id) }}" class="btn btn-success">🗃️
                    {{ __('add') }}</a>
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Mô tả') }}: <span
                        class="text-danger">*</span></label>
                <textarea name="description" class="ckeditor visually-hidden">{{ old('description') ?: $instance->description }}</textarea>
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-list"></i> {{ __('Thông số kỹ thuật') }}:
                    <span class="text-danger">*</span></label>
                <textarea name="specifications" class="ckeditor visually-hidden">{{ old('specifications') ?: $instance->specifications }}</textarea>
            </div>

            <div class="card-header">
                <h3 class="fw-bold">{{ __('Thông tin bảo hành') }}</h3>
            </div>
            <div class="card-body">
                <div id="warranty-container">
                    @php($warrantyInfo = json_decode($instance->warranty_information ?? '[]', true))
                    @if (!empty($warrantyInfo) && is_array($warrantyInfo))
                        @foreach ($warrantyInfo as $index => $warranty)
                            <div class="warranty-item border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h3 class="mb-0">{{ __('Thông tin bảo hành') }} #{{ $index + 1 }}</h3>
                                    <button type="button" class="btn btn-danger btn-sm remove-warranty">
                                        {{ __('Xóa') }}
                                    </button>
                                </div>
                                <div class="mb-3">
                                    <label class="control-label"><i
                                            class="ti ti-list me-1"></i>{{ __('Điều kiện') }}:</label>
                                    <input type="text" name="warranty_information[{{ $index }}][condition]"
                                        required class="form-control" value="{{ $warranty['condition'] ?? '' }}"
                                        placeholder="{{ __('Nhập điều kiện bảo hành') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="control-label"><i
                                            class="ti ti-file-description me-1"></i>{{ __('Nội dung bảo hành') }}:</label>
                                    <textarea name="warranty_information[{{ $index }}][content]" class="ckeditor visually-hidden">{{ $warranty['content'] ?? '' }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                <button type="button" class="btn btn-success" id="add-warranty">
                    <i class="ti ti-plus"></i> {{ __('Thêm thông tin bảo hành') }}
                </button>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    let warrantyIndex = {{ count($warrantyInfo ?? []) }};

                    // Add warranty item
                    document.getElementById('add-warranty').addEventListener('click', function() {
                        const container = document.getElementById('warranty-container');
                        const warrantyItem = document.createElement('div');
                        warrantyItem.className = 'warranty-item border rounded p-3 mb-3';
                        warrantyItem.innerHTML = `
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="mb-0">{{ __('Thông tin bảo hành') }} #${warrantyIndex + 1}</h3>
                                <button type="button" class="btn btn-danger btn-sm remove-warranty">
                                    {{ __('Xóa') }}
                                </button>
                            </div>
                            <div class="mb-3">
                                <label class="control-label"><i class="ti ti-list me-1"></i> {{ __('Điều kiện') }}:</label>
                                <input type="text" name="warranty_information[${warrantyIndex}][condition]" required
                                       class="form-control" placeholder="{{ __('Nhập điều kiện bảo hành') }}">
                            </div>
                            <div class="mb-3">
                                <label class="control-label"><i class="ti ti-file-description me-1"></i> {{ __('Nội dung bảo hành') }}:</label>
                                <textarea name="warranty_information[${warrantyIndex}][content]" class="ckeditor visually-hidden"></textarea>
                            </div>
                        `;
                        container.appendChild(warrantyItem);
                        warrantyIndex++;
                        updateWarrantyNumbers();
                    });

                    // Remove warranty item
                    document.addEventListener('click', function(e) {
                        if (e.target.closest('.remove-warranty')) {
                            e.target.closest('.warranty-item').remove();
                            updateWarrantyNumbers();
                        }
                    });

                    // Update warranty numbers
                    function updateWarrantyNumbers() {
                        const items = document.querySelectorAll('.warranty-item');
                        items.forEach((item, index) => {
                            const title = item.querySelector('h3');
                            title.textContent = `{{ __('Thông tin bảo hành') }} #${index + 1}`;

                            const inputs = item.querySelectorAll('input, textarea');
                            inputs.forEach(input => {
                                const name = input.getAttribute('name');
                                if (name) {
                                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                                    input.setAttribute('name', newName);
                                }
                            });
                        });
                    }
                });
            </script>
        </div>
    </div>
</div>

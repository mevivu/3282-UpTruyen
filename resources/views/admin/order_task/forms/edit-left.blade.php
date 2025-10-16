<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Công việc') }}</h2>
        </div>
        <div class="row card-body">
            @if (!isEmployee())
                <div class="mb-3">
                    <label class="control-label" for=""><i class="ti ti-building"></i>
                        {{ __('Phân công nhân viên thực hiện') }}
                        <span class="text-danger">*</span></label>
                    @if (!$instance->admin_id)
                        <x-select name="admin_id" class="select2-bs5">
                            <x-select-option :title="__('Chọn nhân viên')" />
                            @foreach ($admins as $admin)
                                <x-select-option :value="$admin->id" :title="$admin->full_name . ' - ' . $admin->phone . ' - ' . $admin->email" />
                            @endforeach
                        </x-select>
                    @else
                        <a href="{{ route('admin.employee.edit', $instance->admin->id) }}" class="text-decoration-none">
                            <i class="ti ti-link"></i> {{ $instance->admin->full_name ?? 'N/A' }}
                        </a>
                    @endif
                </div>
            @endif
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-ruler"></i> {{ __('Tên Công việc') }}:
                    {{ $instance->title }}</label>
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-calendar"></i> {{ __('Ngày tạo') }}:
                    {{ $instance->created_at->format('d/m/Y H:i') }}</label>
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-calendar"></i> {{ __('Cập nhật gần nhất') }}:
                    {{ $instance->updated_at->format('d/m/Y H:i') }}</label>
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Nội dung') }}:</label>
                {!! $instance->content !!}
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-note"></i> {{ __('Ghi chú của nhân viên') }}:</label>
                <x-textarea class="ckeditor" rows="3" name="employee_note"
                    placeholder="{{ __('Ghi chú của nhân viên') }}" :value="old('employee_note', $instance->employee_note)">
                    {{ old('employee_note', $instance->employee_note) }}
                </x-textarea>
            </div>
        </div>
    </div>
</div>

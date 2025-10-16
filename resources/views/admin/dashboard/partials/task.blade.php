@php
    $isAppraisalWarning = false;
    if (!isSuperAdmin() && !isManager()) {
        $existAppraisal = App\Models\EmployeeAppraisal::where('admin_id', auth('admin')->id())
            ->where('period', now()->format('m-Y'))
            ->first();
        if (!$existAppraisal) {
            $isAppraisalWarning = true;
        }
    }
@endphp

@if ($isAppraisalWarning)
    <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
        <div class="d-flex align-items-center">
            <i class="ti ti-alert-triangle me-2" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Cảnh báo!</strong> Bạn chưa tạo phiếu đánh giá cho tháng {{ now()->format('m/Y') }}.
                <a href="{{ route('admin.employee.appraisal', auth('admin')->id()) }}" class="alert-link">Tạo ngay</a>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="ti ti-clipboard-list me-2"></i>Công việc chưa được xử lý
        </h3>
        <span class="badge bg-red ms-auto">{{ count($data['notAsignOrderTask']) }}</span>
    </div>
    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
        @if (count($data['notAsignOrderTask']) > 0)
            <div class="list-group list-group-flush">
                @foreach ($data['notAsignOrderTask'] as $task)
                    <div class="list-group-item border rounded mb-2 shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1 me-3">
                                <i class="ti ti-heading me-2 text-primary"></i>
                                <h4 class="mb-0 fw-bold me-3">{{ $task->title }}</h4>
                                <span class="badge {{ \App\Enums\TaskStatus::getBadge($task->status) }} me-3">
                                    {{ \App\Enums\TaskStatus::getDescription($task->status) }}
                                </span>
                                @if (isManager() || isSuperAdmin())
                                    <span class="badge {{ $task->admin_id ? 'bg-green' : 'bg-red' }} me-3">
                                        {{ $task->admin_id ? 'Đã phân công' : 'Chưa phân công' }}
                                    </span>
                                @endif
                                <small class="text-muted me-3">
                                    <i class="ti ti-calendar me-1"></i>Ngày tạo:
                                    {{ $task->created_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            <a href="{{ route('admin.order_task.edit', $task->id) }}" class="btn btn-sm btn-primary">
                                <i class="ti ti-edit me-1"></i>Xem chi tiết
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="ti ti-clipboard-check text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Không có công việc chưa được xử lý</p>
            </div>
        @endif
    </div>
</div>

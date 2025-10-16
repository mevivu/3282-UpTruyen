@php
    $departments = [
        'business' => ['label' => 'Kinh doanh', 'class' => 'bg-primary'],
        'production' => ['label' => 'Sản xuất', 'class' => 'bg-success'],
        'hr' => ['label' => 'Nhân sự', 'class' => 'bg-warning'],
        'procurement' => ['label' => 'Mua hàng', 'class' => 'bg-info'],
        'accounting' => ['label' => 'Kế toán', 'class' => 'bg-secondary'],
        'rd' => ['label' => 'R&D', 'class' => 'bg-danger'],
    ];
    $department = $departments[$role_name] ?? ['label' => $role_name, 'class' => 'bg-dark'];
@endphp
<span class="badge {{ $department['class'] }}">{{ $department['label'] }}</span>

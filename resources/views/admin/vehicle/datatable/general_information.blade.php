<span class="badge bg-blue text-blue-fg mb-1">Loại xe: {{ $vehicle_type['name'] }}</span><br>
<span class="badge bg-green text-green-fg mb-1">Tên hãng: {{ $brand['name'] }}</span><br>
<span class="badge bg-orange text-orange-fg mb-1">Năm sản xuất: {{ $manufacture_year }}</span><br>
@isset($vehicle_boxes)
    @if ($vehicle_boxes->count())
        <span class="badge bg-purple text-purple-fg mb-1">Thùng: {{ $vehicle_boxes->count() }}</span><br>
    @endif
@endisset

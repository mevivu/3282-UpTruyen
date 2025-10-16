<input hidden type="number" id="business_{{ $name }}" value="{{ isset($businessID) ? $businessID : '' }}" />
<input hidden type="number" id="service_{{ $name }}"
    value="{{ isset($businessService) ? $businessService : '' }}" />
<input value="{{ $employeeInfo['name'] == 'Chưa có' ? '' : $employeeInfo['name'] }}" id="employee_{{ $name }}"
    type="text" class="form-control" placeholder="Nhập tên hoặc mã nhân viên">
<input hidden type="number" id="value_{{ $name }}" name="{{ $name }}"
    value="{{ isset($value) ? $value : '' }}" {{ isset($required) ? 'required' : '' }} />

<div class="mt-3 info-person-box">
    <div class="row">
        <div class="col-4">
            <img id="avatar_{{ $name }}" src="{{ $employeeInfo['avatar'] }}" />
        </div>
        <div class="col-8">
            <strong>Mã nhân viên: </strong> <span id="id_{{ $name }}">{{ $employeeInfo['id'] }}</span> <br />
            <strong>Họ tên: </strong> <span id="name_{{ $name }}">{{ $employeeInfo['name'] }}</span> <br />
            <strong>Số điện thoại: </strong> <span id="phone_{{ $name }}">{{ $employeeInfo['phone'] }}</span>
            <br />
            <strong>Email: </strong> <span id="email_{{ $name }}">{{ $employeeInfo['email'] }}</span> <br />
            <strong>Địa chỉ: </strong> <span id="address_{{ $name }}">{{ $employeeInfo['address'] }}</span>
            <br />
            <strong>Giới tính: </strong> <span
                id="gender_{{ $name }}">{{ $employeeInfo['gender'] }}</span><br />
            <strong>Ngày sinh: </strong> <span
                id="birthday_{{ $name }}">{{ $employeeInfo['birthday'] }}</span><br />
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#employee_{{ $name }}').autocomplete({
            source: function(request, response) {
                var businessID = $("#business_{{ $name }}").val().trim();
                if (businessID === '') {
                    businessID = null;
                }

                var serviceID = $("#service_{{ $name }}").val().trim();
                if (serviceID === '') {
                    serviceID = null;
                }

                $.ajax({
                    url: '{{ route('admin.employee.getEmployees') }}',
                    dataType: 'json',
                    data: {
                        term: request.term, // Thay 'term' bằng tên tham số bạn muốn
                        business_id: businessID,
                        service_id: serviceID
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
            minLength: 1,
            select: function(event, ui) {
                $("#value_{{ $name }}").val(ui.item.id);
                $("#id_{{ $name }}").html(ui.item.id);
                $("#avatar_{{ $name }}").attr('src', ui.item.avatar);
                $("#name_{{ $name }}").html(ui.item.value);
                $("#phone_{{ $name }}").html(ui.item.phone);
                $("#email_{{ $name }}").html(ui.item.email);
                $("#address_{{ $name }}").html(ui.item.address);
                $("#gender_{{ $name }}").html(ui.item.gender_label);
                $("#birthday_{{ $name }}").html(ui.item.birthday_label);

            }
        }).data('ui-autocomplete')._renderItem = function(ul, item) {
            return $("<li class='ui-autocomplete-row'></li>")
                .data("item.autocomplete", item)
                .append(item.label)
                .appendTo(ul);
        };
    });
</script>

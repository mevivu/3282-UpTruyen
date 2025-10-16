<input hidden type="number" id="business_{{ $name }}" value="{{ isset($businessID) ? $businessID : '' }}" />
<input value="{{ $customerInfo['name'] == 'Chưa có' ? '' : $customerInfo['name'] }}" id="customer_{{ $name }}"
    type="text" class="form-control" placeholder="Nhập tên hoặc mã nhân viên">
<input hidden type="number" id="value_{{ $name }}" name="{{ $name }}"
    value="{{ isset($value) ? $value : '' }}" {{ isset($required) ? 'required' : '' }} />

<div class="mt-3 info-person-box">
    <div class="row">
        <div class="col-4">
            <img id="avatar_{{ $name }}" src="{{ asset($customerInfo['avatar']) }}" />
        </div>
        <div class="col-8">
            <strong>Mã khách hàng: </strong> <span id="id_{{ $name }}">{{ $customerInfo['id'] }}</span> <br />
            <strong>Họ tên: </strong> <span id="name_{{ $name }}">{{ $customerInfo['name'] }}</span> <br />
            <strong>Số điện thoại: </strong> <span id="phone_{{ $name }}">{{ $customerInfo['phone'] }}</span>
            <br />
            <strong>Email: </strong> <span id="email_{{ $name }}">{{ $customerInfo['email'] }}</span> <br />
            <strong>Địa chỉ: </strong> <span id="address_{{ $name }}">{{ $customerInfo['address'] }}</span>
            <br />
            <strong>Giới tính: </strong> <span
                id="gender_{{ $name }}">{{ $customerInfo['gender'] }}</span><br />
            <strong>Ngày sinh: </strong> <span
                id="birthday_{{ $name }}">{{ $customerInfo['birthday'] }}</span><br />
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#customer_{{ $name }}').autocomplete({
            source: function(request, response) {
                var businessID = $("#business_{{ $name }}").val().trim();
                if (businessID === '') {
                    businessID = null;
                }

                $.ajax({
                    url: '{{ route('admin.customer.getCustomers') }}',
                    dataType: 'json',
                    data: {
                        term: request.term, // Thay 'term' bằng tên tham số bạn muốn
                        business_id: businessID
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

                // Thêm thông tin người đặt đơn nếu Input này nằm trong Phần thông tin đơn hàng
                if ($('#order_customer_name').length) {
                    $('#order_customer_name').val(ui.item.value);
                }
                if ($('#order_customer_phone').length) {
                    $('#order_customer_phone').val(ui.item.phone);
                }
                if ($('#order_customer_email').length) {
                    $('#order_customer_email').val(ui.item.email);
                }
                if ($('#order_customer_address').length) {
                    $('#order_customer_address').val(ui.item.address);
                }
                if ($('#order_customer_birthday').length) {
                    $('#order_customer_birthday').val(ui.item.birthday);
                }
                if ($('#order_customer_gender').length) {
                    $('#order_customer_gender').val(ui.item.gender);
                }

            }
        }).data('ui-autocomplete')._renderItem = function(ul, item) {
            return $("<li class='ui-autocomplete-row'></li>")
                .data("item.autocomplete", item)
                .append(item.label)
                .appendTo(ul);
        };
    });
</script>

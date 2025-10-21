<style>
    .notification {
        padding: 0.75rem 1.5rem;
        /* Padding for notification items */
        position: relative;
        /* Positioning for overlapping effect */
        border-bottom: 1px solid #e9ecef;
        /* Optional: Line separator */
    }

    .dropdown-title {
        font-size: 0.9rem;
        /* Title font size */
        font-weight: 600;
        /* Title font weight */
        margin-bottom: 0.25rem;
        /* Space between title and message */
    }

    .dropdown-message {
        font-size: 0.8rem;
        /* Message font size */
        color: #fff;
        /* Message color */
        margin-bottom: 0;
        /* No margin at the bottom */
    }

    /* Overlapping effect for notification items */
    .notification:not(:last-child) {
        margin-bottom: -1.5rem;
        /* Adjust negative margin to overlap notifications */
    }

    /* Optional hover effect */
    .notification:hover {
        /* Light hover background */
        cursor: pointer;
        /* Pointer on hover */
    }

    .btn-doc {
        background: linear-gradient(135deg, #ffffff, #ff4d4d);
        color: #333;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        display: flex;
        align-items: center;
        font-weight: 500;
        transition: background-color 0.3s ease;
    }

    .btn-doc:hover {
        background: linear-gradient(135deg, #ffcccc, #ff0000);
        color: #fff;
    }

    .icon-book {
        margin-right: 8px;
        font-size: 1.2em;
    }

    .ti-book {
        font-size: 1.5em;
    }

    .icon-bell .badge {
        font-size: 0.7em;
        right: 2.5em !important;
        animation: pulse 1s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.2);
        }

        100% {
            transform: scale(1);
        }
    }
</style>

<!-- Navbar -->
<header id="header" class="navbar navbar-expand-md navbar-light d-flex d-print-none">
    <div class="container-xl">
        <div class="d-flex align-items-center">
            <button class="mobile-toggle-btn" id="mobileToggleBtn">
                <i class="ti ti-menu-2"></i>
            </button>
            @if (auth('admin')->user()->can('readAPIDoc') && env('APP_DEBUG') == true)
                <a href="{{ asset(config('idoc.path')) }}" target="_blank" class="btn btn-doc ms-2">
                    <span class="icon-book">
                        <i class="ti ti-book"></i>
                    </span>
                    {{ __('Tài liệu API') }}
                </a>
            @endif
            <input type="hidden" name="allow_notification" value="0">
            <x-input-switch id="notificationSwitch" name="allow_notification" value="1" :label="__('Cho phép nhận thông báo?')"
                :checked="false" />
        </div>

        <div id="notification-icon" class="navbar-nav order-md-last flex-row">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle-no-caret me-3" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <span class="icon-bell position-relative">
                        <i class="ti ti-bell me-5"></i>
                        <span id="notification-badge"
                            class="badge bg-danger rounded-pill position-absolute translate-middle top-0"></span>
                    </span>
                </a>
                <div id="notification-dropdown" class="dropdown-menu dropdown-menu-end">
                </div>
            </div>
            @include('admin.layouts.partials.account')
        </div>
        <div class="navbar-collapse collapse" id="navbar-menu">
        </div>
    </div>
</header>

<!-- Modal: Hướng dẫn bật lại thông báo -->
<div class="modal fade" id="notificationHelpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-3">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Bật thông báo trong trình duyệt') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="{{ __('Đóng') }}"></button>
            </div>
            <div class="modal-body">
                <p>{{ __('Bạn đã tắt thông báo cho website này. Để bật lại, hãy làm theo các bước sau:') }}</p>
                <ol>
                    <li>{{ __('Nhấn vào biểu tượng ổ khóa 🔒 trên thanh địa chỉ.') }}</li>
                    <li>{{ __('Chọn mục "Quyền" hoặc "Thông báo".') }}</li>
                    <li>{{ __('Đặt lại thành "Cho phép".') }}</li>
                </ol>
                <img src="{{ asset('assets/images/huongdan.png') }}" alt="Hướng dẫn bật thông báo"
                    class="img-fluid rounded shadow">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">{{ __('Đã hiểu') }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Hướng dẫn tắt thông báo -->
<div class="modal fade" id="notificationDisableModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-3">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Tắt thông báo trong trình duyệt') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="{{ __('Đóng') }}"></button>
            </div>
            <div class="modal-body">
                <p>{{ __('Để tắt nhận thông báo, hãy làm theo các bước sau:') }}
                </p>
                <ol>
                    <li>{{ __('Nhấn vào biểu tượng ổ khóa 🔒 trên thanh địa chỉ.') }}</li>
                    <li>{{ __('Chọn mục "Quyền" hoặc "Thông báo".') }}</li>
                    <li>{{ __('Chuyển thành "Chặn".') }}</li>
                </ol>
                <img src="{{ asset('assets/images/huongdan.png') }}" alt="Hướng dẫn bật thông báo"
                    class="img-fluid rounded shadow">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Đã hiểu') }}</button>
            </div>
        </div>
    </div>
</div>



@push('custom-js')
    <script>
        $(document).ready(function() {
            // Hàm để lấy thông báo
            function fetchNotifications() {
                $.ajax({
                    url: "{{ route('admin.notification.getAllNotificationAdmin') }}",
                    method: "GET",
                    success: function(response) {
                        if (response.status == 200) {
                            const notifications = response.data;

                            // Cập nhật số lượng trên badge
                            const badgeText = response.count > 9 ? '9+' : response.count;
                            $('#notification-badge').text(badgeText);

                            // Xóa nội dung cũ của dropdown
                            $('#notification-dropdown').empty();

                            if (notifications.length == 0) {
                                $('#notification-dropdown').append(
                                    '<div class="dropdown-item text-center text-white">Không có thông báo</div>'
                                );
                                return;
                            }

                            // Thêm từng thông báo vào dropdown
                            notifications.forEach(notification => {
                                const isRead = notification.read_at !== null;
                                const bgColor = isRead ? 'bg-light' : 'bg-white';
                                const textColor = 'text-dark';
                                const badge = isRead ?
                                    '<span class="badge bg-success ms-2">Đã đọc</span>' :
                                    '<span class="badge bg-danger ms-2">Chưa đọc</span>';

                                const receivedAt = new Date(notification.created_at)
                                    .toLocaleString('vi-VN');
                                const readAt = notification.read_at ? new Date(notification
                                    .read_at).toLocaleString('vi-VN') : 'Chưa đọc';

                                $('#notification-dropdown').append(`
                        <div class="dropdown-item ${bgColor} ${textColor} dropdown-item-notification"
                             id="notification-${notification.id}"
                             data-id="${notification.id}"
                             data-bs-toggle="tooltip"
                             data-bs-placement="left"
                             title="${notification.short_message || 'Không có nội dung'}">
                            <div class="notification p-2 border-bottom">
                                <h6 class="dropdown-title d-flex align-items-center">
                                    ${notification.title} ${badge}
                                </h6>
                                <small class="text-muted">Nhận lúc: ${receivedAt}</small><br>
                                <small class="text-muted">Đọc lúc: ${readAt}</small>
                            </div>
                        </div>
                    `);
                            });

                            // Thêm nút "Đọc tất cả"
                            $('#notification-dropdown').append(`
                            <a href="{{ route('admin.notification.readAllNotification') }}" class="dropdown-item bg-white text-center justify-content-center text-dark fw-bold" style="cursor: pointer;">
                                Đọc tất cả
                            </a>
                        `);

                            // Thêm nút "Tất cả thông báo"
                            $('#notification-dropdown').append(`
                            <a href="{{ route('admin.notification.getAllNotificationAdminView') }}" class="dropdown-item bg-white text-center justify-content-center text-dark fw-bold" style="cursor: pointer;">
                                Tất cả thông báo
                            </a>
                        `);

                            // Khởi tạo tooltip cho các thông báo
                            var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                                '[data-bs-toggle="tooltip"]'));
                            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                                return new bootstrap.Tooltip(tooltipTriggerEl);
                            });

                            // Gán sự kiện click cho từng thông báo
                            $('.dropdown-item-notification').on('click', function() {
                                const notificationId = $(this).data('id');
                                window.location.href =
                                    "{{ route('admin.notification.show', ['id' => '__ID__']) }}"
                                    .replace('__ID__', notificationId);
                            });
                        }
                    },
                    error: function() {
                        console.error("Có lỗi xảy ra khi lấy danh sách thông báo.");
                    }
                });
            }
            fetchNotifications();
        });
    </script>
@endpush

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const switchEl = document.getElementById("notificationSwitch");
        const hiddenInput = document.querySelector("input[name='allow_notification']");

        // Load trạng thái ban đầu
        if (Notification.permission == "granted") {
            switchEl.checked = true;
            hiddenInput.value = 1;
        } else {
            switchEl.checked = false;
            hiddenInput.value = 0;
        }

        // Xử lý khi user bật/tắt switch
        switchEl.addEventListener("change", async function() {
            if (this.checked) {
                if (Notification.permission == "default") {
                    let permission = await Notification.requestPermission();
                    if (permission == "granted") {
                        hiddenInput.value = 1;
                        // Show notification khi được cấp quyền
                        new Notification("Cảm ơn bạn đã cho phép nhận thông báo!", {
                            body: "Bạn sẽ nhận được thông báo từ hệ thống.",
                            icon: "{{ asset('userfiles/1/images/aston-martin-vanquish_6443.jpg') }}"
                        });
                    } else {
                        this.checked = false;
                        hiddenInput.value = 0;
                    }
                } else if (Notification.permission == "granted") {
                    hiddenInput.value = 1;
                } else {
                    // Nếu denied -> show modal bật lại
                    this.checked = false;
                    hiddenInput.value = 0;
                    let modal = new bootstrap.Modal(document.getElementById(
                        "notificationHelpModal"));
                    modal.show();
                }
            } else {
                hiddenInput.value = 0;
                // Nếu browser vẫn cho phép thì show modal hướng dẫn tắt
                if (Notification.permission == "granted") {
                    let modal = new bootstrap.Modal(document.getElementById(
                        "notificationDisableModal"));
                    modal.show();
                }
            }
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if ("Notification" in window) {
            if (Notification.permission == "default") {
                Notification.requestPermission().then(function(permission) {
                    if (permission == "granted") {
                        new Notification("Cảm ơn bạn đã cho phép nhận thông báo!", {
                            body: "Bạn sẽ nhận được thông báo từ hệ thống.",
                            icon: "{{ asset('userfiles/1/images/aston-martin-vanquish_6443.jpg') }}"
                        });
                    }
                });
            }
        }
    });
</script>

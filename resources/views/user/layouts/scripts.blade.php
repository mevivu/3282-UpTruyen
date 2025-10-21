<script src="{{ asset('public/libs/tabler/dist/js/tabler.min.js') }}" defer></script>
<script src="{{ asset('public/libs/Parsley.js-2.9.2/parsley.min.js') }}"></script>
<!-- datatables -->
<script src="{{ asset('/public/libs/datatables/jquery.dataTables.min.js') }}"></script>

<script src="{{ asset('/public/libs/datatables/plugins/bs5/js/dataTables.bootstrap5.min.js') }}"></script>

<script src="{{ asset('/public/libs/datatables/plugins/buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('/public/libs/datatables/plugins/buttons/js/buttons.bootstrap5.min.js') }}"></script>

<script src="{{ asset('/public/libs/datatables/plugins/responsive/js/responsive.dataTables.min.js') }}"></script>
<script src="{{ asset('/public/libs/datatables/plugins/responsive/js/responsive.bootstrap5.min.js') }}"></script>

<script src="{{ asset('sweetalert2/script.js') }}"></script>
<script src="{{ asset('public/libs/firebase/firebase.js') }}"></script>

@stack('libs-js')
<script type="module" src="{{ asset('public/admin/assets/js/i18n.js') }}"></script>
<script src="{{ asset('public/admin/assets/js/setup.js') }}"></script>
<script>
    $(document).ready(function() {
        const btnBackToTop = $('#back-to-top');

        $(window).scroll(function() {
            if ($(window).scrollTop() >= 200) {
                btnBackToTop.fadeIn();
            } else {
                btnBackToTop.fadeOut();
            }
        });

        // Khi click thì cuộn về đầu trang
        btnBackToTop.click(function() {
            $('html, body').animate({
                scrollTop: 0
            }, 'slow');
            console.log("click");
            return false;
        });
    });

    function copyToClipboard(elementId) {
        const element = document.getElementById(elementId);
        const text = element.textContent;
        navigator.clipboard.writeText(text).then(function() {
            showToastify('success', 'Thành công', 'Sao chép thành công');
        });
    }

    function swal(title, text, icon) {
        Swal.fire({
            title: title,
            text: text,
            icon: icon, // 'success', 'error', 'warning', 'info', 'question'
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6',
        });
    }

    // Randomize subtle background classes for all card headers
    (function() {
        const subtleBgClasses = [
            'bg-primary-subtle',
            'bg-success-subtle',
            'bg-info-subtle',
            'bg-warning-subtle',
            'bg-danger-subtle',
        ];

        function applyRandomHeaderBg(root = document) {
            const headers = root.querySelectorAll('.card-header');
            headers.forEach(h => {
                subtleBgClasses.forEach(cls => h.classList.remove(cls));
                const random = subtleBgClasses[Math.floor(Math.random() * subtleBgClasses.length)];
                h.classList.add(random, 'text-dark');
            });
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => applyRandomHeaderBg());
        } else {
            applyRandomHeaderBg();
        }
    })();
</script>
@stack('custom-js')

@extends('user.layouts.master')

@push('libs-css')
    @include('user.category.styles.styles')
@endpush

@section('content')
    <!-- Nội dung -->
    <main class="container my-4">
        <div class="row">
            <!-- Danh sách truyện -->
            <div class="col-lg-9">
                <h3 class="border-bottom pb-2 mb-3 fw-bold text-uppercase">Tiên Hiệp Hay</h3>

                <div id="storyList" class="row">
                    <!-- Render bằng JS -->
                </div>
                <!-- PHÂN TRANG -->
                <nav aria-label="Pagination" class="mt-3">
                    <ul class="pagination justify-content-center mb-0" id="pagination"></ul>
                </nav>
            </div>

            <!-- Sidebar -->
            <aside class="col-lg-3 mt-3 mt-md-0">
                <!-- MÔ TẢ THỂ LOẠI -->
                <div id="genreDescBox" class="shadow-sm p-3 bg-light mb-3 d-none">
                    <h6 class="fw-semibold border-bottom pb-2 mb-2 text-uppercase">Giới thiệu</h6>
                    <p id="genreDesc" class="small mb-0"></p>
                </div>

                <!-- DANH MỤC THỂ LOẠI -->
                <div class="shadow-sm p-3 bg-light">
                    <h6 class="fw-semibold border-bottom pb-2 mb-3 text-uppercase">Thể loại truyện</h6>
                    <div class="row row-cols-2 g-2 small" id="genreSidebar"></div>
                </div>
            </aside>
        </div>
    </main>
@endsection


@push('custom-js')
    @include('user.category.scripts.scripts')
    <script>
        async function includeHTML(selector, file) {
            const container = document.querySelector(selector);
            if (!container) return;

            try {
                const res = await fetch(file);
                if (!res.ok) throw new Error("Không thể tải " + file);
                const html = await res.text();
                container.innerHTML = html;
            } catch (err) {
                console.error(err);
            }
        }
    </script>
@endpush

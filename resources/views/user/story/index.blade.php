@extends('user.layouts.master')

@push('libs-css')
    @include('user.story.styles.story')
@endpush

@section('content')
    <main class="container py-4">
        <div class="row">
            <!-- THÔNG TIN TRUYỆN -->
            <div class="col-lg-9">
                <h4 class="border-bottom pb-2 mb-3 fw-bold text-uppercase">Thông tin truyện</h4>
                <div class=" mb-4 row" id="storyInfo"></div>

                <h5 class="border-bottom pb-2 mb-3 fw-semibold">Danh sách chương</h5>
                <ul class="list-unstyled small row row-cols-2 g-2" id="chapterList"></ul>
                <!-- PHÂN TRANG -->
                <nav aria-label="Pagination" class="mt-3">
                    <ul class="pagination justify-content-center mb-0" id="chapterPagination"></ul>
                </nav>
            </div>

            <!-- TRUYỆN ĐANG HOT -->
            <aside class="col-lg-3 m-2 m-md-0">
                <div class="border rounded-0 p-3 bg-light">
                    <h6 class="fw-semibold border-bottom pb-2 mb-3 text-uppercase">Truyện đang hot</h6>
                    <ol class="list-group list-group-numbered small rounded-0" id="hotStories"></ol>
                </div>
            </aside>
        </div>
    </main>
@endsection


@push('custom-js')
    @include('user.story.scripts.story')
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

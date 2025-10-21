<style>
    /* ==== PHÂN TRANG TÙY CHỈNH ==== */
    .pagination .page-item .page-link {
        color: #555;
        border: 1px solid #ddd;
        background-color: #fff;
        margin: 0 3px;
        transition: all 0.2s ease;
    }

    .pagination .page-item .page-link:hover {
        background-color: #f5f5f5;
        color: #000;
        border-color: #ccc;
    }

    /* Trang đang chọn */
    .pagination .page-item.active .page-link {
        background-color: #212529;
        /* hoặc #0d6efd nếu bạn vẫn muốn xanh */
        border-color: #212529;
        color: #fff;
        font-weight: 600;
    }

    /* Trang bị disable (trước/sau không bấm được) */
    .pagination .page-item.disabled .page-link {
        background-color: #f8f9fa;
        color: #aaa;
        border-color: #eee;
        pointer-events: none;
    }

    /* Bo góc và padding nhẹ */
    .pagination .page-link {
        padding: 6px 12px;
        font-size: 14px;
    }
</style>

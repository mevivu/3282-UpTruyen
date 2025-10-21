<style>
    .main-container {
        padding: 5% 5%;
    }

    .breadcrumb-item {
        font-size: 12px;
    }

    .breadcrumb-item.active {
        color: #aaaaaa;
    }

    .chapter-control {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
        flex-direction: row;
    }

    .chapter-control .chapter-list {
        min-width: 220px;
    }

    .chapter-control select {
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        font-size: 0.95rem;
        border: 1px solid #ccc;
        background-color: #fff;
        cursor: pointer;
    }

    /* Nền tối (nếu bạn có dark mode) */
    body.bg-dark .chapter-control select {
        background-color: #222;
        color: #000000;
        border-color: #444;
    }

    .btn-chapter {
        padding: 5px 10px;
        background-color: #170055;
        color: #fff;
        box-shadow: #444 2px;
    }

    #chapter-content {
        margin-top: 30px;
    }

    #chapter-select {
        border-radius: 0%;
        border: none;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    #chapter-select:hover,
    #chapter-select:focus {
        border: none;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    @media (min-width: 768px) and (max-width: 1023px) {
        .breadcrumb-item {
            font-size: 1rem;
        }
    }

    @media (min-width: 1024px) {
        .breadcrumb-item {
            font-size: 1.2rem;
        }
    }
</style>

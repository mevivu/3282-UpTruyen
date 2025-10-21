<script>
    // index.js

    function createInitUI() {
        const processed = new WeakSet();

        return function initUI() {
            // === 1. DARK MODE LOGIC ===
            const darkModeSwitch = document.getElementById("darkModeSwitch");
            const htmlElement = document.documentElement;
            const savedTheme = localStorage.getItem("theme");

            if (darkModeSwitch && !processed.has(darkModeSwitch)) {
                processed.add(darkModeSwitch);

                if (
                    savedTheme === "dark" ||
                    (savedTheme === null &&
                        window.matchMedia("(prefers-color-scheme: dark)").matches)
                ) {
                    htmlElement.setAttribute("data-bs-theme", "dark");
                    darkModeSwitch.checked = true;
                } else {
                    htmlElement.setAttribute("data-bs-theme", "light");
                    darkModeSwitch.checked = false;
                }

                darkModeSwitch.addEventListener("change", function() {
                    const isDark = this.checked;
                    requestAnimationFrame(() => {
                        htmlElement.setAttribute("data-bs-theme", isDark ? "dark" : "light");
                        localStorage.setItem("theme", isDark ? "dark" : "light");
                    });
                });
            }

            // === 2. DROPDOWN HOVER LOGIC ===
            function enableDropdownHover() {
                if (typeof bootstrap === "undefined") return;

                const navDropdowns = document.querySelectorAll(
                    ".navbar .nav-item.dropdown"
                );

                navDropdowns.forEach((item) => {
                    if (processed.has(item)) return;
                    processed.add(item);

                    let timeout;

                    item.addEventListener("mouseenter", function() {
                        clearTimeout(timeout);
                        const toggle = item.querySelector(".dropdown-toggle");
                        const menu = item.querySelector(".dropdown-menu");
                        if (!toggle || !menu) return;

                        const bsDropdown =
                            bootstrap.Dropdown.getInstance(toggle) ||
                            new bootstrap.Dropdown(toggle, {
                                autoClose: false
                            });

                        bsDropdown.show();
                        item.classList.add("show");
                        menu.classList.add("show");
                    });

                    item.addEventListener("mouseleave", function() {
                        const toggle = item.querySelector(".dropdown-toggle");
                        const menu = item.querySelector(".dropdown-menu");
                        if (!toggle || !menu) return;

                        timeout = setTimeout(() => {
                            const bsDropdown = bootstrap.Dropdown.getInstance(toggle);
                            if (bsDropdown) bsDropdown.hide();
                            item.classList.remove("show");
                            menu.classList.remove("show");
                        }, 200);
                    });
                });
            }

            // Chỉ bật hover trên desktop
            if (window.innerWidth >= 992) enableDropdownHover();

            // Khi resize: bật/tắt hover phù hợp
            window.addEventListener("resize", () => {
                if (window.innerWidth >= 992) enableDropdownHover();
            });

            // === 3. LOAD MORE LOGIC ===
            const loadMoreBtn = document.getElementById("loadMoreUpdatesBtn");
            const latestComicsList = document.getElementById("latestComicsList");

            const newComicsData = [{
                    img: "placeholder-list-5.jpg",
                    title: "Hệ Thống Tiên Hiệp Lỗi",
                    genres: "Tiên Hiệp, Hài Hước",
                    chapter: "Chương 50",
                    time: "20 giờ trước",
                    isNew: true,
                },
                {
                    img: "placeholder-list-6.jpg",
                    title: "Tổng Tài Bá Đạo",
                    genres: "Ngôn Tình, Đô Thị",
                    chapter: "Chương 15",
                    time: "23 giờ trước",
                    isNew: false,
                },
                {
                    img: "placeholder-list-7.jpg",
                    title: "Ký Ức Mùa Hè",
                    genres: "Việt Nam, Tình Cảm",
                    chapter: "Chương 5",
                    time: "1 ngày trước",
                    isNew: true,
                },
            ];

            function createComicRow(comic) {
                const row = document.createElement("tr");
                row.innerHTML = `
        <td class="d-none d-md-table-cell comic-list-thumb">
          <a href="#"><img src="${
            comic.img
          }" alt="Ảnh truyện" class="img-fluid rounded" /></a>
        </td>
        <td>
          <a href="#">${comic.title}</a>
          ${
            comic.isNew
              ? '<span class="badge text-bg-primary ms-1">New</span>'
              : ""
          }
        </td>
        <td class="text-muted small d-none d-sm-table-cell text-nowrap">${
          comic.genres
        }</td>
        <td><a href="#" class="text-primary fw-bold">${comic.chapter}</a></td>
        <td class="d-none d-lg-table-cell text-muted">${comic.time}</td>
      `;
                return row;
            }

            if (loadMoreBtn && !processed.has(loadMoreBtn)) {
                processed.add(loadMoreBtn);
                loadMoreBtn.addEventListener("click", function() {
                    loadMoreBtn.disabled = true;
                    loadMoreBtn.innerHTML = `
          <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
          Đang tải...
        `;

                    setTimeout(() => {
                        newComicsData.forEach((comic) => {
                            const newRow = createComicRow(comic);
                            latestComicsList?.appendChild(newRow);
                        });

                        loadMoreBtn.disabled = false;
                        loadMoreBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
            Xem Thêm Truyện Cập Nhật
          `;

                        console.log("Đã tải thêm dữ liệu cập nhật!");
                    }, 1500);
                });
            }
        };
    }

    const initUI = createInitUI();
    window.initUI = initUI;
    document.addEventListener("DOMContentLoaded", initUI);
</script>

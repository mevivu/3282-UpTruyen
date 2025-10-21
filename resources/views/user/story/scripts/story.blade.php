<script>
    document.addEventListener("DOMContentLoaded", async () => {
        const params = new URLSearchParams(window.location.search);
        const storyId = params.get("id");
        const urlChapter = @json(route('user.home.story.chapter'));
        const urlStory = @json(route('user.home.story'));

        const storyInfo = document.getElementById("storyInfo");
        const chapterList = document.getElementById("chapterList");
        const hotList = document.getElementById("hotStories");
        const pagination = document.getElementById("chapterPagination");

        try {
            // --- Tải dữ liệu từ JSON ---
            const [storyRes, hotRes] = await Promise.all([
                fetch("data/story_detail.json"),
                fetch("data/stories.json")
            ]);

            const storyData = await storyRes.json();
            const stories = await hotRes.json();

            // --- Lấy truyện theo ID ---
            const story = storyData[storyId];

            // --- Truyện hot (top 6) ---
            const hotTop = stories.slice(0, 6);
            hotTop.forEach(s => {
                hotList.insertAdjacentHTML(
                    "beforeend",
                    `<li class="list-group-item d-flex justify-content-between align-items-center">
                    <a href="${urlStory}?id=${encodeURIComponent(s.title)}" class="text-decoration-none text-dark">${s.title}</a>
                </li>`
                );
            });

            if (!story) {
                storyInfo.innerHTML =
                    `<p class="text-danger">Không tìm thấy thông tin truyện "${storyId}".</p>`;
                return;
            }

            // --- Render thông tin truyện ---
            storyInfo.innerHTML = `
            <div class=" col-12 col-md-3 text-center">
                <img src="${story.img}" class="rounded shadow" width="250" alt="${story.title}">
            </div>
            <div class="col-12 col-md-9 px-3 px-md-5">
                <h4 class="fw-bold">${story.title}</h4>
                <p class="text-muted small mb-2">
                    ✍ Tác giả: ${story.author}<br>
                    📚 Thể loại: ${story.genre}<br>
                    🔖 Trạng thái: ${story.status}
                </p>
                <p class="small">${story.description}</p>
            </div>
        `;
            // ==========================
            // XỬ LÝ DANH SÁCH CHƯƠNG
            // ==========================
            const perPage = 50; // mỗi trang 50 chương
            const totalPages = Math.ceil(story.chapters.length / perPage);
            let currentPage = 1;

            // --- Hàm render chương ---
            function renderChapters(page) {
                const start = (page - 1) * perPage;
                const end = start + perPage;
                const currentChaps = story.chapters.slice(start, end);

                // Chia 2 cột
                const half = Math.ceil(currentChaps.length / 2);
                const col1 = currentChaps.slice(0, half);
                const col2 = currentChaps.slice(half);

                chapterList.innerHTML = `
                <div class="col">
                    <ul class="list-unstyled mb-0">
                        ${col1.map(ch => `<li class="py-1 border-bottom"><a href="${urlChapter}" class="text-decoration-none">📘 ${ch}</a></li>`).join('')}
                    </ul>
                </div>
                <div class="col">
                    <ul class="list-unstyled mb-0">
                        ${col2.map(ch => `<li class="py-1 border-bottom"><a href="${urlChapter}" class="text-decoration-none">📘 ${ch}</a></li>`).join('')}
                    </ul>
                </div>
            `;

                renderPagination();
            }

            // --- Hàm render phân trang ---
            function renderPagination() {
                pagination.innerHTML = "";

                // Nút Prev
                const prevDisabled = currentPage === 1 ? "disabled" : "";
                pagination.insertAdjacentHTML(
                    "beforeend",
                    `<li class="page-item ${prevDisabled}">
                    <a class="page-link" href="#" data-page="${currentPage - 1}">&laquo;</a>
                </li>`
                );

                // Các số trang
                for (let i = 1; i <= totalPages; i++) {
                    pagination.insertAdjacentHTML(
                        "beforeend",
                        `<li class="page-item ${i === currentPage ? "active" : ""}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>`
                    );
                }

                // Nút Next
                const nextDisabled = currentPage === totalPages ? "disabled" : "";
                pagination.insertAdjacentHTML(
                    "beforeend",
                    `<li class="page-item ${nextDisabled}">
                    <a class="page-link" href="#" data-page="${currentPage + 1}">&raquo;</a>
                </li>`
                );
            }

            // --- Gắn sự kiện click phân trang ---
            pagination.addEventListener("click", (e) => {
                if (e.target.matches(".page-link")) {
                    e.preventDefault();
                    const page = Number(e.target.dataset.page);
                    if (page >= 1 && page <= totalPages) {
                        currentPage = page;
                        renderChapters(currentPage);
                        window.scrollTo({
                            top: 0,
                            behavior: "smooth"
                        });
                    }
                }
            });

            // Lần đầu render
            renderChapters(currentPage);



        } catch (err) {
            console.error("Lỗi khi tải dữ liệu:", err);
            storyInfo.innerHTML = `<p class="text-danger">Không thể tải dữ liệu truyện.</p>`;
        }
    });
</script>

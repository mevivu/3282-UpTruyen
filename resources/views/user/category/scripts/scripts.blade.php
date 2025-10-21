<script>
    document.addEventListener('DOMContentLoaded', async () => {
        // --- Lấy thể loại hiện tại ---
        const urlCategory = @json(route('user.home.category'));
        const urlStory = @json(route('user.home.story'));
        const params = new URLSearchParams(window.location.search);
        const currentGenre = params.get("genre") || "Thể loại chưa xác định";

        // --- Các phần tử DOM ---
        const title = document.querySelector('h3');
        const descBox = document.getElementById('genreDescBox');
        const desc = document.getElementById('genreDesc');
        const storyList = document.getElementById('storyList');
        const pagination = document.getElementById('pagination');
        const genreSidebar = document.getElementById('genreSidebar');
        // --- Nạp dữ liệu JSON ---
        const [storiesRes, genresRes, descRes] = await Promise.all([
            fetch('data/stories.json'),
            fetch('data/genres.json'),
            fetch('data/genre_descriptions.json')
        ]);

        const storiesData = await storiesRes.json();
        const genres = await genresRes.json();
        const genreDescriptions = await descRes.json();

        // --- Cập nhật tiêu đề ---
        title.textContent = currentGenre;

        // --- Mô tả thể loại ---
        const genreText = genreDescriptions[currentGenre];
        if (genreText) {
            desc.textContent = genreText;
            descBox.classList.remove('d-none');
        }

        // --- Render sidebar thể loại ---
        genres.forEach(g => {
            genreSidebar.insertAdjacentHTML('beforeend', `
      <div class="col">
        <a href="${urlCategory}?genre=${encodeURIComponent(g)}"
           class="text-decoration-none text-dark">${g}</a>
      </div>
    `);
        });

        // --- Lọc truyện theo thể loại ---
        const filtered = storiesData.filter(s => s.genre === currentGenre);

        // --- PHÂN TRANG ---
        let currentPage = 1;
        const perPage = 6;
        const totalPages = Math.ceil(filtered.length / perPage);

        function renderStories(page) {
            storyList.innerHTML = '';
            const start = (page - 1) * perPage;
            const end = start + perPage;
            const pageStories = filtered.slice(start, end);

            pageStories.forEach(s => {
                const el = `
    <div class="col-6 col-lg-4 mb-4">
      <div class="card h-100 shadow border-0">
        <img src="${s.img}" class="" alt="${s.title}" style="height:200px; object-fit:contain;">
        <div class="card-body p-3">
          <h6 class="card-title fw-semibold mb-1">
            <a href="${urlStory}?id=${encodeURIComponent(s.title)}" 
               class="text-decoration-none text-dark">
              ${s.title}
            </a>
          </h6>
          <p class="card-text text-muted small mb-2">✍ ${s.author}</p>
          <div>
            ${s.tags.map(t => `<span class="badge bg-success rounded-0 me-1">${t}</span>`).join('')}
            <span class="text-secondary small">Chương ${s.chapter}</span>
          </div>
        </div>
      </div>
    </div>
  `;
                storyList.insertAdjacentHTML('beforeend', el);
            });
        }

        function renderPagination() {
            pagination.innerHTML = '';

            // Nút trước
            const prevDisabled = currentPage === 1 ? 'disabled' : '';
            pagination.insertAdjacentHTML('beforeend', `
      <li class="page-item ${prevDisabled}">
        <a class="page-link" href="#" data-page="${currentPage - 1}">« Trước</a>
      </li>`);

            // Các số trang
            for (let i = 1; i <= totalPages; i++) {
                const active = i === currentPage ? 'active' : '';
                pagination.insertAdjacentHTML('beforeend', `
        <li class="page-item ${active}">
          <a class="page-link" href="#" data-page="${i}">${i}</a>
        </li>`);
            }

            // Nút sau
            const nextDisabled = currentPage === totalPages ? 'disabled' : '';
            pagination.insertAdjacentHTML('beforeend', `
      <li class="page-item ${nextDisabled}">
        <a class="page-link" href="#" data-page="${currentPage + 1}">Sau »</a>
      </li>`);
        }

        pagination.addEventListener('click', e => {
            e.preventDefault();
            const page = parseInt(e.target.dataset.page);
            if (!isNaN(page) && page >= 1 && page <= totalPages) {
                currentPage = page;
                renderStories(page);
                renderPagination();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        });

        // --- Khởi tạo ---
        renderStories(currentPage);
        renderPagination();
    });
</script>

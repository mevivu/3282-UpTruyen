<header>
  <nav class="navbar navbar-expand-lg sticky-top custom-navbar">
    <div class="container-fluid container-xxl">
      <a class="navbar-brand fw-bold fs-4" href="#">WEBCOMICS ✨</a>

      <!-- 🔹 Nút mở Offcanvas -->
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="offcanvas"
        data-bs-target="#offcanvasNavbar"
        aria-controls="offcanvasNavbar"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- 🔹 Offcanvas Sidebar Menu -->
      <div
        class="offcanvas offcanvas-start"
        tabindex="-1"
        id="offcanvasNavbar"
        aria-labelledby="offcanvasNavbarLabel"
      >
        <div class="offcanvas-header">
          <h5 class="offcanvas-title fw-bold" id="offcanvasNavbarLabel">
            WEBCOMICS ✨
          </h5>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
          ></button>
        </div>

        <div class="offcanvas-body">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#"
                >Mới Cập Nhật</a
              >
            </li>

            <!-- 🔹 Mega Dropdown -->
            <li class="nav-item dropdown dropdown-mega">
              <a
                class="nav-link dropdown-toggle"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Thể Loại
              </a>
              <div class="dropdown-menu p-3">
                <div class="container-fluid">
                  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2">
                    <div class="col">
                      <a class="dropdown-item" href="#">Tiên Hiệp</a>
                      <a class="dropdown-item" href="#">Kiếm Hiệp</a>
                      <a class="dropdown-item" href="#">Ngôn Tình</a>
                      <a class="dropdown-item" href="#">Đam Mỹ</a>
                      <a class="dropdown-item" href="#">Bách Hợp</a>
                      <a class="dropdown-item" href="#">Quân Sự</a>
                    </div>

                    <div class="col">
                      <a class="dropdown-item" href="#">Huyền Huyễn</a>
                      <a class="dropdown-item" href="#">Khoa Huyễn</a>
                      <a class="dropdown-item" href="#">Đô Thị</a>
                      <a class="dropdown-item" href="#">Dị Giới</a>
                      <a class="dropdown-item" href="#">Lịch Sử</a>
                      <a class="dropdown-item" href="#">Điền Văn</a>
                    </div>

                    <div class="col">
                      <a class="dropdown-item" href="#">Xuyên Không</a>
                      <a class="dropdown-item" href="#">Trọng Sinh</a>
                      <a class="dropdown-item" href="#">Nữ Cường</a>
                      <a class="dropdown-item" href="#">Sủng</a>
                      <a class="dropdown-item" href="#">Ngược</a>
                      <a class="dropdown-item" href="#">Hài Hước</a>
                    </div>

                    <div class="col">
                      <a class="dropdown-item" href="#">Truyện Teen</a>
                      <a class="dropdown-item" href="#">Light Novel</a>
                      <a class="dropdown-item" href="#">Hệ Thống</a>
                      <a class="dropdown-item" href="#">Gia Đấu</a>
                      <hr class="dropdown-divider" />
                      <a class="dropdown-item active" href="#"
                        >⭐ TOP Truyện Hot</a
                      >
                      <a class="dropdown-item" href="#">Xem Tất Cả Thể Loại</a>
                    </div>
                  </div>
                </div>
              </div>
            </li>

            <!-- 🔹 Dropdown thường -->
            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Phân loại theo Chương
              </a>
              <ul class="dropdown-menu">
                <li><h6 class="dropdown-header">Lọc theo số Chương</h6></li>
                <li><a class="dropdown-item" href="#">Dưới 50 Chương</a></li>
                <li><a class="dropdown-item" href="#">50 - 100 Chương</a></li>
                <li><a class="dropdown-item" href="#">100 - 300 Chương</a></li>
                <li><a class="dropdown-item" href="#">300 - 500 Chương</a></li>
                <li><a class="dropdown-item" href="#">Trên 500 Chương</a></li>
                <li><hr class="dropdown-divider" /></li>
                <li>
                  <a class="dropdown-item" href="#">Truyện Đã Hoàn Thành</a>
                </li>
              </ul>
            </li>
          </ul>

          <!-- 🔹 Thanh tìm kiếm + darkmode -->
          <div
            class="d-flex align-items-center flex-lg-row flex-column gap-3 mt-3 mt-lg-0"
          >
            <form role="search" class="w-100">
              <div class="input-group">
                <input
                  class="form-control"
                  type="search"
                  placeholder="Tìm kiếm truyện..."
                  aria-label="Tìm kiếm"
                />
                <button class="btn btn-outline-secondary" type="submit">
                  <i class="bi bi-search"></i>
                </button>
              </div>
            </form>

            <div class="form-check form-switch custom-darkmode-switch">
              <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="darkModeSwitch"
                aria-label="Chuyển đổi chế độ tối"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
</header>

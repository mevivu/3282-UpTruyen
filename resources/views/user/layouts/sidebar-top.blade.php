<link rel="stylesheet" href="{{asset('/user/assets/css/header.css')}}">

<header>
    <!-- 🔹 Navbar trên: Logo + Search + Login -->
    <nav class="navbar navbar-dark bg-dark header-custom-padding">
        <div class="container d-flex justify-content-between align-items-center">
            <!-- Logo -->
            <div class="header-logo navbar-brand">
                <a class="" href="#">
                    <img src="{{asset('/user/assets/logo/logo.png')}}" alt="Logo" class="img-fluid" style="height: 40px;">
                </a>
            </div>
            <!-- Mobile Toggle -->
            <!-- <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
                <span class="navbar-toggler-icon"></span>
            </button> -->
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Search -->
            <div class="search-box flex-grow-1 mx-3">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Tìm kiếm...">
                    <button class="btn btn-outline-light"><i class="fas fa-search"></i></button>
                </div>
            </div>

            <!-- Login -->
            <button id="btn-login" class="btn btn-primary">Đăng nhập</button>
        </div>
    </nav>

    <nav class="navbar d-lg-none navbar-dark bg-dark">
        <div class="offcanvas offcanvas-custom offcanvas-start bg-dark px-2 py-4" data-bs-scroll="true" tabindex="-1"
            id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item mx-3"><a class="nav-link active" href="#">Trang chủ</a></li>
                <li class="nav-item mx-3 dropdown dropdown-mega">
                    <a class="nav-link" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Thể loại</a>
                    <div class="dropdown-menu dropdown-menu-dark p-3" aria-labelledby="navGenres">
                        <div class="dropdown-grid">
                            <a class="dropdown-item" href="#">Siêu anh hùng</a>
                            <a class="dropdown-item" href="#">Võ thuật</a>
                            <a class="dropdown-item" href="#">Phiêu lưu</a>
                            <a class="dropdown-item" href="#">Ngôn tình</a>
                            <a class="dropdown-item" href="#">Drama</a>
                            <a class="dropdown-item" href="#">Slice of Life</a>
                            <a class="dropdown-item" href="#">Isekai</a>
                            <a class="dropdown-item" href="#">Huyền ảo</a>
                            <a class="dropdown-item" href="#">Huyền bí</a>
                            <a class="dropdown-item" href="#">Cyberpunk</a>
                            <a class="dropdown-item" href="#">Mecha</a>
                            <a class="dropdown-item" href="#">Không gian</a>
                            <a class="dropdown-item" href="#">Kinh dị</a>
                            <a class="dropdown-item" href="#">Hài hước</a>
                            <a class="dropdown-item" href="#">Lịch sử</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item mx-3 dropdown">
                    <a class="nav-link" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Phân loại theo chương</a>
                    <div class="dropdown-menu dropdown-menu-dark p-3" aria-labelledby="navChapters">
                        <div class="dropdown-grid">
                            <a class="dropdown-item" href="#">Dưới 100 chương</a>
                            <a class="dropdown-item" href="#">100 - 500 chương</a>
                            <a class="dropdown-item" href="#">500 - 1000 chương</a>
                            <a class="dropdown-item" href="#">Trên 1000 chương</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item mx-3 dropdown">
                    <a class="nav-link" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Xếp hạng</a>
                    <div class="dropdown-menu dropdown-menu-dark p-3" aria-labelledby="navRank">
                        <div class="dropdown-grid">
                            <a class="dropdown-item" href="#">Top ngày</a>
                            <a class="dropdown-item" href="#">Top tuần</a>
                            <a class="dropdown-item" href="#">Top tháng</a>
                            <a class="dropdown-item" href="#">Yêu thích</a>
                            <a class="dropdown-item" href="#">Mới cập nhật</a>
                            <a class="dropdown-item" href="#">Đã hoàn thành</a>
                            <a class="dropdown-item" href="#">Truyện ngẫu nhiên</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item mx-3"><a class="nav-link" href="#">Lịch sử</a></li>
                <li class="nav-item mx-3"><a class="nav-link" href="#">Yêu cầu dịch truyện</a></li>
                <li class="nav-item mx-3 nav-login"><a class="nav-link" href="#">Đăng nhập</a></li>
            </ul>
        </div>
    </nav>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sub-menu">
        <div class="container justify-content-center align-items-center">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item mx-3"><a class="nav-link active" href="{{route('user.home.index')}}">Trang chủ</a></li>
                <li class="nav-item mx-3 dropdown dropdown-mega">
                    <a class="nav-link" href="{{ route('user.home.category') }}" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Thể loại</a>
                    <div class="dropdown-menu dropdown-menu-dark p-3" aria-labelledby="navGenres">
                        <div class="dropdown-grid">
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Siêu anh hùng</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Võ thuật</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Phiêu lưu</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Ngôn tình</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Drama</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Slice of Life</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Isekai</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Huyền ảo</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Huyền bí</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Cyberpunk</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Mecha</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Không gian</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Kinh dị</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Hài hước</a>
                            <a class="dropdown-item" href="{{ route('user.home.category') }}">Lịch sử</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item mx-3 dropdown">
                    <a class="nav-link" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Phân loại theo chương</a>
                    <div class="dropdown-menu dropdown-menu-dark p-3" aria-labelledby="navChapters">
                        <div class="dropdown-grid">
                            <a class="dropdown-item" href="#">Dưới 100 chương</a>
                            <a class="dropdown-item" href="#">100 - 500 chương</a>
                            <a class="dropdown-item" href="#">500 - 1000 chương</a>
                            <a class="dropdown-item" href="#">Trên 1000 chương</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item mx-3 dropdown">
                    <a class="nav-link" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Xếp hạng</a>
                    <div class="dropdown-menu dropdown-menu-dark p-3" aria-labelledby="navRank">
                        <div class="dropdown-grid">
                            <a class="dropdown-item" href="#">Top ngày</a>
                            <a class="dropdown-item" href="#">Top tuần</a>
                            <a class="dropdown-item" href="#">Top tháng</a>
                            <a class="dropdown-item" href="#">Yêu thích</a>
                            <a class="dropdown-item" href="#">Mới cập nhật</a>
                            <a class="dropdown-item" href="#">Đã hoàn thành</a>
                            <a class="dropdown-item" href="#">Truyện ngẫu nhiên</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item mx-3"><a class="nav-link" href="#">Lịch sử</a></li>
                <li class="nav-item mx-3"><a class="nav-link" href="#">Yêu cầu dịch truyện</a></li>
                <li class="nav-item mx-3 nav-login"><a class="nav-link" href="#">Đăng nhập</a></li>
            </ul>
        </div>
    </nav>
</header>
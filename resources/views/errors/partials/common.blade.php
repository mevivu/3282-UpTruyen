<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>{{ $code ?? 'Lỗi' }} - {{ $title ?? 'Đã xảy ra lỗi' }}</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css'>
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Arvo'>
    @php
        $settingRepository = app()->make(App\Admin\Repositories\Setting\SettingRepository::class);
        $icon = $settingRepository->findByField('setting_key', 'site_icon')->plain_value;
    @endphp
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset($icon) }}" />
    <style>
        .page_error {
            padding: 40px 0;
            background: #fff;
            font-family: 'Arvo', serif;
        }

        .page_error img {
            width: 100%;
        }

        .error_bg {
            background-image: url('{{ asset('assets/gifs/dribbble_1.gif') }}');
            height: 400px;
            background-position: center;
        }

        .error_bg h1 {
            font-size: 80px;
        }

        .error_bg h3 {
            font-size: 80px;
        }

        .link_error {
            color: #fff !important;
            padding: 10px 20px;
            background: #39ac31;
            margin: 20px 0;
            display: inline-block;
        }

        .content_box_error {
            margin-top: -50px;
        }
    </style>
</head>

<body>
    <section class="page_error">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="col-sm-10 col-sm-offset-1 text-center">
                        <div class="error_bg">
                            <h1 class="text-center">{{ $code ?? 'Oops' }}</h1>
                        </div>
                        <div class="content_box_error">
                            <h3 class="h2">
                                {{ $title ?? 'Có lỗi xảy ra!' }}
                            </h3>
                            <p>{{ $message ?? 'Vui lòng thử lại sau hoặc quay về trang chủ.' }}</p>
                            <a href="{{ Route::has('user.index') ? route('user.index') : route('admin.dashboard') }}"
                                class="link_error">Quay về Trang chủ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>

@extends('user.layouts.master')

@push('libs-css')
    @include('user.story.styles.chapter')
@endpush

@php
    $title = 'Chương 1: Hồi Sinh Của Kiếm Giả';
    $chapter = "
    <p>Gió đêm thổi qua khe núi lạnh buốt, mang theo mùi máu tanh nồng nặc còn sót lại sau trận chiến. Giữa bãi đất
hoang đầy xác người và vũ khí gãy, một bóng người gục ngã, máu từ ngực hắn tuôn ra như suối. Đôi mắt hắn mở to,
ánh nhìn vẫn rực cháy dù sinh mệnh đã gần cạn kiệt.</p>\n
<p>Hắn là <strong>Lạc Thiên</strong> — thiên tài mạnh nhất của <em>Thiên Kiếm Tông</em> trong trăm năm qua. Ở tuổi
hai mươi, hắn đã lĩnh ngộ kiếm ý bậc ba, được tông chủ phong làm đệ tử chân truyền. Nhưng cũng chính vì vậy mà hắn
trở thành cái gai trong mắt nhiều kẻ. Từ đồng môn, bằng hữu cho đến người hắn từng xem như huynh đệ, tất cả đều
tham lam trước thiên phú của hắn. Ngày hắn phát hiện sư huynh cấu kết với Ma giáo, hắn chưa kịp báo lên tông môn thì
đã bị chính những người thân cận nhất vây giết.</p>\n
<p>“Các ngươi... phản bội ta?” – Lạc Thiên thở gấp, giọng khàn đặc vì máu tràn trong cổ họng. Hắn nhìn từng khuôn
mặt quen thuộc quanh mình, những kẻ mà ngày nào còn cùng hắn luyện công, nay lại đang giương kiếm chém xuống không
do dự.</p>\n
<p>“Ngươi quá mạnh, nếu để ngươi sống, cả tông môn này sẽ chỉ còn là cái bóng của ngươi!” – sư huynh hắn cười lạnh,
ánh mắt lóe lên tia ác độc. “Cái chết của ngươi... là để bọn ta được tự do.”</p>\n
<p>Thanh kiếm đâm xuyên qua ngực, nhưng Lạc Thiên vẫn nở một nụ cười nhạt. “Các ngươi có thể giết ta... nhưng kiếm
đạo của ta sẽ không bao giờ chết.” – Hắn nhắm mắt, để mặc máu chảy ướt đẫm mặt đất. Trong khoảnh khắc ấy, viên
<em>Kiếm Hồn Châu</em> trong cơ thể hắn tỏa sáng rực rỡ, linh lực cuộn trào dữ dội như cơn bão. Một tiếng nổ vang
lên, xé tan màn đêm.</p>\n
<hr>\n
<p>Khi mở mắt, hắn không còn nằm giữa chiến trường. Ánh nến vàng nhạt lay động, chiếu lên trần gỗ thấp, và không khí
tràn ngập mùi dược liệu. Hắn khẽ nhíu mày, cố gắng ngồi dậy nhưng cảm giác yếu ớt khiến toàn thân run lên. Một giọng
nói dịu dàng vang lên: “Ngươi tỉnh rồi à?”</p>\n
<p>Trước mặt hắn là một thiếu nữ mặc y phục xanh nhạt, gương mặt thanh tú, đôi mắt trong veo như nước suối đầu nguồn.
“Ta là <strong>Tô Linh</strong>, người của thôn Vân Giản. Ba ngày trước ta thấy ngươi ngã gục bên rìa rừng, nên mới
mang về đây.”</p>\n
<p>Lạc Thiên ngẩn người. Hắn nhớ rõ ràng mình đã chết, linh hồn tan rã cùng tiếng nổ của Kiếm Hồn Châu. Nhưng giờ
đây, hắn vẫn còn sống. Không những thế, cơ thể này còn trẻ hơn hắn trước kia vài tuổi. Khi soi vào mặt nước trong
chậu bên cạnh, hắn nhận ra khuôn mặt kia xa lạ nhưng ánh mắt lại vô cùng quen thuộc — đó chính là hắn, nhưng ở thời
niên thiếu!</p>\n
<p>“Ta... đã trọng sinh?” – Hắn lẩm bẩm, đôi tay run rẩy nắm chặt mép giường. Linh khí mỏng manh trong người dao động
nhẹ, như đang hồi sinh cùng với ý chí của hắn. Một cảm giác vừa sợ hãi vừa hưng phấn trào dâng.</p>\n
<p>Ba năm trước, hắn từng nghe truyền thuyết về <em>Kiếm Hồn Châu</em> — bảo vật có thể nghịch chuyển sinh tử, giúp
chủ nhân tái sinh trong luân hồi. Khi ấy hắn cho rằng đó chỉ là lời đồn, nào ngờ chính mình lại trở thành kẻ chứng
thực nó.</p>\n
<p>Tô Linh nhìn hắn với ánh mắt lo lắng. “Ngươi nghỉ đi, thương thế của ngươi rất nặng. Ta đã dùng hết dược thảo trong
thôn để cứu ngươi rồi.”</p>\n
<p>“Cảm ơn.” – Lạc Thiên đáp khẽ, nhưng trong lòng đã cuộn trào như sóng. Hắn khẽ nắm tay, cảm nhận linh lực yếu ớt
chảy trong kinh mạch. Dù chỉ còn một tia nhỏ nhoi, hắn vẫn thấy nó ấm áp đến lạ thường. “Ông trời cho ta cơ hội lần
hai... thì những kẻ từng phản bội, ta sẽ khiến chúng phải trả giá gấp ngàn lần.”</p>\n
<p>Bên ngoài, tiếng mưa bắt đầu rơi, tí tách trên mái ngói cũ. Trong căn phòng nhỏ, ánh nến lung lay phản chiếu lên
đôi mắt của Lạc Thiên, sáng rực như hai ngọn lửa không bao giờ tắt. Hắn biết rõ, con đường trước mặt sẽ đầy hiểm
nguy, nhưng trái tim đã từng chết một lần này sẽ không bao giờ lùi bước nữa.</p>\n
<p>Đêm ấy, hắn ngồi xếp bằng, vận hành linh khí còn sót lại trong cơ thể. Ánh sáng xanh nhạt dần bao phủ quanh thân
thể, và trong tâm trí hắn, hình ảnh thanh kiếm năm xưa lại hiện lên — thanh kiếm mà hắn từng dùng để bảo vệ tông
môn, cũng là thanh kiếm chứng kiến ngày hắn bị phản bội.</p>\n
<p>“Kiếm đạo... chưa kết thúc.” – Giọng hắn trầm thấp, nhưng kiên định như thép. Bên ngoài, sấm sét rền vang giữa màn
đêm, như lời đáp lại cho lời thề máu của một kẻ vừa trở về từ cõi chết.</p>
    ";
@endphp

@section('content')
    <main>
        <div class="main-container">
            <div class="header-card mb-3">
                <div aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Trang chủ</a></li>
                        <li class="breadcrumb-item"><a href="#">Tên truyện</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                    </ol>
                </div>
                <div class="">
                    <h2 class="card-title">Tên truyện</h2>
                    <div class="fs-6 fst-italic">Tác giả: Nguyễn Văn A</div>
                    <h4 class="card-title text-center" id="chapter-title">{{ $title }}</h4>
                    <div class="text-center fs-6 fst-italic">(Cập nhật lúc: 12:00 14/10/2025)</div>
                    <div class="image-container">
                        <img src="" alt="">
                    </div>
                    <div class="chapter-control mt-3">

                        <div class="prev-chapter">
                            <a href="#" class="btn-chapter shadow-sm bg-dark"><i class="fa fa-chevron-left"></i></a>
                        </div>

                        <div class="chapter-list">
                            <select class="form-select" id="chapter-select">
                                <option value="#">Chương 1: Nội dung</option>
                                <option value="#">Chương 2: Nội dung</option>
                                <option value="#">Chương 3: Nội dung</option>
                                <option value="#">Chương 4: Nội dung</option>
                                <option value="#">Chương 5: Nội dung</option>
                                <option value="#">Chương 6: Nội dung</option>
                                <option value="#">Chương 7: Nội dung</option>
                                <option value="#">Chương 8: Nội dung</option>
                                <option value="#">Chương 9: Nội dung</option>
                                <option value="#">Chương 10: Nội dung</option>
                            </select>
                        </div>
                        <div class="next-chapter">
                            <a href="#" class="btn-chapter shadow-sm bg-dark"><i class="fa fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content" id="chapter-content">
                {!! $chapter !!}
            </div>

            <div class="bottom-card">
                <div class="chapter-control mt-3">
                    <div class="prev-chapter">
                        <a href="#" class="btn-chapter shadow-sm bg-dark"><i class="fa fa-chevron-left"></i></a>
                    </div>

                    <div class="chapter-list">
                        <select class="form-select" id="chapter-select">
                            <option value="#">Chương 1: Nội dung</option>
                            <option value="#">Chương 2: Nội dung</option>
                            <option value="#">Chương 3: Nội dung</option>
                            <option value="#">Chương 4: Nội dung</option>
                            <option value="#">Chương 5: Nội dung</option>
                            <option value="#">Chương 6: Nội dung</option>
                            <option value="#">Chương 7: Nội dung</option>
                            <option value="#">Chương 8: Nội dung</option>
                            <option value="#">Chương 9: Nội dung</option>
                            <option value="#">Chương 10: Nội dung</option>
                        </select>
                    </div>
                    <div class="next-chapter">
                        <a href="#" class="btn-chapter shadow-sm bg-dark"><i class="fa fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <div class="btn-group dropstart" id="settings" data-bs-auto-close="outside">
        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-cog"></i>
        </button>

        <div class="dropdown-menu p-3 settings-menu">
            <form id="readerSettings" class="settings-grid">
                <div class="row g-2 align-items-center">
                    <!-- Ô màu thay cho select -->
                    <div class="col-6"><label class="form-label mb-0">Màu nền</label></div>
                    <div class="col-6">
                        <div id="bgPalette" class="palette" role="listbox" aria-label="Chọn màu nền"></div>
                        <!-- input ẩn để giữ logic cũ -->
                        <input id="bgColor" type="hidden" value="#f1f3f5">
                    </div>

                    <div class="col-6"><label for="fontFamily" class="form-label mb-0">Font chữ</label></div>
                    <div class="col-6">
                        <select id="fontFamily" class="form-select form-select-sm" size="1">
                            <!-- sẽ được JS điền từ danh sách FONTS -->
                        </select>
                    </div>

                    <div class="col-6"><label for="fontSize" class="form-label mb-0">Size chữ</label></div>
                    <div class="col-6">
                        <input id="fontSize" type="number" class="form-control form-control-sm" min="12"
                            max="48" step="1" value="18">
                    </div>

                    <div class="col-6"><label for="lineHeight" class="form-label mb-0">Chiều cao dòng</label></div>
                    <div class="col-6">
                        <select id="lineHeight" class="form-select form-select-sm">
                            <option value="1.4">140%</option>
                            <option value="1.6">160%</option>
                            <option value="1.8" selected>180%</option>
                            <option value="2">200%</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="button" id="resetBtn" class="btn btn-outline-warning btn-sm">Đặt lại</button>
                    <button type="button" id="applyBtn" class="btn btn-primary btn-sm">Áp dụng</button>
                </div>
            </form>
        </div>

    </div>
@endsection


@push('custom-js')
    @include('user.story.scripts.chapter')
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

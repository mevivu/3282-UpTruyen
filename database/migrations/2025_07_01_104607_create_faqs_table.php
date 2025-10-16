<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFaqsTable extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
        });

        $faqs = [
            [
                'title' => 'Chính sách bảo mật',
                'content' => 'Chúng tôi cam kết bảo mật thông tin cá nhân của bạn...'
            ],
            [
                'title' => 'Chính sách hoàn tiền',
                'content' => 'Bạn có thể yêu cầu hoàn tiền trong vòng 7 ngày...'
            ],
            [
                'title' => 'Làm sao để tạo tài khoản?',
                'content' => 'Bạn có thể tạo tài khoản bằng cách nhấn vào nút Đăng ký...'
            ],
            [
                'title' => 'Tôi quên mật khẩu, phải làm sao?',
                'content' => 'Bạn hãy sử dụng chức năng "Quên mật khẩu" để khôi phục...'
            ],
            [
                'title' => 'Chính sách bảo mật',
                'content' => 'Chúng tôi cam kết bảo mật thông tin cá nhân của bạn...'
            ],
            [
                'title' => 'Chính sách hoàn tiền',
                'content' => 'Bạn có thể yêu cầu hoàn tiền trong vòng 7 ngày...'
            ],
            [
                'title' => 'Làm sao để tạo tài khoản?',
                'content' => 'Bạn có thể tạo tài khoản bằng cách nhấn vào nút Đăng ký...'
            ],
            [
                'title' => 'Tôi quên mật khẩu, phải làm sao?',
                'content' => 'Bạn hãy sử dụng chức năng "Quên mật khẩu" để khôi phục...'
            ],
        ];

        foreach ($faqs as $item) {
            Faq::create($item);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
}

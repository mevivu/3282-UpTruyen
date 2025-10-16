<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeEvaluationCriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = [
            'Khả năng tự thực hiện công việc (Mức độ thường xuyên cần sự hổ trợ về chuyên môn của cấp trên hoặc đồng nghiệp khác)',
            'Mức độ thông hiểu các yêu cầu và trách nhiệm công việc / Khả năng tự mô tả trách nhiệm công việc',
            'Mức độ hiểu biết kiến thức không thuộc chuyên ngành, nghề chuyên môn nhưng có liên quan đến công việc',
            'Kiến thức về Luật pháp',
            'Kiến thức về hành chính nhân sự',
            'Kiến thức về kinh doanh',
            'Năng lực cải tiến (phương pháp / quy trình làm việc) để nâng cao hiệu quả công việc',
            'Khả năng thực hiện hướng dẫn công việc cho nhân viên mới và huấn luyện đào tạo nội bộ',
            'Am hiểu về hệ thống và nghiệp vụ kế toán',
            'Mức độ hiểu biết về hệ thống tổ chức công việc kế toán Công ty',
            'Nghiệp vụ kế toán chuyên ngành: Buôn bán xe, sữa chữa ô tô',
            'Ý thức kỷ luật và chủ động trong công việc',
            'Tính tổ chức kỷ luật: Mức độ tuân thủ các nguyên tắc và quy trình làm việc',
            'Mức độ tôn trọng và thực hiện đúng những cam kết đã thống nhất',
            'Tinh thần nỗ lực và kiên trì theo đuổi thực hiện đến cùng các mục tiêu công việc đã đề ra',
            'Trang phục / Đồng phục, đầu tóc, gọn gàng, lịch sự',
            'Đúng giờ (Khi làm việc / tham dự hội họp / tham gia đào tạo huấn luyện…)',
            'Giao tiếp bằng lời',
            'Báo cáo, văn bản',
            'Chủ trì hội họp',
            'Khả năng tự giải quyết vấn đề khi gặp khó khăn',
            'Khả năng phân tích và tiên liệu các tình huống rủi ro và đề ra giải pháp hành động ngăn chặn / khắc phục kịp thời',
            'Kỹ năng hoạch định: Thiết lập mục tiêu, lập kế hoạch, sử dụng nguồn lực, xác định rủi ro, ưu tiên công việc',
            'Điều chỉnh kế hoạch thích ứng với những hoàn cảnh thay đổi không lường trước',
            'Kỹ năng tổ chức: Xây dựng quy trình, kiểm soát thông tin, tổ chức nơi làm việc, ủy thác công việc',
            'Quản trị nhân sự: Tuyển chọn, định hướng, đào tạo và phát triển nhân viên',
            'Lãnh đạo: Gương mẫu, dẫn dắt, tạo động lực, giải quyết mâu thuẫn',
            'Kiểm soát: Quản lý nguồn lực, đo lường, điều phối, giám sát tài chính',
            'Kiểm soát định mức chi phí tại công ty',
            'Kiểm soát các giao dịch',
            'Mức độ đáp ứng đối với việc tính và nộp thuế cho nhà nước (môn bài, GTGT, TNDN, TNCN)',
            'Mức độ tuân thủ các nguyên tắc kế toán tài chính',
            'Kỹ năng quản lý thời gian để hoàn thành công việc',
            'Kiểm tra và xử lý chứng từ kế toán phát sinh (đúng, đủ, kịp thời)',
            'Tổ chức việc cập nhật dữ liệu kế toán vào phần mềm kịp thời chính xác',
            'Theo dõi doanh thu, chi phí hoạt động kinh doanh chính xác, kịp thời',
            'Thực hiện báo cáo theo quy định (đúng thời gian và chất lượng)',
            'Báo cáo tài chính, dòng tiền, báo cáo nhà nước và các báo cáo khác theo yêu cầu',
            'Mức độ đáp ứng yêu cầu về thời gian và chất lượng khi đưa ra tư vấn',
            'Mức độ giải quyết vấn đề (triệt để, chưa triệt để, không giải quyết)',
            'Khối lượng công việc hoàn thành (nhiều hơn / bằng / ít hơn so với năng lực)',
            'Bảo mật hồ sơ, tài liệu và thông tin công ty',
            'Bảo mật thông tin cá nhân',
            'Báo cáo trung thực',
            'Minh bạch trong công việc (từ chối lợi ích không chính đáng)',
            'Không thực hiện hành vi tiêu cực, chủ động báo cáo khi phát hiện vi phạm',
            'Bảo vệ tài sản công ty và chủ động hoàn trả tài sản',
            'Thái độ thiện chí trong công việc',
            'Khối lượng công việc hỗ trợ / phạm vi trách nhiệm nhận lãnh',
            'Khả năng xây dựng và duy trì mối quan hệ công việc nội bộ và bên ngoài',
            'Chủ động và linh hoạt trong phối hợp làm việc để đạt mục tiêu chung',
            'Tinh thần trách nhiệm',
            'Sự chuyên cần / Mức độ đảm bảo ngày công chuẩn',
            'Sự nhiệt tình / năng nổ trong công việc',
            'Nỗ lực cải tiến quy trình và hoàn thiện công việc',
            'Ý thức bảo quản trang thiết bị / phương tiện làm việc',
            'Ý thức tổ chức nơi làm việc ngăn nắp, sạch sẽ',
            'Tôn trọng cá nhân và quyền lợi chính đáng',
            'Quan hệ ứng xử: vui vẻ, hòa nhã, khiêm tốn, không nóng nảy',
            'Thái độ đối với cấp trên: trung thực, tôn trọng quyết định quản lý',
            'Thái độ giao tiếp: vui vẻ, thân thiện, biết lắng nghe',
            'Tinh thần hợp tác: nhanh chóng, tận tâm, chu đáo',
            'Mức độ hài lòng của đối tác / bộ phận khác',
            'Thái độ tham gia văn hóa công ty và sinh hoạt tập thể',
            'Ý thức chấp hành nội quy và quy định an toàn lao động',
            'Tinh thần cầu tiến, chủ động học hỏi trong công việc',
        ];

        foreach ($criteria as $name) {
            DB::table('employee_evaluation_criteria')->insert([
                'department' => 'accountingManager',
                'name' => $name,
                'score' => 0,
            ]);
        }
    }
}

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset(auth('admin')->user()->avatar) }}" />
    <title>Bảng Đánh Giá Nhân Viên</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            background: #f5f5f5;
            padding: 20px;
            font-size: 20px;
            /* global base size */
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #1e40af;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .logo {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 8px;
        }

        .logo img {
            max-height: 72px;
            width: auto;
            object-fit: contain;
        }

        .header-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            text-align: left;
            margin-top: 15px;
        }

        .header-info p {
            font-size: 18px;
            color: #374151;
        }

        .header-info strong {
            color: #1e40af;
        }

        .evaluation-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .evaluation-table th,
        .evaluation-table td {
            border: 1px solid #d1d5db;
            padding: 8px;
        }

        .evaluation-table th {
            background: #2563eb;
            color: white;
            font-weight: 600;
            text-align: center;
        }

        .evaluation-table td {
            background: #fff;
        }

        .level-1 {
            background: #dbeafe !important;
            font-weight: 700;
            font-size: 20px;
        }

        .level-2 {
            background: #eff6ff !important;
            font-weight: 600;
            padding-left: 15px !important;
            font-size: 18px;
        }

        .level-3 {
            padding-left: 25px !important;
            font-size: 17px;
        }

        .level-4 {
            padding-left: 40px !important;
            font-size: 17px;
        }

        .column-hierarchy {
            width: 40px;
            text-align: center;
            background: #f9fafb;
        }

        .column-title {
            min-width: 400px;
        }

        .column-score {
            width: 100px;
            text-align: center;
        }

        .score-input {
            width: 104px;
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            text-align: center;
            font-size: 17px;
        }

        .score-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .score-fixed {
            font-weight: 600;
            color: #1e40af;
        }

        .total-row {
            background: #fef3c7 !important;
            font-weight: 700;
            font-size: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        @media (max-width: 1024px) {
            .container {
                padding: 16px;
            }

            .header h1 {
                font-size: 28px;
            }

            .evaluation-table {
                font-size: 15px;
            }

            .score-input {
                width: 96px;
                font-size: 16px;
            }

            .column-title {
                min-width: 320px;
            }
        }

        @media (max-width: 768px) {
            .header-info {
                grid-template-columns: 1fr;
            }

            .evaluation-table th,
            .evaluation-table td {
                padding: 6px;
            }

            .score-input {
                width: 90px;
                padding: 8px;
                font-size: 16px;
            }

            .signature-section {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        .text-section {
            margin-bottom: 25px;
        }

        .text-section h3 {
            color: #1e40af;
            margin-bottom: 10px;
            font-size: 20px;
            border-left: 4px solid #2563eb;
            padding-left: 10px;
        }

        .text-section textarea {
            width: 100%;
            min-height: 100px;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-family: 'Times New Roman', Times, serif;
            font-size: 17px;
            resize: vertical;
        }

        .text-section textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .signature-section {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #e5e7eb;
        }

        .signature-box {
            text-align: center;
        }

        .signature-box h4 {
            color: #374151;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .signature-box p {
            margin: 5px 0;
            color: #6b7280;
            font-size: 16px;
        }

        .signature-box .name {
            font-weight: 700;
            color: #1e40af;
            font-size: 18px;
            margin-top: 60px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 36px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .btn-success {
            background: #16a34a;
            color: white;
        }

        .btn-success:hover {
            background: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .alert {
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: none;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }
    </style>
</head>

<body>
    @php
        $admin = auth('admin')->user();
        $selfScores = isset($appraisal) && $appraisal->self_scores ? json_decode($appraisal->self_scores, true) : [];
        $kttScores = isset($appraisal) && $appraisal->ktt_scores ? json_decode($appraisal->ktt_scores, true) : [];
        $totalsSelf = isset($appraisal) && $appraisal->totals_self ? json_decode($appraisal->totals_self, true) : [];
        $totalsKtt = isset($appraisal) && $appraisal->totals_ktt ? json_decode($appraisal->totals_ktt, true) : [];

        // Role flags
        $isSuperAdmin = $admin && $admin->hasRole('superAdmin');

        // Employee roles - các role nhân viên
        $isBusinessStaff = $admin && $admin->hasRole('businessStaff');
        $isProductionStaff = $admin && $admin->hasRole('productionStaff');
        $isWarehouseStaff = $admin && $admin->hasRole('warehouseStaff');
        $isProcurementStaff = $admin && $admin->hasRole('procurementStaff');
        $isAccountingStaff = $admin && $admin->hasRole('accountingStaff');
        $isRdStaff = $admin && $admin->hasRole('rdStaff');

        // Manager roles - các role quản lý
        $isBusinessManager = $admin && $admin->hasRole('businessManager');
        $isProductionManager = $admin && $admin->hasRole('productionManager');
        $isWarehouseManager = $admin && $admin->hasRole('warehouseManager');
        $isProcurementManager = $admin && $admin->hasRole('procurementManager');
        $isAccountingManager = $admin && $admin->hasRole('accountingManager');
        $isRdManager = $admin && $admin->hasRole('rdManager');
        $isBusinessAdmin = $admin && $admin->hasRole('businessAdmin');

        // Edit permissions
        $canEditSelf = $isAccountingStaff; // chỉ nhân viên kế toán
        $canEditKTT = $isAccountingManager; // chỉ trưởng phòng kế toán
        $canEditHR = false; // placeholder cho phòng nhân sự
        $canEditDirector = $isSuperAdmin; // chỉ Super Admin
        $canEditFinal = $isSuperAdmin; // chỉ Super Admin
    @endphp
    <div class="container">
        <div class="alert alert-success" id="alertSuccess">Lưu đánh giá thành công!</div>
        <div class="alert alert-error" id="alertError">Có lỗi xảy ra. Vui lòng thử lại!</div>

        <div class="header">
            <div class="logo">
                <img style="max-height: 150px" class="img-fluid mx-auto"
                    src="{{ asset('assets/images/main-logo.png') }}" alt="Logo">
            </div>
            <h1>BẢNG ĐÁNH GIÁ NHÂN VIÊN</h1>
            <div class="header-info">
                <p><strong>Kỳ đánh giá:</strong> {{ $currentPeriod ?? '' }}</p>
                <p><strong>Họ và tên:</strong> {{ $appraisal->employee_name ?? ($instance->fullname ?? '') }}</p>
                <p><strong>Chức danh công việc:</strong> {{ $appraisal->position ?? ($instance->position ?? '') }}</p>
                <p><strong>Phòng ban:</strong> {{ $appraisal->department ?? ($instance->department ?? '') }}</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="evaluation-table">
                <thead>
                    <tr>
                        <th class="column-hierarchy">C1</th>
                        <th class="column-hierarchy">C2</th>
                        <th class="column-hierarchy">C3</th>
                        <th class="column-hierarchy">C4</th>
                        <th class="column-title">Tiêu chí</th>
                        <th class="column-score">Điểm<br>chuẩn</th>
                        <th class="column-score">Điểm tự<br>đánh giá</th>
                        <th class="column-score">KTT<br>Đánh giá</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- TÍNH CHUYÊN NGHIỆP -->
                    <tr class="level-1">
                        <td class="column-hierarchy">1</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="column-title">TÍNH CHUYÊN NGHIỆP</td>
                        <td class="column-score score-fixed">19,0</td>
                        <td class="column-score score-fixed" id="self_total_chuyen_nghiep">0,0</td>
                        <td class="column-score score-fixed" id="ktt_total_chuyen_nghiep">0,0</td>
                    </tr>

                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Kỹ năng chuyên môn</td>
                        <td class="column-score score-fixed">9,0</td>
                        <td class="column-score score-fixed" id="self_ky_nang">0,0</td>
                        <td class="column-score score-fixed" id="ktt_ky_nang">0,0</td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Khả năng tự thực hiện công việc</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_5"
                                @if (!$canEditSelf) disabled @endif>
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_5"
                                @if (!$canEditKTT) disabled @endif>
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Năng lực sáng tạo / Cải tiến phương thức làm việc</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_6">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_6">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Kinh nghiệm làm việc trong lĩnh vực chuyên môn</td>
                        <td class="column-score score-fixed">2,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_7">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_7">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Am hiểu về hệ thống và nghiệp vụ kế toán</td>
                        <td class="column-score score-fixed">2,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_8">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_8">
                        </td>
                    </tr>

                    <tr class="level-4">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">4</td>
                        <td class="column-title">Mức độ hiểu biết về hệ thống kế toán Công ty</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_9">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_9">
                        </td>
                    </tr>

                    <tr class="level-4">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">4</td>
                        <td class="column-title">Nghiệp vụ kế toán chuyên ngành: Buôn bán xe, sửa chữa ô tô</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_10">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_10">
                        </td>
                    </tr>

                    <!-- KỶ LUẬT -->
                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Kỷ luật</td>
                        <td class="column-score score-fixed">4,0</td>
                        <td class="column-score score-fixed" id="self_ky_luat">0,0</td>
                        <td class="column-score score-fixed" id="ktt_ky_luat">0,0</td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Ý thức kỷ luật và chấp động trong công việc</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_luat" name="self_kl_1">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_luat" name="ktt_kl_1">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Tinh tổ chức kỷ luật: Mức độ tuân thủ các nguyên tắc</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_luat" name="self_kl_2">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_luat" name="ktt_kl_2">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Mức độ tôn trọng và thực hiện đúng cam kết</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_luat" name="self_kl_3">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_luat" name="ktt_kl_3">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Tinh thần nỗ lực và kiên trì theo đuổi mục tiêu</td>
                        <td class="column-score score-fixed">1,00</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_luat" name="self_kl_4">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_luat" name="ktt_kl_4">
                        </td>
                    </tr>

                    <!-- TÁC PHONG -->
                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Tác phong</td>
                        <td class="column-score score-fixed">1,5</td>
                        <td class="column-score score-fixed" id="self_tac_phong">0,0</td>
                        <td class="column-score score-fixed" id="ktt_tac_phong">0,0</td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Trang phục / Đồng phục, đầu tóc, gọn gàng</td>
                        <td class="column-score score-fixed">0,50</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input self-score" data-group="tac_phong" name="self_tp_1">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input ktt-score" data-group="tac_phong" name="ktt_tp_1">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Đúng giờ (làm việc, họp, đào tạo)</td>
                        <td class="column-score score-fixed">1,00</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="tac_phong" name="self_tp_2">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="tac_phong" name="ktt_tp_2">
                        </td>
                    </tr>

                    <!-- TRÌNH BÀY -->
                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Khả năng trình bày, truyền đạt thông tin</td>
                        <td class="column-score score-fixed">2,0</td>
                        <td class="column-score score-fixed" id="self_trinh_bay">0,0</td>
                        <td class="column-score score-fixed" id="ktt_trinh_bay">0,0</td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Giao tiếp bằng lời</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="trinh_bay" name="self_tb_1">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="trinh_bay" name="ktt_tb_1">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Báo cáo, văn bản</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="trinh_bay" name="self_tb_2">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="trinh_bay" name="ktt_tb_2">
                        </td>
                    </tr>

                    <!-- CHỦ ĐỘNG -->
                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Tinh chủ động giải quyết vấn đề</td>
                        <td class="column-score score-fixed">2,50</td>
                        <td class="column-score score-fixed" id="self_chu_dong">0,0</td>
                        <td class="column-score score-fixed" id="ktt_chu_dong">0,0</td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Khả năng tự giải quyết vấn đề khi gặp khó khăn</td>
                        <td class="column-score score-fixed">1,50</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1.5"
                                class="score-input self-score" data-group="chu_dong" name="self_cd_1">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1.5"
                                class="score-input ktt-score" data-group="chu_dong" name="ktt_cd_1">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Khả năng phân tích và đề ra giải pháp hành động</td>
                        <td class="column-score score-fixed">1,00</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="chu_dong" name="self_cd_2">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="chu_dong" name="ktt_cd_2">
                        </td>
                    </tr>

                    <!-- HIỆU QUẢ -->
                    <tr class="level-1">
                        <td class="column-hierarchy">1</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="column-title">HIỆU QUẢ</td>
                        <td class="column-score score-fixed">56,0</td>
                        <td class="column-score score-fixed" id="self_total_hieu_qua">0,0</td>
                        <td class="column-score score-fixed" id="ktt_total_hieu_qua">0,0</td>
                    </tr>

                    <!-- HIỆU QUẢ CÔNG VIỆC -->
                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Khả năng thực hiện công việc</td>
                        <td class="column-score score-fixed">50,0</td>
                        <td class="column-score score-fixed" id="self_hieu_qua_cv">0,0</td>
                        <td class="column-score score-fixed" id="ktt_hieu_qua_cv">0,0</td>
                    </tr>

                    <!-- Add simplified version with key criteria -->
                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Giảm sát tài chính tại công ty (tổng 11 điểm)</td>
                        <td class="column-score score-fixed">11,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="11"
                                class="score-input self-score" data-group="hieu_qua_cv" name="self_hq_group1">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="11"
                                class="score-input ktt-score" data-group="hieu_qua_cv" name="ktt_hq_group1">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Báo cáo công ty nhà cung cấp (tổng 22 điểm)</td>
                        <td class="column-score score-fixed">22,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="22"
                                class="score-input self-score" data-group="hieu_qua_cv" name="self_hq_group2">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="22"
                                class="score-input ktt-score" data-group="hieu_qua_cv" name="ktt_hq_group2">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Lưu trữ chứng từ kế toán (tổng 10 điểm)</td>
                        <td class="column-score score-fixed">10,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="10"
                                class="score-input self-score" data-group="hieu_qua_cv" name="self_hq_group3">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="10"
                                class="score-input ktt-score" data-group="hieu_qua_cv" name="ktt_hq_group3">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Các tiêu chí khác về chất lượng công việc (tổng 7 điểm)</td>
                        <td class="column-score score-fixed">7,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="7"
                                class="score-input self-score" data-group="hieu_qua_cv" name="self_hq_group4">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="7"
                                class="score-input ktt-score" data-group="hieu_qua_cv" name="ktt_hq_group4">
                        </td>
                    </tr>

                    <!-- MỨC ĐỘ HOÀN THÀNH -->
                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Mức độ hoàn thành công việc</td>
                        <td class="column-score score-fixed">5,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="5"
                                class="score-input self-score" data-group="hieu_qua_ht" name="self_hoan_thanh">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="5"
                                class="score-input ktt-score" data-group="hieu_qua_ht" name="ktt_hoan_thanh">
                        </td>
                    </tr>

                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Có sáng kiến mang lại hiệu quả về mặt thời gian</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="hieu_qua_sk" name="self_sang_kien">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="hieu_qua_sk" name="ktt_sang_kien">
                        </td>
                    </tr>

                    <!-- TRUNG THỰC -->
                    <tr class="level-1">
                        <td class="column-hierarchy">1</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="column-title">TÍNH TRUNG THỰC</td>
                        <td class="column-score score-fixed">5</td>
                        <td class="column-score score-fixed" id="self_total_trung_thuc">0</td>
                        <td class="column-score score-fixed" id="ktt_total_trung_thuc">0</td>
                    </tr>

                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Bảo mật thông tin</td>
                        <td class="column-score score-fixed">2</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input self-score" data-group="trung_thuc_bm" name="self_bao_mat">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input ktt-score" data-group="trung_thuc_bm" name="ktt_bao_mat">
                        </td>
                    </tr>

                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Báo cáo trung thực</td>
                        <td class="column-score score-fixed">1</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="trung_thuc_bc" name="self_bao_cao_tt">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="trung_thuc_bc" name="ktt_bao_cao_tt">
                        </td>
                    </tr>

                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Minh bạch: Từ chối lợi ích ảnh hưởng đến công ty</td>
                        <td class="column-score score-fixed">0,5</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input self-score" data-group="trung_thuc_mb1" name="self_minh_bach1">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input ktt-score" data-group="trung_thuc_mb1" name="ktt_minh_bach1">
                        </td>
                    </tr>

                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Hành vi: Không thực hiện hành vi tiêu cực</td>
                        <td class="column-score score-fixed">0,5</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input self-score" data-group="trung_thuc_mb2" name="self_minh_bach2">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input ktt-score" data-group="trung_thuc_mb2" name="ktt_minh_bach2">
                        </td>
                    </tr>

                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Bảo vệ tài sản công ty</td>
                        <td class="column-score score-fixed">1</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="trung_thuc_ts" name="self_tai_san">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="trung_thuc_ts" name="ktt_tai_san">
                        </td>
                    </tr>

                    <!-- HỢP TÁC -->
                    <tr class="level-1">
                        <td class="column-hierarchy">1</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="column-title">TÍNH HỢP TÁC</td>
                        <td class="column-score score-fixed">10,0</td>
                        <td class="column-score score-fixed" id="self_total_hop_tac">0,0</td>
                        <td class="column-score score-fixed" id="ktt_total_hop_tac">0,0</td>
                    </tr>

                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Hỗ trợ</td>
                        <td class="column-score score-fixed">4,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="4"
                                class="score-input self-score" data-group="hop_tac_ht" name="self_hop_tac_ht">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="4"
                                class="score-input ktt-score" data-group="hop_tac_ht" name="ktt_hop_tac_ht">
                        </td>
                    </tr>
                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Mức độ quan tâm đến mục tiêu chung</td>
                        <td class="column-score score-fixed">2,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input self-score" data-group="hop_tac_mt" name="self_hop_tac_mt">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input ktt-score" data-group="hop_tac_mt" name="ktt_hop_tac_mt">
                        </td>
                    </tr>
                    <tr class="level-2">
                        <td></td>
                        <td class="column-hierarchy">2</td>
                        <td></td>
                        <td></td>
                        <td class="column-title">Kỹ năng làm việc theo nhóm</td>
                        <td class="column-score score-fixed">4,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="4"
                                class="score-input self-score" data-group="hop_tac_nhom" name="self_hop_tac_nhom">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="4"
                                class="score-input ktt-score" data-group="hop_tac_nhom" name="ktt_hop_tac_nhom">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Mức độ thông hiểu các yêu cầu và trách nhiệm công việc</td>
                        <td class="column-score score-fixed">2,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_2">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="2"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_2">
                        </td>
                    </tr>

                    <tr class="level-3">
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">3</td>
                        <td></td>
                        <td class="column-title">Mức độ hiểu biết kiến thức không thuộc chuyên ngành</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_3">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_3">
                        </td>
                    </tr>

                    <tr class="level-4">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">4</td>
                        <td class="column-title">Mức độ hiểu biết kiến thức không thuộc chuyên ngành</td>
                        <td class="column-score score-fixed">1,0</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_3">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="1"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_3">
                        </td>
                    </tr>

                    <tr class="level-4">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">4</td>
                        <td class="column-title">Kiến thức về Luật pháp</td>
                        <td class="column-score score-fixed">0,5</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_4">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_4">
                        </td>
                    </tr>

                    <tr class="level-4">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="column-hierarchy">4</td>
                        <td class="column-title">Kiến thức về hành chính nhân sự</td>
                        <td class="column-score score-fixed">0,5</td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input self-score" data-group="ky_nang" name="self_cn_5">
                        </td>
                        <td class="column-score">
                            <input type="number" step="0.01" min="0" max="0.5"
                                class="score-input ktt-score" data-group="ky_nang" name="ktt_cn_11">
                        </td>
                    </tr>

                    <!-- TỔNG CỘNG & KẾT THÚC BẢNG -->
                    <tr class="total-row">
                        <td class="column-hierarchy"></td>
                        <td class="column-hierarchy"></td>
                        <td class="column-hierarchy"></td>
                        <td class="column-hierarchy"></td>
                        <td class="column-title">TỔNG CỘNG</td>
                        <td class="column-score score-fixed">100,0</td>
                        <td class="column-score score-fixed" id="self_grand_total">0,0</td>
                        <td class="column-score score-fixed" id="ktt_grand_total">0,0</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('employee.appraisal.save', ['id' => $instance->id]) }}"
            id="appraisalForm">
            @csrf
            <input type="hidden" name="period" value="{{ $currentPeriod ?? '' }}">
            <input type="hidden" name="employee_name"
                value="{{ $appraisal->employee_name ?? ($instance->fullname ?? '') }}">
            <input type="hidden" name="position" value="{{ $appraisal->position ?? ($instance->position ?? '') }}">
            <input type="hidden" name="department"
                value="{{ $appraisal->department ?? ($instance->department ?? '') }}">

            <input type="hidden" name="totals[self][chuyen_nghiep]" id="input_self_total_chuyen_nghiep">
            <input type="hidden" name="totals[ktt][chuyen_nghiep]" id="input_ktt_total_chuyen_nghiep">
            <input type="hidden" name="totals[self][hieu_qua]" id="input_self_total_hieu_qua">
            <input type="hidden" name="totals[ktt][hieu_qua]" id="input_ktt_total_hieu_qua">
            <input type="hidden" name="totals[self][trung_thuc]" id="input_self_total_trung_thuc">
            <input type="hidden" name="totals[ktt][trung_thuc]" id="input_ktt_total_trung_thuc">
            <input type="hidden" name="totals[self][hop_tac]" id="input_self_total_hop_tac">
            <input type="hidden" name="totals[ktt][hop_tac]" id="input_ktt_total_hop_tac">
            <input type="hidden" name="totals[self][grand]" id="input_self_grand_total">
            <input type="hidden" name="totals[ktt][grand]" id="input_ktt_grand_total">

            <div class="text-section">
                <h3>ĐÁNH GIÁ P.NS</h3>
                <textarea name="hr_review" placeholder="Nhập nhận xét của Phòng Nhân sự..."
                    @if (!$canEditHR) readonly @endif>{{ old('hr_review', $appraisal->hr_review ?? '') }}</textarea>
            </div>

            <div class="text-section">
                <h3>ĐÁNH GIÁ GIÁM ĐỐC CÔNG TY</h3>
                <textarea name="director_review" placeholder="Nhập nhận xét của Giám đốc..."
                    @if (!$canEditDirector) readonly @endif>{{ old('director_review', $appraisal->director_review ?? '') }}</textarea>
            </div>

            <div class="text-section">
                <h3>KẾT QUẢ XẾP LOẠI</h3>
                <textarea name="final_result" placeholder="Nhập kết quả xếp loại cuối cùng..."
                    @if (!$canEditFinal) readonly @endif>{{ old('final_result', $appraisal->final_result ?? '') }}</textarea>
            </div>

            <div class="signature-section">
                <div class="signature-box">
                    <h4>Người tự đánh giá</h4>
                    <p>(Ký và ghi rõ họ & tên)</p>
                    <p class="name">{{ $appraisal->employee_name ?? ($instance->fullname ?? '') }}</p>
                    <p>Ngày cập nhật: {{ now()->format('d/m/Y') }}</p>
                </div>
                <div class="signature-box">
                    <h4>Người đánh giá</h4>
                    <p>(Ký và ghi rõ họ & tên)</p>
                    <p class="name">{{ config('app.name') }} - Giám đốc</p>
                    <p>Ngày cập nhật: {{ now()->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="action-buttons">
                <button type="submit" class="btn btn-success">Lưu đánh giá</button>
            </div>
        </form>

        <script>
            (function() {
                // Flash alerts
                try {
                    var hasSuccess = @json(session('success') ? true : false);
                    if (hasSuccess) {
                        var s = document.getElementById('alertSuccess');
                        if (s) s.style.display = 'block';
                    }
                } catch (e) {}

                // Permission flags from backend
                const canEditSelf = @json($canEditSelf ?? false);
                const canEditKTT = @json($canEditKTT ?? false);
                const canEditHR = @json($canEditHR ?? false);
                const canEditDirector = @json($canEditDirector ?? false);
                const canEditFinal = @json($canEditFinal ?? false);

                // Apply readonly rules so values still submit
                function applyPermissions() {
                    document.querySelectorAll('.self-score').forEach((el) => {
                        el.readOnly = !canEditSelf;
                        el.classList.toggle('readonly', !canEditSelf);
                    });
                    document.querySelectorAll('.ktt-score').forEach((el) => {
                        el.readOnly = !canEditKTT;
                        el.classList.toggle('readonly', !canEditKTT);
                    });
                    const hr = document.querySelector('textarea[name="hr_review"]');
                    if (hr) hr.readOnly = !canEditHR;
                    const dr = document.querySelector('textarea[name="director_review"]');
                    if (dr) dr.readOnly = !canEditDirector;
                    const fr = document.querySelector('textarea[name="final_result"]');
                    if (fr) fr.readOnly = !canEditFinal;
                }

                const format = (n) => n.toLocaleString('vi-VN', {
                    minimumFractionDigits: 1,
                    maximumFractionDigits: 1
                });
                const groupIds = {
                    chuyen_nghiep: ['ky_nang', 'ky_luat', 'tac_phong', 'trinh_bay', 'chu_dong'],
                    hieu_qua: ['hieu_qua_cv', 'hieu_qua_ht', 'hieu_qua_sk'],
                    trung_thuc: ['trung_thuc_bm', 'trung_thuc_bc', 'trung_thuc_mb1', 'trung_thuc_mb2', 'trung_thuc_ts'],
                    hop_tac: ['hop_tac_ht', 'hop_tac_mt', 'hop_tac_nhom']
                };
                const mainCategories = ['chuyen_nghiep', 'hieu_qua', 'trung_thuc', 'hop_tac'];

                // Prefill values from backend JSON
                const selfScores = @json($selfScores);
                const kttScores = @json($kttScores);
                const totalsSelf = @json($totalsSelf);
                const totalsKtt = @json($totalsKtt);

                function prefill() {
                    Object.entries(selfScores || {}).forEach(([k, v]) => {
                        const el = document.querySelector(`[name="${k}"]`);
                        if (el && (v || v === 0)) el.value = String(v);
                    });
                    Object.entries(kttScores || {}).forEach(([k, v]) => {
                        const el = document.querySelector(`[name="${k}"]`);
                        if (el && (v || v === 0)) el.value = String(v);
                    });
                    // totals hidden
                    if (totalsSelf) {
                        Object.entries(totalsSelf).forEach(([k, v]) => {
                            const el = document.querySelector(`[name="totals[self][${k}]"]`);
                            if (el) el.value = v;
                        });
                    }
                    if (totalsKtt) {
                        Object.entries(totalsKtt).forEach(([k, v]) => {
                            const el = document.querySelector(`[name="totals[ktt][${k}]"]`);
                            if (el) el.value = v;
                        });
                    }
                }

                // Make inputs accept ,5 or .5 via JS while keeping validation
                function setupInputs() {
                    document.querySelectorAll('.self-score, .ktt-score').forEach((el) => {
                        const min = el.getAttribute('min') ?? '0';
                        const max = el.getAttribute('max') ?? '0';
                        el.dataset.min = min;
                        el.dataset.max = max;
                        el.removeAttribute('min');
                        el.removeAttribute('max');
                        try {
                            el.type = 'text';
                        } catch (_) {}
                        el.setAttribute('inputmode', 'decimal');
                        if (!el.placeholder) el.placeholder = `0 - ${max}`;
                    });
                }

                function readNumeric(el) {
                    let s = (el.value || '').toString().trim();
                    if (!s) return 0;
                    s = s.replace(',', '.');
                    if (s.startsWith('.')) s = '0' + s; // .5 -> 0.5
                    const v = parseFloat(s);
                    if (isNaN(v)) return 0;
                    const min = parseFloat((el.dataset.min || '0').replace(',', '.')) || 0;
                    const max = parseFloat((el.dataset.max || '0').replace(',', '.')) || 0;
                    if (v < min) return min;
                    if (max > 0 && v > max) return max;
                    return v;
                }

                function sumGroup(prefix, groupName) {
                    const selector = prefix === 'self' ? '.self-score' : '.ktt-score';
                    let total = 0;
                    document.querySelectorAll(`${selector}[data-group="${groupName}"]`).forEach((el) => {
                        total += readNumeric(el);
                    });
                    return total;
                }

                function updateSubGroupTotals() {
                    // Update all C2 rows based on their C3/C4 inputs
                    const allGroups = Array.from(new Set(Object.values(groupIds).flat()));
                    allGroups.forEach((g) => {
                        const selfSum = sumGroup('self', g);
                        const kttSum = sumGroup('ktt', g);
                        const selfEl = document.getElementById(`self_${g}`);
                        const kttEl = document.getElementById(`ktt_${g}`);
                        if (selfEl) selfEl.textContent = format(selfSum);
                        if (kttEl) kttEl.textContent = format(kttSum);
                    });
                }

                function updateCategoryTotals() {
                    // Update C1 totals based on their C2 groups
                    let grandSelf = 0,
                        grandKtt = 0;
                    Object.keys(groupIds).forEach((cat) => {
                        const selfCat = groupIds[cat].reduce((s, g) => s + sumGroup('self', g), 0);
                        const kttCat = groupIds[cat].reduce((s, g) => s + sumGroup('ktt', g), 0);
                        const selfCell = document.getElementById(`self_total_${cat}`);
                        const kttCell = document.getElementById(`ktt_total_${cat}`);
                        if (selfCell) selfCell.textContent = format(selfCat);
                        if (kttCell) kttCell.textContent = format(kttCat);
                        const inSelf = document.getElementById(`input_self_total_${cat}`);
                        const inKtt = document.getElementById(`input_ktt_total_${cat}`);
                        if (inSelf) inSelf.value = selfCat.toFixed(2);
                        if (inKtt) inKtt.value = kttCat.toFixed(2);
                        if (mainCategories.includes(cat)) {
                            grandSelf += selfCat;
                            grandKtt += kttCat;
                        }
                    });
                    document.getElementById('self_grand_total').textContent = format(grandSelf);
                    document.getElementById('ktt_grand_total').textContent = format(grandKtt);
                    document.getElementById('input_self_grand_total').value = grandSelf.toFixed(2);
                    document.getElementById('input_ktt_grand_total').value = grandKtt.toFixed(2);
                }
                document.addEventListener('input', function(e) {
                    if (e.target.matches('.self-score, .ktt-score')) {
                        // While typing, don't force the value; just recompute totals using sanitized read
                        updateSubGroupTotals();
                        updateCategoryTotals();
                    }
                });
                document.addEventListener('blur', function(e) {
                    if (e.target.matches('.self-score, .ktt-score')) {
                        const el = e.target;
                        const v = readNumeric(el);
                        el.value = v.toString();
                        updateSubGroupTotals();
                        updateCategoryTotals();
                    }
                }, true);
                setupInputs();
                prefill();
                applyPermissions();
                updateSubGroupTotals();
                updateCategoryTotals();
            })();
        </script>

    </div>
</body>

</html>

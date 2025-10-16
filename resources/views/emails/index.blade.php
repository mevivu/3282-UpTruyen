<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hộp thư đến</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --background: 0 0% 100%;
            --foreground: 222.2 84% 4.9%;
            --card: 0 0% 100%;
            --card-foreground: 222.2 84% 4.9%;
            --popover: 0 0% 100%;
            --popover-foreground: 222.2 84% 4.9%;
            --primary: 142.1 76.2% 36.3%;
            --primary-foreground: 355.7 100% 97.3%;
            --secondary: 210 40% 94%;
            --secondary-foreground: 222.2 84% 4.9%;
            --muted: 210 40% 96%;
            --muted-foreground: 215.4 16.3% 46.9%;
            --accent: 210 40% 94%;
            --accent-foreground: 222.2 84% 4.9%;
            --destructive: 0 84.2% 60.2%;
            --destructive-foreground: 210 40% 98%;
            --border: 214.3 31.8% 91.4%;
            --input: 214.3 31.8% 91.4%;
            --ring: 142.1 76.2% 36.3%;
            --radius: 0.5rem;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: hsl(var(--muted));
            color: hsl(var(--foreground));
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .card {
            background-color: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
        }

        .header {
            padding: 1.5rem;
            border-bottom: 1px solid hsl(var(--border));
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: 600;
            color: hsl(var(--foreground));
        }

        .header-icon {
            color: hsl(var(--primary));
        }

        .stats {
            display: flex;
            gap: 2rem;
            margin-left: auto;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            display: block;
            font-size: 1.25rem;
            font-weight: 600;
            color: hsl(var(--primary));
        }

        .stat-label {
            font-size: 0.875rem;
            color: hsl(var(--muted-foreground));
        }

        .email-list {
            max-height: 60vh;
            overflow-y: auto;
        }

        .email-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid hsl(var(--border));
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            color: inherit;
        }

        .email-item:hover {
            background-color: hsl(var(--accent));
            text-decoration: none;
            color: inherit;
        }

        .email-item:last-child {
            border-bottom: none;
        }

        .email-content {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .email-from {
            font-weight: 500;
            color: hsl(var(--foreground));
            min-width: 200px;
            flex-shrink: 0;
        }

        .email-subject {
            font-weight: 500;
            color: hsl(var(--foreground));
            flex: 1;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .email-snippet {
            color: hsl(var(--muted-foreground));
            font-size: 0.875rem;
            flex: 2;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .email-date {
            color: hsl(var(--muted-foreground));
            font-size: 0.875rem;
            white-space: nowrap;
            min-width: 120px;
            text-align: right;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            outline: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, hsl(var(--primary)), hsl(var(--primary) / 0.8));
            color: hsl(var(--primary-foreground));
            padding: 0.75rem 1.5rem;
            box-shadow: 0 2px 4px rgb(0 0 0 / 0.1);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgb(0 0 0 / 0.15);
        }

        .btn-secondary {
            background-color: hsl(var(--secondary));
            color: hsl(var(--secondary-foreground));
            padding: 0.75rem 1.5rem;
            border: 1px solid hsl(var(--border));
            box-shadow: 0 1px 2px rgb(0 0 0 / 0.05);
        }

        .btn-secondary:hover:not(:disabled) {
            background-color: hsl(var(--secondary) / 0.8);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgb(0 0 0 / 0.1);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem 1.5rem;
            border-top: 1px solid hsl(var(--border));
            background: linear-gradient(135deg, hsl(var(--muted) / 0.3), hsl(var(--muted) / 0.1));
            gap: 1rem;
        }

        .pagination-info {
            color: hsl(var(--muted-foreground));
            font-size: 0.875rem;
            background-color: hsl(var(--card));
            padding: 0.5rem 1rem;
            border-radius: var(--radius);
            border: 1px solid hsl(var(--border));
            box-shadow: 0 1px 2px rgb(0 0 0 / 0.05);
        }

        .pagination-nav {
            display: flex;
            gap: 1rem;
        }

        .modal {
            position: fixed;
            inset: 0;
            z-index: 50;
            background-color: rgb(0 0 0 / 0.8);
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background-color: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            width: 95vw;
            max-width: 1000px;
            max-height: 90vh;
            overflow: hidden;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem;
            border-bottom: 1px solid hsl(var(--border));
            background: linear-gradient(135deg, hsl(var(--muted) / 0.3), hsl(var(--muted) / 0.1));
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .modal-close {
            background: transparent;
            border: none;
            color: hsl(var(--muted-foreground));
            cursor: pointer;
            padding: 0.5rem;
            border-radius: var(--radius);
            transition: all 0.2s;
            font-size: 1.25rem;
        }

        .modal-close:hover {
            background-color: hsl(var(--accent));
            transform: scale(1.1);
        }

        .modal-body {
            padding: 2rem;
            max-height: 70vh;
            overflow-y: auto;
        }

        .email-meta {
            background: linear-gradient(135deg, hsl(var(--muted) / 0.5), hsl(var(--muted) / 0.2));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgb(0 0 0 / 0.05);
        }

        .meta-row {
            display: flex;
            gap: 1rem;
            margin-bottom: 0.75rem;
        }

        .meta-row:last-child {
            margin-bottom: 0;
        }

        .meta-label {
            font-weight: 600;
            color: hsl(var(--foreground));
            min-width: 5rem;
        }

        .meta-value {
            color: hsl(var(--muted-foreground));
            word-break: break-word;
        }

        .email-body {
            line-height: 1.7;
            color: hsl(var(--foreground));
            font-size: 1rem;
        }

        .email-body p {
            margin-bottom: 1.25rem;
        }

        .email-body p:last-child {
            margin-bottom: 0;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 1.5rem;
            color: hsl(var(--muted-foreground));
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.4;
        }

        .error-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: hsl(var(--destructive));
            background: linear-gradient(135deg, hsl(var(--destructive) / 0.1), hsl(var(--destructive) / 0.05));
            border: 1px solid hsl(var(--destructive) / 0.2);
            border-radius: var(--radius);
            margin: 1rem;
        }

        @media (max-width: 768px) {
            .container {
                margin: 1rem auto;
                padding: 0 0.5rem;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .stats {
                align-self: stretch;
                justify-content: space-around;
                margin-left: 0;
            }

            .email-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.25rem;
            }

            .email-from,
            .email-subject,
            .email-snippet,
            .email-date {
                min-width: auto;
                text-align: left;
            }

            .pagination {
                flex-direction: column;
                gap: 1.5rem;
            }

            .pagination-nav {
                flex-direction: column;
                width: 100%;
                gap: 0.75rem;
            }

            .btn {
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="header-content">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary"
                            style="text-decoration: none;">
                            Dashboard
                        </a>
                    </div>

                    @php
                        $currentPage = $emails['pagination']['current_page'] ?? 1;
                        $perPage = $emails['pagination']['per_page'] ?? 50;
                        $total = $emails['pagination']['total'] ?? count($emails['emails'] ?? []);
                        $from = $total ? ($currentPage - 1) * $perPage + 1 : 0;
                        $to = $total ? min($currentPage * $perPage, $total) : 0;
                    @endphp

                    @if (!isset($emails['error']))
                        <div class="stats">
                            <div class="stat-item">
                                <span class="stat-number">{{ $from }}–{{ $to }}</span>
                                <span class="stat-label">trong {{ $total }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if (isset($emails['error']))
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1.5rem;"></i>
                    <h3>Lỗi khi tải email</h3>
                    <p>{{ $emails['error'] }}</p>
                </div>
            @elseif (empty($emails['emails']))
                <div class="empty-state">
                    <i class="fas fa-inbox empty-icon"></i>
                    <h3>Không tìm thấy email</h3>
                    <p>Hộp thư của bạn hiện đang trống.</p>
                </div>
            @else
                <div class="email-list">
                    @foreach ($emails['emails'] as $index => $email)
                        <a class="email-item"
                            href="{{ route('admin.email.show', ['id' => $email['id'], 'page' => $currentPage]) }}">
                            <div class="email-from">{{ $email['from'] }}</div>
                            <div class="email-subject">{{ $email['subject'] }}</div>
                            <div class="email-snippet">{{ $email['snippet'] ?? 'Không có nội dung xem trước' }}</div>
                            <div class="email-date">{{ $email['date'] }}</div>
                        </a>
                    @endforeach
                </div>

                @if (isset($emails['pagination']))
                    <div class="pagination">
                        <div class="pagination-info">
                            {{ $from }}–{{ $to }} trong {{ $total }}
                        </div>
                        <div class="pagination-nav">
                            @if ($emails['pagination']['has_prev_page'] ?? false)
                                <button class="btn btn-secondary" onclick="changePage({{ $currentPage - 1 }})">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                            @else
                                <button class="btn btn-secondary" disabled>
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                            @endif

                            @if ($emails['pagination']['has_next_page'] ?? false)
                                <button class="btn btn-secondary" onclick="changePage({{ $currentPage + 1 }})">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            @else
                                <button class="btn btn-secondary" disabled>
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <script>
        function changePage(page) {
            const url = new URL(window.location);
            url.searchParams.set('page', page);
            window.location.href = url.toString();
        }
    </script>
</body>

</html>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $email['subject'] ?? 'Email' }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f6f7f9;
            color: #111827;
        }

        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            border: 1px solid #e5e7eb;
            background: #fff;
            padding: .5rem .75rem;
            border-radius: .5rem;
            cursor: pointer;
            color: #374151;
            text-decoration: none;
        }

        .btn:hover {
            background: #f9fafb;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: .5rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, .04);
        }

        .header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .subject {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: .5rem;
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            color: #6b7280;
            font-size: .9rem;
        }

        .body {
            padding: 1.25rem;
        }

        .body :where(p) {
            margin-bottom: 1rem;
        }

        .error {
            color: #b91c1c;
            background: #fee2e2;
            border: 1px solid #fecaca;
            padding: 1rem;
            border-radius: .5rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="toolbar">
            <a class="btn" href="{{ route('admin.email.index', ['page' => $page ?? 1]) }}">
                <i class="fas fa-arrow-left"></i>
                Hộp thư đến
            </a>
            <div style="display:flex; gap:.5rem;">
                <a class="btn" href="{{ route('admin.email.index', ['page' => $page ?? 1]) }}"><i
                        class="fas fa-inbox"></i> Danh sách</a>
            </div>
        </div>

        @if (isset($email['error']))
            <div class="error">{{ $email['error'] }}</div>
        @else
            <div class="card">
                <div class="header">
                    <div class="subject">{{ $email['subject'] }}</div>
                    <div class="meta">
                        <div><strong>Từ:</strong> {{ $email['from'] }}</div>
                        <div><strong>Ngày:</strong> {{ $email['date'] }}</div>
                        <div><strong>ID:</strong> {{ $email['id'] }}</div>
                    </div>
                </div>
                <div class="body">
                    {!! $email['body'] !!}
                </div>
            </div>
        @endif
    </div>
</body>

</html>

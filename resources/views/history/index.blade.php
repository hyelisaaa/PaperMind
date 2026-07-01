@include('partials.navbar')

<!DOCTYPE html>
<html>

<head>
    <title>{{ $title }}</title>

    <style>
        body {
            font-family: Segoe UI, sans-serif;
            background: #e8ede9;
            padding: 40px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .back-btn {
            background: #2a7c6f;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
        }

        .date {
            color: #777;
            font-size: 13px;
            margin-top: 10px;
        }

        h1 {
            color: #2a7c6f;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h1>{{ $title }}</h1>

            <a href="/dashboard" class="back-btn">
                ← Dashboard
            </a>
        </div>

        @forelse($data as $item)

            <div class="card">

                @if($type == 'chat')
                    <strong>Question:</strong>
                    <p>{{ $item->question }}</p>

                @elseif($type == 'paraphrase')
                    <strong>Original Text:</strong>
                    <p>{{ $item->original_text }}</p>

                @elseif($type == 'grammar')
                    <strong>Text:</strong>
                    <p>{{ $item->text }}</p>

                @elseif($type == 'detector')
                    <strong>Content:</strong>
                    <p>{{ $item->content }}</p>

                @elseif($type == 'humanizer')
                    <strong>Text:</strong>
                    <p>{{ $item->text }}</p>

                @elseif($type == 'plagiarism')
                    <strong>Document:</strong>
                    <p>{{ $item->text }}</p>
                @endif

                <div class="date">
                    {{ $item->created_at->format('d M Y H:i') }}
                </div>

            </div>

        @empty

            <div class="card">
                No history available.
            </div>

        @endforelse

    </div>

</body>

</html>
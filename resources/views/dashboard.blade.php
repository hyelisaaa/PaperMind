<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Papermind</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #e8ede9;
            min-height: 100vh;
            padding-top: 60px;
            /* sesuaikan dengan tinggi navbar */
        }

        /* Navbar */


        /* badge */
        .plan-badge {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        /* user icon */
        .user-trigger {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .user-trigger i {
            color: white;
        }

        /* dropdown */
        .user-menu {
            position: relative;
        }

        .dropdown {
            position: absolute;
            right: 0;
            top: 45px;
            background: white;
            border-radius: 10px;
            padding: 8px;
            width: 160px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            display: none;
        }

        .dropdown a,
        .dropdown button {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
            font-size: 13px;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
        }

        .dropdown a:hover,
        .dropdown button:hover {
            background: #f2f4f7;
        }

        /* Hero */
        .hero {
            background: #e8ede9;
            padding: 56px 32px 32px;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 14px;
        }

        .hero p {
            font-size: 25px;
            color: #555;
            max-width: 900px;
            margin: 0 auto;
            /* line-height: 1.75; */
        }

        /* Statistics */

        .stats-wrapper {
            background: #e8ede9;
            display: flex;
            justify-content: center;
            padding: 16px 0 24px;
            margin: 0;
        }

        .stats-section {
            background: transparent;
            padding: 0;
        }

        .cards-section {
            background: #e8ede9;
            padding: 32px 48px 64px;
        }

        .stats-bar {
            background: #ffffff;
            border: 1px solid #dfe5df;
            border-radius: 14px;
            padding: 10px 18px;
            display: flex;
            gap: 22px;
            align-items: center;
            box-shadow: none;
        }

        .stat-item {
            text-align: center;
            min-width: 70px;
        }

        .stat-item i {
            font-size: 20px;
            color: #5c9fb0;
            display: block;
            margin-bottom: 4px;
        }

        .stat-number {
            font-size: 20px;
            font-weight: 700;
            line-height: 1;
        }

        .stat-label {
            font-size: 11px;
            color: #777;
            margin-top: 4px;
        }

        .stat-item {
            text-decoration: none;
            color: inherit;
            text-align: center;
            min-width: 70px;
            cursor: pointer;
            transition: .2s;
        }

        .stat-item:hover {
            transform: translateY(-2px);
            color: #2a7c6f;
        }

        @media(max-width:768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:400px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Cards */
        .cards-section {
            background: #e8ede9;
            padding: 32px 48px 64px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 860px;
            margin: 0 auto;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e2e6e2;
            border-radius: 14px;
            padding: 22px;
            cursor: pointer;
            transition: box-shadow 0.2s, border-color 0.2s;
        }

        .card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            border-color: #c8d0c8;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 22px;
        }

        .icon-blue {
            background: #E6F1FB;
            color: #185FA5;
        }

        .icon-teal {
            background: #E1F5EE;
            color: #0F6E56;
        }

        .icon-purple {
            background: #EEEDFE;
            color: #534AB7;
        }

        .icon-amber {
            background: #FAEEDA;
            color: #854F0B;
        }

        .icon-coral {
            background: #FAECE7;
            color: #993C1D;
        }

        .icon-green {
            background: #EAF3DE;
            color: #3B6D11;
        }

        .card h3 {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .card p {
            font-size: 13px;
            color: #666;
            line-height: 1.65;
        }

        .activity-card {
            max-width: 860px;
            margin: 40px auto 0;
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #e5e5e5;
        }

        .activity-title {
            background: #fff;
            padding: 4px;
            font-size: 20px;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #eef6f4;
            color: #2a7c6f;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .activity-content {
            flex: 1;
        }

        .activity-type {
            font-weight: 600;
            color: #222;
        }

        .activity-text {
            font-size: 13px;
            color: #666;
        }

        .activity-date {
            font-size: 12px;
            color: #999;
        }

        .activity-card {
            max-width: 860px;
            margin: 1px auto 0;
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e5e5e5;
            overflow: hidden;
            /* penting */
        }

        .activity-list {
            max-height: 200px;
            overflow-y: auto;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .cards-grid {
                grid-template-columns: 1fr 1fr;
            }

            .hero h1 {
                font-size: 24px;
            }
        }

        @media (max-width: 400px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    @include('partials.navbar')

    <!-- Hero -->
    <section class="hero">
        <h1>Welcome back, {{ auth()->user()->name ?? 'there' }} 👋</h1>
        <p><b>Here's a summary of your activity. Pick a tool below to get started.</b></p>
    </section>

    <!-- Statistics -->
    <div class="stats-wrapper">
        <div class="stats-bar">

            <a href="/history/plagiarism" class="stat-item">
                <i class="ti ti-file-search"></i>
                <div class="stat-number">{{ $totalPlagiarism }}</div>
                <div class="stat-label">Plagiarism</div>
            </a>

            <a href="/history/paraphrase" class="stat-item">
                <i class="ti ti-arrows-exchange"></i>
                <div class="stat-number">{{ $totalParaphrase }}</div>
                <div class="stat-label">Paraphrase</div>
            </a>

            <a href="/history/detector" class="stat-item">
                <i class="ti ti-scan"></i>
                <div class="stat-number">{{ $totalDetection }}</div>
                <div class="stat-label">AI Detector</div>
            </a>

            <a href="/history/grammar" class="stat-item">
                <i class="ti ti-letter-a"></i>
                <div class="stat-number">{{ $totalGrammar }}</div>
                <div class="stat-label">Grammar</div>
            </a>

            <a href="/history/humanizer" class="stat-item">
                <i class="ti ti-robot"></i>
                <div class="stat-number">{{ $totalHumanizer }}</div>
                <div class="stat-label">Humanizer</div>
            </a>

            <a href="/history/chat" class="stat-item">
                <i class="ti ti-message-chatbot"></i>
                <div class="stat-number">{{ $totalChats }}</div>
                <div class="stat-label">AI Chat</div>
            </a>

        </div>
    </div>

    <!-- Cards -->
    <section class="cards-section">
        <div class="cards-grid">

            <div class="card" onclick="window.location.href='/plagiarism'">
                <div class="card-icon icon-blue">
                    <i class="ti ti-file-search"></i>
                </div>
                <h3>Plagiarism Checker</h3>
                <p>Detect copied or unoriginal content in your writing with accurate source comparison.</p>
            </div>

            <div class="card" onclick="window.location.href='/paraphrase'">
                <div class="card-icon icon-teal">
                    <i class="ti ti-arrows-exchange"></i>
                </div>
                <h3>Paraphrasing Tool</h3>
                <p>Rewrite sentences and paragraphs while keeping the original meaning intact.</p>
            </div>

            <div class="card" onclick="window.location.href='/detector'">
                <div class="card-icon icon-purple">
                    <i class="ti ti-scan"></i>
                </div>
                <h3>AI Detector</h3>
                <p>Find out whether a piece of text was written by a human or generated by AI.</p>
            </div>

            <div class="card" onclick="window.location.href='/grammar'">
                <div class="card-icon icon-amber">
                    <i class="ti ti-letter-a"></i>
                </div>
                <h3>Grammar Check</h3>
                <p>Identify and fix grammar, spelling, and punctuation errors in your writing.</p>
            </div>

            <div class="card" onclick="window.location.href='/humanizer'">
                <div class="card-icon icon-coral">
                    <i class="ti ti-robot"></i>
                </div>
                <h3>AI Humanizer</h3>
                <p>Transform AI-generated text into natural, human-sounding writing.</p>
            </div>

            <div class="card" onclick="window.location.href='/chat'">
                <div class="card-icon icon-green">
                    <i class="ti ti-message-chatbot"></i>
                </div>
                <h3>AI Chat</h3>
                <p>Ask questions, summarize documents, and get instant AI-powered assistance.</p>
            </div>

        </div>
    </section>

    <div class="activity-card">

        <div class="activity-title">
            Recent Activity
        </div>

        <div class="activity-list">

            @forelse($activities as $activity)

                <div class="activity-item">

                    <div class="activity-icon">
                        <i class="ti ti-history"></i>
                    </div>

                    <div class="activity-content">
                        <div class="activity-type">
                            {{ $activity->type }}
                        </div>

                        <div class="activity-text">
                            Aktivitas {{ $activity->type }}
                        </div>
                    </div>

                    <div class="activity-date">
                        {{ optional($activity->created_at)->diffForHumans() }}
                    </div>

                </div>

            @empty
                <p>Belum ada aktivitas.</p>
            @endforelse

        </div>
</body>

</html>
@extends('layouts.papermind')
@include('partials.navbar')
@include('partials.sidebar')

@section('content')
    <style>
        .container {
            max-width: 1100px;
            margin: 40px auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 56px;
            font-weight: 700;
            color: #111;
            margin-bottom: 10px;
        }

        .header p {
            max-width: 700px;
            margin: auto;
            color: #777;
            font-size: 13px;
            line-height: 1.8;
        }

        .editor-card {
            display: grid;
            grid-template-columns: 1fr 1px 1fr;
            background: #fff;
            border: 1px solid #dfe7ea;
            border-radius: 16px;
            overflow: hidden;
            min-height: 420px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
        }

        .left-panel {
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .divider {
            background: #e5e5e5;
        }

        .text-input {
            flex: 1;
            border: none;
            resize: none;
            outline: none;
            font-size: 13px;
            line-height: 2;
            color: #444;
        }

        .text-input::placeholder {
            color: #bdbdbd;
        }

        .panel-footer {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-top: 14px;
            border-top: 1px solid #ececec;
            margin-top: 12px;
        }

        .btn-scan {
            height: 36px;
            padding: 0 18px;
            border: none;
            border-radius: 20px;
            background: #9cc3ca;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-scan:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .btn-upload {
            height: 36px;
            padding: 0 14px;
            border: 1px solid #ddd;
            border-radius: 20px;
            background: #fff;
            font-size: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-upload:hover {
            background: #f5f5f5;
        }

        .file-name {
            font-size: 11px;
            color: #999;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sample-link {
            font-size: 12px;
            color: #7aaeb7;
            text-decoration: none;
            font-weight: 600;
        }

        .sample-link:hover {
            text-decoration: underline;
        }

        /* RIGHT PANEL */
        .right-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 24px;
            gap: 16px;
            min-height: 420px;
        }

        /* DEFAULT STATE */
        .default-state {
            text-align: center;
            color: #aaa;
            font-size: 13px;
        }

        /* LOADING STATE */
        .loading-state {
            width: 100%;
            padding: 10px 0;
        }

        .loading-step {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            opacity: 0.3;
            transition: opacity 0.4s ease;
            font-size: 13px;
            color: #555;
        }

        .loading-step.active {
            opacity: 1;
        }

        .loading-step.done {
            opacity: 0.6;
        }

        .step-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #9cc3ca;
            flex-shrink: 0;
        }

        .step-check {
            margin-left: auto;
            color: #34a853;
            font-size: 14px;
            display: none;
        }

        .loading-step.done .step-check {
            display: block;
        }

        .loading-step.done .step-dot {
            background: #34a853;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: .3
            }

            50% {
                opacity: 1
            }
        }

        .loading-step.active .step-dot {
            animation: pulse 0.8s infinite;
        }

        /* FREE RESULT STATE */
        .free-state {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }

        .free-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #f0f9f8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .free-state h3 {
            font-size: 15px;
            font-weight: 600;
            color: #222;
            margin: 0;
        }

        .free-state p {
            font-size: 12px;
            color: #888;
            margin: 0;
            max-width: 200px;
            line-height: 1.6;
        }

        .free-divider {
            width: 100%;
            border: none;
            border-top: 1px solid #eee;
            margin: 4px 0;
        }

        .free-features {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .free-feature {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #777;
        }

        .free-feature::before {
            content: '✓';
            color: #9cc3ca;
            font-weight: 700;
        }

        .btn-premium {
            height: 38px;
            padding: 0 20px;
            border: none;
            border-radius: 20px;
            background: #9cc3ca;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-premium:hover {
            background: #89bcc4;
        }

        /* PREMIUM RESULT STATE */
        .premium-state {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .gauge-title {
            font-size: 13px;
            color: #777;
            text-align: center;
            max-width: 200px;
            line-height: 1.6;
            margin: 0;
            font-weight: 500;
        }

        .gauge-wrap {
            position: relative;
            width: 180px;
            height: 100px;
        }

        .gauge-pct {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            font-size: 28px;
            font-weight: 600;
            color: #333;
        }

        .indicators {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
            max-width: 240px;
        }

        .indicator-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: #666;
        }

        .ind-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dot-red {
            background: #e24b4a;
        }

        .dot-green {
            background: #639922;
        }

        .ind-val {
            font-weight: 600;
            color: #333;
        }

        .file-name-chip {
            display: none;
            align-items: center;
            font-size: 10px;
            color: #2a7c6f;
            background: #e8f4f1;
            padding: 3px 10px;
            border-radius: 20px;
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>

    <div class="container">
        <div class="header">
            <h1>AI Detector</h1>
            <p>Find out whether a piece of text was written by a human or generated by AI.</p>
        </div>

        <div class="editor-card">

            {{-- LEFT --}}
            <div class="left-panel">
                <textarea id="inputText" class="text-input" placeholder="Type, paste, or upload your text."></textarea>
                <div class="panel-footer">
                    <button id="scanBtn" class="btn-scan" onclick="handleScan()">Scan for AI</button>

                    {{-- ✅ UPLOAD FILE: hidden input + trigger button --}}
                    <input type="file" id="fileUpload" accept=".txt,.md,.csv,.docx,.pdf" hidden>
                    <button type="button" class="btn-upload" onclick="document.getElementById('fileUpload').click()">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                        Upload file
                    </button>
                    <span id="fileName" class="file-name-chip"></span>

                    <a href="javascript:void(0)" class="sample-link" onclick="loadSample()">Try sample text</a>
                </div>
            </div>

            <div class="divider"></div>

            {{-- RIGHT --}}
            <div class="right-panel" id="rightPanel">

                {{-- DEFAULT --}}
                <div id="stateDefault" class="default-state">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1.5">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                    <p style="margin-top:12px">Paste your text and click<br>Scan for AI to see results</p>
                </div>

                {{-- LOADING --}}
                <div id="stateLoading" class="loading-state" style="display:none;">
                    @php
                        $steps = ['Analyzing your text', 'Reviewing writing styles', 'Checking language patterns', 'Evaluating text', 'Calculating probability', 'Generating your report'];
                    @endphp
                    @foreach($steps as $i => $step)
                        <div class="loading-step" id="step-{{ $i }}">
                            <div class="step-dot"></div>
                            <span>{{ $step }}</span>
                            <span class="step-check">✓</span>
                        </div>
                    @endforeach
                </div>

                {{-- FREE RESULT --}}
                <div id="stateFree" class="free-state" style="display:none;">
                    <div class="free-icon">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9cc3ca" stroke-width="1.5">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                            <path d="M12 6v6l4 2" />
                        </svg>
                    </div>
                    <h3>You're a true original.</h3>
                    <p>Ensure your work is, too.</p>
                    <hr class="free-divider">
                    <div class="free-features">
                        <div class="free-feature">Get an AI probability score</div>
                        <div class="free-feature">See line-by-line results</div>
                        <div class="free-feature">Get citations instantly</div>
                    </div>
                    <a href="/premium" class="btn-premium">Get PaperMind Premium</a>
                </div>

                {{-- PREMIUM RESULT --}}
                <div id="statePremium" class="premium-state" style="display:none;">
                    <p class="gauge-title" id="gaugeTitle">—% of this text appears to be AI-generated</p>
                    <div class="gauge-wrap">
                        <svg width="180" height="100" viewBox="0 0 180 100">
                            <path d="M 20 95 A 70 70 0 0 1 160 95" fill="none" stroke="#eee" stroke-width="12"
                                stroke-linecap="round" />
                            <path id="gaugeArc" d="M 20 95 A 70 70 0 0 1 160 95" fill="none" stroke="#9cc3ca"
                                stroke-width="12" stroke-linecap="round" stroke-dasharray="220" stroke-dashoffset="220"
                                style="transition: stroke-dashoffset 1s ease, stroke 0.5s;" />
                        </svg>
                        <div class="gauge-pct" id="gaugePct">—%</div>
                    </div>
                    <div class="indicators">
                        <div class="indicator-row">
                            <div class="ind-left">
                                <div class="dot dot-red"></div><span>Resembles AI text</span>
                            </div>
                            <span class="ind-val" id="aiPct">—%</span>
                        </div>
                        <div class="indicator-row">
                            <div class="ind-left">
                                <div class="dot dot-green"></div><span>No AI text patterns found</span>
                            </div>
                            <span class="ind-val" id="humanPct">—%</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        const userRole = "{{ strtolower(optional(Auth::user())->role ?? 'free') }}";
        let currentState = 'idle'; // idle | scanned

        // ============================================================
        // Handle tombol — state machine: idle → scanned → idle → ...
        // ============================================================
        async function handleScan() {
            if (currentState === 'idle') {
                await detectAI();
            } else {
                await removeAI();
            }
        }

        // ============================================================
        // State management
        // ============================================================
        function showState(name) {
            ['Default', 'Loading', 'Free', 'Premium'].forEach(s => {
                document.getElementById('state' + s).style.display = 'none';
            });
            document.getElementById('state' + name).style.display =
                name === 'Loading' ? 'block' : 'flex';
        }

        function runLoadingAnimation(steps_labels, callback) {
            showState('Loading');
            const steps = document.querySelectorAll('.loading-step');
            // Update label teks sesuai konteks
            steps.forEach((el, i) => {
                const span = el.querySelector('span:not(.step-check)');
                if (span && steps_labels[i]) span.textContent = steps_labels[i];
                el.className = 'loading-step';
            });

            let i = 0;
            const interval = setInterval(() => {
                if (i > 0) {
                    steps[i - 1].classList.remove('active');
                    steps[i - 1].classList.add('done');
                }
                if (i < steps.length) {
                    steps[i].classList.add('active');
                    i++;
                } else {
                    clearInterval(interval);
                    setTimeout(callback, 600);
                }
            }, 900);
        }

        // ============================================================
        // Render hasil premium
        // ============================================================
        function renderPremiumResult(aiScore, humanScore) {
            document.getElementById('gaugeTitle').innerText = `${aiScore}% of this text appears to be AI-generated`;
            document.getElementById('gaugePct').innerText = `${aiScore}%`;
            document.getElementById('aiPct').innerText = `${aiScore}%`;
            document.getElementById('humanPct').innerText = `${humanScore}%`;

            const arc = document.getElementById('gaugeArc');
            arc.style.strokeDashoffset = 220 - (220 * aiScore / 100);
            arc.style.stroke = aiScore > 60 ? '#e24b4a' : aiScore > 30 ? '#ef9f27' : '#639922';

            showState('Premium');
        }

        // ============================================================
        // STEP 1: Detect AI
        // ============================================================
        async function detectAI() {
            const text = document.getElementById('inputText').value.trim();
            if (!text) { alert('Enter or upload text first.'); return; }

            const btn = document.getElementById('scanBtn');
            btn.disabled = true;

            const detectLabels = [
                'Analyzing your text',
                'Reviewing writing styles',
                'Checking language patterns',
                'Evaluating text',
                'Calculating probability',
                'Generating your report'
            ];

            runLoadingAnimation(detectLabels, async () => {
                try {
                    const response = await fetch('/detector/detect', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ text })
                    });

                    if (!response.ok) throw new Error(`Server error: ${response.status}`);

                    const data = await response.json();

                    if (userRole === 'premium') {
                        renderPremiumResult(data.ai_score ?? 0, data.human_score ?? 0);

                        // ✅ Ubah tombol jadi "Remove AI" setelah scan selesai
                        currentState = 'scanned';
                        btn.textContent = 'Remove AI';
                        btn.style.background = '#e2694b'; // warna merah-oranye biar beda
                    } else {
                        showState('Free');
                    }

                } catch (e) {
                    console.error(e);
                    showState('Default');
                    alert('Something went wrong: ' + e.message);
                } finally {
                    btn.disabled = false;
                }
            });
        }

        // ============================================================
        // STEP 2: Remove AI — rewrite teks lalu scan ulang otomatis
        // ============================================================
        async function removeAI() {
            const text = document.getElementById('inputText').value.trim();
            if (!text) return;

            const btn = document.getElementById('scanBtn');
            btn.disabled = true;

            const removeLabels = [
                'Reading your text',
                'Identifying AI patterns',
                'Rewriting sentences',
                'Humanizing the tone',
                'Polishing the result',
                'Finalizing your text'
            ];

            runLoadingAnimation(removeLabels, async () => {
                try {
                    const rewriteRes = await fetch('/detector/remove-ai', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ text })
                    });

                    if (!rewriteRes.ok) throw new Error(`Server error: ${rewriteRes.status}`);

                    const rewriteData = await rewriteRes.json();
                    const humanizedText = rewriteData.humanized_text ?? text;

                    // ✅ Ganti isi textarea dengan teks yang sudah di-rewrite
                    document.getElementById('inputText').value = humanizedText;

                    // ✅ Skor langsung dari hasil rewrite, gak perlu detect ulang
                    renderPremiumResult(rewriteData.ai_score ?? 0, rewriteData.human_score ?? 100);

                    // ✅ Kembalikan tombol ke "Scan for AI"
                    currentState = 'idle';
                    btn.textContent = 'Scan for AI';
                    btn.style.background = '#9cc3ca';

                } catch (e) {
                    console.error(e);
                    showState('Default');
                    alert('Something went wrong: ' + e.message);
                } finally {
                    btn.disabled = false;
                }
            });

        }

        // ============================================================
        // SAMPLE TEXT
        // ============================================================
        const SAMPLE_TEXT = `Artificial intelligence has rapidly transformed the way we interact with technology in our daily lives. From voice assistants to recommendation algorithms, AI systems are now deeply integrated into modern society. As these systems become more sophisticated, questions about ethics, transparency, and accountability continue to grow in importance. Researchers and policymakers alike are working to ensure that AI development remains aligned with human values and societal benefit.`;

        function loadSample() {
            document.getElementById('inputText').value = SAMPLE_TEXT;
        }

        // ============================================================
        // FILE UPLOAD
        // ============================================================
        document.addEventListener('DOMContentLoaded', () => {

            const upload = document.getElementById('fileUpload');

            if (!upload) return;

            upload.addEventListener('change', async function (e) {

                const file = e.target.files[0];

                if (!file) return;

                const fileNameEl = document.getElementById('fileName');
                fileNameEl.style.display = 'inline-flex';
                fileNameEl.innerText = file.name;

                const formData = new FormData();
                formData.append('file', file);

                try {

                    const response = await fetch('/extract-text', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        document.getElementById('inputText').value = data.text;
                    } else {
                        alert(data.message ?? 'Failed to read file');
                    }

                } catch (error) {
                    console.error(error);
                    alert('Failed to read file');
                }
            });
        });
    </script>
@endsection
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

        .editor-box {
            display: flex;
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e5e5e5;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
            overflow: hidden;
        }

        .panel {
            width: 50%;
            min-height: 380px;
            display: flex;
            flex-direction: column;
        }

        .divider {
            width: 1px;
            background: #ddd;
        }

        .input-area {
            flex: 1;
            min-height: 260px;
        }

        .text-editor {
            width: 100%;
            height: 100%;
            border: none;
            resize: none;
            outline: none;
            background: transparent;
            padding: 18px;
            font-size: 13px;
            line-height: 2;
            color: #444;
        }

        .text-editor::placeholder {
            color: #bdbdbd;
        }

        .text-editor:disabled {
            color: #999;
        }

        /* ===== FOOTER — matched to paraphrase index layout ===== */
        .panel-footer {
            height: 55px;
            border-top: 1px solid #ececec;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 12px;
        }

        .btn-primary {
            height: 38px;
            padding: 0 18px;
            border: none;
            border-radius: 20px;
            background: #9fc7cf;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #89bcc4;
        }

        .btn-primary:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .upload-btn {
            height: 38px;
            padding: 0 16px;
            border: 1px solid #ddd;
            border-radius: 20px;
            background: #fff;
            font-size: 12px;
            cursor: pointer;
        }

        .upload-btn:hover {
            background: #f7f7f7;
        }

        #fileName {
            font-size: 11px;
            color: #888;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sample-text {
            font-size: 12px;
            color: #7aaeb7;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .sample-text:hover {
            text-decoration: underline;
        }

        /* ===== RIGHT PANEL ===== */
        .result-panel-container {
            min-height: 380px;
            display: flex;
            flex-direction: column;
            position: relative;
            padding: 20px;
        }

        .result-panel-default {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 10px;
        }

        .score-placeholder {
            font-size: 42px;
            font-weight: 700;
            color: #bdbdbd;
        }

        .label-placeholder {
            font-size: 16px;
            color: #888;
            margin-bottom: 20px;
        }

        .chart-wrapper {
            display: flex;
            align-items: center;
            gap: 25px;
            margin: 10px 0;
        }

        .circle-placeholder {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 8px solid #d9d9d9;
            flex-shrink: 0;
        }

        .circle-chart {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            position: relative;
            flex-shrink: 0;
            background: #eee;
        }

        .circle-center {
            position: absolute;
            width: 75px;
            height: 75px;
            background: white;
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .legend {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .legend div {
            font-size: 14px;
            color: #555;
        }

        .dot {
            width: 10px;
            height: 10px;
            display: inline-block;
            border-radius: 50%;
            margin-right: 8px;
        }

        .orange {
            background: #f5a623;
        }

        .yellow {
            background: #f8c537;
        }

        .green {
            background: #2ecc40;
        }

        #scoreText {
            font-size: 36px;
            font-weight: 700;
        }

        #scoreLabel {
            font-size: 14px;
            color: #777;
            margin-bottom: 10px;
        }

        #fixGrammarBtn {
            margin-top: auto;
            background: #8fbec7;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        #fixGrammarBtn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        /* LOADING STATE */
        .loading-state {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 10px;
        }

        .loading-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            opacity: 0.3;
            transition: opacity 0.4s ease;
            font-size: 13px;
            color: #555;
        }

        .loading-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #9fc7cf;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        @keyframes pulse {
            0% {
                opacity: .3;
            }

            50% {
                opacity: 1;
            }

            100% {
                opacity: .3;
            }
        }

        .editor-box.is-loading {
            border-color: #9fc7cf;
        }

        #resultPanel {
            position: relative;
        }

        /* LOCKED STATE */
        .locked-card {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 30px 20px;
        }

        .locked-icon {
            width: 60px;
            height: 60px;
            margin-bottom: 18px;
        }

        .locked-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: #111;
            max-width: 280px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .locked-legend {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 22px;
        }

        .locked-legend div {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            color: #999;
        }

        .locked-legend i {
            font-size: 13px;
            color: #bbb;
        }

        .locked-btn {
            background: #9fc7cf;
            color: #fff;
            border: none;
            text-decoration: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-block;
        }

        .locked-btn:hover {
            background: #8cb9c2;
        }

        /* BLUR — applied to textarea when free user clicks fix/remove */
        .blur-text {
            filter: blur(5px);
            pointer-events: none;
            user-select: none;
        }

        @media(max-width:900px) {
            .editor-box {
                flex-direction: column;
            }

            .header h1 {
                font-size: 40px;
            }

            .panel {
                width: 100%;
            }
        }
    </style>

    <div class="container">

        <div class="header">
            <h1>Grammar Check</h1>
            <p>
                Check your grammar, spelling, and sentence structure automatically using AI.
            </p>
        </div>

        <div class="editor-box" id="editorBox">

            <!-- LEFT PANEL -->
            <div class="panel">

                <div class="input-area">
                    <textarea id="inputText" class="text-editor"
                        placeholder="Type, paste, or upload your text..."></textarea>
                </div>

                <!-- FOOTER — same structure/order as paraphrase index -->
                <div class="panel-footer">

                    <button id="checkBtn" onclick="checkGrammar()" class="btn-primary">
                        Check Grammar
                    </button>

                    <input type="file" id="fileUpload" accept=".txt,.doc,.docx,.pdf" hidden>

                    <button type="button" class="upload-btn" onclick="document.getElementById('fileUpload').click()">
                        Upload File
                    </button>

                    <span id="fileName" style="font-size:11px; color:#888;"></span>

                    <a href="javascript:void(0)" onclick="trySampleText()" class="sample-text">
                        Try sample text
                    </a>

                </div>

            </div>

            <!-- DIVIDER -->
            <div class="divider"></div>

            <!-- RIGHT PANEL -->
            <div class="panel result-panel-container" id="rightPanel">

                <!-- DEFAULT STATE -->
                <div id="emptyState" class="result-panel-default">

                    <div class="score-placeholder">-%</div>
                    <p class="label-placeholder">-</p>

                    <div class="chart-wrapper">
                        <div class="circle-placeholder"></div>

                        <div class="legend">
                            <div><span class="dot orange"></span> -% AI generated</div>
                            <div><span class="dot yellow"></span> -% Paraphrased AI</div>
                            <div><span class="dot green"></span> -% Human written text</div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>

        let originalText = '';
        let userRole = "{{ strtolower(optional(Auth::user())->role ?? 'free') }}";

        const SAMPLE_TEXT = `Climate change refers to long-term shifts in temperatures and weather patterns. These shifts may be natural, but since the 1800s, human activities have been the main driver of climate change, primarily due to the burning of fossil fuels like coal, oil, and gas, which produces heat-trapping gases. Scientists agree that reducing greenhouse gas emissions is essential to limit the worst effects of global warming on ecosystems and human societies.`;

        function trySampleText() {
            document.getElementById('inputText').value = SAMPLE_TEXT;
        }

        function showLoadingState() {

            document.getElementById('editorBox').classList.add('is-loading');
            document.getElementById('inputText').classList.remove('blur-text');

            const btn = document.getElementById('checkBtn');
            btn.disabled = true;
            btn.innerText = 'Checking...';

            const steps = [
                'Reading your text',
                'Checking grammar rules',
                'Detecting AI writing patterns',
                'Calculating final score'
            ];

            document.getElementById('rightPanel').innerHTML = `
                            <div class="loading-state">
                                ${steps.map((step, i) => `
                                    <div id="step-${i}" class="loading-item">
                                        <div id="dot-${i}" class="loading-dot"></div>
                                        <span>${step}</span>
                                        <span id="check-${i}" style="margin-left:auto; display:none; color:#34a853; font-size:14px;">✓</span>
                                    </div>
                                `).join('')}
                            </div>
                        `;

            function activateStep(i) {
                if (i >= steps.length) return;

                const step = document.getElementById(`step-${i}`);
                const dot = document.getElementById(`dot-${i}`);
                if (!step) return;

                step.style.opacity = '1';
                dot.style.animation = 'pulse 0.8s infinite';

                if (i > 0) {
                    const prevDot = document.getElementById(`dot-${i - 1}`);
                    const prevCheck = document.getElementById(`check-${i - 1}`);
                    const prevStep = document.getElementById(`step-${i - 1}`);

                    if (prevDot) prevDot.style.animation = 'none';
                    if (prevDot) prevDot.style.background = '#34a853';
                    if (prevCheck) prevCheck.style.display = 'block';
                    if (prevStep) prevStep.style.opacity = '0.6';
                }
            }

            activateStep(0);

            let current = 0;
            const timer = setInterval(() => {
                current++;
                if (current >= steps.length) {
                    clearInterval(timer);
                    return;
                }
                activateStep(current);
            }, 700);

            window._grammarLoadingTimer = timer;
        }

        function hideLoadingState() {
            document.getElementById('editorBox').classList.remove('is-loading');

            if (window._grammarLoadingTimer) {
                clearInterval(window._grammarLoadingTimer);
            }

            const btn = document.getElementById('checkBtn');
            btn.disabled = false;
            btn.innerText = 'Check Grammar';
        }

        function renderResultPanel() {
            document.getElementById('rightPanel').innerHTML = `
                            <div id="resultPanel" style="display:flex; flex-direction:column; flex:1; position:relative;">

                                <div id="scoreText">0%</div>
                                <p id="scoreLabel">AI Generated</p>

                                <div class="chart-wrapper">
                                    <div id="circleChart" class="circle-chart">
                                        <div class="circle-center"></div>
                                    </div>

                                    <div class="legend">
                                        <div><span class="dot orange"></span><span id="aiGenerated">0%</span> AI generated</div>
                                        <div><span class="dot yellow"></span><span id="paraphrasedAI">0%</span> Paraphrased AI</div>
                                        <div><span class="dot green"></span><span id="humanWritten">0%</span> Human written text</div>
                                    </div>
                                </div>

                                <button id="fixGrammarBtn" onclick="fixGrammar()">
                                    Remove AI and Fix Grammar
                                </button>

                            </div>
                        `;
        }

        function fillResult(data, labelText) {

            renderResultPanel();

            document.getElementById('scoreText').innerText = data.score + '%';
            document.getElementById('scoreLabel').innerText = labelText;
            document.getElementById('aiGenerated').innerText = data.ai_generated + '%';
            document.getElementById('paraphrasedAI').innerText = data.paraphrased + '%';
            document.getElementById('humanWritten').innerText = data.human_written + '%';

            const ai = data.ai_generated;
            const paraphrased = data.paraphrased;

            document.getElementById('circleChart').style.background = `conic-gradient(
                            #f5a623 0% ${ai}%,
                            #f8c537 ${ai}% ${ai + paraphrased}%,
                            #2ecc40 ${ai + paraphrased}% 100%
                        )`;
        }

        function showLockedCard() {
            document.getElementById('inputText').classList.add('blur-text');
            document.getElementById('rightPanel').innerHTML = `
                            <div class="locked-card">

                                <svg class="locked-icon" viewBox="0 0 60 60" fill="none">
                                    <path d="M14 10 L34 10 L34 28 L14 28 Z" fill="none" stroke="#9fc7cf" stroke-width="2.5"/>
                                    <path d="M20 22 L26 30 L40 12" stroke="#2d7f73" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                                </svg>

                                <h3>It detects grammatical errors, spelling mistakes, and punctuation errors</h3>

                                <div class="locked-legend">
                                    <div><i class="ti ti-lock"></i> AI generated</div>
                                    <div><i class="ti ti-lock"></i> Paraphrased AI</div>
                                    <div><i class="ti ti-lock"></i> Human written text</div>
                                </div>

                                <button class="locked-btn" onclick="goToPremium()">
                                    Get Papermind Premium
                                </button>

                            </div>
                        `;
        }

        function goToPremium() {
            window.location.href = '/premium';
        }

        async function checkGrammar() {

            let text = document.getElementById('inputText').value.trim();

            if (text.length < 20) {
                alert('Please enter at least 20 characters to check.');
                return;
            }

            originalText = text;
            showLoadingState();

            try {
                const response = await fetch('/grammar/check', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ text: text })
                });

                if (!response.ok) throw new Error(`Server error: ${response.status}`);

                const data = await response.json();

                if (data.error) {
                    alert(data.error);
                    return;
                }

                fillResult(data, 'AI Generated');

            } catch (error) {
                console.error(error);
                alert('Something went wrong. Please try again.');
            } finally {
                hideLoadingState();
            }
        }

        async function fixGrammar() {

            if (userRole !== 'premium') {
                showLockedCard();
                return;
            }

            const btn = document.getElementById('fixGrammarBtn');
            btn.disabled = true;
            btn.innerText = 'Rewriting...';

            try {

                const response = await fetch('/grammar/fix', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ text: originalText })
                });

                const data = await response.json();

                if (response.status === 403 && data.locked) {
                    showLockedCard();
                    return;
                }

                if (!response.ok) throw new Error(data.message || `Server error: ${response.status}`);

                document.getElementById('inputText').value = data.fixed_text;
                originalText = data.fixed_text;

                fillResult({
                    score: data.new_score,
                    ai_generated: data.ai_generated,
                    paraphrased: data.paraphrased,
                    human_written: data.human_written
                }, 'Human Written');

            } catch (error) {
                console.error(error);
                alert('Failed to rewrite text. Please try again.');
            } finally {
                const btn2 = document.getElementById('fixGrammarBtn');
                if (btn2) {
                    btn2.disabled = false;
                    btn2.innerText = 'Remove AI and Fix Grammar';
                }
            }
        }

        // Upload File — sama persis dengan paraphrase index
        document.addEventListener('DOMContentLoaded', () => {

            const upload = document.getElementById('fileUpload');

            if (!upload) return;

            upload.addEventListener('change', async function (e) {

                const file = e.target.files[0];

                if (!file) return;

                document.getElementById('fileName').innerText = file.name;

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

                e.target.value = '';
            });
        });

    </script>

@endsection
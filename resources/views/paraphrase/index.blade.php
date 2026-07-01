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
            display: flex;
            background: #fff;
            border: 1px solid #dfe7ea;
            border-radius: 16px;
            overflow: hidden;
            height: 450px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
        }

        .left-panel {
            width: 50%;
            display: flex;
            flex-direction: column;
            background: #fff;
            min-height: 0;
        }

        .text-input {
            flex: 1;
            border: none;
            resize: none;
            outline: none;
            padding: 18px;
            font-size: 13px;
            line-height: 2;
            color: #444;
        }

        .text-input::placeholder {
            color: #bdbdbd;
        }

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

        .bottom-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* UPLOAD BUTTON — matched to mockup pill style */
        .upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ffffff;
            border: 1px solid #d9d9d9;
            height: 26px;
            padding: 0 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            color: #555;
            cursor: pointer;
            line-height: 1;
            transition: background .15s, border-color .15s;
        }

        .upload-btn:hover {
            background: #f7f7f7;
            border-color: #c5c5c5;
        }

        .upload-btn i {
            color: #888;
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

        .sample-text {
            font-size: 11px;
            color: #9fc7cf;
            cursor: pointer;
            text-decoration: underline;
            margin-left: 2px;
        }

        .sample-text:hover {
            color: #7fb3bd;
        }

        .word-counter {
            margin-left: auto;
            font-size: 12px;
            font-weight: 700;
        }

        .word-green {
            color: #34a853;
        }

        .word-red {
            color: #ea4335;
        }

        .right-panel {
            width: 50%;
            position: relative;
            border-left: 1px solid #e5e5e5;
            background: #fff;
            min-height: 0;
        }

        .result-box {
            position: relative;
            height: 100%;
            overflow-y: auto;
            padding: 24px;
        }

        .empty-state {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .empty-state img {
            width: 90px;
            margin-bottom: 15px;
            opacity: .8;
        }

        .empty-state p {
            color: #666;
            font-size: 13px;
        }

        .empty-icon {
            width: 70px;
            height: 70px;
            margin-bottom: 16px;
            opacity: .8;
        }

        .sample-text {
            font-size: 12px;
            color: #7aaeb7;
            text-decoration: none;
            font-weight: 600;
        }

        .sample-text:hover {
            text-decoration: underline;
        }

        .copy-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            height: 34px;
            padding: 0 14px;
            border: 1px solid #e5e5e5;
            border-radius: 20px;
            background: #fff;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            display: none;
        }

        .copy-btn:hover {
            background: #f8f8f8;
        }

        .loading-state {
            padding: 30px;
        }

        .loading-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            color: #666;
            font-size: 14px;
        }

        .loading-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #9fc7cf;
            animation: pulse 1s infinite;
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

        .free-result {
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            white-space: pre-wrap;
            line-height: 2;
        }

        .free-result .result-content {
            flex: 1;
            overflow-y: auto;
            padding-right: 8px;
        }

        .premium-overlay {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 180px;
            pointer-events: none;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(to top,
                    #fff 35%,
                    rgba(255, 255, 255, .97) 65%,
                    rgba(255, 255, 255, 0) 100%);
        }

        .premium-overlay .limit-warning {
            pointer-events: auto;
        }

        .premium-overlay h4 {
            margin-bottom: 10px;
        }

        .premium-overlay p {
            max-width: 320px;
            margin-bottom: 15px;
        }

        .premium-btn {
            height: 42px;
            padding: 0 20px;
            border-radius: 24px;
            background: #9FC7CF;
            color: #fff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .limit-warning {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border: 1px solid #ffd2d2;
            border-radius: 12px;
            padding: 10px 16px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .limit-warning p {
            margin: 0 0 8px;
            color: #444;
            font-size: 12px;
            line-height: 1.5;
        }

        .limit-warning .premium-btn-outline {
            height: 32px;
            padding: 0 16px;
            font-size: 11px;
        }

        .premium-result {
            white-space: pre-wrap;
            line-height: 2;
        }

        @media(max-width:900px) {

            .editor-card {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 40px;
            }

            .left-panel,
            .right-panel {
                min-height: auto;
            }
        }
    </style>

    <div class="container">

        <div class="header">
            <h1>Paraphrasing Tool</h1>
            <p>
                Rewrite sentences and paragraphs while keeping the original meaning intact.
            </p>
        </div>

        <div class="editor-card">

            <div class="left-panel">

                <textarea id="inputText" class="text-input" placeholder="Paste your text here..."></textarea>

                <div class="panel-footer">

                    <button id="paraphraseBtn" onclick="paraphraseText()" class="btn-primary">
                        Paraphrase
                    </button>

                    <div class="bottom-actions">

                        @include('partials.file-upload')

                        <span class="sample-text" onclick="trySampleText()">
                            Try sample text
                        </span>

                    </div>

                    <span id="wordCounter" class="word-counter">
                    </span>

                </div>

            </div>

            <div class="right-panel">

                <button id="copyBtn" class="copy-btn" onclick="copyResult()" style="display:none">
                    Copy Text
                </button>

                <div id="resultArea" class="result-box">

                    <div class="empty-state">
                        <svg class="empty-icon" viewBox="0 0 24 24" fill="none">
                            <path d="M16 1H6C4.9 1 4 1.9 4 3V17H6V3H16V1Z" fill="#9FC7CF" />
                            <path
                                d="M19 5H10C8.9 5 8 5.9 8 7V21C8 22.1 8.9 23 10 23H19C20.1 23 21 22.1 21 21V7C21 5.9 20.1 5 19 5Z"
                                fill="#9FC7CF" />
                        </svg>

                        <p>
                            Add your text and click Paraphrase
                            to see results here
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <script>
        const userRole =
            "{{ strtolower(optional(Auth::user())->role ?? 'free') }}";

        const SAMPLE_TEXT = `Climate change refers to long-term shifts in temperatures and weather patterns. These shifts may be natural, but since the 1800s, human activities have been the main driver of climate change, primarily due to the burning of fossil fuels like coal, oil, and gas, which produces heat-trapping gases. Scientists agree that reducing greenhouse gas emissions is essential to limit the worst effects of global warming on ecosystems and human societies.`;

        function trySampleText() {
            document.getElementById('inputText').value = SAMPLE_TEXT;
        }


        const inputText = document.getElementById('inputText');
        const resultArea = document.getElementById('resultArea');

        async function paraphraseText() {

            const text = inputText.value;

            if (!text.trim()) {
                alert('Enter text first');
                return;
            }

            const btn = document.getElementById('paraphraseBtn');

            btn.disabled = true;

            // Reset copy button on every new run, so a stale "Copied!"
            // state or a leftover handle from a previous result never lingers.
            const copyBtn = document.getElementById('copyBtn');
            copyBtn.style.display = 'none';
            copyBtn.innerText = 'Copy Text';

            showLoading();

            try {

                const response = await fetch('/paraphrase/run', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        text: text,
                        mode: 'standard'
                    })
                });

                const data = await response.json();

                renderResult(data);

            } catch (error) {

                console.error(error);
                alert('Failed to paraphrase text. Please try again.');

            } finally {

                btn.disabled = false;
            }
        }

        function renderResult(data) {
            const copyBtn = document.getElementById('copyBtn');
            const counter = document.getElementById('wordCounter');

            if (data.role === 'premium') {

                // PREMIUM — full text, copy enabled.
                // data-result is what copyResult() looks for — without
                // this attribute on the rendered div, the Copy button
                // has nothing to find and silently does nothing.
                copyBtn.style.display = 'block';
                counter.innerHTML = `<span class="word-green">${data.word_count} words</span>`;
                resultArea.innerHTML = `
                                                <div data-result style="white-space:pre-wrap; line-height:2; font-size:13px; color:#444; padding-top:8px;">
                                                    ${data.result}
                                                </div>`;
                return;
            }

            // FREE
            copyBtn.style.display = 'none';
            counter.innerHTML = `<span class="${data.word_count > 125 ? 'word-red' : 'word-green'}">${data.word_count}/125 words</span>`;

            if (data.over_limit) {

                const words = data.result.split(' ');
                const visibleWords = words.slice(0, Math.floor(words.length * 0.6)).join(' ');
                const hiddenWords = words.slice(Math.floor(words.length * 0.6)).join(' ');

                resultArea.innerHTML = `
                                                <div style="position:relative; height:100%; overflow:hidden;">

                                                    <div style="white-space:pre-wrap; line-height:2; font-size:13px; color:#444; padding-top:8px;">
                                                        ${visibleWords}
                                                        <span style="color:#bbb;">${hiddenWords}</span>
                                                    </div>

                                                    <div style="
                                                        position:absolute; left:0; right:0; bottom:0; height:220px;
                                                        background: linear-gradient(to top, #fff 40%, rgba(255,255,255,0.95) 65%, rgba(255,255,255,0) 100%);
                                                        display:flex; flex-direction:column; align-items:center; justify-content:flex-end;
                                                        padding-bottom: 20px;
                                                    ">
                                                        <div style="
                                                            background:#fff; border:1px solid #ffd2d2; border-radius:10px;
                                                            padding:10px 16px; text-align:center; width:100%; max-width:360px;
                                                            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
                                                        ">
                                                            <div style="display:flex; align-items:flex-start; gap:8px; margin-bottom:10px;">
                                                                <span style="font-size:16px; flex-shrink:0;">⚠️</span>
                                                                <p style="font-size:12px; color:#444; line-height:1.6; margin:0; text-align:left;">
                                                                    <strong>The first 125 words were scanned.</strong><br>
                                                                    Premium to paraphrase all of your text.
                                                                </p>
                                                            </div>
                                                            <a href="/premium" style="
                                                                display:inline-flex; align-items:center; gap:6px;
                                                                height:34px; padding:0 18px; border-radius:20px;
                                                                background:#9fc7cf; color:#fff; text-decoration:none;
                                                                font-size:12px; font-weight:600;
                                                            ">
                                                                <i class="ti ti-crown" style="font-size:13px;"></i>
                                                                Get Paraphrased Premium
                                                            </a>
                                                        </div>
                                                    </div>

                                                </div>`;

            } else {

                // FREE but within limit — show in full, copy enabled.
                // This branch previously rendered twice (a leftover bug),
                // and neither version had data-result either.
                copyBtn.style.display = 'block';
                resultArea.innerHTML = `
                                                <div data-result style="white-space:pre-wrap; line-height:2; font-size:13px; color:#444; padding-top:8px;">
                                                    ${data.result}
                                                </div>`;
            }
        }

        function markCopied() {
            const btn = document.getElementById('copyBtn');
            if (!btn) return;
            btn.innerText = 'Copied!';
            btn.style.color = '#34a853';
            btn.style.borderColor = '#34a853';
            setTimeout(() => {
                btn.innerText = 'Copy Text';
                btn.style.color = '';
                btn.style.borderColor = '';
            }, 2000);
        }

        function fallbackCopy(text) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.top = '0';
            ta.style.left = '0';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            ta.setSelectionRange(0, text.length);

            let ok = false;
            try {
                ok = document.execCommand('copy');
            } catch (err) {
                ok = false;
            }
            document.body.removeChild(ta);

            if (ok) {
                markCopied();
            } else {
                alert('Failed to copy automatically. Please select the text and copy manually (Ctrl+C).');
            }
        }

        function copyResult() {
            const resultDiv = resultArea.querySelector('[data-result]');
            const text = resultDiv ? resultDiv.textContent.trim() : '';

            if (!text) {
                alert('No text to copy.');
                return;
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text)
                    .then(markCopied)
                    .catch(() => fallbackCopy(text));
            } else {
                fallbackCopy(text);
            }
        }

        inputText.addEventListener('input', updateWordCounter);

        function updateWordCounter() {

            const text = inputText.value.trim();
            const words = text === '' ? 0 : text.split(/\s+/).length;
            const counter = document.getElementById('wordCounter');

            if (userRole === 'premium') {
                counter.innerHTML = `<span class="word-green">${words} words</span>`;
                return;
            }

            counter.innerHTML = `<span class="${words > 125 ? 'word-red' : 'word-green'}">${words}/125 words</span>`;
        }

        updateWordCounter();

        function loadSampleText() {
            inputText.value = 'Climate change refers to long-term shifts in temperatures and weather patterns. These shifts may be natural, but since the 1800s, human activities have been the main driver of climate change, primarily due to the burning of fossil fuels.';
            updateWordCounter();
        }

        function showLoading() {

            const steps = [
                'Analyzing your text',
                'Reviewing writing styles',
                'Checking language patterns',
                'Evaluating text',
                'Calculating probability'
            ];

            resultArea.innerHTML = `
                                            <div style="padding: 30px; height: 100%; display: flex; flex-direction: column; justify-content: center;">
                                                ${steps.map((step, i) => `
                                                    <div id="step-${i}" style="
                                                        display: flex;
                                                        align-items: center;
                                                        gap: 12px;
                                                        margin-bottom: 20px;
                                                        opacity: 0.3;
                                                        transition: opacity 0.4s ease;
                                                        font-size: 13px;
                                                        color: #555;
                                                    ">
                                                        <div id="dot-${i}" style="
                                                            width: 10px;
                                                            height: 10px;
                                                            border-radius: 50%;
                                                            background: #9fc7cf;
                                                            flex-shrink: 0;
                                                            transition: transform 0.3s ease;
                                                        "></div>
                                                        <span id="label-${i}">${step}</span>
                                                        <span id="check-${i}" style="margin-left: auto; display: none; color: #34a853; font-size: 14px;">✓</span>
                                                    </div>
                                                `).join('')}
                                            </div>
                                        `;

            let current = 0;
            const interval = 1200;

            function activateStep(i) {

                if (i >= steps.length) return;

                const step = document.getElementById(`step-${i}`);
                const dot = document.getElementById(`dot-${i}`);

                if (!step) return;

                step.style.opacity = '1';
                dot.style.animation = 'pulse 0.8s infinite';
                dot.style.background = '#9fc7cf';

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

            const timer = setInterval(() => {
                current++;
                if (current >= steps.length) {
                    clearInterval(timer);
                    return;
                }
                activateStep(current);
            }, interval);
        }

        // Upload File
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
                        inputText.value = data.text;
                        updateWordCounter();
                    } else {
                        alert(data.message ?? 'Failed to read file');
                    }

                } catch (error) {
                    console.error(error);
                    alert('Failed to read file');
                }
            });
        });

        document.getElementById('copyBtn')?.addEventListener('click', copyResult);
    </script>

@endsection
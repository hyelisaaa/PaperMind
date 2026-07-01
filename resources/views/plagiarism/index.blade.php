@extends('layouts.papermind')
@include('partials.navbar')
@include('partials.sidebar')

@section('content')

    <style>
        .container {
            max-width: 900px;
            margin: 40px auto;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 48px;
            font-weight: 700;
        }

        .header p {
            font-size: 12px;
            color: #666;
        }

        .editor-box {
            background: #fff;
            border: 1px solid #b7d2d8;
            border-radius: 14px;
            position: relative;
        }

        .result-wrapper {
            margin-top: 12px;
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 12px;
            align-items: stretch;
            width: 100%;
        }

        #inputText {
            width: 100%;
            height: 180px;
            border: none;
            resize: none;
            padding: 20px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
        }

        #inputText:disabled {
            background: #fafafa;
            color: #999;
        }

        .editor-footer {
            padding: 8px 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-top: 1px solid #eef2f1;
        }

        .scan-btn {
            background: #9fc7cf;
            border: none;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .scan-btn:disabled {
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

        .stats-panel {
            background: #fff;
            border: 1px solid #bfd6dc;
            border-radius: 12px;
            overflow: hidden;
        }

        .metric-card {
            padding: 12px;
        }

        .metric-card:not(:last-child) {
            border-bottom: 1px solid #e5e5e5;
        }

        .metric-card h2 {
            transition: color .3s;
        }

        .metric-progress {
            width: 100%;
            height: 3px;
            background: #e4e4e4;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 8px;
        }

        .metric-fill {
            width: 0%;
            height: 100%;
            background: #9fc7cf;
            transition: width .4s, background-color .4s;
        }

        .right-panel {
            background: #fff;
            border: 1px solid #bfd6dc;
            border-radius: 12px;
            min-height: 180px;
            padding: 12px;
            position: relative;
        }

        .protected-count {
            position: absolute;
            right: 12px;
            bottom: 12px;
            font-size: 10px;
            color: #777;
        }

        .fix-btn {
            position: absolute;
            left: 14px;
            bottom: 14px;
            background: #9fc7cf;
            color: #fff;
            border: none;
            border-radius: 20px;
            padding: 8px 24px;
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            z-index: 999;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .fix-btn:hover {
            background: #8cb9c2;
        }

        .fix-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .analysis-result {
            margin-top: 10px;
        }

        .analysis-item {
            color: #777;
            font-size: 14px;
            margin-bottom: 22px;
        }

        .premium-alert {
            display: block;
            width: 100%;
            box-sizing: border-box;
            background: #fff2f2;
            border: 1px solid #ffbcbc;
            color: #ff4d4d;
            font-size: 12px;
            font-weight: 600;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .premium-alert.safe {
            background: #e8f8e6;
            border: 1px solid #b8e7b3;
            color: #2e7d32;
        }

        .premium-success {
            display: block;
            width: 100%;
            box-sizing: border-box;
            background: #e8f8e6;
            border: 1px solid #b8e7b3;
            color: #2e7d32;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .benefit-item {
            position: relative;
            padding-left: 18px;
            color: #666;
            font-size: 11px;
            margin-bottom: 18px;
        }

        .benefit-item::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #9fc7cf;
            font-weight: bold;
        }

        .premium-result-box {
            background: #fafafa;
            border: 1px solid #bfd6dc;
            border-radius: 12px;
            padding: 14px;
            min-height: 80px;
            font-size: 12px;
            line-height: 1.7;
            color: #555;
            overflow-y: auto;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
        }

        .modal-actions button {
            border: none;
            padding: 6px 16px;
            border-radius: 20px;
            cursor: pointer;
        }

        .textarea-overlay {
            display: none;
            position: absolute;
            top: 90px;
            left: 50%;
            transform: translateX(-50%);
            width: 320px;
            background: #fff;
            border: 1px solid #dcdcdc;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .15);
            z-index: 999;
        }

        .blur-text {
            filter: blur(5px);
        }

        /* LOADING STATE */
        .loading-row {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #888;
            font-size: 12px;
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid #d9e5e5;
            border-top-color: #9fc7cf;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            flex-shrink: 0;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .skeleton-line {
            height: 10px;
            border-radius: 6px;
            background: linear-gradient(90deg, #eee 25%, #f5f5f5 50%, #eee 75%);
            background-size: 200% 100%;
            animation: shimmer 1.4s infinite;
            margin-bottom: 10px;
        }

        @keyframes shimmer {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .editor-box.is-loading {
            border-color: #9fc7cf;
        }
    </style>

    <div class="container">

        <div class="header">
            <h1>Plagiarism Checker</h1>
            <p>
                Detect copied or unoriginal content in your writing with accurate source comparison.
            </p>
        </div>

        <div class="editor-box" id="editorBox">

            <textarea id="inputText" placeholder="Paste your text here to check plagiarism..."></textarea>

            <div class="editor-footer">

                <button onclick="checkPlagiarism()" class="scan-btn" id="scanBtn">
                    Plagiarism
                </button>

                <div class="bottom-actions">

                    @include('partials.file-upload')

                    <span class="sample-text" onclick="trySampleText()">
                        Try sample text
                    </span>

                </div>

            </div>

            <div class="result-wrapper">

                <!-- LEFT BOX -->
                <div class="stats-panel">

                    <div class="metric-card">
                        <h2 id="scoreValue">0%</h2>
                        <span>Average plagiarism level</span>

                        <div class="metric-progress">
                            <div id="scoreFill" class="metric-fill"></div>
                        </div>
                    </div>

                    <div class="metric-card">
                        <h2 id="changedValue">0%</h2>
                        <span>Minor change</span>

                        <div class="metric-progress">
                            <div id="riskMetricFill" class="metric-fill"></div>
                        </div>
                    </div>

                    <div class="metric-card">
                        <h2 id="identicalValue">0%</h2>
                        <span>Identical</span>

                        <div class="metric-progress">
                            <div id="identicalFill" class="metric-fill"></div>
                        </div>
                    </div>

                </div>

                <!-- RIGHT BOX -->
                <div class="right-panel">

                    <div id="statusArea">
                        <div class="analysis-item">
                            Ready to analyze your text
                        </div>
                    </div>

                    <div id="analysisResult" class="analysis-result">
                        <div class="analysis-item">- -</div>
                        <div class="analysis-item">- -</div>
                        <div class="analysis-item">- -</div>
                    </div>

                    <button class="fix-btn" id="fixBtn" onclick="fixPlagiarism()">
                        Fix Plagiarism Now
                    </button>

                    <span class="protected-count">
                        • 8,423 people protected their work today
                    </span>

                </div>

                <div id="premiumModal" class="textarea-overlay">

                    <h4>
                        Want to remove plagiarism from your text?
                    </h4>

                    <p>
                        "Premium Now"?
                    </p>

                    <div class="modal-actions">

                        <button onclick="closePremiumModal()">
                            No
                        </button>

                        <button onclick="goPremium()">
                            Yes
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        const userRole = "{{ optional(Auth::user())->role ?? 'free' }}";
        const isPremium = userRole.toLowerCase() === 'premium';

        const SAMPLE_TEXT = `Climate change refers to long-term shifts in temperatures and weather patterns. These shifts may be natural, but since the 1800s, human activities have been the main driver of climate change, primarily due to the burning of fossil fuels like coal, oil, and gas, which produces heat-trapping gases. Scientists agree that reducing greenhouse gas emissions is essential to limit the worst effects of global warming on ecosystems and human societies.`;

        function trySampleText() {
            document.getElementById('inputText').value = SAMPLE_TEXT;
        }

        let lastScore = 0;

        function riskColor(score) {
            if (score >= 60) return '#e74c3c';
            if (score >= 30) return '#f0ad4e';
            return '#2e7d32';
        }

        function applyMetric(fillEl, valueEl, value) {
            valueEl.innerText = value + '%';
            valueEl.style.color = riskColor(value);
            fillEl.style.width = value + '%';
            fillEl.style.background = riskColor(value);
        }

        function showLoadingState() {

            document.getElementById('editorBox').classList.add('is-loading');
            document.getElementById('inputText').disabled = true;

            const scanBtn = document.getElementById('scanBtn');
            scanBtn.disabled = true;
            scanBtn.innerHTML = `<span class="spinner" style="border-color:#fff3; border-top-color:#fff;"></span> Scanning...`;

            document.getElementById('statusArea').innerHTML = `
                                            <div class="loading-row">
                                                <span class="spinner"></span>
                                                Analyzing your text for plagiarism...
                                            </div>
                                        `;

            document.getElementById('analysisResult').innerHTML = `
                                            <div class="skeleton-line" style="width:90%;"></div>
                                            <div class="skeleton-line" style="width:75%;"></div>
                                            <div class="skeleton-line" style="width:60%;"></div>
                                        `;

            // Reset the fix button completely every time a new check starts.
            // Without this, if a previous rewrite cycle left it disabled,
            // it would stay stuck disabled forever on the next check.
            const fixBtn = document.getElementById('fixBtn');
            fixBtn.style.display = 'none';
            fixBtn.disabled = false;
            fixBtn.innerHTML = 'Fix Plagiarism Now';
        }

        function hideLoadingState() {

            document.getElementById('editorBox').classList.remove('is-loading');
            document.getElementById('inputText').disabled = false;

            const scanBtn = document.getElementById('scanBtn');
            scanBtn.disabled = false;
            scanBtn.innerHTML = 'Plagiarism';
        }

        async function checkPlagiarism() {

            const text = document.getElementById('inputText').value.trim();

            if (text.length < 20) {
                alert('Please enter at least 20 characters to check.');
                return;
            }

            showLoadingState();

            try {

                const response = await fetch('/plagiarism/run', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ text })
                });

                const data = await response.json();

                const score = Number(data.score) || 0;
                const minorChange = Number(data.minor_change) || 0;
                const identical = Number(data.identical) || 0;

                lastScore = score;

                applyMetric(document.getElementById('scoreFill'), document.getElementById('scoreValue'), score);
                applyMetric(document.getElementById('riskMetricFill'), document.getElementById('changedValue'), minorChange);
                applyMetric(document.getElementById('identicalFill'), document.getElementById('identicalValue'), identical);

                const isSafe = score < 30;
                const statusArea = document.getElementById('statusArea');
                const analysisResult = document.getElementById('analysisResult');
                const fixBtn = document.getElementById('fixBtn');

                if (isPremium) {

                    statusArea.innerHTML = `
                                                    <div class="premium-alert ${isSafe ? 'safe' : ''}">
                                                        ${isSafe
                            ? `Looks good — only ${score}% plagiarism detected.`
                            : `Detected ${score}% plagiarism. Click "Fix Plagiarism Now" to rewrite.`
                        }
                                                    </div>
                                                `;

                    analysisResult.innerHTML = `
                                                    <div class="premium-result-box">
                                                        ${data.result || 'No detailed analysis available.'}
                                                    </div>
                                                `;

                    fixBtn.style.display = 'inline-flex';

                } else {

                    statusArea.innerHTML = `
                                                    <div class="premium-alert ${isSafe ? 'safe' : ''}">
                                                        ${isSafe
                            ? `Looks good — only ${score}% plagiarism detected.`
                            : `Your text has ${score}% plagiarism — protect yourself now.`
                        }
                                                    </div>
                                                `;

                    analysisResult.innerHTML = `
                                                    <div class="benefit-item">Get 100% plagiarism-free text</div>
                                                    <div class="benefit-item">Keep your original meaning</div>
                                                    <div class="benefit-item">We don't store your texts</div>
                                                `;

                    fixBtn.style.display = 'inline-flex';
                }

            } catch (error) {

                console.error(error);
                alert('Failed to check plagiarism. Please try again.');

                document.getElementById('statusArea').innerHTML = `
                                                <div class="analysis-item">Ready to analyze your text</div>
                                            `;
                document.getElementById('analysisResult').innerHTML = `
                                                <div class="analysis-item">- -</div>
                                                <div class="analysis-item">- -</div>
                                                <div class="analysis-item">- -</div>
                                            `;

            } finally {
                hideLoadingState();
            }
        }

        function fixPlagiarism() {

            if (!isPremium) {
                openPremiumModal();
                return;
            }

            const text = document.getElementById('inputText').value.trim();
            if (!text) return;

            const fixBtn = document.getElementById('fixBtn');
            fixBtn.disabled = true;
            fixBtn.innerHTML = `<span class="spinner" style="width:12px;height:12px;border-color:#fff3;border-top-color:#fff;"></span> Rewriting...`;
            document.getElementById('inputText').disabled = true;

            fetch('/plagiarism/fix', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ text })
            })
                .then(res => res.json())
                .then(data => {

                    if (data.error) throw new Error(data.error);

                    document.getElementById('inputText').value = data.fixed_text || text;
                    document.getElementById('inputText').disabled = false;

                    // Tampilkan score nyata dari analisis teks hasil rewrite
                    applyMetric(document.getElementById('scoreFill'), document.getElementById('scoreValue'), data.score ?? 0);
                    applyMetric(document.getElementById('riskMetricFill'), document.getElementById('changedValue'), data.minor_change ?? 0);
                    applyMetric(document.getElementById('identicalFill'), document.getElementById('identicalValue'), data.identical ?? 0);

                    const isSafe = (data.score ?? 0) < 30;

                    document.getElementById('statusArea').innerHTML = `
                            <div class="premium-${isSafe ? 'alert safe' : 'success'}">
                                Rewrite complete — plagiarism reduced to ${data.score ?? 0}%.
                            </div>`;

                    document.getElementById('analysisResult').innerHTML = `
                            <div class="premium-result-box">
                                ${data.result || 'AI rewrite completed. Review the updated text before using it.'}
                            </div>`;

                    fixBtn.disabled = false;
                    fixBtn.innerHTML = 'Fix Plagiarism Now';
                    fixBtn.style.display = 'none';
                })
                .catch(error => {
                    console.error(error);
                    alert('Failed to rewrite text. Please try again.');
                    document.getElementById('inputText').disabled = false;
                    fixBtn.disabled = false;
                    fixBtn.innerHTML = 'Fix Plagiarism Now';
                });
        }

        function openPremiumModal() {
            document.getElementById('premiumModal').style.display = 'block';
            document.getElementById('inputText').classList.add('blur-text');
        }

        function closePremiumModal() {
            document.getElementById('premiumModal').style.display = 'none';
            document.getElementById('inputText').classList.remove('blur-text');
        }

        function goPremium() {
            window.location.href = '/premium';
        }
    </script>

@endsection
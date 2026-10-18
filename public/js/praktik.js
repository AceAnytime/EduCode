// ============================================
// PRAKTIK.JS - Compiler C++ dengan CodeMirror
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ============================================================
    // GLOBAL STATE
    // ============================================================
    let codeMirrorEditor;
    let highlightedLines = [];
    let currentTextarea = null;
    let currentLineNumbers = null;
    let isCompiling = false;
    let terminalInputBuffer = [];
    let isWaitingForInput = false;

    // ============================================================
    // MOBILE DETECTION
    // ============================================================
    function isMobile() {
        return window.innerWidth <= 768;
    }

    function goToOutput() {
        if (isMobile() && typeof window.switchTab === 'function') {
            window.switchTab('output');
        }
    }

    function goToEditor() {
        if (isMobile() && typeof window.switchTab === 'function') {
            window.switchTab('editor');
        }
    }

    window.switchToEditorView = goToEditor;
    window.switchToOutputView = goToOutput;

    // ============================================================
    // TOMBOL
    // ============================================================
    const compileBtn = document.getElementById('compile-btn');
    const btnText = document.getElementById('btn-text');
    const btnLoading = document.getElementById('btn-loading');
    const analyzeBtn = document.getElementById('analyze-btn');
    const analyzeBtnText = document.getElementById('analyze-btn-text');
    const analyzeBtnLoading = document.getElementById('analyze-btn-loading');
    const resetBtn = document.getElementById('reset-btn');

    if (compileBtn) compileBtn.disabled = false;
    if (analyzeBtn) analyzeBtn.disabled = false;

    // ============================================================
    // CODEMIRROR
    // ============================================================
    function initializeCodeMirror() {
        const editorContainer = document.getElementById('code-editor-container');
        const fallbackEditor = document.getElementById('fallback-editor');

        function tryInitCodeMirror() {
            try {
                if (typeof CodeMirror !== 'undefined' && typeof CodeMirror === 'function') {
                    editorContainer.innerHTML = '';

                    codeMirrorEditor = CodeMirror(editorContainer, {
                        value: `#include <iostream>\nusing namespace std;\n\nint main() {\n    cout << "Hello World!" << endl;\n    return 0;\n}`,
                        mode: 'text/x-c++src',
                        theme: 'material',
                        lineNumbers: true,
                        firstLineNumber: 1,
                        readOnly: false,
                        gutters: ['CodeMirror-linenumbers'],
                        autoCloseBrackets: true,
                        matchBrackets: true,
                        indentUnit: 4,
                        tabSize: 4,
                        indentWithTabs: false,
                        lineWrapping: true,
                        viewportMargin: Infinity,
                        smartIndent: true,
                        electricChars: true,
                        extraKeys: {
                            'Ctrl-Space': 'autocomplete',
                            'Ctrl-/': 'toggleComment',
                            'Ctrl-Enter': function () { handleCompile(); },
                            'Tab': function (cm) { cm.replaceSelection('    ', 'end'); },
                            'Enter': function (cm) {
                                cm.replaceSelection('\n', 'end');
                                cm.execCommand('indentAuto');
                            },
                            'Alt-/': 'autocomplete'
                        }
                    });

                    codeMirrorEditor.setSize('100%', '100%');
                    codeMirrorEditor.setOption('readOnly', false);

                    setTimeout(() => { if (codeMirrorEditor) codeMirrorEditor.focus(); }, 100);
                    setTimeout(() => { if (codeMirrorEditor) codeMirrorEditor.focus(); }, 300);

                    codeMirrorEditor.refresh();

                    const loadingIndicator = document.getElementById('editor-loading');
                    if (loadingIndicator) loadingIndicator.style.display = 'none';

                    if (compileBtn) compileBtn.disabled = false;
                    if (analyzeBtn) analyzeBtn.disabled = false;

                    return true;
                }
                return false;
            } catch (error) {
                console.error('CodeMirror init error:', error);
                return false;
            }
        }

        const success = tryInitCodeMirror();

        if (!success) {
            const loadingIndicator = document.getElementById('editor-loading');
            if (loadingIndicator) loadingIndicator.style.display = 'none';

            fallbackEditor.style.display = 'block';
            fallbackEditor.removeAttribute('readonly');
            fallbackEditor.style.pointerEvents = 'auto';

            wrapTextareaWithLineNumbers(fallbackEditor);
            setTimeout(() => fallbackEditor.focus(), 100);

            codeMirrorEditor = {
                getValue: () => fallbackEditor.value,
                setValue: (val) => { fallbackEditor.value = val; updateLineNumbers(); },
                focus: () => fallbackEditor.focus(),
                lineCount: () => fallbackEditor.value.split('\n').length,
                setOption: () => {},
                addLineClass: () => {},
                removeLineClass: () => {}
            };

            if (compileBtn) compileBtn.disabled = false;
            if (analyzeBtn) analyzeBtn.disabled = false;
        }

        window.codeMirrorEditor = codeMirrorEditor;
    }

    initializeCodeMirror();

    // ============================================================
    // RESET
    // ============================================================
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            codeMirrorEditor.setValue(`#include <iostream>\nusing namespace std;\n\nint main() {\n    cout << "Hello World!" << endl;\n    return 0;\n}`);
            clearTerminalOutput();
            clearErrorHighlights();
        });
    }

    // ============================================================
    // COMPILE
    // ============================================================
    if (compileBtn) {
        compileBtn.addEventListener('click', function (e) {
            e.preventDefault();
            handleCompile();
        });
    }

    function handleCompile() {
        if (isCompiling) return;
        const code = codeMirrorEditor.getValue().trim();

        if (!code) {
            showEmptyCodeModal();
            return;
        }

        const hasCin = /\bcin\s*>>/.test(code);
        if (hasCin) {
            startTerminalSession(code);
        } else {
            compileCode(code);
        }
    }

    window.compileCode = handleCompile;

    // ============================================================
    // ANALYZE
    // ============================================================
    if (analyzeBtn) {
        analyzeBtn.addEventListener('click', async function (e) {
            e.preventDefault();
            await handleAnalyze();
        });
    }

    async function handleAnalyze() {
        const code = codeMirrorEditor.getValue().trim();

        if (!code) {
            showEmptyCodeModal();
            return;
        }

        setAnalyzeLoadingState(true);

        try {
            const response = await fetch('/api/praktik/analyze', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ code })
            });

            const data = await response.json();

            if (data.success) {
                if (typeof window.displayFeedback === 'function') {
                    window.displayFeedback({
                        status: 'success',
                        feedback: data.feedback
                    });
                }
            } else {
                if (typeof window.displayFeedback === 'function') {
                    window.displayFeedback({
                        status: 'error',
                        feedback: data.feedback || 'Gagal menganalisis kode.'
                    });
                }
            }

            setAnalyzeLoadingState(false);

        } catch (error) {
            setAnalyzeLoadingState(false);
            console.error('Analyze error:', error);
            if (typeof window.displayFeedback === 'function') {
                window.displayFeedback({
                    status: 'error',
                    feedback: 'Terjadi kesalahan saat menganalisis kode: ' + error.message
                });
            }
        }
    }

    // ============================================================
    // TERMINAL SESSION - DIPERBAIKI
    // ============================================================
    function startTerminalSession(code) {
        clearTerminalOutput();

        const terminalOutputContainer = document.getElementById('terminal-output-container');
        const collectedInputs = [];

        // Parse kode jadi urutan langkah
        const steps = parseCppIOSequence(code);

        // Tampilkan status
        const statusDiv = document.createElement('div');
        statusDiv.className = 'status-message success';
        statusDiv.innerHTML = `<span class="icon">✅</span><span>Compilation successful. Running...</span>`;
        terminalOutputContainer.appendChild(statusDiv);

        let stepIndex = 0;

        function runNextStep() {
            if (stepIndex >= steps.length) {
                // Semua langkah selesai, kirim ke server untuk compile
                compileCode(code, collectedInputs);
                return;
            }

            const step = steps[stepIndex++];

            if (step.type === 'cout') {
                // Tampilkan teks
                appendTerminalText(terminalOutputContainer, step.text);
                runNextStep();
            } else if (step.type === 'cin') {
                // Tunggu input dari user
                appendTerminalInput(terminalOutputContainer, function (value) {
                    collectedInputs.push(value);
                    // Tampilkan input yang diketik
                    const inputSpan = document.createElement('span');
                    inputSpan.style.fontFamily = "'Courier New', monospace";
                    inputSpan.style.color = 'var(--terminal-text, #00ff41)';
                    inputSpan.style.whiteSpace = 'pre';
                    inputSpan.textContent = value;
                    terminalOutputContainer.appendChild(inputSpan);
                    terminalOutputContainer.appendChild(document.createElement('br'));
                    runNextStep();
                });
            }
        }

        setTimeout(runNextStep, 200);
        goToOutput();
    }

    // ============================================================
    // PARSE C++ IO SEQUENCE - DIPERBAIKI
    // ============================================================
    function parseCppIOSequence(code) {
        const steps = [];

        // Hapus komentar
        const cleanCode = code
            .replace(/\/\/[^\n]*/g, '')
            .replace(/\/\*[\s\S]*?\*\//g, '');

        // Cari semua statement yang mengandung cout atau cin
        // Regex ini mencari cout << ... ; atau cin >> ... ;
        const statementPattern = /(cout\s*<<|cin\s*>>)([\s\S]*?);/g;
        let match;

        while ((match = statementPattern.exec(cleanCode)) !== null) {
            const keyword = match[1].trim();
            const rest = match[2];

            if (keyword === 'cout') {
                let text = '';
                // Parse semua bagian setelah <<
                const parts = rest.split('<<');
                parts.forEach(part => {
                    part = part.trim();
                    // Cari string literal
                    const strMatch = part.match(/^"((?:[^"\\]|\\.)*)"$/);
                    if (strMatch) {
                        text += strMatch[1]
                            .replace(/\\n/g, '\n')
                            .replace(/\\t/g, '\t')
                            .replace(/\\r/g, '')
                            .replace(/\\\\/g, '\\')
                            .replace(/\\"/g, '"');
                    } else if (/\bendl\b/.test(part)) {
                        text += '\n';
                    } else if (/\\n/.test(part)) {
                        text += '\n';
                    } else if (part.includes('<<')) {
                        // Handle nested <<
                        const subParts = part.split('<<');
                        subParts.forEach(sub => {
                            const subMatch = sub.trim().match(/^"((?:[^"\\]|\\.)*)"$/);
                            if (subMatch) {
                                text += subMatch[1]
                                    .replace(/\\n/g, '\n')
                                    .replace(/\\t/g, '\t')
                                    .replace(/\\\\/g, '\\')
                                    .replace(/\\"/g, '"');
                            }
                        });
                    }
                });
                if (text) steps.push({ type: 'cout', text });
            } else if (keyword === 'cin') {
                steps.push({ type: 'cin' });
            }
        }

        // Jika tidak ada cin/cout yang ditemukan, coba parse dengan cara lain
        if (steps.length === 0) {
            // Cari cout dan cin secara terpisah
            const coutMatches = cleanCode.match(/cout\s*<<([\s\S]*?);/g);
            const cinMatches = cleanCode.match(/cin\s*>>([\s\S]*?);/g);

            if (coutMatches || cinMatches) {
                // Buat urutan berdasarkan posisi di kode
                const allMatches = [];
                let tempCode = cleanCode;
                let pos = 0;

                // Cari semua cout dan cin berdasarkan posisi
                const coutRegex = /cout\s*<<([\s\S]*?);/g;
                const cinRegex = /cin\s*>>([\s\S]*?);/g;

                let coutMatch, cinMatch;
                let coutPositions = [];
                let cinPositions = [];

                while ((coutMatch = coutRegex.exec(cleanCode)) !== null) {
                    coutPositions.push({ index: coutMatch.index, match: coutMatch });
                }
                while ((cinMatch = cinRegex.exec(cleanCode)) !== null) {
                    cinPositions.push({ index: cinMatch.index, match: cinMatch });
                }

                // Gabungkan dan urutkan berdasarkan posisi
                const all = [...coutPositions, ...cinPositions];
                all.sort((a, b) => a.index - b.index);

                all.forEach(item => {
                    const match = item.match;
                    const fullMatch = match[0];
                    if (fullMatch.includes('cout')) {
                        let text = '';
                        const parts = match[1].split('<<');
                        parts.forEach(part => {
                            part = part.trim();
                            const strMatch = part.match(/^"((?:[^"\\]|\\.)*)"$/);
                            if (strMatch) {
                                text += strMatch[1]
                                    .replace(/\\n/g, '\n')
                                    .replace(/\\t/g, '\t')
                                    .replace(/\\\\/g, '\\')
                                    .replace(/\\"/g, '"');
                            } else if (/\bendl\b/.test(part)) {
                                text += '\n';
                            }
                        });
                        if (text) steps.push({ type: 'cout', text });
                    } else if (fullMatch.includes('cin')) {
                        steps.push({ type: 'cin' });
                    }
                });
            }
        }

        return steps;
    }

    // ============================================================
    // APPEND TERMINAL TEXT - DIPERBAIKI
    // ============================================================
    function appendTerminalText(container, text) {
        const parts = text.split('\n');
        parts.forEach((part, index) => {
            if (part !== undefined) {
                if (index > 0) {
                    const br = document.createElement('br');
                    container.appendChild(br);
                }
                if (part !== '') {
                    const span = document.createElement('span');
                    span.style.fontFamily = "'Courier New', monospace";
                    span.style.color = 'var(--terminal-text, #00ff41)';
                    span.style.whiteSpace = 'pre';
                    span.textContent = part;
                    container.appendChild(span);
                }
            }
        });
        // Scroll ke bawah
        container.scrollTop = container.scrollHeight;
        if (container.parentElement) {
            container.parentElement.scrollTop = container.parentElement.scrollHeight;
        }
    }

    // ============================================================
    // APPEND TERMINAL INPUT
    // ============================================================
    function appendTerminalInput(container, onSubmit) {
        const inputEl = document.createElement('input');
        inputEl.type = 'text';
        inputEl.style.background = 'transparent';
        inputEl.style.border = 'none';
        inputEl.style.borderBottom = '1px solid var(--terminal-text, #00ff41)';
        inputEl.style.color = 'var(--terminal-text, #00ff41)';
        inputEl.style.fontFamily = "'Courier New', monospace";
        inputEl.style.fontSize = 'inherit';
        inputEl.style.outline = 'none';
        inputEl.style.width = '160px';
        inputEl.style.padding = '0 2px';
        inputEl.style.caretColor = 'var(--terminal-text, #00ff41)';

        if (isMobile()) inputEl.style.width = '60%';

        container.appendChild(inputEl);
        setTimeout(() => inputEl.focus(), 100);

        inputEl.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                const val = inputEl.value;
                inputEl.remove();
                onSubmit(val);
            }
        });
    }

    // ============================================================
    // COMPILE CODE - KIRIM KE SERVER
    // ============================================================
    function compileCode(code, userInputs = null) {
        isCompiling = true;
        setLoadingState(true);

        const requestData = { code };
        if (userInputs && userInputs.length > 0) {
            requestData.inputs = userInputs;
        }

        const endpoint = (userInputs && userInputs.length > 0)
            ? '/api/praktik/compile-interactive'
            : '/api/praktik/compile';

        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(requestData)
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.json();
        })
        .then(data => {
            isCompiling = false;
            setLoadingState(false);

            const errorDetails = data.error_details || null;

            if (data.success) {
                clearErrorHighlights();
                showCompilationResults(data.compilation, data.output, data.input_info, data.feedback, null);
            } else {
                if (errorDetails && errorDetails.length > 0) {
                    highlightErrorLines(errorDetails);
                }
                showCompilationResults(data.compilation, data.output, data.input_info, data.feedback, errorDetails);
            }

            if (typeof window.notifyOutputReady === 'function') {
                window.notifyOutputReady();
            }
        })
        .catch(error => {
            isCompiling = false;
            setLoadingState(false);
            console.error('Compile error:', error);
            showCompilationResults(
                { success: false, message: 'Network Error', error: error.message },
                '', null, null, null
            );
        });
    }

    // ============================================================
    // TAMPILKAN HASIL KOMPILASI
    // ============================================================
    function showCompilationResults(compilation, output, inputInfo, feedback, errorDetails = null) {
        clearTerminalOutput();

        const terminalOutputContainer = document.getElementById('terminal-output-container');
        if (!terminalOutputContainer) return;

        let outputHTML = '';

        if (compilation.success) {
            outputHTML += `<div class="status-message success">
                <span class="icon">✅</span>
                <span>${escapeHtml(compilation.message)}</span>
            </div>`;
        } else {
            outputHTML += `<div class="status-message error">
                <span class="icon">❌</span>
                <span>${escapeHtml(compilation.message)}</span>
            </div>`;
        }

        if (inputInfo) {
            outputHTML += `<div class="terminal-line" style="color: #74c7ec; margin-top: 8px;">
                <span class="terminal-prompt">📥 Input:</span> ${escapeHtml(inputInfo)}
            </div>`;
        }

        if (output && compilation.success) {
            outputHTML += `<div class="terminal-line" style="margin-top: 12px;">
                <span class="terminal-prompt">📤 Output:</span>
            </div>
            <div class="terminal-output" style="white-space: pre-wrap; margin-top: 8px; color: #00ff41;">${escapeHtml(output)}</div>`;
        }

        if (!compilation.success) {
            if (compilation.error) {
                outputHTML += `<div class="error-console" style="margin-top: 16px;">
                    <div class="error-title">Error Details</div>
                    <div class="error-content">${escapeHtml(compilation.error)}</div>
                </div>`;
            }

            if (errorDetails && errorDetails.length > 0) {
                outputHTML += `<div class="error-location-console" style="margin-top: 16px;">
                    <div class="error-title">📍 Lokasi Error</div>
                    <div class="error-details-list">`;

                errorDetails.forEach(error => {
                    if (error.line && error.line > 0) {
                        const errorType = error.type || 'error';
                        const colInfo = error.column ? `:${error.column}` : '';
                        outputHTML += `<div class="error-item"
                            style="cursor:pointer;margin-bottom:8px;padding:10px;background:rgba(243,139,168,0.1);border-left:3px solid #f38ba8;border-radius:4px;"
                            onclick="goToErrorLine(${error.line})">
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                                <span class="error-type ${errorType}"
                                    style="display:inline-block;padding:2px 8px;border-radius:3px;font-size:10px;text-transform:uppercase;background:#f38ba8;color:#000;font-weight:bold;">
                                    ${errorType}
                                </span>
                                <span class="error-location" style="color:#f9e2af;font-weight:bold;">
                                    Line ${error.line}${colInfo}
                                </span>
                            </div>
                            <div class="error-message" style="color:#f38ba8;font-size:12px;">${escapeHtml(error.message)}</div>
                            <div style="font-size:11px;color:#6c7086;margin-top:4px;">↪ Klik untuk menuju baris ini</div>
                        </div>`;
                    }
                });

                outputHTML += `</div></div>`;
            }
        }

        terminalOutputContainer.innerHTML = outputHTML;

        if (feedback && feedback.feedback) {
            setTimeout(() => {
                if (typeof window.displayFeedback === 'function') {
                    window.displayFeedback({
                        status: feedback.status || 'success',
                        feedback: feedback.feedback
                    });
                }
            }, 150);
        }

        goToOutput();
    }

    // ============================================================
    // MODAL HELPERS
    // ============================================================
    function showEmptyCodeModal() {
        const modal = document.getElementById('empty-code-modal');
        if (modal) modal.classList.add('active');
    }

    window.closeEmptyCodeModal = function () {
        const modal = document.getElementById('empty-code-modal');
        if (modal) modal.classList.remove('active');
    };

    window.closeAnalyzeFeedbackModal = function () {
        const modal = document.getElementById('analyze-feedback-modal');
        if (modal) modal.classList.remove('active');
    };

    // ============================================================
    // TERMINAL OUTPUT HELPERS
    // ============================================================
    function clearTerminalOutput() {
        const placeholder = document.getElementById('terminal-placeholder');
        const container = document.getElementById('terminal-output-container');
        if (placeholder) placeholder.style.display = 'none';
        if (container) container.innerHTML = '';
    }

    // ============================================================
    // LOADING STATE
    // ============================================================
    function setLoadingState(loading) {
        if (compileBtn) compileBtn.disabled = loading;
        if (btnText) btnText.style.display = loading ? 'none' : 'inline';
        if (btnLoading) btnLoading.style.display = loading ? 'inline' : 'none';

        const mobileRunLabel = document.getElementById('mobile-run-label');
        const mobileRunBtn = document.getElementById('tab-run-btn');

        if (mobileRunBtn) mobileRunBtn.disabled = loading;
        if (mobileRunLabel) mobileRunLabel.textContent = loading ? 'Running' : 'Jalankan';
    }

    function setAnalyzeLoadingState(loading) {
        if (analyzeBtn) analyzeBtn.disabled = loading;
        if (analyzeBtnText) analyzeBtnText.style.display = loading ? 'none' : 'inline';
        if (analyzeBtnLoading) analyzeBtnLoading.style.display = loading ? 'inline' : 'none';
    }

    // ============================================================
    // ERROR LINE HIGHLIGHTING
    // ============================================================
    function clearErrorHighlights() {
        if (!codeMirrorEditor || typeof codeMirrorEditor.addLineClass !== 'function') return;
        highlightedLines.forEach(info => {
            try {
                codeMirrorEditor.removeLineClass(info.line, 'background', 'line-error');
                codeMirrorEditor.removeLineClass(info.line, 'wrap', 'line-error-wrap');
            } catch (e) {}
        });
        highlightedLines = [];
    }

    function highlightErrorLines(errorDetails) {
        clearErrorHighlights();
        if (!errorDetails || !Array.isArray(errorDetails) || !codeMirrorEditor) return;
        if (typeof codeMirrorEditor.addLineClass !== 'function') return;

        errorDetails.forEach((error, index) => {
            if (error.line && error.line > 0) {
                const lineNumber = error.line - 1;
                const total = codeMirrorEditor.lineCount();
                if (lineNumber >= 0 && lineNumber < total) {
                    try {
                        codeMirrorEditor.addLineClass(lineNumber, 'background', 'line-error');
                        codeMirrorEditor.addLineClass(lineNumber, 'wrap', 'line-error-wrap');
                        highlightedLines.push({ line: lineNumber, error });

                        if (index === 0) {
                            setTimeout(() => {
                                codeMirrorEditor.scrollIntoView({ line: lineNumber, ch: error.column || 0 });
                                codeMirrorEditor.setCursor({ line: lineNumber, ch: error.column || 0 });
                                codeMirrorEditor.focus();
                            }, 100);
                        }
                    } catch (e) {
                        console.error('Error highlighting line:', e);
                    }
                }
            }
        });
    }

    window.goToErrorLine = function (lineNumber) {
        if (!codeMirrorEditor) return;
        const lineIndex = lineNumber - 1;
        const total = codeMirrorEditor.lineCount();
        if (lineIndex >= 0 && lineIndex < total) {
            codeMirrorEditor.scrollIntoView({ line: lineIndex, ch: 0 });
            codeMirrorEditor.setCursor({ line: lineIndex, ch: 0 });
            codeMirrorEditor.focus();

            if (isMobile()) {
                goToEditor();
            }
        }
    };

    // ============================================================
    // FALLBACK TEXTAREA
    // ============================================================
    function wrapTextareaWithLineNumbers(textarea) {
        const container = textarea.parentElement;
        if (container.querySelector('.textarea-with-lines')) return;

        const wrapper = document.createElement('div');
        wrapper.className = 'textarea-with-lines';
        wrapper.style.cssText = 'position:relative;width:100%;height:100%;';

        const lineNumbers = document.createElement('div');
        lineNumbers.className = 'line-numbers';
        lineNumbers.style.cssText = `
            position:absolute;left:0;top:0;width:50px;height:100%;
            background-color:#1e1e2e;color:#6c7086;font-size:14px;
            font-family:'Consolas','Monaco','Courier New',monospace;
            line-height:22.4px;text-align:right;padding:8px 10px 8px 8px;
            border-right:1px solid #45475a;overflow:hidden;
            user-select:none;box-sizing:border-box;z-index:1;
        `;

        textarea.style.cssText = `
            position:absolute;left:50px;top:0;width:calc(100% - 50px);height:100%;
            border:none;outline:none;resize:none;padding:8px 12px;
            font-family:'Consolas','Monaco','Courier New',monospace;
            font-size:14px;line-height:22.4px;background:transparent;
            box-sizing:border-box;overflow:auto;z-index:2;
        `;

        wrapper.appendChild(lineNumbers);
        wrapper.appendChild(textarea);
        container.appendChild(wrapper);

        currentTextarea = textarea;
        currentLineNumbers = lineNumbers;

        refreshLineNumbers();

        textarea.addEventListener('input', refreshLineNumbers);
        textarea.addEventListener('scroll', () => {
            if (lineNumbers) lineNumbers.scrollTop = textarea.scrollTop;
        });

        function refreshLineNumbers() {
            if (!lineNumbers || !textarea) return;
            const lines = textarea.value.split('\n');
            lineNumbers.textContent = lines.map((_, i) => i + 1).join('\n');
        }

        setTimeout(refreshLineNumbers, 100);
    }

    function updateLineNumbers() {
        if (currentLineNumbers && currentTextarea) {
            const lines = currentTextarea.value.split('\n');
            currentLineNumbers.textContent = lines.map((_, i) => i + 1).join('\n');
        }
    }

    // ============================================================
    // OUTPUT TABS
    // ============================================================
    function initOutputTabs() {
        const outputTabs = document.querySelectorAll('.output-tab');
        const outputContent = document.getElementById('output-content');
        if (!outputContent) return;

        if (!document.getElementById('console-view')) {
            const placeholder = document.getElementById('terminal-placeholder');
            const container = document.getElementById('terminal-output-container');

            const consoleView = document.createElement('div');
            consoleView.id = 'console-view';
            consoleView.style.display = 'block';
            if (placeholder) consoleView.appendChild(placeholder.cloneNode(true));
            if (container) consoleView.appendChild(container.cloneNode(true));

            outputContent.innerHTML = '';
            outputContent.appendChild(consoleView);

            const outputView = document.createElement('div');
            outputView.id = 'output-view';
            outputView.style.display = 'none';
            outputView.innerHTML = '<div id="program-output-clean" class="terminal-output"></div>';
            outputContent.appendChild(outputView);
        }

        outputTabs.forEach(tab => {
            tab.addEventListener('click', function () {
                outputTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                const tabName = this.textContent.trim();
                const consoleView = document.getElementById('console-view');
                const outputView = document.getElementById('output-view');

                if (tabName === 'Konsol') {
                    if (consoleView) consoleView.style.display = 'block';
                    if (outputView) outputView.style.display = 'none';
                } else if (tabName === 'Output') {
                    if (consoleView) consoleView.style.display = 'none';
                    if (outputView) outputView.style.display = 'block';

                    const terminalOutput = document.getElementById('terminal-output-container');
                    const programOutputClean = document.getElementById('program-output-clean');
                    if (terminalOutput && programOutputClean) {
                        const outputDiv = terminalOutput.querySelector('.terminal-output');
                        programOutputClean.innerHTML = outputDiv ? outputDiv.innerHTML : terminalOutput.innerHTML;
                    }
                }
            });
        });
    }

    // ============================================================
    // KEYBOARD SHORTCUT
    // ============================================================
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            handleCompile();
        }
    });

    // ============================================================
    // HELPER
    // ============================================================
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // ============================================================
    // MOBILE RUN
    // ============================================================
    function handleMobileRun() {
        const label = document.getElementById('mobile-run-label');
        label.textContent = 'Menjalankan...';

        // Kirim input dari field sebelum run
        if (typeof window.sendStdinInput === 'function') {
            window.sendStdinInput();
        }

        if (typeof window.compileCode === 'function') {
            window.compileCode();
        } else {
            const btn = document.getElementById('compile-btn');
            if (btn) btn.click();
        }

        setTimeout(function() {
            label.textContent = 'Jalankan';
            if (isMobile()) {
                if (typeof window.switchTab === 'function') {
                    window.switchTab('output');
                }
            }
        }, 1500);
    }

    // ============================================================
    // HAPUS handleRun() DAN EVENT LISTENER GANDA!
    // compile-btn udah punya listener dari handleCompile() di atas
    // ============================================================

    // ============================================================
    // CEK APAKAH ELEMEN analyze-btn ADA
    // ============================================================
    const analyzeBtnElement = document.getElementById('analyze-btn');
    if (analyzeBtnElement) {
        analyzeBtnElement.addEventListener('click', async function (e) {
            e.preventDefault();
            await handleAnalyze();
        });
    }

    // ============================================================
    // OUTPUT NOTIFY
    // ============================================================
    function notifyOutputReady() {
        if (isMobile()) {
            const isOnOutput = document.getElementById('compiler-container').classList.contains('show-output');
            if (!isOnOutput) {
                document.getElementById('output-badge').classList.add('visible');
            }
        }
        checkAndAutoAnalyze();
    }

    let autoAnalyzeTriggered = false;

    function outputContainsError() {
        const container = document.getElementById('terminal-output-container');
        if (!container) return false;

        if (container.querySelector('.error-console')) return true;
        if (container.querySelector('.status-message.error')) return true;
        if (container.querySelector('.error-item')) return true;

        const text = container.textContent || '';
        const patterns = [
            /error:/i,
            /error\s*\[/i,
            /compilation terminated/i,
            /undefined reference/i,
            /fatal error/i,
            /\.cpp:\d+:\d+:/i,
        ];
        return patterns.some(function(re) {
            return re.test(text);
        });
    }

    function checkAndAutoAnalyze() {
        if (!outputContainsError()) {
            autoAnalyzeTriggered = false;
            return;
        }
        if (autoAnalyzeTriggered) return;
        autoAnalyzeTriggered = true;
        handleAnalyze();
    }

    // ============================================================
    // SWIPE
    // ============================================================
    (function() {
        let sx = 0, sy = 0;
        const T = 60;

        document.addEventListener('touchstart', function(e) {
            sx = e.touches[0].clientX;
            sy = e.touches[0].clientY;
        }, { passive: true });

        document.addEventListener('touchend', function(e) {
            if (!isMobile()) return;
            const dx = e.changedTouches[0].clientX - sx;
            const dy = e.changedTouches[0].clientY - sy;
            if (Math.abs(dy) > Math.abs(dx)) return;
            const onOutput = document.getElementById('compiler-container').classList.contains('show-output');
            if (dx < -T && !onOutput) {
                if (typeof window.switchTab === 'function') window.switchTab('output');
            }
            else if (dx > T && onOutput) {
                if (typeof window.switchTab === 'function') window.switchTab('editor');
            }
        }, { passive: true });
    })();

    // ============================================================
    // AUTO-ANALYZE OBSERVER
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('terminal-output-container');
        if (!container || typeof MutationObserver === 'undefined') return;

        const observer = new MutationObserver(function() {
            checkAndAutoAnalyze();
        });

        observer.observe(container, {
            childList: true,
            subtree: true
        });
    });

    window.notifyOutputReady = notifyOutputReady;

    // ============================================================
    // EXPOSE FUNGSI UNTUK OVERRIDE DARI HTML
    // ============================================================
    if (typeof window.switchTab === 'undefined') {
        window.switchTab = function(tab) {
            const container = document.getElementById('compiler-container');
            const editorBtn = document.getElementById('tab-editor-btn');
            const outputBtn = document.getElementById('tab-output-btn');

            if (tab === 'output') {
                container.classList.add('show-output');
                if (outputBtn) outputBtn.classList.add('active');
                if (editorBtn) editorBtn.classList.remove('active');
                const badge = document.getElementById('output-badge');
                if (badge) badge.classList.remove('visible');
            } else {
                container.classList.remove('show-output');
                if (editorBtn) editorBtn.classList.add('active');
                if (outputBtn) outputBtn.classList.remove('active');
            }
        };
    }

    window.closeEmptyCodeModal = closeEmptyCodeModal;
    window.closeAnalyzeFeedbackModal = closeAnalyzeFeedbackModal;

    // ============================================================
    // PASANG LISTENER MOBILE RUN
    // ============================================================
    const mobileRunBtn = document.getElementById('tab-run-btn');
    if (mobileRunBtn) {
        mobileRunBtn.addEventListener('click', handleMobileRun);
    }

    console.log('✅ praktik.js loaded');
    console.log('✅ Rekursi handleRun() sudah DIHAPUS!');
    console.log('✅ Parsing cin/cout sudah diperbaiki!');

});

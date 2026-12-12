<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Study Helper</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #1b2f5e;
            --indigo: #2e3192;
            --blue: #2b5aa8;
            --blue-deep: #234a8f;
            --amber: #fba919;
            --ink: #1d2433;
            --muted: #6b7488;
            --line: #e3e7f0;
            --paper: #ffffff;
            --wash: #f3f6fb;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Poppins', system-ui, sans-serif;
            color: var(--ink);
            background: var(--paper);
            line-height: 1.55;
        }
        button { font-family: inherit; cursor: pointer; }
        a { color: inherit; text-decoration: none; }
        :focus-visible { outline: 3px solid var(--amber); outline-offset: 2px; }

        /* ---------- top bar ---------- */
        .topbar { background: var(--navy); }
        .topbar-inner {
            max-width: 1280px; margin: 0 auto; padding-left: 24px;
            display: flex; justify-content: flex-end; align-items: stretch; gap: 28px;
            font-size: 14px; color: #b9c3dc;
        }
        .topbar a, .topbar button.plain { align-self: center; background: none; border: 0; color: inherit; font-size: inherit; }
        .topbar a:hover, .topbar button.plain:hover { color: #fff; }
        .topbar .cta {
            background: var(--amber); color: var(--navy); font-weight: 700;
            padding: 14px 32px; border: 0; font-size: 14px;
        }

        /* ---------- header ---------- */
        header.site { background: #fff; border-bottom: 3px solid var(--navy); }
        .site-inner {
            max-width: 1280px; margin: 0 auto; padding: 18px 24px;
            display: flex; align-items: center; justify-content: space-between; gap: 24px;
        }
        .logo { display: flex; align-items: center; gap: 12px; }
        .logo svg { width: 38px; height: 52px; }
        .logo-text { display: flex; flex-direction: column; }
        .logo-text b {
            font-family: 'Libre Baskerville', serif; font-size: 30px; line-height: 1;
            letter-spacing: .04em; color: var(--indigo);
        }
        .logo-text span {
            margin-top: 4px; background: var(--indigo); color: #fff; font-size: 9px;
            letter-spacing: .32em; text-align: center; padding: 2px 0 2px .32em;
        }
        nav.main { display: flex; gap: 40px; font-weight: 500; font-size: 17px; }
        nav.main a { padding: 6px 0; border-bottom: 2px solid transparent; }
        nav.main a:hover { border-color: var(--amber); }

        /* ---------- hero ---------- */
        .hero {
            position: relative; color: #fff;
            background:
                radial-gradient(ellipse at 15% 0%, rgba(255,255,255,.14), transparent 55%),
                linear-gradient(120deg, var(--blue-deep), var(--blue) 55%, #3b6cba);
            padding: 56px 24px 120px;
            overflow: hidden;
        }
        .hero::before, .hero::after {
            content: ''; position: absolute; width: 64px; height: 44px; opacity: .9;
            background-image: radial-gradient(circle, #fff 6px, transparent 7px);
            background-size: 22px 22px;
        }
        .hero::before { left: 48px; top: 36px; }
        .hero::after { right: 48px; bottom: 80px; }
        .hero-inner {
            position: relative; z-index: 1;
            max-width: 1180px; margin: 0 auto;
            display: grid; grid-template-columns: 1.05fr 1fr; gap: 48px; align-items: start;
        }
        .hero h1 {
            margin: 24px 0 18px; font-size: clamp(34px, 4.4vw, 58px); line-height: 1.08; font-weight: 700;
            text-shadow: 0 2px 0 rgba(20,40,90,.35);
        }
        .hero-tag {
            display: inline-block; background: #fff; color: var(--blue-deep);
            font-weight: 700; font-size: clamp(18px, 2.3vw, 30px); letter-spacing: .08em;
            padding: 8px 28px; border-radius: 4px;
        }
        .hero p.lead { max-width: 480px; margin: 0 0 28px; color: #dbe6fb; font-size: 16px; }

        .tiles { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; max-width: 640px; }
        .tile {
            background: #fff; border: 0; border-radius: 6px; padding: 14px 10px 16px; text-align: center;
            color: var(--blue-deep); box-shadow: 0 4px 0 rgba(20,40,90,.25);
            transition: transform .12s, box-shadow .12s;
        }
        .tile small { display: block; font-size: 12px; color: var(--muted); padding-bottom: 6px; border-bottom: 1px solid var(--line); margin-bottom: 8px; }
        .tile strong { display: block; font-size: 21px; font-style: italic; font-weight: 700; line-height: 1.15; }
        .tile:hover { transform: translateY(-2px); box-shadow: 0 6px 0 rgba(20,40,90,.25); }
        .tile.active { outline: 3px solid var(--amber); }
        .tile:disabled { opacity: .6; cursor: wait; }
        .hero-note { margin-top: 18px; font-size: 13px; color: #cfe0ff; }

        /* ---------- chat card ---------- */
        .card {
            background: #fff; color: var(--ink); border-radius: 10px;
            border: 3px solid rgba(255,255,255,.55);
            box-shadow: 0 18px 40px rgba(10,25,70,.35);
            overflow: hidden; display: flex; flex-direction: column;
        }
        .card-head {
            background: var(--indigo); color: #fff; padding: 12px 18px;
            display: flex; justify-content: space-between; align-items: center; font-weight: 600;
        }
        .card-head span { font-size: 13px; font-weight: 400; color: #c9d1f5; }

        .docbar {
            display: flex; align-items: center; gap: 12px; padding: 14px 18px;
            background: var(--wash); border-bottom: 1px solid var(--line); font-size: 14px;
        }
        .docbar .name { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .docbar .name em { color: var(--muted); font-style: normal; }
        .btn {
            border: 0; border-radius: 4px; padding: 8px 16px; font-weight: 600; font-size: 14px;
            background: var(--amber); color: var(--navy);
        }
        .btn:hover { filter: brightness(.95); }
        .btn.ghost { background: transparent; color: var(--indigo); border: 1px solid var(--line); }
        .btn.ghost:hover { border-color: var(--indigo); }
        .btn:disabled { opacity: .55; cursor: not-allowed; }
        .dropping { background: #fff4d9; }

        .messages {
            height: 340px; overflow-y: auto; padding: 18px; display: flex; flex-direction: column; gap: 12px;
            background: #fff;
        }
        .empty { margin: auto; text-align: center; color: var(--muted); font-size: 14px; max-width: 300px; }
        .msg { max-width: 88%; padding: 10px 14px; border-radius: 12px; font-size: 14.5px; overflow-wrap: anywhere; }
        .msg.user { align-self: flex-end; background: var(--indigo); color: #fff; border-bottom-right-radius: 3px; }
        .msg.ai { align-self: flex-start; background: var(--wash); border: 1px solid var(--line); border-bottom-left-radius: 3px; }
        .msg.error { align-self: flex-start; background: #fff1f0; border: 1px solid #f3b8b3; color: #8a1c13; }
        .msg.ai > :first-child { margin-top: 0; }
        .msg.ai > :last-child { margin-bottom: 0; }
        .msg.ai p, .msg.ai ul, .msg.ai ol { margin: .5em 0; }
        .msg.ai h1, .msg.ai h2, .msg.ai h3 { font-size: 15px; margin: .8em 0 .3em; color: var(--indigo); }
        .typing { display: inline-flex; gap: 4px; }
        .typing i { width: 7px; height: 7px; border-radius: 50%; background: var(--muted); animation: blink 1s infinite; }
        .typing i:nth-child(2) { animation-delay: .15s; }
        .typing i:nth-child(3) { animation-delay: .3s; }
        @keyframes blink { 0%, 80%, 100% { opacity: .25; } 40% { opacity: 1; } }

        .composer { border-top: 1px solid var(--line); padding: 12px 14px; background: #fff; }
        .mode-chip {
            display: none; align-items: center; gap: 8px; margin-bottom: 8px; font-size: 13px;
            background: #fff4d9; color: #7a4d00; border-radius: 999px; padding: 3px 6px 3px 12px; width: fit-content;
        }
        .mode-chip.on { display: inline-flex; }
        .mode-chip button { border: 0; background: none; font-size: 16px; line-height: 1; color: inherit; }
        .composer form { display: flex; gap: 10px; }
        .composer input[type=text] {
            flex: 1; min-width: 0; font: inherit; font-size: 14.5px; padding: 11px 14px;
            border: 1px solid var(--line); border-radius: 6px; background: #fff;
        }
        .composer input[type=text]:focus { outline: 2px solid var(--indigo); border-color: transparent; }
        .composer .btn { padding: 0 22px; }

        /* ---------- feature strip ---------- */
        .strip-wrap { max-width: 1180px; margin: -72px auto 0; padding: 0 24px; position: relative; z-index: 2; }
        .strip {
            background: #fff; border-radius: 6px; box-shadow: 0 10px 30px rgba(20,40,90,.14);
            display: grid; grid-template-columns: repeat(4, 1fr);
        }
        .strip-item {
            display: flex; align-items: center; gap: 18px; padding: 30px 28px;
            background: none; border: 0; text-align: left; color: inherit;
        }
        .strip-item + .strip-item { border-left: 1px solid var(--line); }
        .strip-item svg { width: 58px; height: 58px; flex: none; }
        .strip-item b { display: block; font-size: 19px; color: var(--navy); }
        .strip-item span { font-style: italic; font-weight: 700; font-size: 14px; color: var(--navy); }
        .strip-item:hover span { color: var(--indigo); text-decoration: underline; text-decoration-color: var(--amber); text-underline-offset: 4px; }

        /* ---------- how it works ---------- */
        .info { max-width: 1180px; margin: 0 auto; padding: 72px 24px 80px; }
        .info-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: 0; border-radius: 6px; overflow: hidden; }
        .info-dark { background: var(--navy); color: #fff; padding: 56px 48px; }
        .info-dark h2 { margin: 0 0 12px; font-size: 32px; }
        .info-dark p { margin: 0 0 24px; color: #c4cfe8; max-width: 440px; }
        .info-dark .amber { color: var(--amber); font-size: 22px; font-weight: 600; }
        .info-steps { background: var(--wash); padding: 40px 44px; display: flex; flex-direction: column; justify-content: center; gap: 22px; }
        .step b { display: block; color: var(--indigo); }
        .step span { color: var(--muted); font-size: 14px; }

        footer { background: var(--navy); color: #9fb0d4; text-align: center; padding: 22px; font-size: 13px; }

        /* ---------- responsive ---------- */
        @media (max-width: 960px) {
            nav.main { display: none; }
            .hero-inner, .info-grid { grid-template-columns: 1fr; }
            .strip { grid-template-columns: 1fr 1fr; }
            .strip-item:nth-child(3) { border-left: 0; }
            .strip-item:nth-child(n+3) { border-top: 1px solid var(--line); }
            .tiles { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 560px) {
            .topbar-inner { gap: 16px; font-size: 13px; }
            .topbar .plain.hide-sm { display: none; }
            .strip { grid-template-columns: 1fr; }
            .strip-item + .strip-item { border-left: 0; border-top: 1px solid var(--line); }
            .info-dark, .info-steps { padding: 32px 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            * { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
        }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="topbar-inner">
            <button class="plain hide-sm" type="button" data-scroll="how">How it works</button>
            <button class="plain hide-sm" type="button" data-scroll="chat">Study chat</button>
            <button class="plain" type="button" id="clearBtnTop">Clear notes</button>
            <button class="cta" type="button" id="topUpload">My.Notes</button>
        </div>
    </div>

    <header class="site">
        <div class="site-inner">
            <a class="logo" href="/" aria-label="Study Helper home">
                <svg viewBox="0 0 38 52" fill="none" stroke="#2e3192" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <path d="M19 2 L19 50"/><path d="M13 14 L11 50"/><path d="M25 14 L27 50"/>
                    <path d="M7 28 L4 50"/><path d="M31 28 L34 50"/>
                </svg>
                <span class="logo-text"><b>STUDY HELPER</b><span>AI&nbsp;&nbsp;FOR&nbsp;&nbsp;YOUR&nbsp;&nbsp;LECTURES</span></span>
            </a>
            <nav class="main">
                <a href="#chat">Study Chat</a>
                <a href="#modes">Study Modes</a>
                <a href="#how">How It Works</a>
            </nav>
        </div>
    </header>

    <section class="hero" id="chat">
        <div class="hero-inner">
            <div id="modes">
                <span class="hero-tag">AI STUDY HELPER</span>
                <h1>Turn your lecture PDF into practice.</h1>
                <p class="lead">Upload your notes, then summarize them, get a concept explained, take a quiz, or flip through flashcards.</p>

                <div class="tiles">
                    <button class="tile" data-mode="summarize" type="button"><small>Key points</small><strong>Summarize</strong></button>
                    <button class="tile" data-mode="explain" type="button"><small>Step by step</small><strong>Explain</strong></button>
                    <button class="tile" data-mode="quiz" type="button"><small>5 questions</small><strong>Quiz me</strong></button>
                    <button class="tile" data-mode="flashcards" type="button"><small>8 cards</small><strong>Flashcards</strong></button>
                </div>
                <p class="hero-note">*Summarize, Quiz and Flashcards need an uploaded PDF. Type a topic first to focus them.</p>
            </div>

            <div class="card">
                <div class="card-head">Study chat <span id="modeLabel">Ask anything</span></div>

                <div class="docbar" id="dropzone">
                    <div class="name" id="docName"></div>
                    <input type="file" id="pdfInput" accept="application/pdf" hidden>
                    <button class="btn" type="button" id="uploadBtn">Upload PDF</button>
                    <button class="btn ghost" type="button" id="clearBtn" hidden>Remove</button>
                </div>

                <div class="messages" id="messages" aria-live="polite">
                    <div class="empty" id="empty">Upload a lecture PDF, then ask a question or pick a study mode.</div>
                </div>

                <div class="composer">
                    <div class="mode-chip" id="modeChip"><span id="modeChipText"></span><button type="button" id="modeChipX" aria-label="Back to normal chat">&times;</button></div>
                    <form id="chatForm">
                        <input type="text" id="input" placeholder="Ask about your notes..." autocomplete="off" maxlength="4000" aria-label="Your question">
                        <button class="btn" type="submit" id="sendBtn">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <div class="strip-wrap">
        <div class="strip">
            <button class="strip-item" type="button" data-action="upload">
                <svg viewBox="0 0 60 60" fill="none" stroke="#1b2f5e" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M14 6h22l10 10v38H14z"/><path d="M36 6v10h10"/><path d="M30 44V28m-7 7 7-7 7 7" stroke="#fba919"/></svg>
                <div><b>Upload notes</b><span>Choose PDF ...</span></div>
            </button>
            <button class="strip-item" type="button" data-action="focus">
                <svg viewBox="0 0 60 60" fill="none" stroke="#1b2f5e" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M8 12h44v28H26l-12 10V40H8z"/><circle cx="21" cy="26" r="2" fill="#fba919" stroke="#fba919"/><circle cx="30" cy="26" r="2" fill="#fba919" stroke="#fba919"/><circle cx="39" cy="26" r="2" fill="#fba919" stroke="#fba919"/></svg>
                <div><b>Ask questions</b><span>Start chat ...</span></div>
            </button>
            <button class="strip-item" type="button" data-action="quiz">
                <svg viewBox="0 0 60 60" fill="none" stroke="#1b2f5e" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><rect x="10" y="8" width="40" height="44" rx="3"/><path d="M18 20h6m4 0h14M18 30h6m4 0h14M18 40h6m4 0h14"/><path d="m17 20 1.5 1.5L21 18" stroke="#fba919"/></svg>
                <div><b>Quiz yourself</b><span>Start quiz ...</span></div>
            </button>
            <button class="strip-item" type="button" data-action="flashcards">
                <svg viewBox="0 0 60 60" fill="none" stroke="#1b2f5e" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><rect x="6" y="16" width="38" height="28" rx="3"/><rect x="16" y="10" width="38" height="28" rx="3" fill="#fff"/><path d="M26 22h18M26 29h12" stroke="#fba919"/></svg>
                <div><b>Flashcards</b><span>Make cards ...</span></div>
            </button>
        </div>
    </div>

    <section class="info" id="how">
        <div class="info-grid">
            <div class="info-dark">
                <h2>Study from your own material</h2>
                <p>Answers come from the PDF you upload, not from random questions. If something isn't in your notes, the helper tells you.</p>
                <div class="amber">Upload a chapter to get started.</div>
            </div>
            <div class="info-steps">
                <div class="step"><b>1. Upload your lecture PDF</b><span>Text is extracted on your server and kept for this session only.</span></div>
                <div class="step"><b>2. Pick a study mode</b><span>Summary, explanation, quiz, or flashcards.</span></div>
                <div class="step"><b>3. Keep asking</b><span>Follow up in the chat until the idea clicks.</span></div>
            </div>
        </div>
    </section>

    <footer>Study Helper &middot; Built with Laravel</footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/marked/12.0.2/marked.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/3.1.6/purify.min.js"></script>
    <script>
    (() => {
        const $ = (id) => document.getElementById(id);
        const csrf = document.querySelector('meta[name=csrf-token]').content;
        const state = { mode: 'chat', hasDoc: false, busy: false, history: [] };

        const MODE_NAMES = { chat: 'Ask anything', explain: 'Explain mode', summarize: 'Summarize', quiz: 'Quiz me', flashcards: 'Flashcards' };
        const MODE_PROMPTS = { summarize: 'Summarize my notes', quiz: 'Quiz me', flashcards: 'Make flashcards' };

        const els = {
            messages: $('messages'), input: $('input'), form: $('chatForm'), send: $('sendBtn'),
            pdf: $('pdfInput'), upload: $('uploadBtn'), clear: $('clearBtn'), docName: $('docName'),
            chip: $('modeChip'), chipText: $('modeChipText'), modeLabel: $('modeLabel'), drop: $('dropzone'),
        };

        /* ---------- helpers ---------- */
        async function post(url, body, isForm = false) {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', ...(isForm ? {} : { 'Content-Type': 'application/json' }) },
                body: isForm ? body : JSON.stringify(body),
            });
            let json = {};
            try { json = await res.json(); } catch (e) {}
            if (!res.ok) {
                const msg = json.error || (json.errors && Object.values(json.errors)[0][0]) || json.message || 'Something went wrong.';
                throw new Error(msg);
            }
            return json;
        }

        function addMessage(kind, text) {
            $('empty')?.remove();
            const div = document.createElement('div');
            div.className = 'msg ' + kind;
            if (kind === 'ai') div.innerHTML = DOMPurify.sanitize(marked.parse(text));
            else div.textContent = text;
            els.messages.appendChild(div);
            els.messages.scrollTop = els.messages.scrollHeight;
            return div;
        }

        function setBusy(b) {
            state.busy = b;
            els.send.disabled = b;
            document.querySelectorAll('.tile').forEach(t => t.disabled = b);
        }

        function setDoc(name) {
            state.hasDoc = !!name;
            state.docName = name;
            els.docName.innerHTML = name ? '&#128196; ' + escapeHtml(name) : '<em>No PDF uploaded yet</em>';
            els.clear.hidden = !name;
            els.upload.textContent = name ? 'Replace' : 'Upload PDF';
        }

        function escapeHtml(s) {
            return s.replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        function setMode(mode) {
            state.mode = mode;
            els.modeLabel.textContent = MODE_NAMES[mode];
            document.querySelectorAll('.tile').forEach(t => t.classList.toggle('active', t.dataset.mode === mode));
            const showChip = mode === 'explain';
            els.chip.classList.toggle('on', showChip);
            els.chipText.textContent = 'Explain mode: type the concept';
            els.input.placeholder = mode === 'explain' ? 'Which concept should I explain?' : 'Ask about your notes...';
        }

        /* ---------- upload ---------- */
        async function uploadFile(file) {
            if (!file) return;
            if (file.type !== 'application/pdf') { addMessage('error', 'Please choose a PDF file.'); return; }
            const fd = new FormData();
            fd.append('pdf', file);
            els.upload.disabled = true;
            els.upload.textContent = 'Reading...';
            try {
                const r = await post('/upload', fd, true);
                setDoc(r.name);
                let note = 'Loaded ' + r.name + '. Ask a question or pick a study mode.';
                if (r.truncated) note += ' This file is long, so only the first part is used.';
                addMessage('ai', note);
            } catch (e) {
                addMessage('error', e.message);
                setDoc(state.docName || null);
            } finally {
                els.upload.disabled = false;
                els.upload.textContent = state.hasDoc ? 'Replace' : 'Upload PDF';
                els.pdf.value = '';
            }
        }

        async function clearDoc() {
            try { await post('/clear', {}); } catch (e) {}
            setDoc(null);
            addMessage('ai', 'Notes removed.');
        }

        /* ---------- ask ---------- */
        async function ask(mode, message, shownText) {
            if (state.busy) return;
            addMessage('user', shownText);
            const pending = addMessage('ai', '');
            pending.innerHTML = '<span class="typing"><i></i><i></i><i></i></span>';
            setBusy(true);
            try {
                const r = await post('/chat', { mode, message, history: state.history.slice(-8) });
                if (!r.reply) throw new Error('The server sent no answer. Check storage/logs/laravel.log.');
                pending.innerHTML = DOMPurify.sanitize(marked.parse(r.reply));
                state.history.push({ role: 'user', content: shownText }, { role: 'assistant', content: r.reply });
            } catch (e) {
                pending.className = 'msg error';
                pending.textContent = e.message;
            } finally {
                setBusy(false);
                els.messages.scrollTop = els.messages.scrollHeight;
            }
        }

        /* ---------- events ---------- */
        els.form.addEventListener('submit', (e) => {
            e.preventDefault();
            const text = els.input.value.trim();
            if (!text) { els.input.focus(); return; }
            els.input.value = '';
            const mode = state.mode;
            setMode('chat');
            ask(mode, text, mode === 'explain' ? 'Explain: ' + text : text);
        });

        function runMode(mode) {
            if (mode === 'explain') {
                setMode(state.mode === 'explain' ? 'chat' : 'explain');
                els.input.focus();
                return;
            }
            if (!state.hasDoc) {
                addMessage('error', 'Upload a lecture PDF first, then try ' + MODE_NAMES[mode] + '.');
                els.upload.focus();
                return;
            }
            const focus = els.input.value.trim();
            els.input.value = '';
            ask(mode, focus, MODE_PROMPTS[mode] + (focus ? ': ' + focus : ''));
        }

        document.querySelectorAll('.tile').forEach(t => t.addEventListener('click', () => runMode(t.dataset.mode)));
        $('modeChipX').addEventListener('click', () => setMode('chat'));

        const openPicker = () => els.pdf.click();
        els.upload.addEventListener('click', openPicker);
        $('topUpload').addEventListener('click', () => { document.getElementById('chat').scrollIntoView(); openPicker(); });
        els.pdf.addEventListener('change', () => uploadFile(els.pdf.files[0]));
        els.clear.addEventListener('click', clearDoc);
        $('clearBtnTop').addEventListener('click', clearDoc);

        ['dragenter', 'dragover'].forEach(ev => els.drop.addEventListener(ev, (e) => { e.preventDefault(); els.drop.classList.add('dropping'); }));
        ['dragleave', 'drop'].forEach(ev => els.drop.addEventListener(ev, (e) => { e.preventDefault(); els.drop.classList.remove('dropping'); }));
        els.drop.addEventListener('drop', (e) => uploadFile(e.dataTransfer.files[0]));

        document.querySelectorAll('[data-scroll]').forEach(b => b.addEventListener('click', () => document.getElementById(b.dataset.scroll).scrollIntoView()));
        document.querySelectorAll('.strip-item').forEach(b => b.addEventListener('click', () => {
            const a = b.dataset.action;
            document.getElementById('chat').scrollIntoView();
            if (a === 'upload') openPicker();
            else if (a === 'focus') els.input.focus();
            else runMode(a);
        }));

        setDoc(@json($documentName));
        setMode('chat');
    })();
    </script>
</body>
</html>
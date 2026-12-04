/* =========================================
   WEBDEV LMS — MATERI BELAJAR (materi.js)
   Satu file untuk: progres, checklist, kuis, poin,
   confetti, sidebar, editor CodeMirror, preview, console.
========================================= */
(function () {
    'use strict';

    var $ = function (id) { return document.getElementById(id); };
    var all = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    var dataEl = $('materiData');
    if (!dataEl) return;
    var D = JSON.parse(dataEl.textContent);

    /* ---------- Penyimpanan aman ---------- */
    function read(key, fallback) {
        try { var v = JSON.parse(localStorage.getItem(key)); return v === null ? fallback : v; }
        catch (e) { return fallback; }
    }
    function write(key, val) { try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) {} }

var progKey = 'webdev:' + D.userId + ':progress';
var prog = read(progKey, {});

prog.xp = Number(D.xp || 0);
prog.done = prog.done || {};
prog.quiz = prog.quiz || {};
prog.check = prog.check || {};

// Ambil progres modul dari database, bukan mengandalkan localStorage.
prog.done[D.topic] = (Array.isArray(D.progress) ? D.progress : [])
    .filter(function (key) {
        return typeof key === 'string' && key.indexOf(D.topic + '-') === 0;
    })
    .map(function (key) {
        return Number(key.split('-').pop());
    });

function save() {
    write(progKey, prog);
}

var modKey = D.topic + '-' + D.module;

// Kirim aktivitas ke database Laravel.
function sendProgress(action) {
    return fetch('/materi/progress', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            module_key: modKey,
            action: action
        })
    }).then(function (response) {
        if (!response.ok) {
            throw new Error('Gagal menyimpan progres ke database.');
        }
        return response.json();
    });
}

    /* ---------- Toast ---------- */
    var toastEl = $('materiToast'), toastTimer;
    function toast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toastEl.classList.remove('show'); }, 2600);
    }

    /* ---------- Confetti ---------- */
    function confetti() {
        var c = $('confetti');
        if (!c || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var ctx = c.getContext('2d');
        c.width = window.innerWidth; c.height = window.innerHeight;
        var colors = ['#7b2343', '#a64d6d', '#e8a3b9', '#e0a73a', '#4fbf8d', '#ffffff'];
        var parts = [];
        for (var i = 0; i < 130; i++) {
            parts.push({
                x: c.width / 2, y: c.height * 0.65,
                vx: (Math.random() - 0.5) * 16, vy: -Math.random() * 15 - 4,
                s: Math.random() * 7 + 4, r: Math.random() * 6.28, vr: (Math.random() - 0.5) * 0.4,
                col: colors[i % colors.length]
            });
        }
        var t0 = performance.now();
        (function frame(now) {
            var age = now - t0;
            ctx.clearRect(0, 0, c.width, c.height);
            parts.forEach(function (p) {
                p.vy += 0.35; p.x += p.vx; p.y += p.vy; p.r += p.vr;
                ctx.save();
                ctx.globalAlpha = Math.max(0, 1 - age / 2400);
                ctx.translate(p.x, p.y); ctx.rotate(p.r);
                ctx.fillStyle = p.col;
                ctx.fillRect(-p.s / 2, -p.s / 2, p.s, p.s * 0.6);
                ctx.restore();
            });
            if (age < 2400) requestAnimationFrame(frame);
            else ctx.clearRect(0, 0, c.width, c.height);
        })(t0);
    }

    /* ---------- Progres kursus ---------- */
    function renderProgress() {
        var done = prog.done[D.topic];
        var pct = Math.round(done.length / D.moduleCount * 100);

        var ring = $('ringFill');
        if (ring) ring.style.strokeDashoffset = 289 * (1 - pct / 100);
        var txt = $('courseProgressText');
        if (txt) txt.textContent = pct + '%';
        var desc = $('courseProgressDescription');
        if (desc) {
            desc.textContent = pct === 100
                ? 'Hebat! Semua modul sudah kamu selesaikan.'
                : done.length + ' dari ' + D.moduleCount + ' modul selesai. Lanjutkan!';
        }
        var xp = $('xpValue');
        if (xp) xp.textContent = prog.xp;

        all('.step-card').forEach(function (card) {
            var n = parseInt(card.dataset.module, 10);
            var isDone = done.indexOf(n) !== -1;
            card.classList.toggle('completed', isDone);
            var st = card.querySelector('[data-status]');
            if (st) st.textContent = isDone ? '✓' : (n === D.module ? '●' : '○');
        });
    }

    /* ---------- Checklist & tombol selesai ---------- */
    var checks = all('.lesson-check');
    var completeBtn = $('completeLesson');
    var completeFb = $('completeFeedback');

    function isDone() { return prog.done[D.topic].indexOf(D.module) !== -1; }

    function renderChecklist() {
        var n = checks.filter(function (c) { return c.checked; }).length;
        $('checklistText').textContent = n + ' dari ' + checks.length + ' selesai';
        $('checklistBar').style.width = (n / checks.length * 100) + '%';
        if (completeBtn) {
            completeBtn.classList.toggle('is-ready', n === checks.length && !isDone());
            completeBtn.classList.toggle('is-completed', isDone());
            completeBtn.textContent = isDone()
                ? '✓ Modul selesai (klik untuk batalkan)'
                : '✓ Tandai Modul Selesai (+20 poin)';
        }
    }

    var savedChecks = prog.check[modKey] || [];
    checks.forEach(function (c, i) {
        c.checked = !!savedChecks[i];
        c.addEventListener('change', function () {
            prog.check[modKey] = checks.map(function (x) { return x.checked; });
            save(); renderChecklist();
            if (checks.every(function (x) { return x.checked; }) && !isDone()) {
                toast('Semua checklist terisi. Kamu boleh menandai modul selesai!');
            }
        });
    });

    if (completeBtn) completeBtn.addEventListener('click', async function () {
    if (!isDone() && !checks.every(function (c) { return c.checked; })) {
        completeBtn.classList.remove('shake');
        void completeBtn.offsetWidth;
        completeBtn.classList.add('shake');
        toast('Centang ketiga checklist dulu, ya.');
        return;
    }

    var action = isDone() ? 'undo' : 'complete';
    completeBtn.disabled = true;

    try {
        var result = await sendProgress(action);

        if (action === 'complete') {
            if (!isDone()) {
                prog.done[D.topic].push(D.module);
            }
            completeFb.textContent = 'Mantap! +20 poin untuk modul ini.';
            toast('Modul selesai! +20 poin');
            confetti();
        } else {
            prog.done[D.topic] = prog.done[D.topic].filter(function (n) {
                return n !== D.module;
            });
            completeFb.textContent = 'Status selesai dibatalkan.';
        }

        prog.xp = Number(result.points || 0);
        save();
        renderProgress();
        renderChecklist();

    } catch (error) {
        toast('Progres gagal disimpan. Coba lagi.');
        console.error(error);
    } finally {
        completeBtn.disabled = false;
    }
});

    /* ---------- Kuis ---------- */
    var quizCard = $('quizCard');
    if (quizCard) {
        var opts = all('.quiz-option', quizCard);
        var fb = $('quizFeedback');
        var answered = false;

        var lock = function (correctIdx) {
            opts.forEach(function (o) {
                o.disabled = true;
                if (parseInt(o.dataset.index, 10) === correctIdx) o.classList.add('correct');
            });
        };
        opts.forEach(function (o) {
            o.addEventListener('click', function () {
                if (answered) return;
                answered = true;
                var pick = parseInt(o.dataset.index, 10);
                var ok = pick === D.quiz.answer;
                lock(D.quiz.answer);
                if (!ok) o.classList.add('wrong');
                fb.hidden = false;
                fb.className = 'quiz-feedback ' + (ok ? 'ok' : 'no');
                fb.innerHTML = '';
                var strong = document.createElement('strong');
                strong.textContent = ok ? 'Benar! ' : 'Belum tepat. ';
                fb.appendChild(strong);
                fb.appendChild(document.createTextNode(D.quiz.explanation));
                if (ok && !prog.quiz[modKey]) {
                    prog.quiz[modKey] = true; prog.xp += 5; save(); renderProgress();
                    toast('Jawaban benar! +5 poin'); confetti();
                }
                if (!ok) {
                    var retry = document.createElement('button');
                    retry.type = 'button'; retry.className = 'ghost-btn quiz-retry'; retry.textContent = 'Coba lagi';
                    retry.addEventListener('click', function () {
                        answered = false; fb.hidden = true;
                        opts.forEach(function (x) { x.disabled = false; x.classList.remove('correct', 'wrong'); });
                    });
                    fb.appendChild(retry);
                }
            });
        });
        if (prog.quiz[modKey]) {
            answered = true; lock(D.quiz.answer);
            fb.hidden = false; fb.className = 'quiz-feedback ok';
            fb.textContent = 'Sudah terjawab benar. ' + D.quiz.explanation;
        }
    }

    /* ---------- Sidebar mobile ---------- */
    var sidebar = $('materiSidebar'), menuBtn = $('menuButton');
    if (sidebar && menuBtn) {
        menuBtn.addEventListener('click', function (e) { e.stopPropagation(); sidebar.classList.toggle('sidebar-open'); });
        document.addEventListener('click', function (e) {
            if (!sidebar.contains(e.target)) sidebar.classList.remove('sidebar-open');
        });
    }

    /* ---------- Progress baca & navigasi keyboard ---------- */
    var readBar = $('readBar');
    function onScroll() {
        var h = document.documentElement;
        var max = h.scrollHeight - h.clientHeight;
        if (readBar) readBar.style.width = (max > 0 ? Math.min(100, h.scrollTop / max * 100) : 0) + '%';
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    document.addEventListener('keydown', function (e) {
        if (!e.altKey) return;
        if (e.key === 'ArrowRight' && D.nextUrl) location.href = D.nextUrl;
        if (e.key === 'ArrowLeft' && D.prevUrl) location.href = D.prevUrl;
    });

    renderProgress();
    renderChecklist();

    /* =========================================
       EDITOR KODE
    ========================================= */
    var statusEl = $('editorStatus');
    if (typeof CodeMirror === 'undefined') {
        if (statusEl) statusEl.textContent = 'CodeMirror gagal dimuat. Periksa koneksi internet.';
        return;
    }

    var edKey = 'webdev:' + D.userId + ':code:' + modKey;
    var defaults = { html: D.starter, css: '', js: '' };
    var initial = read(edKey, null) || defaults;

    var cssDemoHtml = '<div class="container">\n    <div class="card">\n        <h1 id="judul">Belajar CSS</h1>\n        <p class="highlight">Ubah style untuk melihat hasilnya!</p>\n    </div>\n    <div class="card"><p>Kartu kedua</p></div>\n</div>';
    var jsDemoHtml = '<h1 id="judul">Halo, Web Developer!</h1>\n<p id="pesan">Klik tombol untuk mencoba JavaScript.</p>\n<button id="tombol">Klik Saya</button>';

    function make(id, mode, value) {
        return CodeMirror($(id), {
            value: value || '', mode: mode, theme: 'dracula',
            lineNumbers: true, lineWrapping: true, indentUnit: 4, tabSize: 4,
            gutters: ['CodeMirror-linenumbers', 'cm-err-gutter'],
            extraKeys: {
                'Ctrl-Enter': function () { run(); },
                'Cmd-Enter': function () { run(); },
                Tab: function (cm) {
                    if (cm.somethingSelected()) cm.indentSelection('add');
                    else cm.replaceSelection('    ', 'end');
                }
            }
        });
    }
    var editors = {
        html: make('editorHtml', 'htmlmixed', initial.html),
        css: make('editorCss', 'css', initial.css),
        js: make('editorJs', 'javascript', initial.js)
    };
    var panes = { html: $('paneHtml'), css: $('paneCss'), js: $('paneJs') };
    var current = 'html';

    function updateStatus() {
        if (!statusEl) return;
        statusEl.textContent = current.toUpperCase() + ' · ' + editors[current].lineCount() + ' baris';
    }

    function showTab(name, focus) {
        current = name;
        Object.keys(panes).forEach(function (k) { panes[k].classList.toggle('active', k === name); });
        all('[data-editor-tab]').forEach(function (b) { b.classList.toggle('active', b.dataset.editorTab === name); });
        // WAJIB: refresh setelah pane terlihat, kalau tidak editor tidak bisa diklik/diketik
        requestAnimationFrame(function () {
            editors[name].refresh();
            if (focus !== false) editors[name].focus();
        });
        updateStatus();
    }
    all('[data-editor-tab]').forEach(function (b) {
        b.addEventListener('click', function () { showTab(b.dataset.editorTab); });
    });
    Object.keys(editors).forEach(function (k) { editors[k].on('cursorActivity', updateStatus); });

    /* Console */
    var out = $('consoleOutput');
    var emptyMsg = '<div class="console-empty">Belum ada pesan. Jalankan kode untuk melihat hasilnya.</div>';
    var TAB_NAME = { html: 'HTML', css: 'CSS', js: 'JavaScript' };
    var jsTagLine = 0;   // nomor baris tag <script> milik tab JavaScript di dokumen preview
    var marks = [];

    (function injectErrorStyle() {
        var st = document.createElement('style');
        st.textContent =
            '.cm-err-line{background:rgba(255,85,85,.18)!important}' +
            '.cm-err-gutter{width:14px}' +
            '.cm-err-dot{color:#ff5555;font-size:12px;line-height:1;cursor:help}' +
            '.console-message.error{color:#ff8b8b}.console-message.warn{color:#f0c674}' +
            '.console-message.has-loc{cursor:pointer}.console-message.has-loc:hover{text-decoration:underline}';
        document.head.appendChild(st);
    })();

    function gotoLine(loc) {
        var ed = editors[loc.tab]; if (!ed) return;
        showTab(loc.tab, false);
        var ln = Math.max(0, Math.min(loc.line - 1, ed.lineCount() - 1));
        requestAnimationFrame(function () {
            ed.focus(); ed.setCursor({ line: ln, ch: 0 }); ed.scrollIntoView({ line: ln, ch: 0 }, 80);
        });
    }

    function logLine(type, text, loc) {
        var e = out.querySelector('.console-empty'); if (e) e.remove();
        var row = document.createElement('div');
        row.className = 'console-message' + (type === 'error' || type === 'warn' ? ' ' + type : '');
        row.textContent = (type === 'error' ? '✖ ' : type === 'warn' ? '⚠ ' : '') + text;
        if (loc) {
            row.classList.add('has-loc');
            row.title = 'Klik untuk menuju baris ' + loc.line;
            row.addEventListener('click', function () { gotoLine(loc); });
        }
        out.appendChild(row);
        out.scrollTop = out.scrollHeight;
    }

    /* Penanda merah pada baris yang bermasalah */
    function mark(tab, line, msg) {
        var ed = editors[tab]; if (!ed) return;
        var ln = Math.max(0, Math.min(line - 1, ed.lineCount() - 1));
        ed.addLineClass(ln, 'background', 'cm-err-line');
        var dot = document.createElement('span');
        dot.className = 'cm-err-dot'; dot.textContent = '●'; dot.title = msg;
        ed.setGutterMarker(ln, 'cm-err-gutter', dot);
        marks.push({ tab: tab, line: ln });
    }
    function clearMarks() {
        marks.forEach(function (m) {
            try { editors[m.tab].removeLineClass(m.line, 'background', 'cm-err-line'); } catch (e) {}
        });
        marks = [];
        Object.keys(editors).forEach(function (k) { editors[k].clearGutter('cm-err-gutter'); });
    }
    function report(type, msg, loc) {
        var text = loc ? '[' + TAB_NAME[loc.tab] + ' · baris ' + loc.line + '] ' + msg : msg;
        logLine(type, text, loc);
        if (loc) mark(loc.tab, loc.line, msg);
    }

    /* Pesan error browser -> penjelasan Bahasa Indonesia */
    function friendly(m) {
        m = String(m || '').replace(/^Uncaught\s+/, '');
        var a, hint = null;
        if ((a = m.match(/Cannot (?:read|set) propert(?:y|ies) of (null|undefined)(?: \((?:reading|setting) '(.+?)'\))?/))) {
            hint = 'Nilainya ' + a[1] + (a[2] ? ', jadi "' + a[2] + '" tidak bisa diakses' : '') +
                '. Pastikan id elemen benar dan <script> berada setelah elemennya.';
        } else if ((a = m.match(/(\S+) is not defined/))) {
            hint = '"' + a[1] + '" belum didefinisikan. Cek ejaan atau pastikan sudah dideklarasikan.';
        } else if ((a = m.match(/(\S+) is not a function/))) {
            hint = '"' + a[1] + '" bukan sebuah function. Cek nama method dan ejaannya.';
        } else if (/Assignment to constant variable/.test(m)) {
            hint = 'Nilai const tidak bisa diubah. Gunakan let bila nilainya perlu berubah.';
        } else if ((a = m.match(/Identifier '(.+?)' has already been declared/))) {
            hint = 'Variabel "' + a[1] + '" sudah pernah dideklarasikan.';
        } else if (/Unexpected end of input/.test(m)) {
            hint = 'Kode belum lengkap: ada kurung ( { [ atau tanda kutip yang belum ditutup.';
        } else if (/Invalid or unexpected token/.test(m)) {
            hint = 'Ada karakter tidak valid. Periksa tanda kutip yang belum ditutup.';
        } else if (/missing \) after argument list/.test(m)) {
            hint = 'Tanda ")" hilang setelah argumen function.';
        } else if ((a = m.match(/Unexpected token '?([^']+?)'?$/))) {
            hint = 'Sintaks salah di dekat "' + a[1] + '". Periksa kurung, koma, atau titik koma di sekitar baris ini.';
        }
        return hint ? hint + '  [' + m + ']' : m;
    }
    $('clearConsole').addEventListener('click', function () { out.innerHTML = emptyMsg; });

    var frame = $('codePreview');
    window.addEventListener('message', function (e) {
        if (e.source !== frame.contentWindow) return;
        var d = e.data;
        if (!d || !d.__console) return;
        if (d.runtime) {
            // error runtime / syntax dari JavaScript pengguna
            var loc = null;
            if (d.line > 0) {
                loc = (jsTagLine && d.line > jsTagLine)
                    ? { tab: 'js', line: d.line - jsTagLine }
                    : { tab: 'html', line: d.line };
            }
            report('error', friendly(d.text), loc);
        } else {
            logLine(d.type, d.text);
        }
    });

    /* Run */
    var bridge = '<script>(function(){' +
        'function s(t,a){try{parent.postMessage({__console:true,type:t,text:Array.prototype.map.call(a,function(x){' +
        'try{return x instanceof Error?(x.name+": "+x.message):typeof x==="object"?JSON.stringify(x):String(x)}catch(e){return String(x)}}).join(" ")},"*")}catch(e){}}' +
        '["log","info","warn","error"].forEach(function(m){var o=console[m];console[m]=function(){s(m,arguments);o.apply(console,arguments)}});' +
        'window.addEventListener("error",function(e){try{parent.postMessage({__console:true,runtime:true,type:"error",text:e.message,line:e.lineno,col:e.colno},"*")}catch(x){}});' +
        'window.addEventListener("unhandledrejection",function(e){var r=e.reason;try{parent.postMessage({__console:true,runtime:true,type:"error",text:"Unhandled Promise: "+(r&&r.message?r.message:String(r))},"*")}catch(x){}});' +
        '})();<\/script>';

    function buildDoc() {
        var css = editors.css.getValue();
        var js = editors.js.getValue().replace(/<\/script/gi, '<\\/script');
        // newline pada CSS diratakan supaya nomor baris HTML tetap sama dengan di editor
        var style = css.trim() ? '<style>' + css.replace(/\r?\n/g, ' ') + '</style>' : '';
        var script = js.trim() ? '<script data-user="1">\n' + js + '\n<\/script>' : '';
        var doc = editors.html.getValue();

        if (/<head[^>]*>/i.test(doc)) doc = doc.replace(/<head[^>]*>/i, function (m) { return m + bridge; });
        else doc = bridge + doc;
        if (/<\/head>/i.test(doc)) doc = doc.replace(/<\/head>/i, function (m) { return style + m; });
        else doc = style + doc;
        if (/<\/body>/i.test(doc)) doc = doc.replace(/<\/body>/i, function (m) { return script + m; });
        else doc = doc + script;
        var tagIdx = doc.indexOf('<script data-user="1">');
        jsTagLine = tagIdx < 0 ? 0 : (doc.slice(0, tagIdx).match(/\n/g) || []).length + 1;
        return doc;
    }
    function run() {
        clearMarks();
        out.innerHTML = emptyMsg;

        // 1) Periksa HTML & CSS dulu (browser tidak melaporkan error untuk keduanya)
        var errs = [];
        try { checkHtml(editors.html.getValue(), errs); } catch (e) {}
        try { checkCss(editors.css.getValue(), 1, 'css', errs); } catch (e) {}
        errs.sort(function (a, b) {
            return a.tab === b.tab ? a.line - b.line : (a.tab < b.tab ? 1 : -1);
        });
        errs.forEach(function (er) { report('error', er.msg, { tab: er.tab, line: er.line }); });

        // 2) Jalankan kode. Error JavaScript akan dikirim balik oleh iframe.
        frame.srcdoc = buildDoc();

        var b = $('runCode'); b.classList.remove('ran'); void b.offsetWidth; b.classList.add('ran');
    }

    /* ---------- Pemeriksa kode HTML & CSS ---------- */
    var VOID_TAGS = { area: 1, base: 1, br: 1, col: 1, embed: 1, hr: 1, img: 1, input: 1, link: 1, meta: 1, param: 1, source: 1, track: 1, wbr: 1 };
    var OPTIONAL_END = { p: 1, li: 1, dt: 1, dd: 1, tr: 1, td: 1, th: 1, thead: 1, tbody: 1, tfoot: 1, option: 1, colgroup: 1, html: 1, head: 1, body: 1 };
    var AUTO_CLOSE = { p: { p: 1 }, li: { li: 1 }, dt: { dt: 1, dd: 1 }, dd: { dt: 1, dd: 1 }, tr: { tr: 1, td: 1, th: 1 }, td: { td: 1, th: 1 }, th: { td: 1, th: 1 }, option: { option: 1 } };

    function makeLiner(str) {
        var li = 0, ln = 1;
        return function (idx) {
            if (idx < li) { li = 0; ln = 1; }
            for (; li < idx; li++) if (str.charCodeAt(li) === 10) ln++;
            return ln;
        };
    }

    function checkHtml(src, errs) {
        var lower = src.toLowerCase();
        var liner = makeLiner(src);
        var stack = [];
        var re = /<!--[\s\S]*?-->|<![^>]*>|<(\/?)([a-zA-Z][^\s\/<>]*)((?:"[^"]*"|'[^']*'|[^'"<>])*?)(\/?)>|<\/?[a-zA-Z][^<>]*(?=<|$)/g;
        var m;
        function add(line, msg) { errs.push({ tab: 'html', line: line, msg: msg }); }

        while ((m = re.exec(src)) !== null) {
            var tok = m[0];
            if (tok.charAt(1) === '!') continue;               // komentar & doctype
            var line = liner(m.index);

            if (m[2] === undefined) {                           // tag tanpa tanda ">"
                add(line, 'Tag "' + tok.trim().split(/\s/)[0] + '" tidak ditutup dengan tanda ">".');
                continue;
            }
            var name = m[2].toLowerCase();

            if (m[1] === '/') {                                 // tag penutup
                if (VOID_TAGS[name]) continue;
                var idx = -1;
                for (var i = stack.length - 1; i >= 0; i--) {
                    if (stack[i].name === name) { idx = i; break; }
                }
                if (idx < 0) {
                    add(line, 'Tag penutup </' + name + '> tidak punya tag pembuka.');
                } else {
                    for (var j = stack.length - 1; j > idx; j--) {
                        if (!OPTIONAL_END[stack[j].name]) {
                            add(stack[j].line, 'Tag <' + stack[j].name + '> belum ditutup (sebelum </' + name + '> di baris ' + line + ').');
                        }
                    }
                    stack.length = idx;
                }
                continue;
            }

            if (name === 'script' || name === 'style') {        // isi script/style dilewati
                var end = lower.indexOf('</' + name, re.lastIndex);
                if (end < 0) { add(line, 'Tag <' + name + '> belum ditutup dengan </' + name + '>.'); break; }
                if (name === 'style') checkCss(src.slice(re.lastIndex, end), liner(re.lastIndex), 'html', errs);
                var gt = src.indexOf('>', end);
                re.lastIndex = gt < 0 ? src.length : gt + 1;
                continue;
            }

            if (VOID_TAGS[name] || m[4] === '/') continue;
            var closes = AUTO_CLOSE[name];
            while (closes && stack.length && closes[stack[stack.length - 1].name]) stack.pop();
            stack.push({ name: name, line: line });
        }
        stack.forEach(function (it) {
            if (!OPTIONAL_END[it.name]) add(it.line, 'Tag <' + it.name + '> belum ditutup dengan </' + it.name + '>.');
        });
    }

    function checkCss(src, base, tab, errs) {
        function add(line, msg) { errs.push({ tab: tab, line: line, msg: msg }); }

        // buang komentar (baris tetap dipertahankan)
        var s = src.replace(/\/\*[\s\S]*?\*\//g, function (m) { return m.replace(/[^\n]/g, ' '); });
        var open = s.indexOf('/*');
        if (open >= 0) {
            add(base + (s.slice(0, open).match(/\n/g) || []).length, 'Komentar /* belum ditutup dengan */.');
            s = s.slice(0, open);
        }
        // isi string diganti agar ; { } di dalamnya tidak mengganggu
        s = s.replace(/"[^"\n]*"|'[^'\n]*'/g, function (m) {
            return m.charAt(0) + new Array(m.length - 1).join('x') + m.charAt(0);
        });

        function checkDecls(f) {
            if (/^@(font-face|page|property|counter-style|font-feature-values|viewport)/i.test(f.header)) return;
            var ln = f.openLine;
            f.buf.split(';').forEach(function (ch) {
                var lead = (ch.match(/^\s*/) || [''])[0];
                var l = ln + (lead.match(/\n/g) || []).length;
                ln += (ch.match(/\n/g) || []).length;
                var d = ch.trim();
                if (!d) return;
                var short = d.replace(/\s+/g, ' ').slice(0, 30);
                var ci = d.indexOf(':');
                if (ci < 1) { add(l, '"' + short + '" tidak valid: tanda ":" antara property dan nilai hilang.'); return; }
                var prop = d.slice(0, ci).trim().toLowerCase();
                var value = d.slice(ci + 1).trim().replace(/\s*!important$/i, '');
                if (prop.indexOf('-') === 0) return;             // custom property & vendor prefix
                if (!/^[a-z][a-z-]*$/.test(prop)) { add(l, 'Nama property "' + prop + '" tidak valid.'); return; }
                if (!value) { add(l, 'Property "' + prop + '" belum punya nilai.'); return; }
                if (typeof CSS === 'undefined' || !CSS.supports) return;
                if (!CSS.supports(prop, 'initial')) { add(l, 'Property "' + prop + '" tidak dikenal. Periksa ejaannya.'); return; }
                if (!CSS.supports(prop, value)) {
                    var hint = /\s[a-z-]+\s*:/i.test(value) ? ' Kemungkinan tanda titik koma (;) hilang pada deklarasi sebelumnya.' : '';
                    add(l, 'Nilai "' + value.replace(/\s+/g, ' ').slice(0, 40) + '" tidak valid untuk property "' + prop + '".' + hint);
                }
            });
        }

        var line = base;
        var root = { buf: '', header: '', hasChild: false, openLine: base, first: false, firstLine: base };
        var frames = [root];

        for (var i = 0; i < s.length; i++) {
            var c = s.charAt(i), cur = frames[frames.length - 1];
            if (c === '{') {
                var hb = cur.buf;
                if (frames.length === 1 && hb.lastIndexOf(';') >= 0) hb = hb.slice(hb.lastIndexOf(';') + 1);  // @import ...;
                var header = hb.trim();
                if (!header) add(line, 'Blok { } tidak punya selector.');
                cur.hasChild = true; cur.buf = ''; cur.first = false;
                frames.push({ buf: '', header: header, hasChild: false, openLine: line, first: false, firstLine: line });
            } else if (c === '}') {
                if (frames.length === 1) add(line, 'Tanda } berlebih, tidak ada { pasangannya.');
                else { var f = frames.pop(); if (!f.hasChild) checkDecls(f); }
            } else {
                cur.buf += c;
                if (c === '\n') line++;
                else if (!cur.first && /\S/.test(c)) { cur.first = true; cur.firstLine = line; }
            }
        }
        for (var k = frames.length - 1; k >= 1; k--) {
            var h = frames[k].header.replace(/\s+/g, ' ').slice(0, 30);
            add(frames[k].openLine, 'Kurung kurawal { belum ditutup dengan }' + (h ? ' (selector "' + h + '")' : '') + '.');
        }
        var rest = root.buf.trim();
        if (rest && rest.charAt(0) !== '@') {
            add(root.firstLine, '"' + rest.replace(/\s+/g, ' ').slice(0, 30) + '" bukan aturan CSS yang valid (kurung { } hilang?).');
        }
    }

    /* Placeholder: preview kosong sampai tombol Run ditekan */
    var placeholderDoc = '<!DOCTYPE html><html><body style="margin:0;height:100vh;display:flex;align-items:center;' +
        'justify-content:center;font-family:Arial,sans-serif;font-size:14px;color:#9a8a92;text-align:center">' +
        'Tekan&nbsp;<b>▶ Run Code</b>&nbsp;untuk melihat hasil</body></html>';

    function showPlaceholder() {
        clearMarks();
        frame.srcdoc = placeholderDoc;
        out.innerHTML = emptyMsg;
    }

    $('runCode').addEventListener('click', function () { run(); });
    $('refreshPreview').addEventListener('click', function () { run(); });

    /* Auto-run: default MATI. Dipaksa mati juga agar browser tidak
       mengembalikan status centang lama saat halaman dimuat ulang. */
    var autoRunEl = $('autoRun');
    if (autoRunEl) autoRunEl.checked = false;

    /* Autosave + auto-run (debounce, tanpa setValue) */
    var saveT, runT;
    function onChange() {
        clearMarks();
        clearTimeout(saveT);
        saveT = setTimeout(function () {
            write(edKey, { html: editors.html.getValue(), css: editors.css.getValue(), js: editors.js.getValue() });
        }, 400);
        if (autoRunEl && autoRunEl.checked) {
            clearTimeout(runT);
            runT = setTimeout(function () { run(); }, 700);
        }
    }
    Object.keys(editors).forEach(function (k) { editors[k].on('change', onChange); });

    /* Reset */
    $('resetCode').addEventListener('click', function () {
        if (!confirm('Kembalikan editor ke kode awal?')) return;
        editors.html.setValue(defaults.html);
        editors.css.setValue('');
        editors.js.setValue('');
        try { localStorage.removeItem(edKey); } catch (e) {}
        showTab('html', false);
        showPlaceholder();
        toast('Editor dikembalikan ke kode awal');
    });

    /* Salin & coba contoh */
    var copyBtn = $('copyExample');
    if (copyBtn) copyBtn.addEventListener('click', function () {
        var label = 'Salin kode';
        function done(msg) { copyBtn.textContent = msg; setTimeout(function () { copyBtn.textContent = label; }, 1500); }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(D.example).then(function () { done('Tersalin ✓'); }, function () { done('Gagal menyalin'); });
        } else {
            var ta = document.createElement('textarea'); ta.value = D.example; document.body.appendChild(ta); ta.select();
            try { document.execCommand('copy'); done('Tersalin ✓'); } catch (e) { done('Gagal menyalin'); }
            ta.remove();
        }
    });

    var tryBtn = $('tryExample');
    if (tryBtn) tryBtn.addEventListener('click', function () {
        if (D.lang === 'css') {
            editors.html.setValue(cssDemoHtml); editors.css.setValue(D.example); editors.js.setValue('');
            showTab('css', false);
        } else if (D.lang === 'js') {
            editors.html.setValue(jsDemoHtml); editors.css.setValue(''); editors.js.setValue(D.example);
            showTab('js', false);
        } else {
            editors.html.setValue(D.example); editors.css.setValue(''); editors.js.setValue('');
            showTab('html', false);
        }
        showPlaceholder();
        var pg = $('playground'); if (pg) pg.scrollIntoView({ behavior: 'smooth' });
        toast('Contoh dimuat ke editor. Tekan Run Code untuk melihat hasilnya!');
    });

    /* Tantangan */
    var chBtn = $('challengeDone');
    var chKey = 'webdev:' + D.userId + ':challenge:' + modKey;
    if (chBtn) {
        var chOn = read(chKey, false);
        var paintCh = function () {
            chBtn.classList.toggle('on', chOn);
            chBtn.textContent = chOn ? '✓ Tantangan selesai' : 'Tandai tantangan selesai';
        };
        paintCh();
        chBtn.addEventListener('click', function () {
            chOn = !chOn; write(chKey, chOn); paintCh();
            if (chOn) { toast('Tantangan selesai. Keren!'); confetti(); }
        });
    }

    /* Ukuran perangkat preview */
    var pf = $('previewFrame');
    all('#deviceBtns .device-btn').forEach(function (b) {
        b.addEventListener('click', function () {
            all('#deviceBtns .device-btn').forEach(function (x) { x.classList.remove('active'); });
            b.classList.add('active');
            pf.style.maxWidth = b.dataset.width;
        });
    });

    /* Layar penuh */
    var card = $('editorCard');
    function toggleFull(force) {
        var on = typeof force === 'boolean' ? force : !card.classList.contains('editor-expanded');
        card.classList.toggle('editor-expanded', on);
        document.body.classList.toggle('no-scroll', on);
        setTimeout(function () { editors[current].refresh(); }, 60);
    }
    $('editorFullscreen').addEventListener('click', function () { toggleFull(); });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && card.classList.contains('editor-expanded')) toggleFull(false);
    });

    /* Mulai: tampilkan placeholder, JANGAN jalankan kode otomatis */
    setTimeout(function () {
        Object.keys(editors).forEach(function (k) { editors[k].refresh(); });
        updateStatus();
        showPlaceholder();
    }, 120);
})();
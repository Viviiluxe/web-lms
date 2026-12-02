
/* ==========================================
   WEBDEV LMS
   QUIZ & CHALLENGE JAVASCRIPT
========================================== */

document.addEventListener('DOMContentLoaded', function () {

    'use strict';

    const config = window.QUIZ_PAGE;

    if (!config) {
        console.error('Data halaman kuis tidak ditemukan.');
        return;
    }

    const activities = config.activities || [];
    const userId = config.userId || 'guest';
    const materialUrls = config.materialUrls || {};

    const storageKey = 'webdev_lms_' + userId + '_quiz_activities';

    const modal = document.getElementById('activityModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalEyebrow = document.getElementById('modalEyebrow');
    const modalMeta = document.getElementById('modalMeta');
    const modalBody = document.getElementById('modalBody');
    const modalFooter = document.getElementById('modalFooter');

    const toast = document.getElementById('quizToast');

    let activeActivity = null;
    let currentQuestion = 0;
    let answers = {};

    let activeType = 'all';
    let activeTopic = 'all';

    let toastTimer = null;

    /* ======================================
       HELPER
    ====================================== */

    const $ = (selector, parent = document) =>
        parent.querySelector(selector);

    const $$ = (selector, parent = document) =>
        [...parent.querySelectorAll(selector)];

    function escapeHTML(value) {

        return String(value).replace(/[&<>"']/g, function (character) {

            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[character];

        });

    }

    function notify(message) {

        toast.textContent = message;

        toast.classList.add('show');

        clearTimeout(toastTimer);

        toastTimer = setTimeout(function () {

            toast.classList.remove('show');

        }, 2600);

    }

    /* ======================================
       PENYIMPANAN PROGRES
    ====================================== */

    function readRecords() {

        try {

            const data = JSON.parse(
                localStorage.getItem(storageKey) || '{}'
            );

            if (!data || typeof data !== 'object' || Array.isArray(data)) {
                return {};
            }

            return data;

        } catch (error) {

            console.error('Gagal membaca progres:', error);

            return {};

        }

    }

    function saveRecords(records) {

        try {

            localStorage.setItem(
                storageKey,
                JSON.stringify(records)
            );

            return true;

        } catch (error) {

            console.error('Gagal menyimpan progres:', error);

            notify('Penyimpanan browser tidak tersedia.');

            return false;

        }

    }

    /* ======================================
       STATISTIK
    ====================================== */

    function updateSummary() {

        const records = readRecords();

        const completed = activities.filter(function (activity) {

            return records[activity.id]?.completed === true;

        });

        const totalPoints = completed.reduce(function (total, activity) {

            return total + Number(
                records[activity.id]?.earnedPoints || 0
            );

        }, 0);

        const scores = activities
            .filter(activity => activity.type === 'quiz')
            .map(activity => records[activity.id]?.score)
            .filter(score => Number.isFinite(score));

        const bestScore = scores.length
            ? Math.max(...scores)
            : 0;

        const percent = Math.round(
            completed.length / activities.length * 100
        );

        $('#completedCount').textContent = completed.length;

        $('#totalPoints').textContent = totalPoints;

        $('#bestScore').textContent = bestScore;

        $('#overallProgressText').textContent =
            percent + '% selesai';

        $('#overallProgressBar').style.width =
            percent + '%';

    }

    /* ======================================
       STATUS KARTU
    ====================================== */

    function updateActivityCards() {

        const records = readRecords();

        $$('[data-activity-card]').forEach(function (card) {

            const record = records[card.dataset.id];

            const status = $('[data-card-status]', card);

            const button = $('[data-open-activity]', card);

            if (record?.completed) {

                status.textContent = 'Selesai';

                status.classList.add('is-completed');

                button.innerHTML =
                    'Ulangi aktivitas <span>→</span>';

            } else {

                status.textContent = 'Belum dimulai';

                status.classList.remove('is-completed');

                button.innerHTML =
                    card.dataset.type === 'quiz'
                        ? 'Mulai kuis <span>→</span>'
                        : 'Mulai tantangan <span>→</span>';

            }

        });

    }

    /* ======================================
       FILTER JENIS AKTIVITAS
    ====================================== */

    function applyFilters() {

        let visibleCount = 0;

        $$('[data-activity-card]').forEach(function (card) {

            const typeMatch =
                activeType === 'all' ||
                card.dataset.type === activeType;

            const topicMatch =
                activeTopic === 'all' ||
                card.dataset.topic === activeTopic;

            const visible = typeMatch && topicMatch;

            card.hidden = !visible;

            if (visible) {
                visibleCount++;
            }

        });

        $('#emptyActivities').hidden = visibleCount > 0;

    }

    $$('[data-type-filter]').forEach(function (button) {

        button.addEventListener('click', function () {

            activeType = button.dataset.typeFilter;

            $$('[data-type-filter]').forEach(function (item) {

                item.classList.toggle(
                    'active',
                    item === button
                );

            });

            applyFilters();

        });

    });

    $$('[data-topic-filter]').forEach(function (button) {

        button.addEventListener('click', function () {

            activeTopic = button.dataset.topicFilter;

            $$('[data-topic-filter]').forEach(function (item) {

                item.classList.toggle(
                    'active',
                    item === button
                );

            });

            applyFilters();

        });

    });

    /* ======================================
       MODAL
    ====================================== */

    function openModal() {

        modal.classList.add('show');

        modal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('quiz-modal-open');

        $('#closeActivity').focus();

    }

    function closeModal() {

        modal.classList.remove('show');

        modal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('quiz-modal-open');

        activeActivity = null;

        answers = {};

    }

    $('#closeActivity').addEventListener('click', closeModal);

    $$('[data-close-modal]').forEach(function (element) {

        element.addEventListener('click', closeModal);

    });

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            modal.classList.contains('show')
        ) {

            closeModal();

        }

    });

    /* ======================================
       BUKA AKTIVITAS
    ====================================== */

    $$('[data-open-activity]').forEach(function (button) {

        button.addEventListener('click', function () {

            const activity = activities.find(function (item) {

                return item.id === button.dataset.openActivity;

            });

            if (!activity) return;

            activeActivity = activity;

            currentQuestion = 0;

            answers = {};

            modalTitle.textContent = activity.title;

            modalEyebrow.textContent =
                activity.type === 'quiz'
                    ? 'KNOWLEDGE CHECK'
                    : 'CODING CHALLENGE';

            modalMeta.textContent =
                activity.name + ' · ' +
                activity.duration + ' · ' +
                activity.difficulty;

            openModal();

            if (activity.type === 'quiz') {

                renderQuestion();

            } else {

                renderChallenge();

            }

        });

    });

    /* ======================================
       RENDER PERTANYAAN
    ====================================== */

    function renderQuestion() {

        const questions = activeActivity.questions;

        const question = questions[currentQuestion];

        const total = questions.length;

        const selected = answers[currentQuestion];

        const percent = Math.round(
            ((currentQuestion + 1) / total) * 100
        );

        modalBody.innerHTML = `

            <div class="quiz-question-progress">

                <div class="quiz-question-progress-top">

                    <span>
                        Pertanyaan ${currentQuestion + 1} dari ${total}
                    </span>

                    <strong>${percent}%</strong>

                </div>

                <div class="quiz-question-track">
                    <span style="width:${percent}%"></span>
                </div>

            </div>

            <div class="quiz-question-content">

                <span class="quiz-question-label">
                    PERTANYAAN ${String(currentQuestion + 1).padStart(2, '0')}
                </span>

                <h3>${escapeHTML(question.question)}</h3>

                <div class="quiz-answer-options">

                    ${question.options.map(function (option, index) {

                        return `

                            <button type="button"
                                    class="quiz-answer-option ${
                                        selected === index ? 'selected' : ''
                                    }"
                                    data-answer="${index}">

                                <span class="answer-letter">
                                    ${String.fromCharCode(65 + index)}
                                </span>

                                <span>${escapeHTML(option)}</span>

                            </button>

                        `;

                    }).join('')}

                </div>

            </div>

        `;

        /* PILIH JAWABAN */

        $$('[data-answer]', modalBody).forEach(function (button) {

            button.addEventListener('click', function () {

                answers[currentQuestion] =
                    Number(button.dataset.answer);

                renderQuestion();

            });

        });

        /* TOMBOL NAVIGASI */

        modalFooter.innerHTML = `

            <button type="button"
                    class="quiz-previous-button"
                    id="quizPrevious"
                    ${currentQuestion === 0 ? 'disabled' : ''}>
                ← Sebelumnya
            </button>

            <button type="button"
                    class="quiz-next-button"
                    id="quizNext"
                    ${selected === undefined ? 'disabled' : ''}>

                ${
                    currentQuestion === total - 1
                        ? 'Selesaikan kuis'
                        : 'Pertanyaan berikutnya →'
                }

            </button>

        `;

        $('#quizPrevious').addEventListener('click', function () {

            if (currentQuestion > 0) {

                currentQuestion--;

                renderQuestion();

            }

        });

        $('#quizNext').addEventListener('click', function () {

            if (answers[currentQuestion] === undefined) {

                notify('Pilih jawaban terlebih dahulu.');

                return;

            }

            if (currentQuestion < total - 1) {

                currentQuestion++;

                renderQuestion();

            } else {

                finishQuiz();

            }

        });

    }

    /* ======================================
       PENILAIAN KUIS
    ====================================== */

  
async function finishQuiz() {

    const questions = activeActivity.questions;

    let correct = 0;

    questions.forEach(function (question, index) {

        if (answers[index] === question.answer) {
            correct++;
        }

    });

    const currentScore = Math.round(
        correct / questions.length * 100
    );

    const calculatedPoints = Math.round(
        activeActivity.points *
        correct /
        questions.length
    );

    const records = readRecords();

    const previous = records[activeActivity.id] || {};

    const bestScore = Math.max(
        Number(previous.score || 0),
        currentScore
    );

    const earnedPoints = Math.max(
        Number(previous.earnedPoints || 0),
        calculatedPoints
    );

    records[activeActivity.id] = {

        completed: true,
        score: bestScore,
        latestScore: currentScore,
        correct: correct,
        total: questions.length,
        earnedPoints: earnedPoints,
        finishedAt: new Date().toISOString()

    };

    // Tetap simpan progres lokal seperti sebelumnya.
    if (!saveRecords(records)) return;

    updateSummary();
    updateActivityCards();

    // Simpan hasil percobaan kuis ke database.
    try {

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;

        const response = await fetch('/quiz-results', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify({

                quiz_key: activeActivity.id,
                total_questions: questions.length,
                correct_answers: correct,
                score: currentScore

            })

        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(
                data.message || 'Gagal menyimpan hasil kuis.'
            );
        }

        console.log('Hasil kuis tersimpan:', data);

    } catch (error) {

        console.error('Gagal menyimpan hasil ke database:', error);

        notify('Hasil tersimpan di browser, tetapi gagal masuk database.');

    }

    renderQuizResult(
        correct,
        currentScore,
        earnedPoints
    );

}


    /* ======================================
       HASIL KUIS
    ====================================== */

    function renderQuizResult(correct, score, points) {

        const questions = activeActivity.questions;

        modalEyebrow.textContent = 'HASIL KUIS';

        modalMeta.textContent =
            'Hasil latihan ' + activeActivity.name;

        modalBody.innerHTML = `

            <div class="quiz-result">

                <div class="quiz-result-icon">✓</div>

                <span>HASIL LATIHANMU</span>

                <strong class="quiz-result-score">${score}</strong>

                <p>Nilai dari latihan yang baru saja kamu kerjakan.</p>

                <div class="quiz-result-summary">

                    <div>
                        <strong>${correct}/${questions.length}</strong>
                        <span>Jawaban benar</span>
                    </div>

                    <div>
                        <strong>${points}</strong>
                        <span>Total poin aktivitas</span>
                    </div>

                </div>

            </div>

            <div class="quiz-review">

                <h3>Pembahasan jawaban</h3>

                ${questions.map(function (question, index) {

                    const isCorrect =
                        answers[index] === question.answer;

                    return `

                        <div class="quiz-review-item">

                            <div class="quiz-review-question">

                                <span class="${
                                    isCorrect
                                        ? 'review-correct'
                                        : 'review-wrong'
                                }">

                                    ${isCorrect ? '✓' : '×'}

                                </span>

                                <strong>
                                    ${escapeHTML(question.question)}
                                </strong>

                            </div>

                            <p>
                                Jawaban benar:
                                <strong>
                                    ${escapeHTML(
                                        question.options[question.answer]
                                    )}
                                </strong>
                            </p>

                            <small>
                                ${escapeHTML(question.explanation)}
                            </small>

                        </div>

                    `;

                }).join('')}

            </div>

        `;

        modalFooter.innerHTML = `

            <button type="button"
                    class="quiz-next-button"
                    id="closeResult">

                Selesai

            </button>

        `;

        $('#closeResult').addEventListener('click', closeModal);

        notify('Kuis selesai! Nilaimu ' + score + '.');

    }

    
/* ======================================
   CODING PLAYGROUND
   EDITOR + LIVE PREVIEW
====================================== */

function buildChallengeDocument(activity, code) {

    const topic = String(activity.topic || 'html').toLowerCase();

    const safeCode = code.replace(/<\/script/gi, '<\\/script');

    // HTML PREVIEW
    if (topic === 'html') {

        if (/<html[\s>]|<!doctype/i.test(code)) {
            return code;
        }

        return `
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <meta name="csrf-token" content="{{ csrf_token() }}">
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        padding: 20px;
                        color: #30262c;
                    }
                </style>
            </head>
            <body>
                ${code}
            </body>
            </html>
        `;
    }

    // CSS PREVIEW
    if (topic === 'css') {

        return `
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">

                <style>
                    * {
                        box-sizing: border-box;
                    }

                    body {
                        margin: 0;
                        padding: 25px;
                        background: #f8f5f6;
                        font-family: Arial, sans-serif;
                    }

                    .card {
                        max-width: 320px;
                        margin: 15px auto;
                        background: white;
                        padding: 20px;
                        border-radius: 12px;
                        box-shadow: 0 5px 20px rgba(0,0,0,.06);
                    }

                    .avatar {
                        width: 55px;
                        height: 55px;
                        display: grid;
                        place-items: center;
                        border-radius: 50%;
                        background: #f8e8ee;
                        color: #7b2343;
                        font-size: 20px;
                        font-weight: bold;
                    }

                    .card h2 {
                        margin-bottom: 5px;
                        font-size: 19px;
                    }

                    .card p {
                        color: #827780;
                        font-size: 13px;
                    }

                    ${code}
                </style>
            </head>

            <body>

                <div class="card">
                    <div class="avatar">VA</div>
                    <h2>Vivi Amanda</h2>
                    <p>Web Developer</p>
                    <p>Senang belajar HTML, CSS, dan JavaScript.</p>
                </div>

            </body>
            </html>
        `;
    }

    // JAVASCRIPT PREVIEW
    if (topic === 'javascript') {

        const encodedCode = JSON.stringify(safeCode)
            .replace(/</g, '\\u003c');

        return `
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">

                <style>
                    body {
                        padding: 25px;
                        font-family: Arial, sans-serif;
                        color: #30262c;
                    }

                    button {
                        padding: 11px 18px;
                        border: none;
                        border-radius: 8px;
                        background: #7b2343;
                        color: white;
                        cursor: pointer;
                    }

                    #output {
                        margin-top: 15px;
                        font-size: 13px;
                    }
                </style>
            </head>

            <body>

                <h3>JavaScript Playground</h3>

                <button id="demoButton">Klik Saya</button>

                <p id="output">Hasil akan muncul di sini.</p>

                <script>
                    window.onerror = function(message) {
                        document.getElementById('output').textContent =
                            'Error: ' + message;
                    };

                    try {
                        new Function(${encodedCode})();
                    } catch(error) {
                        document.getElementById('output').textContent =
                            'Error: ' + error.message;
                    }
                <\/script>

            </body>
            </html>
        `;
    }

    return '<h3>Topik tidak ditemukan.</h3>';
}


function renderChallenge() {

    const activity = activeActivity;

    const starterCode = activity.starterCode || '';

    modalBody.innerHTML = `

        <div class="challenge-detail">

            <span class="challenge-detail-label">
                CODING PRACTICE
            </span>

            <h3>${escapeHTML(activity.title)}</h3>

            <p>${escapeHTML(activity.instructions)}</p>

            <div class="playground-toolbar">

                <div>
                    <strong>Code Playground</strong>
                    <span>HTML / CSS / JavaScript</span>
                </div>

                <div class="playground-actions">

                    <button type="button" id="resetChallengeCode">
                        Reset
                    </button>

                    <button type="button"
                            id="runChallengeCode"
                            class="playground-run">

                        ▶ Jalankan

                    </button>

                </div>

            </div>

            <div class="playground-grid">

                <section class="playground-editor">

                    <div class="playground-panel-heading">
                        <span>✦ Editor Kode</span>
                        <small>EDITABLE</small>
                    </div>

                    <textarea
                        id="challengeCodeEditor"
                        spellcheck="false"
                        autocapitalize="off"
                        autocomplete="off"
                        autocorrect="off"
                        aria-label="Editor kode"
                        placeholder="Tulis kode kamu di sini..."
                    ></textarea>

                    <div class="playground-editor-footer">
                        <span id="editorLineCount">1 baris</span>
                        <span>Silakan edit kode di atas</span>
                    </div>

                </section>

                <section class="playground-preview">

                    <div class="playground-panel-heading">
                        <span>◉ Live Preview</span>
                        <small id="previewStatus">PREVIEW</small>
                    </div>

                    <iframe
                        id="challengePreview"
                        title="Hasil coding challenge"
                        sandbox="allow-scripts"
                    ></iframe>

                </section>

            </div>

            <div class="challenge-requirements">

                <h4>Checklist pengerjaan</h4>

                <p>
                    Selesaikan kode dan periksa hasilnya.
                    Centang setiap kriteria yang sudah kamu penuhi.
                </p>

                ${activity.criteria.map(function (criterion, index) {

                    return `

                        <label class="challenge-requirement">

                            <input type="checkbox"
                                   class="challenge-check"
                                   value="${index}">

                            <span class="challenge-custom-check">✓</span>

                            <span>${escapeHTML(criterion)}</span>

                        </label>

                    `;

                }).join('')}

            </div>

        </div>

    `;

    // ISI EDITOR
    const editor = $('#challengeCodeEditor');

    const preview = $('#challengePreview');

    const runButton = $('#runChallengeCode');

    const resetButton = $('#resetChallengeCode');

    const status = $('#previewStatus');

    const lineCount = $('#editorLineCount');

    editor.value = starterCode;

    // UPDATE PREVIEW
    function runPreview() {

        preview.srcdoc = buildChallengeDocument(
            activity,
            editor.value
        );

        status.textContent = 'UPDATED';

        notify('Preview berhasil diperbarui.');

    }

    // HITUNG BARIS KODE
    function updateLineCount() {

        const lines = editor.value.split('\n').length;

        lineCount.textContent = lines + ' baris';

    }

    // JALANKAN KODE
    runButton.addEventListener('click', runPreview);

    // RESET KODE
    resetButton.addEventListener('click', function () {

        const confirmed = confirm(
            'Kembalikan kode ke kondisi awal?'
        );

        if (!confirmed) return;

        editor.value = starterCode;

        updateLineCount();

        runPreview();

        notify('Kode berhasil direset.');

    });

    // UPDATE PREVIEW SAAT MENGETIK
    editor.addEventListener('input', function () {

        updateLineCount();

        preview.srcdoc = buildChallengeDocument(
            activity,
            editor.value
        );

        status.textContent = 'LIVE';

    });

    // CHECKLIST
    const checkboxes = $$('.challenge-check', modalBody);

    const completeButton = document.createElement('button');

    completeButton.type = 'button';

    completeButton.id = 'completeChallenge';

    completeButton.className = 'quiz-next-button';

    completeButton.textContent = 'Tandai selesai ✓';

    completeButton.disabled = true;

    modalFooter.innerHTML = `

        <a href="${escapeHTML(
            materialUrls[activity.topic] || '#'
        )}"
           class="challenge-study-button">

            Buka materi →

        </a>

    `;

    modalFooter.appendChild(completeButton);

    function updateChecklist() {

        completeButton.disabled = !checkboxes.every(
            checkbox => checkbox.checked
        );

    }

    checkboxes.forEach(function (checkbox) {

        checkbox.addEventListener('change', updateChecklist);

    });

    completeButton.addEventListener('click', function () {

        if (!checkboxes.every(item => item.checked)) return;

        const records = readRecords();

        const previous = records[activity.id] || {};

        records[activity.id] = {

            completed: true,

            earnedPoints: Math.max(
                Number(previous.earnedPoints || 0),
                activity.points
            ),

            finishedAt: new Date().toISOString()

        };

        if (!saveRecords(records)) return;

        updateSummary();

        updateActivityCards();

        closeModal();

        notify('Tantangan berhasil diselesaikan!');

    });

    updateLineCount();

    // TAMPILKAN PREVIEW PERTAMA
    preview.srcdoc = buildChallengeDocument(
        activity,
        starterCode
    );

}

    /* ======================================
       SALIN KODE
    ====================================== */

    async function copyText(text) {

        if (navigator.clipboard && window.isSecureContext) {

            await navigator.clipboard.writeText(text);

            return;

        }

        const textarea = document.createElement('textarea');

        textarea.value = text;

        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';

        document.body.appendChild(textarea);

        textarea.select();

        const success = document.execCommand('copy');

        textarea.remove();

        if (!success) {

            throw new Error('Clipboard tidak tersedia.');

        }

    }

    /* ======================================
       INISIALISASI
    ====================================== */

    updateSummary();

    updateActivityCards();

    applyFilters();

    console.log('WebDev LMS Quiz berhasil dijalankan.');

});

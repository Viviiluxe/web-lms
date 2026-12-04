
(() => {
    'use strict';

    const $ = id => document.getElementById(id);
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Mengikuti key dashboard agar checklist dan refleksi dapat tersinkron.
    const userKey = String(document.body.dataset.user || 'guest');
    const storagePrefix = 'webdev_lms_' + userKey + '_';

    const targetStorageKey = storagePrefix + 'targets';
    const customGoalStorageKey = storagePrefix + 'srl_custom_goals';
    const reflectionHistoryKey = storagePrefix + 'reflection_history';

    // Dashboard menggunakan tanggal UTC untuk key refleksi.
    const todayKey = new Date().toISOString().slice(0, 10);
    const todayReflectionKey = storagePrefix + 'reflection_' + todayKey;
    const todayMoodKey = storagePrefix + 'reflection_mood_' + todayKey;
    const todayPromptKey = storagePrefix + 'reflection_prompt_' + todayKey;

    const defaultGoals = [
        { id: 'html', title: 'Menyelesaikan materi HTML', category: 'Materi', description: 'Pelajari materi dasar HTML.', priority: 'Tinggi' },
        { id: 'quiz', title: 'Mengerjakan kuis HTML', category: 'Evaluasi', description: 'Uji pemahaman materi HTML.', priority: 'Sedang' },
        { id: 'challenge', title: 'Mencoba satu coding challenge', category: 'Praktik', description: 'Latih kemampuan coding-mu.', priority: 'Sedang' }
    ];

    const moodIcons = {
        'Senang': '😊',
        'Semangat': '🔥',
        'Biasa saja': '😐',
        'Kesulitan': '😵'
    };

    const moodColors = {
        'Senang': '#efb46a',
        'Semangat': '#e07a8d',
        'Biasa saja': '#9a7bd0',
        'Kesulitan': '#6aa7d4'
    };

    let selectedMood = '';
    let toastTimer = null;
    let filter = 'all';
    let knownBadges = null;
    let lastPercentage = null;
    let reflectionHistory = [];
    let learningGoals = [];
    let editingReflectionId = null;

    /* ==========================
       UTIL
    ========================== */
    function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

async function targetRequest(url, method = 'GET', body = null) {
    const headers = {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken()
    };

    if (body !== null) {
        headers['Content-Type'] = 'application/json';
    }

    const response = await fetch(url, {
        method,
        headers,
        body: body !== null ? JSON.stringify(body) : null
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.message || 'Permintaan target gagal.');
    }

    return data;
}
    
    function readJSON(key, fallback) {
        try {
            const value = JSON.parse(localStorage.getItem(key) || 'null');
            return value === null ? fallback : value;
        } catch (error) {
            return fallback;
        }
    }

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char]));
    }

    function showToast(message) {
        const toast = $('srlToast');
        toast.textContent = message;
        toast.classList.add('show');

        clearTimeout(toastTimer);

        toastTimer = setTimeout(
            () => toast.classList.remove('show'),
            2600
        );
    }

    function readDefaultTargets() {
        return readJSON(targetStorageKey, {});
    }

    function readCustomGoals() {
        const goals = readJSON(customGoalStorageKey, []);
        return Array.isArray(goals) ? goals : [];
    }

    // Riwayat refleksi dibaca dari database.
    function readHistory() {
        return Array.isArray(reflectionHistory) ? reflectionHistory : [];
    }

    function saveDefaultTargets(targets) {
        localStorage.setItem(targetStorageKey, JSON.stringify(targets));
    }

    function saveCustomGoals(goals) {
        localStorage.setItem(customGoalStorageKey, JSON.stringify(goals));
    }

    function formatDate(dateString) {
        if (!dateString) return 'Tidak ada deadline';

        const date = new Date(dateString + 'T00:00:00');

        if (Number.isNaN(date.getTime())) {
            return 'Tanggal tidak valid';
        }

        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        }).format(date);
    }

    function localISO(date) {
        return [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0')
        ].join('-');
    }

    function dateStatus(dateString, completed) {
        if (completed) return 'Selesai';
        if (!dateString) return 'Tanpa deadline';

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const due = new Date(dateString + 'T00:00:00');

        if (due < today) return 'Terlambat';
        if (due.getTime() === today.getTime()) return 'Hari ini';

        return 'Dalam rencana';
    }

    function setNumber(el, value, suffix) {
        const target = Number(value);
        const from = parseInt(el.textContent, 10) || 0;

        suffix = suffix || '';

        if (reduced || from === target) {
            el.textContent = target + suffix;
            return;
        }

        const start = performance.now();

        const step = now => {
            const t = Math.min(1, (now - start) / 500);

            el.textContent =
                Math.round(from + (target - from) * t) + suffix;

            if (t < 1) requestAnimationFrame(step);
        };

        requestAnimationFrame(step);
    }

    /* ==========================
       CONFETTI
    ========================== */

    const cv = $('confetti');
    const cx = cv.getContext('2d');

    let parts = [];
    let raf = null;

    function sizeCanvas() {
        cv.width = window.innerWidth;
        cv.height = window.innerHeight;
    }

    function confetti(count, x, y) {
        if (reduced) return;

        sizeCanvas();

        const colors = [
            '#7d2543',
            '#c85b7b',
            '#e8a3b9',
            '#efb46a',
            '#9a7bd0',
            '#6fc4a0'
        ];

        for (let i = 0; i < count; i++) {
            const angle = Math.random() * Math.PI * 2;
            const speed = 4 + Math.random() * 7;

            parts.push({
                x: x === undefined ? window.innerWidth / 2 : x,
                y: y === undefined ? window.innerHeight / 3 : y,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed - 4,
                size: 5 + Math.random() * 6,
                color: colors[i % colors.length],
                rot: Math.random() * 6,
                life: 90 + Math.random() * 40
            });
        }

        if (!raf) loopConfetti();
    }

    function loopConfetti() {
        cx.clearRect(0, 0, cv.width, cv.height);

        parts = parts.filter(
            p => p.life > 0 && p.y < cv.height + 20
        );

        parts.forEach(p => {
            p.vy += 0.25;
            p.vx *= 0.99;
            p.x += p.vx;
            p.y += p.vy;
            p.rot += 0.15;
            p.life--;

            cx.save();
            cx.translate(p.x, p.y);
            cx.rotate(p.rot);
            cx.globalAlpha = Math.min(1, p.life / 30);
            cx.fillStyle = p.color;
            cx.fillRect(
                -p.size / 2,
                -p.size / 4,
                p.size,
                p.size / 2
            );
            cx.restore();
        });

        if (parts.length) {
            raf = requestAnimationFrame(loopConfetti);
        } else {
            raf = null;
            cx.clearRect(0, 0, cv.width, cv.height);
        }
    }

    /* ==========================
       TARGET BELAJAR
    ========================== */

    function getAllGoals() {
    return learningGoals;
}

async function loadTargetsFromDatabase() {
    try {
        const data = await targetRequest('/learning-targets');

        learningGoals = Array.isArray(data.targets)
            ? data.targets
            : [];

        renderGoals();

    } catch (error) {
        console.error(error);
        showToast(error.message || 'Target gagal dimuat dari database.');
    }
}

    function renderGoals() {
        const allGoals = getAllGoals();

        const completedCount = allGoals.filter(
            goal => goal.completed
        ).length;

        const totalCount = allGoals.length;

        const percentage = totalCount
            ? Math.round(completedCount / totalCount * 100)
            : 0;

        setNumber($('totalGoals'), totalCount);
        setNumber($('completedGoals'), completedCount);
        setNumber($('overallProgress'), percentage, '%');
        setNumber($('progressPercentage'), percentage, '%');
        setNumber($('ringText'), percentage, '%');

        $('progressBar').style.width = percentage + '%';
        $('heroProgress').style.width = percentage + '%';

        $('ringFill').style.strokeDashoffset =
            226.2 * (1 - percentage / 100);

        $('progressCompletedLabel').textContent =
            completedCount + ' target selesai';

        $('progressRemainingLabel').textContent =
            (totalCount - completedCount) + ' target tersisa';

        $('goalCounter').textContent =
            completedCount + '/' + totalCount;

        $('heroNoteText').textContent =
            percentage + '% targetmu tercapai';

        if (percentage === 100 && totalCount > 0) {
            $('progressDescription').textContent =
                'Hebat! Semua targetmu sudah selesai.';
        } else if (completedCount > 0) {
            $('progressDescription').textContent =
                'Terus lanjutkan target yang belum selesai.';
        } else {
            $('progressDescription').textContent =
                'Mulai selesaikan target pertamamu.';
        }

        const visible = allGoals.filter(goal =>
            filter === 'all' ||
            (filter === 'done' ? goal.completed : !goal.completed)
        );

        $('goalList').innerHTML = visible.map((goal, index) => {
            const status = goal.isDefault
                ? (goal.completed ? 'Selesai' : 'Prioritas')
                : dateStatus(goal.deadline, goal.completed);

            const priority = goal.priority || 'Sedang';

            const statusClass = goal.completed
                ? 'status-completed'
                : status === 'Terlambat'
                    ? 'status-late'
                    : '';

            const catClass = [
                'Materi',
                'Latihan',
                'Praktik',
                'Evaluasi',
                'Lainnya'
            ].includes(goal.category)
                ? goal.category
                : 'Lainnya';

            return `
                <article class="goal-item p-${priority.toLowerCase()} ${goal.completed ? 'goal-completed' : ''}"
                    style="animation-delay:${index * 0.05}s">

                    <label class="goal-check">
                     <input type="checkbox"
    data-target-id="${goal.id}"
    ${goal.completed ? 'checked' : ''}>

                        <span class="custom-check">✓</span>
                    </label>

                    <div class="goal-details">
                        <strong>${escapeHTML(goal.title)}</strong>

                        ${goal.description
                            ? `<small>${escapeHTML(goal.description)}</small>`
                            : ''
                        }

                        <div class="goal-meta">
                            <span class="cat-tag cat-${catClass}">
                                ${escapeHTML(goal.category)}
                            </span>

                            <span class="priority-tag priority-${priority.toLowerCase()}">
                                ${escapeHTML(priority)}
                            </span>

                            ${goal.isDefault
                                ? ''
                                : `<span class="deadline-tag">${escapeHTML(formatDate(goal.deadline))}</span>`
                            }
                        </div>
                    </div>

                    <span class="goal-status ${statusClass}">
                        ${escapeHTML(status)}
                    </span>

                   <button type="button" class="edit-goal"
    data-edit-goal="${goal.id}"
    title="Edit target"
    aria-label="Edit target">Edit</button>

${goal.isDefault ? '' : `
    <button type="button" class="delete-goal"
        data-delete-goal="${goal.id}"
        title="Hapus target"
        aria-label="Hapus target">×</button>
`}
                </article>
            `;
        }).join('');

        if (!visible.length) {
            const text = filter === 'done'
                ? 'Belum ada target yang selesai. Kamu pasti bisa!'
                : filter === 'active'
                    ? 'Semua target sudah selesai. Tambahkan target baru!'
                    : 'Belum ada target. Tambahkan target belajar pertamamu.';

            $('goalList').innerHTML =
                '<div class="empty-goals">' + text + '</div>';
        }

        renderBadges(completedCount, totalCount);

        if (
            lastPercentage !== null &&
            percentage === 100 &&
            lastPercentage < 100 &&
            totalCount > 0
        ) {
            confetti(160);
            showToast('Luar biasa! Semua target selesai.');
        }

        lastPercentage = percentage;
    }

    $('filterTabs').addEventListener('click', event => {
        const tab = event.target.closest('[data-filter]');

        if (!tab) return;

        filter = tab.dataset.filter;

        document.querySelectorAll('.filter-tab').forEach(t => {
            t.classList.toggle('active', t === tab);
        });

        renderGoals();
    });

    $('goalTemplates').addEventListener('click', event => {
        const chip = event.target.closest('[data-title]');

        if (!chip) return;

        $('goalTitle').value = chip.dataset.title;
        $('goalCategory').value = chip.dataset.cat;
        $('goalTitle').focus();
    });

    $('deadlineChips').addEventListener('click', event => {
        const chip = event.target.closest('[data-days]');

        if (!chip) return;

        const date = new Date();

        date.setDate(
            date.getDate() + Number(chip.dataset.days)
        );

        $('goalDeadline').value = localISO(date);
    });

   $('goalForm').addEventListener('submit', async event => {
    event.preventDefault();

    const title = $('goalTitle').value.trim();
    const category = $('goalCategory').value;
    const deadline = $('goalDeadline').value;
    const priority = $('goalPriority').value;

    if (!title || !deadline) {
        showToast('Lengkapi nama target dan deadline terlebih dahulu.');
        return;
    }

    const selectedDate = new Date(deadline + 'T00:00:00');
    const currentDate = new Date();

    currentDate.setHours(0, 0, 0, 0);

    if (selectedDate < currentDate) {
        showToast('Deadline tidak boleh sebelum hari ini.');
        return;
    }

    try {
        const data = await targetRequest('/learning-targets', 'POST', {
            title,
            description: '',
            category,
            priority,
            deadline
        });

        learningGoals.unshift(data.target);

        $('goalForm').reset();
        $('goalPriority').value = 'Sedang';

        filter = 'all';

        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.classList.toggle('active', tab.dataset.filter === 'all');
        });

        renderGoals();
        showToast('Target baru berhasil ditambahkan.');

    } catch (error) {
        console.error(error);
        showToast(error.message || 'Target gagal ditambahkan.');
    }
});

 // Mengubah status target selesai/belum selesai.
$('goalList').addEventListener('change', async event => {
    const checkbox = event.target.closest('[data-target-id]');

    if (!checkbox) return;

    const id = checkbox.dataset.targetId;
    const completed = checkbox.checked;

    try {
        await targetRequest(`/learning-targets/${id}`, 'PATCH', {
            completed: completed
        });

        const target = learningGoals.find(
            goal => String(goal.id) === String(id)
        );

        if (target) {
            target.completed = completed;
        }

        renderGoals();
        showToast(
            completed
                ? 'Target berhasil diselesaikan.'
                : 'Status target berhasil diperbarui.'
        );

    } catch (error) {
        checkbox.checked = !completed;
        showToast(error.message || 'Status target gagal diperbarui.');
    }
});

// Mengedit target yang tersimpan di database.
$('goalList').addEventListener('click', async event => {
    const button = event.target.closest('[data-edit-goal]');

    if (!button) return;

    const id = button.dataset.editGoal;

    const target = learningGoals.find(
        goal => String(goal.id) === String(id)
    );

    if (!target) return;

    const title = prompt('Nama target:', target.title);
    if (title === null) return;

    const category = prompt(
        'Kategori (Materi, Latihan, Praktik, Evaluasi, Lainnya):',
        target.category
    );
    if (category === null) return;

    const priority = prompt(
        'Prioritas (Tinggi, Sedang, Rendah):',
        target.priority
    );
    if (priority === null) return;

    const deadline = prompt(
        'Deadline (YYYY-MM-DD):',
        target.deadline
    );
    if (deadline === null) return;

    try {
        await targetRequest(`/learning-targets/${id}`, 'PUT', {
            title: title.trim(),
            description: target.description || '',
            category,
            priority,
            deadline
        });

        await loadTargetsFromDatabase();

        showToast('Target berhasil diperbarui.');

    } catch (error) {
        showToast(error.message || 'Target gagal diperbarui.');
    }
});

    /* ==========================
       PENCAPAIAN
    ========================== */

    function renderBadges(completedCount, totalCount) {
        const reflections = readHistory().length;

        const badges = [
            {
                id: 'first',
                icon: '🌱',
                title: 'Langkah Pertama',
                desc: 'Selesaikan 1 target',
                on: completedCount >= 1
            },
            {
                id: 'all',
                icon: '🏆',
                title: 'Target Tuntas',
                desc: 'Selesaikan semua target',
                on: totalCount > 0 && completedCount === totalCount
            },
            {
                id: 'journal',
                icon: '📓',
                title: 'Penulis Jurnal',
                desc: 'Simpan 1 refleksi',
                on: reflections >= 1
            },
            {
                id: 'streak',
                icon: '💎',
                title: 'Konsisten',
                desc: 'Simpan 3 refleksi',
                on: reflections >= 3
            }
        ];

        const unlocked = badges
            .filter(b => b.on)
            .map(b => b.id);

        const fresh = knownBadges === null
            ? []
            : unlocked.filter(id => !knownBadges.includes(id));

        $('badgeList').innerHTML = badges.map(b => `
            <div class="badge ${b.on ? 'on' : ''} ${fresh.includes(b.id) ? 'new' : ''}">
                <span class="badge-icon">${b.icon}</span>
                <strong>${b.title}</strong>
                <small>${b.on ? 'Terbuka!' : b.desc}</small>
            </div>
        `).join('');

        if (fresh.length) {
            const badge = badges.find(b => b.id === fresh[0]);

            showToast('Lencana baru terbuka: ' + badge.title + '!');
            confetti(70);
        }

        knownBadges = unlocked;
    }

    /* ==========================
       REFLEKSI HARIAN
    ========================== */

    function updateReflectionLength() {
        const length = $('reflectionInput').value.length;

        $('reflectionLength').textContent = length;

        $('reflectionCounter').classList.toggle(
            'warn',
            length >= 900
        );
    }

    function selectMood(mood) {
        selectedMood = mood;

        document.querySelectorAll('.mood-option').forEach(button => {
            button.classList.toggle(
                'selected',
                button.dataset.mood === mood
            );
        });
    }

    document.querySelectorAll('.mood-option').forEach(button => {
        button.addEventListener('click', () => {
            selectMood(button.dataset.mood);
        });
    });

    $('starterChips').addEventListener('click', event => {
        const chip = event.target.closest('[data-starter]');

        if (!chip) return;

        const input = $('reflectionInput');
        const current = input.value;

        input.value = current
            ? current.replace(/\s*$/, '') + '\n' + chip.dataset.starter
            : chip.dataset.starter;

        input.focus();

        input.setSelectionRange(
            input.value.length,
            input.value.length
        );

        updateReflectionLength();
    });

    // Mengambil riwayat refleksi dari database.
    async function loadReflectionFromDatabase() {
        try {
            const response = await fetch('/reflections', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data refleksi.');
            }

            const data = await response.json();

            reflectionHistory = Array.isArray(data.history)
                ? data.history
                : [];

            // Menyinkronkan salinan riwayat di localStorage.
            localStorage.setItem(
                reflectionHistoryKey,
                JSON.stringify(reflectionHistory.slice(0, 30))
            );

            // Mengambil refleksi untuk tanggal hari ini.
            const todayEntry = reflectionHistory.find(
                item => item.date === todayKey
            );

            if (todayEntry) {
                $('reflectionInput').value = todayEntry.text || '';
                $('reflectionPrompt').value = todayEntry.prompt || '';

                selectMood(todayEntry.mood || '');

                localStorage.setItem(
                    todayReflectionKey,
                    todayEntry.text || ''
                );

                localStorage.setItem(
                    todayMoodKey,
                    todayEntry.mood || ''
                );

                localStorage.setItem(
                    todayPromptKey,
                    todayEntry.prompt || ''
                );

            } else {
                $('reflectionInput').value = '';
                $('reflectionPrompt').selectedIndex = 0;

                selectMood('');
            }

            updateReflectionLength();

            $('reflectionDate').textContent =
                'Catatan untuk ' + formatDate(todayKey);

            renderReflectionHistory();
            updateReflectionCount();
            renderGoals();

        } catch (error) {
            console.error(error);

            showToast(
                'Riwayat refleksi gagal dimuat dari database.'
            );
        }
    }

    // Menyimpan refleksi ke database.
    
// Menyimpan refleksi baru atau memperbarui refleksi yang sedang diedit.
$('saveReflection').addEventListener('click', async () => {
    const text = $('reflectionInput').value.trim();
    const prompt = $('reflectionPrompt').value;

    if (!text) {
        showToast('Tuliskan refleksimu terlebih dahulu.');
        return;
    }

    if (!selectedMood) {
        showToast('Pilih suasana hatimu terlebih dahulu.');
        return;
    }

    const isEditing = editingReflectionId !== null;

    const url = isEditing
        ? `/reflections/${editingReflectionId}`
        : '/reflections';

    const method = isEditing ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({
                text: text,
                mood: selectedMood,
                prompt: prompt
            })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(
                data.message || 'Gagal menyimpan refleksi.'
            );
        }

        const saved = data.reflection;

        reflectionHistory = [
            saved,
            ...reflectionHistory.filter(
                item => String(item.id) !== String(saved.id)
            )
        ].sort((a, b) => b.date.localeCompare(a.date));

        localStorage.setItem(
            reflectionHistoryKey,
            JSON.stringify(reflectionHistory.slice(0, 30))
        );

        if (saved.date === todayKey) {
            localStorage.setItem(todayReflectionKey, text);
            localStorage.setItem(todayMoodKey, selectedMood);
            localStorage.setItem(todayPromptKey, prompt);
        }

        editingReflectionId = null;

        renderReflectionHistory();
        updateReflectionCount();
        renderGoals();

        $('reflectionFeedback').textContent = isEditing
            ? 'Refleksi berhasil diperbarui.'
            : 'Refleksi berhasil disimpan.';

        showToast(
            isEditing
                ? 'Refleksi berhasil diperbarui.'
                : 'Refleksi berhasil disimpan.'
        );

    } catch (error) {
        console.error(error);

        showToast(
            error.message || 'Refleksi gagal disimpan.'
        );
    }
});


    function renderMoodStats(history) {
        const counts = {
            'Senang': 0,
            'Semangat': 0,
            'Biasa saja': 0,
            'Kesulitan': 0
        };

        history.forEach(entry => {
            if (counts[entry.mood] !== undefined) {
                counts[entry.mood]++;
            }
        });

        const max = Math.max(
            1,
            ...Object.values(counts)
        );

        $('moodStats').innerHTML = Object.keys(counts).map(mood => `
            <div class="mood-row" title="${mood}">
                <span>${moodIcons[mood]}</span>
                <i>
                    <b style="--bar:${moodColors[mood]};width:${counts[mood] / max * 100}%"></b>
                </i>
                <span>${counts[mood]}</span>
            </div>
        `).join('');
    }

    function renderReflectionHistory() {
        const history = readHistory();

        renderMoodStats(history);

        if (history.length === 0) {
            $('reflectionHistory').innerHTML = `
                <div class="empty-history">
                    <span>♡</span>
                    <strong>Belum ada riwayat refleksi.</strong>
                    <p>Catatan yang kamu simpan akan muncul di bagian ini.</p>
                </div>
            `;

            return;
        }

        $('reflectionHistory').innerHTML = history.slice(0, 5).map(entry => `
            <article class="history-item" data-mood="${escapeHTML(entry.mood || '')}">
                <div class="history-date">
                    <span class="history-mood">
                        ${moodIcons[entry.mood] || '♡'}
                    </span>

                    <div>
                        <strong>${escapeHTML(formatDate(entry.date))}</strong>
                        <small>${escapeHTML(entry.mood || 'Refleksi')}</small>
                    </div>
                </div>

                <div class="history-copy">
                    <strong>${escapeHTML(entry.prompt || 'Catatan pembelajaran')}</strong>
                    <p>${escapeHTML(entry.text)}</p>
                </div>

              <div class="history-actions">
    <span class="history-check">✓</span>

    <button type="button"
        class="history-edit"
        data-edit-history="${escapeHTML(entry.id)}"
        title="Edit refleksi"
        aria-label="Edit refleksi">Edit</button>

    <button type="button"
        class="history-del"
        data-del-history="${escapeHTML(entry.id)}"
        title="Hapus refleksi"
        aria-label="Hapus refleksi">×</button>
</div>
            </article>
        `).join('');
    }

    // Menghapus refleksi berdasarkan ID dari database.
    $('reflectionHistory').addEventListener('click', async event => {

            // Mengedit refleksi berdasarkan ID.
    const edit = event.target.closest('[data-edit-history]');

    if (edit) {
        const id = edit.dataset.editHistory;

        const entry = reflectionHistory.find(
            item => String(item.id) === String(id)
        );

        if (!entry) return;

        editingReflectionId = entry.id;

        $('reflectionInput').value = entry.text || '';
        $('reflectionPrompt').value = entry.prompt || '';

        selectMood(entry.mood || '');
        updateReflectionLength();

        $('reflectionFeedback').textContent =
            'Kamu sedang mengedit refleksi tanggal ' +
            formatDate(entry.date) + '.';

        $('reflectionInput').focus();

        showToast('Refleksi dimuat. Silakan ubah dan simpan kembali.');

        return;
    }

        const del = event.target.closest('[data-del-history]');

        if (del) {
            const id = del.dataset.delHistory;

            if (!confirm('Hapus refleksi ini?')) return;

            try {
                const response = await fetch(`/reflections/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(
                        data.message || 'Gagal menghapus refleksi.'
                    );
                }

                const deleted = reflectionHistory.find(
                    item => String(item.id) === String(id)
                );

                reflectionHistory = reflectionHistory.filter(
                    item => String(item.id) !== String(id)
                );

                localStorage.setItem(
                    reflectionHistoryKey,
                    JSON.stringify(reflectionHistory.slice(0, 30))
                );

                if (deleted && deleted.date === todayKey) {
                    $('reflectionInput').value = '';
                    $('reflectionPrompt').selectedIndex = 0;

                    selectMood('');
                    updateReflectionLength();

                    $('reflectionFeedback').textContent = '';

                    localStorage.removeItem(todayReflectionKey);
                    localStorage.removeItem(todayMoodKey);
                    localStorage.removeItem(todayPromptKey);
                }

                renderReflectionHistory();
                updateReflectionCount();
                renderGoals();

                showToast('Refleksi berhasil dihapus.');

            } catch (error) {
                console.error(error);

                showToast(
                    error.message || 'Refleksi gagal dihapus.'
                );
            }

            return;
        }

        const item = event.target.closest('.history-item');

        if (item) {
            item.classList.toggle('open');
        }
    });

    function updateReflectionCount() {
        setNumber(
            $('reflectionCount'),
            readHistory().length
        );
    }

    /* ==========================
       NAVIGASI MOBILE
    ========================== */

    $('menuButton').addEventListener('click', () => {
        $('srlSidebar').classList.toggle('sidebar-open');
    });

    document.addEventListener('click', event => {
        if (
            window.innerWidth <= 850 &&
            !event.target.closest('#srlSidebar') &&
            !event.target.closest('#menuButton')
        ) {
            $('srlSidebar').classList.remove('sidebar-open');
        }
    });

    window.addEventListener('resize', sizeCanvas);

    /* ==========================
       INISIALISASI
    ========================== */

    $('goalDeadline').min = localISO(new Date());

   sizeCanvas();
loadTargetsFromDatabase();
loadReflectionFromDatabase();
})();

(() => {
    'use strict';

    const $ = id => document.getElementById(id);
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const RANK_KEY = 'webdev_lms_last_rank';

const serverParticipants = Array.isArray(window.leaderboardData)
    ? window.leaderboardData
    : [];

const levelTitles = [
    'Newbie Coder',
    'Script Kid',
    'Junior Dev',
    'Code Ninja',
    'Web Wizard'
];

const catNames = {
    total: 'Semua waktu',
    html: 'HTML',
    css: 'CSS',
    js: 'JavaScript'
};

let cat = 'total';
let query = '';
let view = [];
let toastTimer = null;
let firstRender = true;

    /* ==========================
       UTIL
    ========================== */
    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[char]));
    }

    function showToast(message) {
        const toast = $('leaderToast');
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2800);
    }

    function readMyPoints() {
    const me = serverParticipants.find(person => person.me);
    return me ? Number(me.total || 0) : 0;
}

    function levelOf(total) { return Math.floor(total / 100) + 1; }
    function titleOf(total) { return levelTitles[Math.min(levelOf(total) - 1, levelTitles.length - 1)]; }
    function pts(person, category) { return person[category]; }

   function buildList(category) {
    const list = serverParticipants.map((person, index) => ({
        ...person,
        me: Boolean(person.me),
        color: person.me ? 'av-me' : 'av-' + (index % 5)
    }));

    list.sort((a, b) => {
        if (pts(b, category) !== pts(a, category)) {
            return pts(b, category) - pts(a, category);
        }

        return a.name.localeCompare(b.name);
    });

    return list;
}

    function initial(person) { return escapeHTML(person.name.charAt(0).toUpperCase()); }
    function fmt(n) { return Number(n).toLocaleString('id-ID'); }
    function unit(category) { return category === 'total' ? 'pts' : '/100'; }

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
        const colors = ['#7d2543', '#c85b7b', '#e8a3b9', '#e0a73a', '#9a7bd0', '#6fc4a0'];

        for (let i = 0; i < count; i++) {
            const angle = Math.random() * Math.PI * 2;
            const speed = 4 + Math.random() * 8;
            parts.push({
                x: x === undefined ? window.innerWidth / 2 : x,
                y: y === undefined ? window.innerHeight / 3 : y,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed - 5,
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
        parts = parts.filter(p => p.life > 0 && p.y < cv.height + 20);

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
            cx.fillRect(-p.size / 2, -p.size / 4, p.size, p.size / 2);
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
       RENDER
    ========================== */
    function renderStats() {
        const totalList = buildList('total');
        const myTotalRank = totalList.findIndex(p => p.me) + 1;
        const myTotal = readMyPoints();

        $('myPoints').innerHTML = fmt(myTotal) + ' <i>pts</i>';
        $('myRank').textContent = '#' + myTotalRank;
        $('participantCount').textContent = totalList.length;
        $('myLevel').textContent = levelOf(myTotal);

        $('heroRank').textContent = '#' + myTotalRank;
        $('heroText').textContent = myTotal === 0
            ? 'Mulai belajar untuk naik peringkat!'
            : 'Level ' + levelOf(myTotal) + ' · ' + titleOf(myTotal);

        return { myTotalRank, myTotal };
    }

    function renderPodium(list) {
        const top = list.slice(0, 3);

        const order = [
            { index: 1, rank: 2, cls: 'podium-second' },
            { index: 0, rank: 1, cls: 'podium-first' },
            { index: 2, rank: 3, cls: 'podium-third' }
        ];

        $('podium').innerHTML = order.map(item => {
            const person = top[item.index];
            if (!person) return '';

            return `
                <button type="button" class="podium-card ${item.cls} ${person.me ? 'current-podium' : ''}"
                    data-p="${item.index}" ${person.me ? 'data-me="1"' : ''}>
                    ${item.rank === 1 ? '<span class="podium-crown">♛</span>' : ''}
                    <span class="podium-rank">${item.rank}</span>
                    <span class="podium-avatar ${person.color}">${initial(person)}</span>
                    <strong>${escapeHTML(person.name)}</strong>
                    <span class="podium-points">${fmt(pts(person, cat))} ${unit(cat)}</span>
                    <span class="podium-level">Lv ${levelOf(person.total)} · ${titleOf(person.total)}</span>
                    ${person.me ? '<span class="you-label">KAMU</span>' : ''}
                </button>`;
        }).join('');
    }

    function renderRows(list) {
        const q = query.trim().toLowerCase();
        const max = Math.max(1, pts(list[0], cat));

        const rows = list
            .map((person, index) => ({ person, index }))
            .filter(item => q ? item.person.name.toLowerCase().includes(q) : item.index >= 3);

        if (!rows.length) {
            $('rankingRows').innerHTML = '<div class="empty-rank">' +
                (q ? 'Tidak ada peserta dengan nama "' + escapeHTML(query) + '".' : 'Belum ada peserta lain.') +
                '</div>';
            return;
        }

        $('rankingRows').innerHTML = rows.map((item, i) => {
            const person = item.person;

            return `
                <button type="button" class="ranking-row ${person.me ? 'my-ranking-row' : ''}"
                    data-p="${item.index}" ${person.me ? 'data-me="1"' : ''}
                    style="animation-delay:${i * 0.04}s">
                    <span class="rank-number">${item.index + 1}</span>

                    <div class="ranking-person">
                        <span class="ranking-avatar ${person.color}">${initial(person)}</span>
                        <div class="ranking-info">
                            <strong><span>${escapeHTML(person.name)}</span>${person.me ? '<em>KAMU</em>' : ''}</strong>
                            <div class="bar"><i style="width:0" data-w="${pts(person, cat) / max * 100}"></i></div>
                        </div>
                    </div>

                    <strong class="ranking-points">${fmt(pts(person, cat))} <small>${unit(cat)}</small></strong>
                </button>`;
        }).join('');

        requestAnimationFrame(() => {
            document.querySelectorAll('#rankingRows .bar i').forEach(bar => {
                bar.style.width = bar.dataset.w + '%';
            });
        });
    }

    function renderNote(list) {
        const myIndex = list.findIndex(p => p.me);
        const me = list[myIndex];

        if (pts(me, cat) === 0) {
            $('rankingNote').textContent = cat === 'total'
                ? 'Poin akunmu masih 0. Mulai belajar dan selesaikan aktivitas untuk mendapatkan poin.'
                : 'Kamu belum memainkan game ' + catNames[cat] + '. Mainkan di Game Zone untuk masuk peringkat.';
        } else {
            $('rankingNote').textContent =
                'Di kategori ' + catNames[cat] + ', kamu berada di peringkat ' + (myIndex + 1) + '. Terus tingkatkan!';
        }
    }

    function renderChase(list) {
        const myIndex = list.findIndex(p => p.me);
        const me = list[myIndex];
        const mine = pts(me, cat);

        if (myIndex === 0 && mine > 0) {
            $('chaseMain').innerHTML = `
                <strong>Kamu di puncak! 👑</strong>
                <small>Pertahankan posisimu di kategori ${catNames[cat]}.</small>
                <div class="bar"><i style="width:100%"></i></div>`;
            return;
        }

        const next = list[myIndex - 1];
        const target = pts(next, cat);
        const need = Math.max(1, target - mine + 1);
        const pct = target > 0 ? Math.min(100, mine / target * 100) : 0;

        $('chaseMain').innerHTML = `
            <strong>Butuh ${fmt(need)} poin lagi</strong>
            <small>untuk melewati ${escapeHTML(next.name)} di peringkat ${myIndex}.</small>
            <div class="bar"><i style="width:0" data-w="${pct}"></i></div>`;

        requestAnimationFrame(() => {
            const bar = document.querySelector('#chaseMain .bar i');
            if (bar) bar.style.width = bar.dataset.w + '%';
        });
    }

    function render() {
        view = buildList(cat);

        const { myTotalRank, myTotal } = renderStats();

        renderPodium(view);
        renderRows(view);
        renderNote(view);
        renderChase(view);

        if (firstRender) {
            firstRender = false;

            let last = null;
            try { last = Number(localStorage.getItem(RANK_KEY)) || null; } catch (error) { last = null; }

            if (last && myTotalRank < last) {
                showToast('Naik ke peringkat #' + myTotalRank + '! Kerja bagus!');
                confetti(140);
            } else if (myTotalRank <= 3 && myTotal > 0) {
                confetti(90);
            }

            try { localStorage.setItem(RANK_KEY, String(myTotalRank)); } catch (error) { /* abaikan */ }
        }
    }

    /* ==========================
       MODAL DETAIL
    ========================== */
    function openModal(index) {
        const person = view[index];
        if (!person) return;

        const totalList = buildList('total');
        const totalRank = totalList.findIndex(p => p.name === person.name && p.me === person.me) + 1;
        const me = totalList.find(p => p.me);

        $('modalAvatar').className = 'modal-avatar ' + person.color;
        $('modalAvatar').textContent = person.name.charAt(0).toUpperCase();
        $('modalName').textContent = person.name + (person.me ? ' (Kamu)' : '');
        $('modalSub').textContent = 'Level ' + levelOf(person.total) + ' · ' + titleOf(person.total);

        $('modalGrid').innerHTML = `
            <div><small>Peringkat</small><strong>#${totalRank}</strong></div>
            <div><small>Poin</small><strong>${fmt(person.total)}</strong></div>
            <div><small>Level</small><strong>${levelOf(person.total)}</strong></div>`;

        $('modalBars').innerHTML = [['html', 'HTML'], ['css', 'CSS'], ['js', 'JavaScript']].map(item => `
            <div class="cat-bar-row ${item[0]}">
                <span>${item[1]}</span>
                <div class="bar"><i style="width:${Math.min(100, person[item[0]])}%"></i></div>
                <span>${person[item[0]]}</span>
            </div>`).join('');

        if (person.me) {
            $('modalGap').textContent = 'Ini dirimu. Terus kumpulkan poin dan naikkan levelmu!';
        } else {
            const diff = person.total - me.total;
            $('modalGap').textContent = diff > 0
                ? 'Kamu butuh ' + fmt(diff + 1) + ' poin lagi untuk melewati ' + person.name + '.'
                : 'Kamu unggul ' + fmt(Math.abs(diff)) + ' poin dari ' + person.name + '.';
        }

        $('playerModal').hidden = false;
        $('modalClose').focus();
    }

    function closeModal() {
        $('playerModal').hidden = true;
    }

    /* ==========================
       EVENT
    ========================== */
    $('catTabs').addEventListener('click', event => {
        const tab = event.target.closest('[data-cat]');
        if (!tab) return;

        cat = tab.dataset.cat;
        document.querySelectorAll('.cat-tab').forEach(t => t.classList.toggle('active', t === tab));
        render();
    });

    $('searchInput').addEventListener('input', event => {
        query = event.target.value;
        renderRows(view);
    });

    function onPlayerClick(event) {
        const item = event.target.closest('[data-p]');
        if (item) openModal(Number(item.dataset.p));
    }

    $('podium').addEventListener('click', onPlayerClick);
    $('rankingRows').addEventListener('click', onPlayerClick);

    $('jumpMe').addEventListener('click', () => {
        query = '';
        $('searchInput').value = '';
        renderRows(view);

        const target = document.querySelector('[data-me="1"]');
        if (!target) return;

        target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
        target.classList.remove('flash');
        void target.offsetWidth;
        target.classList.add('flash');
    });

    $('modalClose').addEventListener('click', closeModal);

    $('playerModal').addEventListener('click', event => {
        if (event.target === $('playerModal')) closeModal();
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !$('playerModal').hidden) closeModal();
    });

    $('menuButton').addEventListener('click', () => {
        $('leaderSidebar').classList.toggle('sidebar-open');
    });

    document.addEventListener('click', event => {
        if (
            window.innerWidth <= 850 &&
            !event.target.closest('#leaderSidebar') &&
            !event.target.closest('#menuButton')
        ) {
            $('leaderSidebar').classList.remove('sidebar-open');
        }
    });

    window.addEventListener('resize', sizeCanvas);

    sizeCanvas();
    render();
})();
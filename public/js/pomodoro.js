
(() => {
    'use strict';

    const $ = id => document.getElementById(id);
    const storageKey = 'webdev_lms_pomodoro_timer';

    let total = 25 * 60;
    let left = total;
    let endTime = 0;
    let interval = null;
    let alarmInterval = null;
    let alarmCount = 0;
    let audioContext = null;
    let status = 'paused';

    function readState() {
        try {
            return JSON.parse(localStorage.getItem(storageKey) || 'null');
        } catch {
            return null;
        }
    }

    function saveState() {
        localStorage.setItem(storageKey, JSON.stringify({
            total,
            left,
            endTime: status === 'running' ? endTime : 0,
            status
        }));
    }

    function formatTime(seconds) {
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        return String(m).padStart(2, '0') + ':' +
            String(s).padStart(2, '0');
    }

    function showMini() {
        if ($('pomodoroMini') || $('timerBox')) return;

        const mini = document.createElement('div');
        mini.id = 'pomodoroMini';
        mini.innerHTML = `
            <div class="pomodoro-mini-top">
                <span>FOCUS TIMER</span>
                <span class="pomodoro-mini-status" id="miniStatus">Belum dimulai</span>
            </div>
            <div class="pomodoro-mini-time" id="miniTime">25:00</div>
            <div class="pomodoro-mini-track">
                <div id="miniBar"></div>
            </div>
            <div class="pomodoro-mini-actions">
                <button type="button" id="miniToggle">Mulai</button>
                <button type="button" id="miniReset">Reset</button>
            </div>
        `;
        document.body.appendChild(mini);

        $('miniToggle').addEventListener('click', toggleTimer);
        $('miniReset').addEventListener('click', resetTimer);
    }

    function render() {
        const running = status === 'running';
        const ringing = status === 'finished';
        const time = formatTime(left);
        const percent = total > 0
            ? ((total - left) / total) * 100
            : 0;

        // Tampilan timer di Dashboard
        if ($('timerTime')) $('timerTime').textContent = time;

        if ($('timerBar')) {
            $('timerBar').style.width = percent + '%';
        }

        if ($('timerBox')) {
            $('timerBox').classList.toggle('running', running);
            $('timerBox').classList.toggle('alarm', ringing);
        }

        if ($('timerToggle')) {
            $('timerToggle').innerHTML = ringing
                ? 'Matikan alarm <span>■</span>'
                : running
                    ? 'Jeda <span>❚❚</span>'
                    : left < total && left > 0
                        ? 'Lanjut <span>▶</span>'
                        : 'Mulai fokus <span>▶</span>';
        }

        // Tampilan mini di halaman selain Dashboard
        if ($('miniTime')) $('miniTime').textContent = time;

        if ($('miniBar')) {
            $('miniBar').style.width = percent + '%';
        }

        if ($('miniStatus')) {
            $('miniStatus').textContent = ringing
                ? 'Waktu habis!'
                : running ? 'Sedang fokus' : 'Dijeda';
        }

        if ($('miniToggle')) {
            $('miniToggle').textContent = ringing
                ? 'Matikan alarm'
                : running ? 'Jeda' : left < total ? 'Lanjut' : 'Mulai';
        }
    }

    function stopInterval() {
        if (interval) clearInterval(interval);
        interval = null;
    }

    function stopAlarm() {
        if (alarmInterval) clearInterval(alarmInterval);
        alarmInterval = null;
    }

    function playAlarm() {
        try {
            const AudioCtx = window.AudioContext ||
                window.webkitAudioContext;

            if (!AudioCtx) return;

            if (!audioContext) audioContext = new AudioCtx();

            if (audioContext.state === 'suspended') {
                audioContext.resume();
            }

            [988, 1319, 988, 1319].forEach((frequency, index) => {
                const oscillator = audioContext.createOscillator();
                const gain = audioContext.createGain();
                const start = audioContext.currentTime + index * 0.22;

                oscillator.frequency.value = frequency;
                oscillator.type = 'square';

                gain.gain.setValueAtTime(0.15, start);
                gain.gain.exponentialRampToValueAtTime(
                    0.001, start + 0.16
                );

                oscillator.connect(gain);
                gain.connect(audioContext.destination);
                oscillator.start(start);
                oscillator.stop(start + 0.18);
            });
        } catch (error) {
            console.warn('Alarm tidak dapat diputar.', error);
        }
    }

    function finishTimer() {
        stopInterval();
        left = 0;
        status = 'finished';
        saveState();
        playAlarm();

        alarmCount = 0;
        stopAlarm();

        alarmInterval = setInterval(() => {
            alarmCount++;

            if (alarmCount >= 12) {
                stopAlarm();
            } else {
                playAlarm();
            }
        }, 1600);

        const label = $('timerLabel');
        if (label) label.textContent =
            'Waktu habis! Sesi selesai, hebat!';

        render();
    }

    function tick() {
        left = Math.max(0, Math.ceil((endTime - Date.now()) / 1000));

        if (left <= 0) {
            finishTimer();
            return;
        }

        saveState();
        render();
    }

    function startTimer() {
        if (status === 'finished') {
            stopAlarm();
            left = total;
        }

        if (left <= 0) left = total;

        endTime = Date.now() + left * 1000;
        status = 'running';

        stopInterval();
        interval = setInterval(tick, 250);

        const label = $('timerLabel');
        if (label) label.textContent =
            'Fokus! Jangan buka tab lain ✦';

        saveState();
        render();
    }

    function pauseTimer() {
        tick();

        if (status !== 'running') return;

        stopInterval();
        status = 'paused';

        const label = $('timerLabel');
        if (label) label.textContent =
            'Dijeda. Tekan lanjut kapan saja.';

        saveState();
        render();
    }

    function toggleTimer() {
        if (status === 'finished') {
            stopAlarm();
            left = total;
            status = 'paused';
            saveState();
            render();
            return;
        }

        if (status === 'running') {
            pauseTimer();
        } else {
            startTimer();
        }
    }

    function resetTimer() {
        stopInterval();
        stopAlarm();

        left = total;
        endTime = 0;
        status = 'paused';

        const label = $('timerLabel');
        if (label) label.textContent = 'Pilih durasi lalu mulai';

        saveState();
        render();
    }

    function setDuration(minutes) {
        if (!Number.isFinite(minutes) || minutes < 1 || minutes > 180) {
            return;
        }

        stopInterval();
        stopAlarm();

        total = minutes * 60;
        left = total;
        endTime = 0;
        status = 'paused';

        document.querySelectorAll('.timer-preset').forEach(button => {
            button.classList.toggle(
                'active',
                Number(button.dataset.min) === minutes
            );
        });

        const label = $('timerLabel');
        if (label) label.textContent =
            'Durasi ' + minutes + ' menit. Tekan mulai!';

        saveState();
        render();
    }

    function restoreState() {
        const saved = readState();

        if (!saved || !['running', 'paused', 'finished'].includes(saved.status)) {
            return;
        }

        if (
            !Number.isFinite(Number(saved.total)) ||
            !Number.isFinite(Number(saved.left))
        ) {
            return;
        }

        total = Math.max(60, Number(saved.total));
        left = Math.max(0, Math.min(total, Number(saved.left)));
        status = saved.status;
        endTime = Number(saved.endTime) || 0;

        if (status === 'running' && endTime > 0) {
            left = Math.max(0, Math.ceil((endTime - Date.now()) / 1000));

            if (left > 0) {
                interval = setInterval(tick, 250);
            } else {
                finishTimer();
            }
        } else if (status === 'finished') {
            left = 0;
        } else {
            status = 'paused';
        }

        document.querySelectorAll('.timer-preset').forEach(button => {
            button.classList.toggle(
                'active',
                Number(button.dataset.min) === total / 60
            );
        });
    }

    function setupDashboardControls() {
        if ($('timerToggle')) {
            $('timerToggle').addEventListener('click', toggleTimer);
        }

        if ($('timerReset')) {
            $('timerReset').addEventListener('click', resetTimer);
        }

        if ($('timerPresets')) {
            $('timerPresets').addEventListener('click', event => {
                const button = event.target.closest('[data-min]');
                if (button) setDuration(Number(button.dataset.min));
            });
        }

        function applyCustomTime() {
            const input = $('timerCustom');
            if (!input) return;

            const minutes = Math.floor(Number(input.value));

            if (!Number.isFinite(minutes) || minutes < 1 || minutes > 180) {
                alert('Masukkan durasi 1 sampai 180 menit.');
                input.focus();
                return;
            }

            setDuration(minutes);
        }

        if ($('timerSet')) {
            $('timerSet').addEventListener('click', applyCustomTime);
        }

        if ($('timerCustom')) {
            $('timerCustom').addEventListener('keydown', event => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    applyCustomTime();
                }
            });
        }
    }

    // Timer mini hanya muncul di halaman selain Dashboard.
    if (!$('timerBox')) showMini();

    restoreState();
    setupDashboardControls();
    render();

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && status === 'running') tick();
    });

    window.addEventListener('storage', event => {
        if (event.key === storageKey) {
            restoreState();
            render();
        }
    });
})();

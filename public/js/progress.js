/*
 * WebDevProgress: pencatat progres materi, kuis, dan challenge.
 * Dimuat di halaman materi, kuis, dan challenge.
 * Key penyimpanan HARUS sama dengan dashboard.js: webdev_lms_{user}_progress
 */
(() => {
    'use strict';

    const user = String(document.body.dataset.user || 'guest');
    const KEY = 'webdev_lms_' + user + '_progress';

    function read() {
        try {
            const v = JSON.parse(localStorage.getItem(KEY) || 'null');
            return v && typeof v === 'object' && !Array.isArray(v) ? v : {};
        } catch (e) {
            return {};
        }
    }

    window.WebDevProgress = {
        KEY,
        all: read,

        // type: 'materi' | 'kuis' | 'challenge'
        // id  : 'html' | 'css' | 'javascript' | id challenge (mis. 'challenge-1')
        isDone(type, id) {
            return !!read()[type + ':' + id];
        },

        // Mengembalikan true hanya saat pertama kali dicatat.
        mark(type, id) {
            const data = read();
            const k = type + ':' + id;
            if (data[k]) return false;
            data[k] = new Date().toISOString();
            try {
                localStorage.setItem(KEY, JSON.stringify(data));
            } catch (e) {
                return false;
            }
            return true;
        }
    };
})();
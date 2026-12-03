/* Widget chatbot WargaKu. JavaScript biasa tanpa dependensi.
 * Keamanan: semua teks dari server dipasang lewat textContent (tidak ada innerHTML),
 * dan tautan sumber hanya dibuat bila berskema http(s). */
(function () {
    'use strict';

    var root = document.getElementById('wk-chatbot');
    if (!root) { return; }

    var endpoint = root.getAttribute('data-endpoint');
    var token = root.getAttribute('data-token');
    var maxChars = parseInt(root.getAttribute('data-max'), 10) || 500;

    var fab = document.getElementById('wk-chatbot-fab');
    var panel = document.getElementById('wk-chatbot-panel');
    var closeBtn = document.getElementById('wk-chatbot-close');
    var clearBtn = document.getElementById('wk-chatbot-clear');
    var list = document.getElementById('wk-chatbot-messages');
    var form = document.getElementById('wk-chatbot-form');
    var input = document.getElementById('wk-chatbot-input');
    var sendBtn = document.getElementById('wk-chatbot-send');
    var suggestions = document.getElementById('wk-chatbot-suggestions');

    var STORE_KEY = 'wk-chatbot-v1';
    var MAX_SAVED = 30;
    var history = [];
    var busy = false;
    var typingEl = null;

    function el(tag, cls, text) {
        var node = document.createElement(tag);
        if (cls) { node.className = cls; }
        if (text !== undefined && text !== null) { node.textContent = text; }
        return node;
    }

    function isHttpUrl(u) { return typeof u === 'string' && /^https?:\/\//i.test(u); }

    function save() {
        try { sessionStorage.setItem(STORE_KEY, JSON.stringify(history.slice(-MAX_SAVED))); } catch (e) { /* abaikan */ }
    }

    function scrollDown() { list.scrollTop = list.scrollHeight; }

    function renderMessage(m) {
        var cls = 'wk-chatbot__msg wk-chatbot__msg--' + (m.role === 'user' ? 'user' : 'bot');
        if (m.role === 'error') { cls = 'wk-chatbot__msg wk-chatbot__msg--error'; }
        if (m.refused) { cls += ' wk-chatbot__msg--refused'; }
        var box = el('div', cls);
        box.appendChild(document.createTextNode(m.text || ''));
        if (m.notice) { box.appendChild(el('div', 'wk-chatbot__notice', m.notice)); }
        var sources = (m.sources || []).filter(function (s) { return s && isHttpUrl(s.url); });
        if (sources.length) {
            var wrap = el('div', 'wk-chatbot__sources');
            wrap.appendChild(el('strong', null, 'Sumber resmi:'));
            sources.forEach(function (s) {
                var a = el('a', null, s.title || s.url);
                a.href = s.url;
                a.target = '_blank';
                a.rel = 'noopener noreferrer';
                wrap.appendChild(a);
            });
            box.appendChild(wrap);
        }
        list.appendChild(box);
    }

    function add(m, persist) {
        history.push(m);
        renderMessage(m);
        if (persist !== false) { save(); }
        suggestions.hidden = history.length > 0;
        scrollDown();
    }

    function setTyping(on) {
        if (on && !typingEl) {
            typingEl = el('div', 'wk-chatbot__typing', 'Mencari di dokumen resmi...');
            list.appendChild(typingEl);
            scrollDown();
        } else if (!on && typingEl) {
            typingEl.remove();
            typingEl = null;
        }
    }

    function setBusy(on) {
        busy = on;
        input.disabled = on;
        sendBtn.disabled = on;
        setTyping(on);
    }

    function open() {
        root.classList.add('is-open');
        panel.hidden = false;
        fab.setAttribute('aria-expanded', 'true');
        fab.setAttribute('aria-label', 'Tutup asisten chatbot WargaKu');
        try { sessionStorage.setItem(STORE_KEY + '-open', '1'); } catch (e) { /* abaikan */ }
        scrollDown();
        setTimeout(function () { input.focus(); }, 0);
    }

    function close(returnFocus) {
        root.classList.remove('is-open');
        panel.hidden = true;
        fab.setAttribute('aria-expanded', 'false');
        fab.setAttribute('aria-label', 'Buka asisten chatbot WargaKu');
        try { sessionStorage.removeItem(STORE_KEY + '-open'); } catch (e) { /* abaikan */ }
        if (returnFocus) { fab.focus(); }
    }

    function messageFor(status) {
        if (status === 419) { return 'Sesi halaman sudah habis. Muat ulang halaman lalu coba lagi.'; }
        if (status === 422) { return 'Pertanyaan tidak valid. Tulis minimal 2 karakter dan maksimal ' + maxChars + ' karakter.'; }
        if (status === 429) { return 'Terlalu banyak pertanyaan dalam waktu singkat. Tunggu sebentar lalu coba lagi.'; }
        if (status === 404) { return 'Chatbot sedang dinonaktifkan.'; }
        return 'Chatbot sedang tidak tersedia. Silakan coba lagi nanti.';
    }

    function send(question) {
        question = (question || '').trim();
        if (!question || busy) { return; }
        if (question.length > maxChars) { question = question.slice(0, maxChars); }
        add({ role: 'user', text: question });
        input.value = '';
        autoGrow();
        setBusy(true);

        var controller = typeof AbortController === 'function' ? new AbortController() : null;
        var timer = setTimeout(function () { if (controller) { controller.abort(); } }, 60000);

        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: JSON.stringify({ question: question }),
            signal: controller ? controller.signal : undefined
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) {
                return { ok: res.ok, status: res.status, data: data };
            });
        }).then(function (r) {
            setBusy(false);
            if (!r.ok) {
                var msg = (r.status === 503 && r.data && r.data.message) ? r.data.message : messageFor(r.status);
                add({ role: 'error', text: msg });
                return;
            }
            add({
                role: 'bot',
                text: String(r.data.answer || ''),
                refused: !!r.data.refused,
                sources: Array.isArray(r.data.sources) ? r.data.sources : [],
                notice: r.data.notice ? String(r.data.notice) : ''
            });
        }).catch(function (err) {
            setBusy(false);
            add({ role: 'error', text: err && err.name === 'AbortError'
                ? 'Jawaban terlalu lama. Silakan coba lagi.'
                : 'Tidak dapat terhubung ke chatbot. Periksa koneksi Anda.' });
        }).then(function () {
            clearTimeout(timer);
            if (!panel.hidden) { input.focus(); }
        });
    }

    function autoGrow() {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 110) + 'px';
    }

    // ---- pasang event ----
    fab.addEventListener('click', function () { if (panel.hidden) { open(); } else { close(true); } });
    closeBtn.addEventListener('click', function () { close(true); });
    clearBtn.addEventListener('click', function () {
        history = [];
        list.textContent = '';
        suggestions.hidden = false;
        save();
    });
    form.addEventListener('submit', function (e) { e.preventDefault(); send(input.value); });
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); send(input.value); }
    });
    input.addEventListener('input', autoGrow);
    suggestions.addEventListener('click', function (e) {
        var t = e.target;
        if (t && t.classList && t.classList.contains('wk-chatbot__chip')) { send(t.textContent); }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !panel.hidden) { close(true); }
    });

    // ---- pulihkan percakapan sesi ini ----
    try {
        var saved = JSON.parse(sessionStorage.getItem(STORE_KEY) || '[]');
        if (Array.isArray(saved)) {
            saved.forEach(function (m) {
                if (m && typeof m.text === 'string') { history.push(m); renderMessage(m); }
            });
        }
        suggestions.hidden = history.length > 0;
        if (sessionStorage.getItem(STORE_KEY + '-open') === '1') { open(); }
    } catch (e) { /* abaikan */ }
})();

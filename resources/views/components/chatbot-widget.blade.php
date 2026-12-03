{{--
    Widget chatbot WargaKu (pojok kanan bawah). Pakai: <x-chatbot-widget /> sebelum </body>.
    Tampil hanya jika CHATBOT_ENABLED=true.
--}}
@if (config('chatbot.enabled'))
    <div id="wk-chatbot" class="wk-chatbot"
         data-endpoint="{{ url('chatbot/ask') }}"
         data-token="{{ csrf_token() }}"
         data-max="{{ (int) config('chatbot.max_chars') }}">

        <button type="button" class="wk-chatbot__fab" id="wk-chatbot-fab"
                aria-label="Buka asisten chatbot WargaKu" aria-expanded="false" aria-controls="wk-chatbot-panel">
            <svg class="wk-chatbot__icon-open" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true" focusable="false">
                <path fill="currentColor" d="M12 2C6.48 2 2 5.92 2 10.75c0 2.45 1.17 4.66 3.05 6.24-.12 1.3-.6 2.7-1.55 3.86a.5.5 0 0 0 .5.8c2.1-.3 3.8-1.2 4.9-2.1.98.27 2.02.41 3.1.41 5.52 0 10-3.92 10-8.75S17.52 2 12 2Zm-4 9.5a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5Zm4 0a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5Zm4 0a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5Z"/>
            </svg>
            <svg class="wk-chatbot__icon-close" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
                <path fill="currentColor" d="M6.4 5 5 6.4 10.6 12 5 17.6 6.4 19l5.6-5.6 5.6 5.6 1.4-1.4-5.6-5.6L19 6.4 17.6 5 12 10.6 6.4 5Z"/>
            </svg>
        </button>

        <section id="wk-chatbot-panel" class="wk-chatbot__panel" role="dialog" aria-modal="false"
                 aria-labelledby="wk-chatbot-title" hidden>
            <header class="wk-chatbot__header">
                <div>
                    <h2 id="wk-chatbot-title" class="wk-chatbot__title">Asisten WargaKu</h2>
                    <p class="wk-chatbot__subtitle">Layanan: Melahirkan Anak, Mendaftar Sekolah, Memulai Berusaha</p>
                </div>
                <div class="wk-chatbot__header-actions">
                    <button type="button" class="wk-chatbot__link-btn" id="wk-chatbot-clear" title="Hapus percakapan">Hapus</button>
                    <button type="button" class="wk-chatbot__close" id="wk-chatbot-close" aria-label="Tutup chatbot">&times;</button>
                </div>
            </header>

            <p class="wk-chatbot__disclaimer">
                Prototipe penelitian. Jawaban berasal dari dokumen resmi layanan dan bisa keliru, jadi cek tautan
                sumbernya. Jangan menulis data pribadi (NIK, nomor telepon, kata sandi). Chatbot tidak dapat
                memproses permohonan.
            </p>

            <div class="wk-chatbot__messages" id="wk-chatbot-messages" role="log" aria-live="polite" aria-relevant="additions"></div>

            <div class="wk-chatbot__suggestions" id="wk-chatbot-suggestions">
                <button type="button" class="wk-chatbot__chip">Bagaimana cara membatalkan antrean puskesmas di E-Health?</button>
                <button type="button" class="wk-chatbot__chip">Bagaimana cara daftar akun SSW Alfa?</button>
                <button type="button" class="wk-chatbot__chip">Bagaimana cara menghubungi panitia SPMB 2026?</button>
            </div>

            <form class="wk-chatbot__form" id="wk-chatbot-form" autocomplete="off">
                <label for="wk-chatbot-input" class="wk-chatbot__sr-only">Tulis pertanyaan Anda</label>
                <textarea id="wk-chatbot-input" class="wk-chatbot__input" rows="1" maxlength="{{ (int) config('chatbot.max_chars') }}"
                          placeholder="Tulis pertanyaan Anda..."></textarea>
                <button type="submit" class="wk-chatbot__send" id="wk-chatbot-send" aria-label="Kirim pertanyaan">
                    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M3.4 20.4 21 12 3.4 3.6 3.39 10.1 15 12 3.39 13.9l.01 6.5Z"/>
                    </svg>
                </button>
            </form>
        </section>
    </div>

    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}?v=1">
    <script src="{{ asset('js/chatbot.js') }}?v=1" defer></script>
@endif

@php
    // Palet warna preset (mirip panel warna di Figma).
    $colorPresets = [
        '#3C50E0', '#80CAEE', '#259AE6', '#0EA5E9', '#10B981',
        '#219653', '#14B8A6', '#6366F1', '#8B5CF6', '#EC4899',
        '#D34053', '#DC3545', '#FF6766', '#FFA70B', '#F0950C',
        '#64748B', '#333A48', '#1C2434',
    ];

    $pickerId = 'colorPicker_' . $modalId;
    $hexId = 'hexInput_' . $modalId;
    $presetWrapId = 'colorPresets_' . $modalId;

    // Native <input type="color"> hanya menerima format hex 6 digit yang valid,
    // jadi kalau value kosong/tidak valid, pakai warna default supaya picker tidak error.
    $safeValue = preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $value) ? $value : '#3C50E0';
@endphp

<div class="mb-3">
    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
        Warna
    </label>

    <div class="flex items-center gap-3">
        <input type="color" id="{{ $pickerId }}" value="{{ $safeValue }}"
            class="h-11 w-11 shrink-0 cursor-pointer rounded border-[1.5px] border-stroke bg-transparent p-1 dark:border-form-strokedark" />

        <input type="text" id="{{ $hexId }}" name="bg_color" value="{{ $value }}" placeholder="#3C50E0"
            maxlength="7" autocomplete="off"
            class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
    </div>

    <div class="mt-3 flex flex-wrap gap-2" id="{{ $presetWrapId }}">
        {{-- Diisi otomatis oleh JS: gabungan warna riwayat (localStorage) + preset default --}}
    </div>
</div>

<script>
    (function() {
        const picker = document.getElementById('{{ $pickerId }}');
        const hex = document.getElementById('{{ $hexId }}');
        const presetWrap = document.getElementById('{{ $presetWrapId }}');

        if (!picker || !hex || !presetWrap) return;

        // Riwayat warna disimpan global (bukan per-form) di localStorage browser,
        // supaya warna yang pernah dipilih tetap muncul lagi kapan pun modal ini dibuka.
        const STORAGE_KEY = 'wargaku_recent_colors';
        const MAX_RECENT = 8;
        const MAX_SWATCHES = 18;
        const defaultPresets = @json($colorPresets);

        const isValidHex = (val) => /^#([0-9A-Fa-f]{6}|[0-9A-Fa-f]{3})$/.test(val);
        const to6DigitHex = (val) => (val.length === 4 ?
            '#' + val.slice(1).split('').map((c) => c + c).join('') :
            val).toUpperCase();

        function loadRecent() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY);
                const arr = raw ? JSON.parse(raw) : [];
                return Array.isArray(arr) ? arr : [];
            } catch (e) {
                return [];
            }
        }

        function saveRecent(arr) {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(arr));
            } catch (e) {
                // localStorage tidak tersedia (mis. mode private) -> lewati diam-diam
            }
        }

        let recentColors = loadRecent();

        function renderSwatches() {
            // Riwayat tampil duluan di kiri, sisanya diisi preset default (tanpa duplikat)
            const combined = [...recentColors];
            defaultPresets.forEach((c) => {
                if (!combined.includes(c)) combined.push(c);
            });

            presetWrap.innerHTML = '';
            combined.slice(0, MAX_SWATCHES).forEach((color) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className =
                    'color-preset-swatch h-7 w-7 rounded-full border border-stroke shadow-sm transition hover:scale-110 dark:border-form-strokedark';
                btn.style.backgroundColor = color;
                btn.dataset.color = color;
                btn.title = color;
                btn.setAttribute('aria-label', 'Pilih warna ' + color);
                btn.addEventListener('click', function() {
                    hex.value = color;
                    picker.value = color;
                    addToHistory(color);
                });
                presetWrap.appendChild(btn);
            });
        }

        function addToHistory(rawColor) {
            if (!isValidHex(rawColor)) return;
            const color = to6DigitHex(rawColor);

            // Kalau warna sudah ada di riwayat, pindahkan ke paling depan (bukan digandakan)
            recentColors = recentColors.filter((c) => c.toUpperCase() !== color);
            recentColors.unshift(color);
            recentColors = recentColors.slice(0, MAX_RECENT);

            saveRecent(recentColors);
            renderSwatches();
        }

        // Native picker: 'input' untuk live-sync ke kolom hex saat digeser,
        // 'change' untuk menandai user sudah selesai memilih -> baru masuk riwayat.
        picker.addEventListener('input', function() {
            hex.value = this.value;
        });
        picker.addEventListener('change', function() {
            addToHistory(this.value);
        });

        // Hex diketik manual: sinkron ke picker tiap ketikan valid, tapi baru masuk
        // riwayat saat user selesai mengetik (blur) atau menekan Enter.
        hex.addEventListener('input', function() {
            if (isValidHex(this.value)) {
                picker.value = to6DigitHex(this.value);
            }
        });
        hex.addEventListener('blur', function() {
            if (isValidHex(this.value)) addToHistory(this.value);
        });
        hex.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && isValidHex(this.value)) {
                e.preventDefault();
                addToHistory(this.value);
            }
        });

        renderSwatches();
    })();
</script>
import './bootstrap';

// Alpine.js — selalu aktif di semua halaman (public & admin)
import Alpine from 'alpinejs';
import persist from "@alpinejs/persist";

if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.plugin(persist);
    Alpine.start();
}

// PowerGrid cuma dibutuhkan di halaman yang pakai komponen Livewire
// (dashboard admin). Di halaman public, window.Livewire nggak ada,
// jadi import-nya di-skip biar nggak crash duluan.
if (typeof window.Livewire !== 'undefined') {
    import('./../../vendor/power-components/livewire-powergrid/dist/powergrid');
    import('./../../vendor/power-components/livewire-powergrid/dist/tailwind.css');
}
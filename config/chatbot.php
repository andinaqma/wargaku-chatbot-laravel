<?php

return [
    /*
     | Widget chatbot HANYA tampil bila true. Bawaan false supaya tidak ikut aktif di produksi.
     | Sesuai kebutuhan NF3 proposal, prototipe berjalan di lingkungan uji (bukan sistem produksi WargaKu).
     */
    'enabled' => (bool) env('CHATBOT_ENABLED', false),

    // Alamat layanan Python (chatbot-service), hanya dijangkau dari server Laravel.
    'service_url' => rtrim((string) env('CHATBOT_SERVICE_URL', 'http://127.0.0.1:8100'), '/'),

    // Harus sama dengan INTERNAL_API_KEY pada .env layanan Python.
    'internal_key' => (string) env('CHATBOT_INTERNAL_KEY', ''),

    'timeout' => (int) env('CHATBOT_TIMEOUT', 45),
    'max_chars' => (int) env('CHATBOT_MAX_CHARS', 500),

    // Batas laju per IP: "jumlah,menit"
    'throttle' => (string) env('CHATBOT_THROTTLE', '15,1'),
];

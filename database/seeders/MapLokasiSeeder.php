<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MapLokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Data kategori & jenis fasilitas disalin persis dari referensi (screenshot)
     * sidebar peta. Titik lokasi (t_lokasi) di bawah ini PLACEHOLDER (koordinat
     * perkiraan area Surabaya, nama "Contoh ...", alamat/deskripsi generik) —
     * bukan data asli, cuma supaya UI & fitur peta bisa langsung dicoba.
     * Ganti/lengkapi dengan data lokasi asli begitu tersedia.
     *
     * Seeder ini aman dijalankan ulang: data lama dikosongkan dulu sebelum
     * diisi ulang, supaya tidak numpuk jadi data dobel.
     */
    public function run(): void
    {
        // Kosongkan dulu (urutan child -> parent karena foreign key)
        DB::table('t_lokasi')->delete();
        DB::table('m_jenis_lokasi')->delete();
        DB::table('m_kategori_lokasi')->delete();

        $data = [
            [
                'kategori' => 'Fasilitas Umum',
                'label_pendek' => 'Umum',
                'favicon' => 'fas fa-wifi',
                'warna' => '#17C1E8', // cyan
                'jenis' => [
                    ['nama' => 'Area Parkir Resmi', 'lat' => -7.2650, 'lng' => 112.7450, 'jam' => '24 Jam', 'deskripsi' => 'Area parkir resmi yang dikelola untuk kenyamanan warga.'],
                    ['nama' => 'Balai Latihan Komputer (BLC)', 'lat' => -7.2700, 'lng' => 112.7500, 'jam' => '08.00 - 16.00 WIB', 'deskripsi' => 'Fasilitas pelatihan komputer gratis untuk warga.'],
                    ['nama' => 'Lapangan', 'lat' => -7.2750, 'lng' => 112.7550, 'jam' => '24 Jam', 'deskripsi' => 'Lapangan olahraga terbuka untuk warga.'],
                    ['nama' => 'Taman', 'lat' => -7.2800, 'lng' => 112.7600, 'jam' => '24 Jam', 'deskripsi' => 'Ruang terbuka hijau untuk bersantai dan berolahraga.'],
                    ['nama' => 'Taman Bacaan Masyarakat (TBM)', 'lat' => -7.2850, 'lng' => 112.7480, 'jam' => '08.00 - 16.00 WIB', 'deskripsi' => 'Taman bacaan untuk mendukung minat baca warga.'],
                    ['nama' => 'Wifi Gratis', 'lat' => -7.2900, 'lng' => 112.7520, 'jam' => '24 Jam', 'deskripsi' => 'Titik akses internet gratis untuk warga.'],
                ],
            ],
            [
                'kategori' => 'Transportasi',
                'label_pendek' => 'Transport',
                'favicon' => 'fas fa-bus',
                'warna' => '#0d6efd', // blue
                'jenis' => [
                    ['nama' => 'Bus', 'lat' => -7.2600, 'lng' => 112.7400, 'jam' => '24 Jam', 'deskripsi' => 'Titik pemberhentian transportasi bus umum.'],
                    ['nama' => 'Halte', 'lat' => -7.2620, 'lng' => 112.7430, 'jam' => '24 Jam', 'deskripsi' => 'Halte pemberhentian angkutan umum.'],
                ],
            ],
            [
                'kategori' => 'Fasilitas Kesehatan',
                'label_pendek' => 'Kesehatan',
                'favicon' => 'fas fa-briefcase-medical',
                'warna' => '#dc3545', // red
                'jenis' => [
                    ['nama' => 'Laboratorium Kesehatan', 'lat' => -7.2500, 'lng' => 112.7350, 'jam' => '08.00 - 16.00 WIB', 'deskripsi' => 'Fasilitas pemeriksaan laboratorium kesehatan.'],
                    ['nama' => 'Pusat Pembelajaran Keluarga (Puspaga)', 'lat' => -7.2450, 'lng' => 112.7300, 'jam' => '08.00 - 16.00 WIB', 'deskripsi' => 'Pusat layanan konsultasi keluarga.'],
                    ['nama' => 'Puskesmas', 'lat' => -7.2400, 'lng' => 112.7250, 'jam' => '08.00 - 16.00 WIB', 'deskripsi' => 'Pusat layanan kesehatan masyarakat tingkat pertama.'],
                    ['nama' => 'Puskeswan', 'lat' => -7.2350, 'lng' => 112.7200, 'jam' => '08.00 - 16.00 WIB', 'deskripsi' => 'Pusat layanan kesehatan hewan.'],
                    ['nama' => 'Rumah Sakit', 'lat' => -7.2300, 'lng' => 112.7150, 'jam' => '24 Jam', 'deskripsi' => 'Fasilitas layanan kesehatan rujukan.'],
                ],
            ],
            [
                'kategori' => 'Destinasi Wisata',
                'label_pendek' => 'Wisata',
                'favicon' => 'fas fa-tree',
                'warna' => '#198754', // green
                'jenis' => [
                    ['nama' => 'Belanja', 'lat' => -7.2950, 'lng' => 112.7480, 'jam' => '10.00 - 21.00 WIB', 'deskripsi' => 'Kawasan atau pusat perbelanjaan populer.'],
                    ['nama' => 'Kebudayaan', 'lat' => -7.3000, 'lng' => 112.7550, 'jam' => '08.00 - 16.00 WIB', 'deskripsi' => 'Lokasi bernilai budaya dan seni.'],
                    ['nama' => 'Kuliner', 'lat' => -7.3050, 'lng' => 112.7600, 'jam' => '10.00 - 22.00 WIB', 'deskripsi' => 'Destinasi wisata kuliner khas kota.'],
                    ['nama' => 'Religi', 'lat' => -7.3100, 'lng' => 112.7420, 'jam' => '24 Jam', 'deskripsi' => 'Tempat ibadah dan wisata religi.'],
                    ['nama' => 'Sejarah', 'lat' => -7.3150, 'lng' => 112.7460, 'jam' => '08.00 - 16.00 WIB', 'deskripsi' => 'Situs atau bangunan bersejarah kota.'],
                    ['nama' => 'Taman Rekreasi', 'lat' => -7.3200, 'lng' => 112.7500, 'jam' => '24 Jam', 'deskripsi' => 'Taman rekreasi untuk keluarga.'],
                ],
            ],
        ];

        foreach ($data as $kategoriData) {
            $idKategori = DB::table('m_kategori_lokasi')->insertGetId([
                'nama_kategori_lokasi' => $kategoriData['kategori'],
                'label_pendek' => $kategoriData['label_pendek'],
                'favicon' => $kategoriData['favicon'],
                'kode_warna_kategori_lokasi' => $kategoriData['warna'],
                'created_at' => now(),
                'updated_at' => now(),
            ], 'id_m_kategori_lokasi');

            foreach ($kategoriData['jenis'] as $jenisData) {
                $idJenis = DB::table('m_jenis_lokasi')->insertGetId([
                    'id_m_kategori_lokasi' => $idKategori,
                    'nama_jenis_lokasi' => $jenisData['nama'],
                    'id_name' => Str::slug($jenisData['nama']),
                    'class_name' => 'marker-' . Str::slug($kategoriData['kategori']),
                    'marker' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], 'id_m_jenis_lokasi');

                DB::table('t_lokasi')->insert([
                    'id_m_kategori_lokasi' => $idKategori,
                    'id_m_jenis_lokasi' => $idJenis,
                    'nama_lokasi' => 'Contoh ' . $jenisData['nama'],
                    'latitude' => $jenisData['lat'],
                    'longitude' => $jenisData['lng'],
                    'alamat' => 'Jl. Contoh ' . $jenisData['nama'] . ', Surabaya, Jawa Timur',
                    'deskripsi' => $jenisData['deskripsi'],
                    'jam_operasional' => $jenisData['jam'],
                    'gambar' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
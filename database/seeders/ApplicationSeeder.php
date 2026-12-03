<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // * set default application
        $app = [
            'Kesehatan' => [
                ['E-Health', 'E-Health.jpg'],
                ['Puskesmas', 'Puskesmas.jpg'],
                ['Pemeriksaan Catin', 'Pemeriksaan Catin.jpg'],
            ],
            'Pendidikan' => [
                ['PPDB SD', 'PPDB.jpg'],
                ['PPDB SMP', 'PPDB.jpg'],
                ['PPDB SMA', 'PPDB.jpg'],
            ],
            'Kemiskinan' => [
                ['ASSiK', 'ASSiK.jpg'],
                ['Cek Gamis', 'Cek Gamis.jpg']
            ],
            'Pengaduan' => [
                ['Media Center', 'Media Center.jpg'],
            ],
            'Perizinan' => [
                ['SSW Alfa', 'SSW Alfa.jpg', 'https://sswalfa.surabaya.go.id/authorize'],
                ['Klampid', 'Klampid.jpg'],
                ['SKM', 'SKM.jpg']
            ],
        ];

        // * loop this data and insert to database
        foreach ($app as $key => $value) {
            $appCategoryId = \App\Models\ApplicationCategory::where('name', $key)->first()->id;
            foreach ($value as $val) {
                // ! upload image
                if ($val[1]) {
                    
                    Storage::disk('public')->delete('images/applications/'.$val[1]);
                    Storage::disk('public')->put('images/applications/'.$val[1], file_get_contents(public_path('images/applications/'.$val[1])));
                }
                
                \App\Models\Application::create([
                    'application_categories_id' => $appCategoryId,
                    'name' => $val[0],
                    'slug' => Str::slug($val[0]),
                    'image' => $val[1],
                    'auth_url' => isset($val[2]) ? $val[2] : null
                ]);
            }
        }
    }
}

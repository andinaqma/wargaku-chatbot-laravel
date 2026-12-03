<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ApplicationCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $application_categories = [
            ['Kesehatan', 'kesehatan.svg'],
            ['Pendidikan', 'pendidikan.svg'],
            ['Kemiskinan', 'kemiskinan.svg'],
            ['Pengaduan', 'pengaduan.svg'],
            ['Perizinan', 'perizinan.svg'],
        ];

        foreach ($application_categories as $value) {
            //Clear storage /icon
            Storage::disk('public')->delete('icon/'.$value[1]);

            //Upload image to storage
            Storage::disk('public')->put('icon/'.$value[1], file_get_contents(public_path('images/icon/'.$value[1])));

            \App\Models\ApplicationCategory::create([
                'name' => $value[0],
                'icon' => $value[1],
            ]);
        }
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menambahkan grup menu "Bridging API" (dengan sub-menu API Configs
     * & API Logs) ke tabel m_menus, diposisikan setelah menu root
     * ber-order paling besar (biasanya "Panduan").
     */
    public function up(): void
    {
        $alreadyExists = DB::table('m_menus')
            ->where('title', 'Bridging API')
            ->whereNull('parent_id')
            ->whereNull('deleted_at')
            ->exists();

        if ($alreadyExists) {
            return;
        }

        $nextOrder = (int) DB::table('m_menus')
            ->whereNull('parent_id')
            ->whereNull('deleted_at')
            ->max('order');

        $parentId = DB::table('m_menus')->insertGetId([
            'parent_id' => null,
            'title' => 'Bridging API',
            'icon' => 'fa-solid fa-plug',
            'href' => 'dashboard.admin.api-configs.index',
            'order' => $nextOrder + 1,
            'permission' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('m_menus')->insert([
            [
                'parent_id' => $parentId,
                'title' => 'API Configs',
                'icon' => null,
                'href' => 'dashboard.admin.api-configs.index',
                'order' => 1,
                'permission' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'parent_id' => $parentId,
                'title' => 'API Logs',
                'icon' => null,
                'href' => 'dashboard.admin.api-logs.index',
                'order' => 2,
                'permission' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        $parent = DB::table('m_menus')
            ->where('title', 'Bridging API')
            ->whereNull('parent_id')
            ->first();

        if (! $parent) {
            return;
        }

        DB::table('m_menus')->where('parent_id', $parent->id)->delete();
        DB::table('m_menus')->where('id', $parent->id)->delete();
    }
};
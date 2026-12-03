<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Ganti label menu sidebar admin "Notifikasi" jadi "Informasi".
     * Dicocokkan pakai title + href sekaligus (bukan title doang) supaya
     * cuma menu ini yang kena, jaga-jaga ada menu lain yang kebetulan
     * judulnya sama.
     */
    public function up(): void
    {
        DB::table('m_menus')
            ->where('title', 'Notifikasi')
            ->where('href', 'dashboard.admin.notifications.index')
            ->whereNull('deleted_at')
            ->update(['title' => 'Informasi']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('m_menus')
            ->where('title', 'Informasi')
            ->where('href', 'dashboard.admin.notifications.index')
            ->whereNull('deleted_at')
            ->update(['title' => 'Notifikasi']);
    }
};
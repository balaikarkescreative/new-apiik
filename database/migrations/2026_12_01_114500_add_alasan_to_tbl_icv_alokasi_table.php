<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_icv_alokasi', function (Blueprint $table) {
            if (! Schema::hasColumn('tbl_icv_alokasi', 'alasan')) {
                $table->text('alasan')->nullable()->after('icv_disetujui');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_icv_alokasi', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_icv_alokasi', 'alasan')) {
                $table->dropColumn('alasan');
            }
        });
    }
};

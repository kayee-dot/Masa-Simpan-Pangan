<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            if (! Schema::hasColumn('lots', 'pangan_id')) {
                $table->foreignId('pangan_id')->nullable()->after('id')
                    ->constrained('pangans')->restrictOnDelete();
            }
            if (! Schema::hasColumn('lots', 'gudang_id')) {
                $table->foreignId('gudang_id')->nullable()->after('pangan_id')
                    ->constrained('gudangs')->restrictOnDelete();
            }
            if (! Schema::hasColumn('lots', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('gudang_id')
                    ->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('lots', 'tanggal_panen')) {
                $table->date('tanggal_panen')->nullable()->after('kode_lot');
            }
            if (! Schema::hasColumn('lots', 'jumlah_masuk')) {
                $table->decimal('jumlah_masuk', 12, 2)->nullable()->after('tanggal_kedaluwarsa');
            }
            if (! Schema::hasColumn('lots', 'kondisi_awal')) {
                $table->string('kondisi_awal', 50)->default('Baik')->after('stok_tersisa');
            }
            if (! Schema::hasColumn('lots', 'catatan')) {
                $table->text('catatan')->nullable()->after('keterangan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pangan_id');
            $table->dropConstrainedForeignId('gudang_id');
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['tanggal_panen', 'jumlah_masuk', 'kondisi_awal', 'catatan']);
        });
    }
};

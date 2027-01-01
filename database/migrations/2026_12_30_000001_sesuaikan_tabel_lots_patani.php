<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom role di users jika belum ada
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 30)->default('petugas')->after('password');
            });
        }

        // 2. Buat tabel pangans jika belum ada
        if (! Schema::hasTable('pangans')) {
            Schema::create('pangans', function (Blueprint $table) {
                $table->id();
                $table->string('kode_pangan', 30)->unique();
                $table->string('nama_pangan', 100);
                $table->string('kategori', 50);
                $table->string('satuan', 20)->default('kg');
                $table->unsignedInteger('masa_simpan_standar_hari')->default(7);
                $table->timestamps();
            });
        }

        // 3. Buat tabel gudangs jika belum ada
        if (! Schema::hasTable('gudangs')) {
            Schema::create('gudangs', function (Blueprint $table) {
                $table->id();
                $table->string('kode_gudang', 30)->unique();
                $table->string('nama_gudang', 100);
                $table->string('lokasi', 150)->nullable();
                $table->string('suhu_penyimpanan', 50)->nullable();
                $table->decimal('kapasitas_kg', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        // 4. Buat tabel lots jika belum ada, atau tambahkan kolom baru jika sudah ada
        if (! Schema::hasTable('lots')) {
            Schema::create('lots', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pangan_id')->nullable()->constrained('pangans')->restrictOnDelete();
                $table->foreignId('gudang_id')->nullable()->constrained('gudangs')->restrictOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('nama_barang');
                $table->string('kode_lot', 50)->unique();
                $table->date('tanggal_panen')->nullable();
                $table->date('tanggal_masuk');
                $table->date('tanggal_kedaluwarsa');
                $table->integer('jumlah_awal')->default(0);
                $table->decimal('jumlah_masuk', 12, 2)->nullable();
                $table->decimal('stok_tersisa', 12, 2)->default(0);
                $table->string('satuan', 50)->default('kg');
                $table->string('kondisi_awal', 50)->default('Baik');
                $table->text('keterangan')->nullable();
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        } else {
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

        // 5. Buat tabel riwayat pengeluaran FEFO jika belum ada
        if (! Schema::hasTable('pengeluaran_lots')) {
            Schema::create('pengeluaran_lots', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lot_id')->constrained('lots')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->date('tanggal_keluar');
                $table->decimal('jumlah_keluar', 12, 2);
                $table->string('tujuan_distribusi', 150);
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }

        // 6. Buat tabel riwayat afkir / barang busuk jika belum ada
        if (! Schema::hasTable('afkir_lots')) {
            Schema::create('afkir_lots', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lot_id')->constrained('lots')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->date('tanggal_afkir');
                $table->decimal('jumlah_afkir', 12, 2);
                $table->text('alasan_kerusakan');
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('afkir_lots');
        Schema::dropIfExists('pengeluaran_lots');
    }
};

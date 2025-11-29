<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('slips', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->index();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('periode');
            $table->string('cabang');
            $table->string('nama_perusahaan');

            // Komponen pendapatan
            $table->integer('gaji_pokok')->default(0);
            $table->integer('tunjangan_jabatan')->default(0);
            $table->integer('tunjangan_makan')->default(0);
            $table->integer('tunjangan_transport')->default(0);
            $table->integer('tunjangan_lain')->default(0);
            $table->integer('lembur')->default(0);
            $table->integer('tambahan_gaji')->default(0);
            $table->integer('ph_dibayar')->default(0);
            $table->integer('refund_seragam')->default(0);
            $table->integer('jumlah_service_charge')->default(0);
            $table->integer('total_penerimaan')->default(0);

            // Absensi
            $table->integer('hk')->default(0);
            $table->integer('alpha')->default(0);
            $table->integer('ijin_ap')->default(0);
            $table->integer('sakit')->default(0);
            $table->integer('cuti')->default(0);

            // Potongan
            $table->integer('bpjs_ketenagakerjaan')->default(0);
            $table->integer('bpjs_kesehatan')->default(0);
            $table->integer('pinjaman')->default(0);
            $table->integer('pph21')->default(0);
            $table->integer('potongan_seragam')->default(0);
            $table->integer('koreksi')->default(0);
            $table->integer('total_potongan')->default(0);

            // Final
            $table->integer('take_home_pay')->default(0);
            $table->string('sistem_pembayaran');
            $table->string('no_rekening')->nullable();
            $table->string('nama_bank')->nullable();
            $table->string('atas_nama')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slips');
    }
};

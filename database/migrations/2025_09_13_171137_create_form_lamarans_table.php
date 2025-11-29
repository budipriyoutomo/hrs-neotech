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
        Schema::create('pelamars', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('agama');
            $table->string('tempat_lahir'); 
            $table->date('tanggal_lahir');
            $table->string('status_perkawinan');
            $table->string('no_ktp'); 
            $table->string('alamat');
            $table->string('alamat_domisili'); 
            $table->string('no_telepon');
            $table->string('no_kk');
            $table->string('npwp')->nullable();
            $table->string('email');
            $table->string('media_sosial')->nullable();
            $table->string('kode_pos');
            $table->string('nama_ayah');
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('nama_ibu');
            $table->string('pekerjaan_ibu')->nullable();
            $table->integer('jumlah_saudara')->nullable(); 
            $table->json('saudara')->nullable(); // nama, jenis_kelamin, pekerjaan, pendidikan
            $table->string('nama_suami_istri')->nullable();
            $table->string('pekerjaan_suami_istri')->nullable();    
            $table->integer('jumlah_anak')->nullable();
            $table->json('anak')->nullable(); // nama, jenis_kelamin, pekerjaan, pendidikan
            $table->string('pendidikan_terakhir');
            $table->string('kewarganegaraan');
            $table->string('nama_instansi_pendidikan');
            $table->string('jurusan')->nullable();
            $table->decimal('ipk', 3, 2)->nullable();
            $table->boolean('ijazah')->default(false);
            $table->year('tahun_lulus');
            $table->string('nama_kursus_pelatihan')->nullable();
            $table->string('penyelenggara_kursus_pelatihan')->nullable();
            $table->year('kota_kursus_pelatihan')->nullable();
            $table->boolean('freshgraduate')->default(false);
            $table->json('riwayat_pekerjaan')->nullable(); // nama_perusahaan, posisi, alamat,  alasan_berhenti, atasan, no kontak, mulai, end,  gaji, uraian
            $table->json('riwayat_penyakit')->nullable();
            $table->boolean('pernah_bekerja_di_perusahaan')->default(false);
            $table->decimal('gaji_diharapkan', 12, 2)->nullable();
            $table->string('posisi_dilamar');
            $table->date('tanggal_bergabung')->nullable();
            $table->boolean('memiliki_kendaraan')->nullable();
            $table->string('cv_path');
            $table->string('foto_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_lamarans');
    }
};

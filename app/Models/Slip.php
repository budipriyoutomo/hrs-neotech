<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Carbon\Carbon;

class Slip extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'nama',
        'jabatan',
        'periode',
        'cabang',
        'nama_perusahaan',
        'gaji_pokok',
        'tunjangan_jabatan',
        'tunjangan_makan',
        'tunjangan_transport',
        'tunjangan_lain',
        'lembur',
        'tambahan_gaji',
        'ph_dibayar',
        'refund_seragam',
        'jumlah_service_charge',
        'total_penerimaan',
        'hk',
        'alpha',
        'ijin_ap',
        'sakit',
        'cuti',
        'total_nilai_pot_absen',
        'bpjs_ketenagakerjaan',
        'bpjs_kesehatan',
        'pinjaman',
        'pph21',
        'potongan_seragam',
        'koreksi',
        'total_potongan',
        'take_home_pay',
        'sistem_pembayaran',
        'no_rekening',
        'nama_bank',
        'atas_nama',
        'email',
        'keterangan_potongan_seragam',
        'keterangan_koreksi',
        'keterangan_tambahan_gaji'
    ];

    protected $casts = [
        'periode' => 'date',
    ];

    public function getPeriodeFormattedAttribute()
    {
        if (!$this->periode) {
            return null;
        }

        try {
            return Carbon::parse($this->periode)->translatedFormat('F Y'); // contoh: Juli 2025
            // kalau mau "01/07/2025" -> gunakan ->format('d/m/Y')
            // kalau mau "Jul 2025" -> gunakan ->format('M Y')
        } catch (\Exception $e) {
            return $this->periode; // fallback kalau parsing gagal
        }
    }

}

<?php

namespace App\Exports;
 
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SlipTemplateExport implements FromArray, WithHeadings
{
    /**
     * @return array
     */
    public function array(): array
    {
        return [];
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'nik', 'nama', 'jabatan', 'periode', 'cabang', 'nama_perusahaan',
            'gaji_pokok', 'tunjangan_jabatan', 'tunjangan_makan', 'tunjangan_transport',
            'tunjangan_lain', 'lembur', 'tambahan_gaji', 'keterangan_tambahan_gaji','ph_dibayar', 'refund_seragam',
            'jumlah_service_charge', 'total_penerimaan', 'hk', 'alpha', 'ijin_ap',
            'sakit', 'cuti', 'total_nilai_pot_absen', 'bpjs_ketenagakerjaan', 'bpjs_kesehatan', 'pinjaman',
            'pph21', 'potongan_seragam', 'keterangan_potongan_seragam','koreksi','keterangan_koreksi', 'total_potongan', 'take_home_pay',
            'sistem_pembayaran', 'no_rekening', 'nama_bank', 'atas_nama', 'email'
        ];

    }
} 

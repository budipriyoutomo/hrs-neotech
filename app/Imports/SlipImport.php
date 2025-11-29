<?php

namespace App\Imports;

use App\Models\Slip;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class SlipImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {  

        // Konversi periode
        $periode = null;

        if (!empty($row['periode'])) {
            try {
                // Kalau formatnya "7/1/2025"
                $periode = Carbon::createFromFormat('m/d/Y', $row['periode'])->format('Y-m-d');
            } catch (\Exception $e) {
                // Kalau format numeric Excel (misal 45839)
                if (is_numeric($row['periode'])) {
                    $periode = Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['periode']))->format('Y-m-d');
                }
            }
        }

        return new Slip([ 
            'nik' => $row['nik'],
            'nama' => $row['nama'],
            'jabatan' => $row['jabatan'],
            'periode' => $periode,
            'cabang' => $row['cabang'],
            'nama_perusahaan' => $row['nama_perusahaan'],
            'gaji_pokok' => $row['gaji_pokok'],
            'tunjangan_jabatan' => $row['tunjangan_jabatan'],
            'tunjangan_makan' => $row['tunjangan_makan'],
            'tunjangan_transport' => $row['tunjangan_transport'],   
            'tunjangan_lain' => $row['tunjangan_lain'],
            'lembur' => $row['lembur'],
            'tambahan_gaji' => $row['tambahan_gaji'],
            'keterangan_tambahan_gaji' => $row['keterangan_tambahan_gaji'],
            'ph_dibayar' => $row['ph_dibayar'],
            'refund_seragam' => $row['refund_seragam'],
            'jumlah_service_charge' => $row['jumlah_service_charge'],
            'total_penerimaan' => $row['total_penerimaan'],
            'hk' => $row['hk'],
            'alpha' => $row['alpha'],
            'ijin_ap' => $row['ijin_ap'],
            'sakit' => $row['sakit'],
            'cuti' => $row['cuti'],
            'total_nilai_pot_absen' => $row['total_nilai_pot_absen'],
            'bpjs_ketenagakerjaan' => $row['bpjs_ketenagakerjaan'],
            'bpjs_kesehatan' => $row['bpjs_kesehatan'],
            'pinjaman' => $row['pinjaman'],
            'pph21' => $row['pph21'],
            'potongan_seragam' => $row['potongan_seragam'],
            'keterangan_potongan_seragam' => $row['keterangan_potongan_seragam'],
            'koreksi' => $row['koreksi'],
            'keterangan_koreksi' => $row['keterangan_koreksi'],
            'total_potongan' => $row['total_potongan'],
            'take_home_pay' => $row['take_home_pay'],
            'sistem_pembayaran' => $row['sistem_pembayaran'],
            'no_rekening' => $row['no_rekening'] ,
            'nama_bank' => $row['nama_bank'] ,
            'atas_nama' => $row['atas_nama'] ,
            'email' => $row['email']
        ]);
    }
}

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji</title>
    <style>
        @page { size: A4 landscape; margin: 20px; }
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 4px; vertical-align: top; }
        .border { border: 1px solid #000; }
        .outer-border { border: 1px solid #000; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .section-header { background: #cfcfcf; font-weight: bold; text-align: center; }
        .dot { border-bottom: 1px dotted #000; width:100%; display:inline-block; }
    </style>
</head>
<body>
    
{{-- HEADER --}}
<table class="border">
    <tr>
        {{-- Logo --}}
        <td style="width:25%; border:1px solid #000; text-align:center;">
            <img src="{{ public_path('images/altima.png') }}" style="max-height:60px;">
        </td>

        {{-- Tengah --}}
        <td style="width:45%; border:1px solid #000; text-align:center;">
            <div style="font-weight:bold; font-size:14px;">ALTIMA GROUP</div>
            <div style="margin-top:5px; font-weight:bold;">SLIP GAJI</div>
            <div style="font-weight:bold;">KARYAWAN</div>
        </td>

        {{-- Kanan --}}
        <td style="width:30%; border:1px solid #000; vertical-align:top;">
            <table style="width:100%; border-collapse:collapse; font-size:11px;">
                <tr>
                    <td class="border">Nomor Dokumen</td>
                    <td class="border">0</td>
                </tr>
                <tr>
                    <td class="border">Revisi</td>
                    <td class="border">0</td>
                </tr>
                <tr>
                    <td class="border">Tanggal Efektif</td>
                    <td class="border">{{ \Carbon\Carbon::parse($slip->tanggal_efektif ?? now())->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td class="border">Halaman</td>
                    <td class="border">1 dari 1</td>
                </tr>
            </table>
        </td>
    </tr>
</table>
{{-- DATA KARYAWAN --}}
<table class="outer-border" style="margin-top:5px; font-size:12px;">
    <tr>
        <td style="width:25%; padding:6px;"><strong>NAMA KARYAWAN</strong></td>
        <td style="width:30%;">: {{ $slip->nama }}</td>
        <td style="width:20%;"><strong>PERIODE</strong></td>
        <td style="width:25%;">: {{ $slip->periode_formatted }}</td>
    </tr>
    <tr>
        <td style="padding:6px;"><strong>NIK</strong></td>
        <td>: {{ $slip->nik }}</td>
        <td><strong>CABANG</strong></td>
        <td>: {{ $slip->cabang }}</td>
    </tr>
    <tr>
        <td style="padding:6px;"><strong>JABATAN</strong></td>
        <td>: {{ $slip->jabatan }}</td>
        <td><strong>NAMA PERUSAHAAN</strong></td>
        <td>: {{ $slip->nama_perusahaan }}</td>
    </tr>
</table>


{{-- PENERIMAAN & PEMOTONGAN --}}
<table class="outer-border" style="margin-top:5px;">
    <tr>
        <th class="border section-header">PENERIMAAN</th>
        <th class="border section-header">PEMOTONGAN</th>
    </tr>
    <tr>
        {{-- Penerimaan --}}
        <td class="border" style="width:50%;">
            <table style="width:100%;">
                <tr><td>GAJI POKOK</td><td class="text-right">Rp {{ number_format($slip->gaji_pokok) }}</td></tr>
                <tr><td>TUNJANGAN JABATAN</td><td class="text-right">Rp {{ number_format($slip->tunjangan_jabatan) }}</td></tr>
                <tr><td>TUNJANGAN MAKAN</td><td class="text-right">Rp {{ number_format($slip->tunjangan_makan) }}</td></tr>
                <tr><td>TUNJANGAN TRANSPORT</td><td class="text-right">Rp {{ number_format($slip->tunjangan_transport) }}</td></tr>
                <tr><td>TUNJANGAN LAIN-LAIN</td><td class="text-right">Rp {{ number_format($slip->tunjangan_lain) }}</td></tr>
                <tr><td>LEMBUR</td><td class="text-right">Rp {{ number_format($slip->lembur) }}</td></tr>
                <tr><td>TAMBAHAN GAJI : {{ $slip->keterangan_tambahan_gaji }} </td><td class="text-right">Rp {{ number_format($slip->tambahan_gaji) }}</td></tr>
                <tr><td>PH DIBAYAR</td><td class="text-right">Rp {{ number_format($slip->ph_dibayar) }}</td></tr>
                <tr><td>REFUND SERAGAM</td><td class="text-right">Rp {{ number_format($slip->refund_seragam) }}</td></tr>
                <tr><td>JUMLAH SERVICE CHARGE</td><td class="text-right">Rp {{ number_format($slip->jumlah_service_charge) }}</td></tr>
                <tr>
                    <th style="text-align:left;">TOTAL PENERIMAAN</th>
                    <th style="text-align:right;">Rp {{ number_format($slip->total_penerimaan) }}</th>
                </tr>
            </table>
        </td>

        {{-- Potongan --}}
        <td class="border" style="width:50%;">
            <table style="width:100%;">
                <tr><td>HK</td><td class="text-right">{{ $slip->hk }} Hari</td></tr>
                <tr><td>ALPHA</td><td class="text-right">{{ $slip->alpha }} Hari</td></tr>
                <tr><td>IJIN/AP</td><td class="text-right">{{ $slip->ijin_ap }} Hari</td></tr>
                <tr><td>SAKIT</td><td class="text-right">{{ $slip->sakit }} Hari</td></tr>
                <tr><td>CUTI</td><td class="text-right">{{ $slip->cuti }} Hari</td></tr>
                <tr><td><strong>TOTAL NILAI POT. ABSEN</strong></td><td class="text-right">Rp {{ number_format($slip->total_nilai_pot_absen) }}</td></tr>
                <tr><td>BPJS KETENAGAKERJAAN</td><td class="text-right">Rp {{ number_format($slip->bpjs_ketenagakerjaan) }}</td></tr>
                <tr><td>BPJS KESEHATAN</td><td class="text-right">Rp {{ number_format($slip->bpjs_kesehatan) }}</td></tr>
                <tr><td>PINJAMAN</td><td class="text-right">Rp {{ number_format($slip->pinjaman) }}</td></tr>
                <tr><td>PPH21</td><td class="text-right">Rp {{ number_format($slip->pph21) }}</td></tr>
                <tr><td>POTONGAN SERAGAM : {{ $slip->keterangan_potongan_seragam }}</td><td class="text-right">Rp {{ number_format($slip->potongan_seragam) }}</td></tr>
                <tr><td>KOREKSI : {{ $slip->keterangan_koreksi }}</td><td class="text-right">Rp {{ number_format($slip->koreksi) }}</td></tr>
                <tr>
                    <th style="text-align:left;">TOTAL POTONGAN</th>
                    <th style="text-align:right;">Rp {{ number_format($slip->total_potongan) }}</th>
                </tr>
            </table>
        </td>
    </tr>
</table>

{{-- TAKE HOME PAY --}}
<table class="outer-border" style="margin-top:5px; font-weight:bold;">
    <tr>
        <td style="width:70%;">TAKE HOME PAY</td>
        <td class="text-right">Rp {{ number_format($slip->take_home_pay) }}</td>
    </tr>
</table>

{{-- Info Bank --}}
<table class="outer-border" style="margin-top:5px;">
    <tr><td>SISTEM PEMBAYARAN</td><td>: {{ $slip->sistem_pembayaran }}</td></tr>
    <tr><td>NO REKENING</td><td>: {{ $slip->no_rekening }}</td></tr>
    <tr><td>NAMA BANK</td><td>: {{ $slip->nama_bank }}</td></tr>
    <tr><td>ATAS NAMA</td><td>: {{ $slip->atas_nama }}</td></tr>
</table>

<p class="text-right" style="margin-top:20px;">
    Jakarta, Dicetak pada {{ \Carbon\Carbon::now()->format('d M Y') }} <br><br><br>
    ADMINISTRATOR
</p>

</body>
</html>

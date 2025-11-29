<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pelamar extends Model
{
    use HasFactory;
    protected $table = 'pelamars'; // nama tabel
    public $incrementing = false; // karena pakai UUID
    protected $keyType = 'string'; // primary key UUID string

    protected $fillable = [
        'id',
        'nama_lengkap',
        'jenis_kelamin',
        'agama',
        'tempat_lahir',
        'tanggal_lahir',
        'status_perkawinan',
        'no_ktp',

        'alamat',
        'alamat_domisili',
        'no_telepon',
        'no_kk',
        'npwp',
        'email',
        'media_sosial',
        'kode_pos',

        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'jumlah_saudara',
        'saudara',

        'nama_suami_istri',
        'pekerjaan_suami_istri',
        'jumlah_anak',
        'anak',

        'pendidikan_terakhir',
        'kewarganegaraan',
        'nama_instansi_pendidikan',
        'jurusan',
        'ipk',
        'ijazah',
        'tahun_lulus',

        'nama_kursus_pelatihan',
        'penyelenggara_kursus_pelatihan',
        'kota_kursus_pelatihan',

        'freshgraduate',
        'riwayat_pekerjaan',

        'riwayat_penyakit',

        'pernah_bekerja_di_perusahaan',
        'gaji_diharapkan',
        'posisi_dilamar',
        'tanggal_bergabung',
        'memiliki_kendaraan',
        
        'cv_path',
        'foto_path',
    ];
 
    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_bergabung' => 'date',
        'ipk' => 'decimal:2',
        'gaji_diharapkan' => 'decimal:2',
        'jumlah_saudara' => 'integer',
        'jumlah_anak' => 'integer',
        'ijazah' => 'boolean',
        'freshgraduate' => 'boolean',
        'pernah_bekerja_di_perusahaan' => 'boolean',
        'memiliki_kendaraan' => 'boolean',
        'saudara' => 'array',
        'anak' => 'array',
        'riwayat_pekerjaan' => 'array',
        'riwayat_penyakit' => 'array',
    ];
 
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}

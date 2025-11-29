<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StorePelamarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|string|max:50',
            'agama' => 'nullable|string|max:50',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'status_perkawinan' => 'nullable|string|max:50',
            'no_ktp' => 'nullable|string|max:50|unique:pelamars,no_ktp',
            'email' => 'nullable|email|max:255|unique:pelamars,email',
            'no_telepon' => 'nullable|string|max:20',
            'no_kk' => 'nullable|string|max:50',
            'npwp' => 'nullable|string|max:50',
            'media_sosial' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:10',

            'nama_ayah' => 'nullable|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'jumlah_saudara' => 'nullable|integer|min:0',
            'saudara' => 'nullable|string',

            'nama_suami_istri' => 'nullable|string|max:255',
            'pekerjaan_suami_istri' => 'nullable|string|max:255',
            'jumlah_anak' => 'nullable|integer|min:0',
            'anak' => 'nullable|string',

            'pendidikan_terakhir' => 'nullable|string|max:100',
            'kewarganegaraan' => 'nullable|string|max:100',
            'nama_instansi_pendidikan' => 'nullable|string|max:255',
            'jurusan' => 'nullable|string|max:255',
            'ipk' => 'nullable|numeric|min:0',
            'ijazah' => 'nullable|string|max:255',
            'tahun_lulus' => 'nullable|integer|min:1900|max:' . date('Y'),

            'nama_kursus_pelatihan' => 'nullable|string|max:255',
            'penyelenggara_kursus_pelatihan' => 'nullable|string|max:255',
            'kota_kursus_pelatihan' => 'nullable|string|max:255',

            'freshgraduate' => 'nullable|boolean',
            'riwayat_pekerjaan' => 'nullable|string',
            'riwayat_penyakit' => 'nullable|string',

            'pernah_bekerja_di_perusahaan' => 'nullable|boolean',
            'gaji_diharapkan' => 'nullable|integer|min:0',
            'posisi_dilamar' => 'nullable|string|max:255',
            'tanggal_bergabung' => 'nullable|date',
            'memiliki_kendaraan' => 'nullable|boolean',

            'cv_path' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'foto_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}

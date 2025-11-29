@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center py-8 px-4">

    <!-- Hero Header -->
    <div class="relative w-full max-w-5xl bg-gradient-to-r from-blue-50 via-blue-100 to-indigo-50 rounded-2xl p-8 md:p-12 mb-12 overflow-hidden shadow-lg">
        <div class="absolute -top-16 -left-16 w-40 h-40 bg-blue-200 rounded-full opacity-30 animate-pulse"></div>
        <div class="absolute -bottom-20 -right-20 w-60 h-60 bg-indigo-300 rounded-full opacity-20 animate-pulse"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center md:items-start text-center md:text-left">
            <div class="flex-1">
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                    Formulir <span class="text-blue-600">Lamaran Pekerjaan</span>
                </h1>
                <p class="text-gray-700 text-base md:text-lg mb-6 leading-relaxed max-w-xl">
                    Silakan isi data Anda secara lengkap dan jujur. Data Anda dijaga kerahasiaannya dan akan digunakan untuk seleksi calon karyawan di
                    <span class="font-semibold text-blue-700">ALTIMA GROUP</span>.
                </p>
            </div>
            <div class="flex-1 mt-8 md:mt-0">
                <img src="{{ asset('images/illustration-career.svg') }}" alt="Career Illustration" class="w-full max-w-md mx-auto drop-shadow-xl animate-fadeIn">
            </div>
        </div>
    </div>
<!-- Step Indicator + Progress Bar -->
<div class="w-full max-w-4xl mb-8">
    <!-- Step Labels -->
    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-8 gap-2 mb-3">
        <div class="step-indicator text-center text-xs sm:text-sm font-medium text-gray-400">Data Pribadi</div>
        <div class="step-indicator text-center text-xs sm:text-sm font-medium text-gray-400">Kontak</div>
        <div class="step-indicator text-center text-xs sm:text-sm font-medium text-gray-400">Data Keluarga 1</div>
        <div class="step-indicator text-center text-xs sm:text-sm font-medium text-gray-400">Data Keluarga 2</div>
        <div class="step-indicator text-center text-xs sm:text-sm font-medium text-gray-400">Pendidikan Formal</div>
        <div class="step-indicator text-center text-xs sm:text-sm font-medium text-gray-400">Pendidikan Informal</div>
        <div class="step-indicator text-center text-xs sm:text-sm font-medium text-gray-400">Riwayat Pekerjaan</div>
        <div class="step-indicator text-center text-xs sm:text-sm font-medium text-gray-400">Upload</div>
    </div>

    <!-- Progress Bar -->
    <div class="w-full bg-gray-200 h-2 rounded-full overflow-hidden">
        <div id="progressBar" class="bg-blue-600 h-2 transition-all duration-500" style="width:0%"></div>
    </div>
</div>

<!-- Wizard Form -->
<div id="wizardWrapper" class="relative w-full max-w-4xl overflow-hidden p-2" style="transition: height 300ms ease;">
    <form id="multiStepForm" action="{{ route('public.pelamar.store') }}" method="POST" enctype="multipart/form-data" class="flex" style="will-change: transform;">
        @csrf

        <!-- Step 1 -->
        <div class="step flex-none w-full p-8 bg-white rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Data Pribadi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="nama_lengkap" value="Nama Lengkap" />
                    <x-text-input id="nama_lengkap" name="nama_lengkap" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
                <div>
                    <x-input-label for="jenis_kelamin" value="Jenis Kelamin" />
                    <select id="jenis_kelamin" name="jenis_kelamin" class="mt-2 block w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih --</option>
                        <option value="L">Laki-Laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <div>
                    <x-input-label for="agama" value="Agama" />
                    <x-text-input id="agama" name="agama" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <x-input-label for="tempat_lahir" value="Tempat Lahir" />
                    <x-text-input id="tempat_lahir" name="tempat_lahir" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <x-input-label for="tanggal_lahir" value="Tanggal Lahir" />
                    <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
                
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <x-input-label for="no_kk" value="No KK" />
                    <x-text-input id="no_kk" name="no_kk" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
                <div>
                    <x-input-label for="npwp" value="NPWP" />
                    <x-text-input id="npwp" name="npwp" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <x-input-label for="no_ktp" value="No KTP" />
                    <x-text-input id="no_ktp" name="no_ktp" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
                <div>
                    <x-input-label for="status_perkawinan" value="Status Perkawinan" />
                    <select id="status_perkawinan" name="status_perkawinan" class="mt-2 block w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih --</option>
                        <option value="lajang">Lajang</option>
                        <option value="menikah">Menikah</option>
                        <option value="janda">Janda</option>
                        <option value="duda">Duda</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <x-input-label for="kewarganegaraan" value="Kewarganegaraan" />
                    <select id="kewarganegaraan" name="kewarganegaraan" class="mt-2 block w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih --</option>
                        <option value="wni">WNI</option>
                        <option value="wna">WNA</option>
                    </select>
                </div>
            </div>
            
        </div>

        <!-- Step 2 -->
        <div class="step flex-none w-full p-8 bg-white rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Kontak & Alamat</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
                <div>
                    <x-input-label for="no_telepon" value="No Telepon" />
                    <x-text-input id="no_telepon" name="no_telepon" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-2">
                <div>
                    <x-input-label for="media_sosial" value="Media Sosial" />
                    <x-text-input id="media_sosial" name="media_sosial" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
                <div>
                    <x-input-label for="kode_pos" value="Kode Pos" />
                    <x-text-input id="kode_pos" name="kode_pos" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
            </div>
            <div class="mt-6">
                <x-input-label for="alamat" value="Alamat" />
                <textarea id="alamat" name="alamat" rows="3" class="mt-2 block w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
            <div class="mt-6">
                <x-input-label for="alamat_domisili" value="Alamat Domisili" />
                <textarea id="alamat_domisili" name="alamat_domisili" rows="3" class="mt-2 block w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="step flex-none w-full p-8 bg-white rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Data Keluarga 1</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="nama_ayah" value="Nama Ayah" />
                    <x-text-input id="nama_ayah" name="nama_ayah" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
                <div>
                    <x-input-label for="pekerjaan_ayah" value="Pekerjaan Ayah" />
                    <x-text-input id="pekerjaan_ayah" name="pekerjaan_ayah" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-2">
                <div>
                    <x-input-label for="nama_ibu" value="Nama Ibu" />
                    <x-text-input id="nama_ibu" name="nama_ibu" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
                <div>
                    <x-input-label for="pekerjaan_ibu" value="Pekerjaan Ibu" />
                    <x-text-input id="pekerjaan_ibu" name="pekerjaan_ibu" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
            </div>
            <div class="grid grid-cols-1  mt-2"> 
                    <x-input-label for="jumlah_saudara" value="Jumlah Saudara" />
                    <x-text-input id="jumlah_saudara" name="jumlah_saudara" type="number" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
            </div>
            <div class="grid grid-cols-1  mt-2"> 
                    <x-input-label for="saudara" value="Saudara" />
                    <x-text-input id="saudara" name="saudara" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
            </div>

        </div>
        <!-- Step 4 -->
        <div class="step flex-none w-full p-8 bg-white rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Data Keluarga 2</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="nama_suami_istri" value="Nama Suami/Istri" />
                    <x-text-input id="nama_ayah" name="nama_ayah" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
                <div>
                    <x-input-label for="pekerjaan_suami_istri" value="Pekerjaan Suami/Istri" />
                    <x-text-input id="pekerjaan_suami_istri" name="pekerjaan_suami_istri" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
                </div>
            </div> 
              <div class="grid grid-cols-1  mt-2"> 
                    <x-input-label for="jumlah_anak" value="Jumlah Anak" />
                    <x-text-input id="jumlah_anak" name="jumlah_anak" type="number" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required />
            </div>
        </div>
        <!-- Step 5 -->
        <div class="step flex-none w-full p-8 bg-white rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Pendidikan Formal</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <x-input-label for="pendidikan_terakhir" value="Pendidikan Terakhir" />
                    <x-text-input id="pendidikan_terakhir" name="pendidikan_terakhir" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <x-input-label for="tahun_lulus" value="Tahun Lulus" />
                    <x-text-input id="tahun_lulus" name="tahun_lulus" type="number" min="1900" max="{{ date('Y') }}" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <x-input-label for="jurusan" value="Jurusan" />
                    <x-text-input id="jurusan" name="jurusan" type="number" step="0.01" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <x-input-label for="pendidikan_terakhir" value="Pendidikan Terakhir" />
                    <x-text-input id="pendidikan_terakhir" name="pendidikan_terakhir" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <x-input-label for="ipk" value="IPK" />
                    <x-text-input id="ipk" name="ipk" type="number" step="0.01" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <x-input-label for="nama_instansi_pendidikan" value="nama_instansi_pendidikan" />
                    <x-text-input id="nama_instansi_pendidikan" name="nama_instansi_pendidikan" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div> 
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6"> 
                <div>
                    <x-input-label for="ijazah" value="ijazah" />
                    <x-text-input id="ijazah" name="ijazah" type="number" step="0.01" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div> 
            </div>
             
        </div>
        <!-- Step 6 -->
        <div class="step flex-none w-full p-8 bg-white rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Pendidikan Informal</h2>
            <div class="grid grid-cols-1  gap-6">
                  
                <div>
                    <x-input-label for="nama_kursus_pelatihan" value="nama_kursus_pelatihan" />
                    <x-text-input id="nama_kursus_pelatihan" name="nama_kursus_pelatihan" type="text"   class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
            </div>
            <div class="grid grid-cols-1  gap-6">
                
                <div>
                    <x-input-label for="penyelenggara_kursus_pelatihan" value="penyelenggara_kursus_pelatihan" />
                    <x-text-input id="penyelenggara_kursus_pelatihan" name="penyelenggara_kursus_pelatihan" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div> 
            </div>
            <div class="grid grid-cols-1  gap-6"> 
                <div>
                    <x-input-label for="kota_kursus_pelatihan" value="kota_kursus_pelatihan" />
                    <x-text-input id="kota_kursus_pelatihan" name="kota_kursus_pelatihan" type="text"  class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div> 
            </div>
             
        </div>
        <!-- Step 7 -->
        <div class="step flex-none w-full p-8 bg-white rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Riwayat Pekerjaan</h2>
            <div class="grid grid-cols-1  gap-6"> 
                <div>
                    <x-input-label for="freshgraduate" value="freshgraduate" />
                   <input 
                        id="freshgraduate" 
                        name="freshgraduate" 
                        type="checkbox" 
                        value="1"
                        class="mt-2 border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>
            </div>
            <div class="grid grid-cols-1  gap-6"> 
                <div>
                    <x-input-label for="riwayat_pekerjaan" value="riwayat_pekerjaan" />
                    <x-text-input id="riwayat_pekerjaan" name="riwayat_pekerjaan" type="text" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div> 
            </div> 
        </div> 
        <!-- Step 8 -->
        <div class="step flex-none w-full p-8 bg-white rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Riwayat Penyakit</h2>
            <div class="grid grid-cols-1  gap-6"> 
                <div>
                    <x-input-label for="riwayat_penyakit" value="riwayat_penyakit" />
                    <x-text-input id="riwayat_penyakit" name="riwayat_penyakit" type="text"   class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
            </div>

            <h2 class="text-xl font-bold mb-6 text-gray-800">Belum Ada Judul</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <x-input-label for="pernah_bekerja_di_perusahaan" value="pernah_bekerja_di_perusahaan" />
                    <select id="pernah_bekerja_di_perusahaan" name="pernah_bekerja_di_perusahaan" class="mt-2 block w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih --</option>
                        <option value="1">YA</option>
                        <option value="0">TIDAK</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="memiliki_kendaraan" value="memiliki_kendaraan" />
                    <select id="memiliki_kendaraan" name="memiliki_kendaraan" class="mt-2 block w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih --</option>
                        <option value="1">YA</option>
                        <option value="0">TIDAK</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <x-input-label for="gaji_diharapkan" value="gaji_diharapkan" />
                    <x-text-input id="gaji_diharapkan" name="gaji_diharapkan" type="number"   class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <x-input-label for="posisi_dilamar" value="posisi_dilamar" />
                    <x-text-input id="posisi_dilamar" name="posisi_dilamar" type="text"   class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div> 
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                 <div>
                    <x-input-label for="tanggal_bergabung" value="tanggal_bergabung" />
                    <x-text-input id="tanggal_bergabung" name="tanggal_bergabung" type="date" class="mt-2 block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                </div>
            </div>

            <h2 class="text-xl font-bold mb-6 text-gray-800">Upload Berkas</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="cv_path" value="Upload CV (PDF)" />
                    <input id="cv_path" type="file" name="cv_path" class="mt-2 block w-full text-sm text-gray-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                </div>
                <div>
                    <x-input-label for="foto_path" value="Upload Foto" />
                    <input id="foto_path" type="file" name="foto_path" class="mt-2 block w-full text-sm text-gray-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>
        </div>

    </form>
</div>


    <!-- Navigation Buttons -->
    <div class="flex justify-between w-full max-w-4xl mt-6">
        <button type="button" id="prevBtn" class="hidden bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-6 py-2 rounded-lg">Sebelumnya</button>
        <button type="button" id="nextBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2 rounded-lg">Lanjut</button>
        <button type="submit" id="submitBtn" form="multiStepForm" class="hidden bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2 rounded-lg">Kirim Lamaran</button>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('wizardWrapper');
    const slider = document.getElementById('multiStepForm');
    const steps = Array.from(slider.querySelectorAll('.step'));
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    const progressBar = document.getElementById('progressBar'); // pastikan ada elemen progressBar
    const stepIndicators = Array.from(document.querySelectorAll('.step-indicator'));

    let currentStep = 0;
    let stepWidth = 0;

    // Hitung ukuran & set lebar tiap step (pixel) dan wrapper height (maks)
    function recalcSizes() {
        // reset agar bisa ukur natural height
        steps.forEach(s => {
            s.style.width = 'auto';
            s.style.minHeight = '';
            s.style.height = 'auto';
        });

        stepWidth = wrapper.clientWidth;
        // set width tiap step agar persis seukuran wrapper (so no layout shift horizontal)
        steps.forEach(s => s.style.width = stepWidth + 'px');

        // set total slider width
        slider.style.width = (stepWidth * steps.length) + 'px';

        // dapatkan tinggi maksimum (agar card tidak berubah-ubah)
        let maxH = 0;
        steps.forEach(s => {
            // offsetHeight setelah width ditetapkan
            maxH = Math.max(maxH, s.offsetHeight);
        });

        // gunakan tinggi max untuk setiap step dan untuk wrapper (menghilangkan "lompat")
        steps.forEach(s => s.style.minHeight = maxH + 'px');
        wrapper.style.height = maxH + 'px';

        // pindah ke step saat ini (tanpa animasi)
        goToStep(currentStep, false);
    }

    // pindah step, animate transform (gunakan pixel offset yang akurat)
    function goToStep(stepIndex, animate = true) {
        currentStep = Math.max(0, Math.min(stepIndex, steps.length - 1));
        const offsetPx = -currentStep * stepWidth;

        if (!animate) {
            slider.style.transition = 'none';
        } else {
            slider.style.transition = 'transform 450ms cubic-bezier(.2,.9,.3,1)';
        }

        slider.style.transform = `translateX(${offsetPx}px)`;
        // restore transition on next frame if we disabled it
        if (!animate) requestAnimationFrame(() => slider.style.transition = '');

        // tombol
        prevBtn.classList.toggle('hidden', currentStep === 0);
        nextBtn.classList.toggle('hidden', currentStep === steps.length - 1);
        submitBtn.classList.toggle('hidden', currentStep !== steps.length - 1);

        // progressbar update (jika ada)
        if (progressBar) {
            const pct = ((currentStep + 1) / steps.length) * 100;
            progressBar.style.width = pct + '%';
        }

        // indicator update (jika ada)
        if (stepIndicators.length) {
            stepIndicators.forEach((el, i) => {
                el.classList.toggle('text-blue-600', i === currentStep);
                el.classList.toggle('text-gray-400', i !== currentStep);
                el.classList.toggle('font-semibold', i === currentStep);
            });
        }
    }

    // simple required validation pada step saat ini (jangan lanjut kalau required kosong)
    function validateCurrentStep() {
        const inputs = steps[currentStep].querySelectorAll('input, select, textarea');
        for (const input of inputs) {
            if (input.hasAttribute('required')) {
                // file inputs harus periksa files
                if (input.type === 'file') {
                    if (!input.files || input.files.length === 0) {
                        input.classList.add('border-red-500');
                        input.focus();
                        return false;
                    }
                } else if (!String(input.value || '').trim()) {
                    input.classList.add('border-red-500');
                    input.focus();
                    return false;
                }
            }
            input.classList.remove('border-red-500');
        }
        return true;
    }

    // next / prev handler
    nextBtn.addEventListener('click', () => {
        if (!validateCurrentStep()) return;
        if (currentStep < steps.length - 1) {
            currentStep++;
            goToStep(currentStep, true);
        }
    });

    prevBtn.addEventListener('click', () => {
        if (currentStep > 0) {
            currentStep--;
            goToStep(currentStep, true);
        }
    });

    // recalculates when window resizes (responsive)
    window.addEventListener('resize', () => {
        // small debounce
        clearTimeout(window._wizardResizeTimer);
        window._wizardResizeTimer = setTimeout(recalcSizes, 120);
    });

    // initial
    recalcSizes();
});
</script>

<style>
    .animate-fadeIn { animation: fadeIn 1s ease-in-out; }
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
  </style>
@endsection

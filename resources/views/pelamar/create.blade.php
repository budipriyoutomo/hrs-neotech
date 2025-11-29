@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Card -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-8">
        <!-- Header -->
        <div class="mb-8 border-b border-gray-200 dark:border-gray-700 pb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                Formulir Pelamar
            </h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                Lengkapi data berikut dengan benar untuk melamar posisi yang tersedia.
            </p>
        </div>

        <!-- Form -->
        <form action="{{ route('pelamar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- Identitas Pribadi --}}
            <section>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Identitas Pribadi</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="nama_lengkap" value="Nama Lengkap" />
                        <x-text-input id="nama_lengkap" name="nama_lengkap" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="jenis_kelamin" value="Jenis Kelamin" />
                        <select id="jenis_kelamin" name="jenis_kelamin" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg">
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="agama" value="Agama" />
                        <x-text-input id="agama" name="agama" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('agama')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="tanggal_lahir" value="Tanggal Lahir" />
                        <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
                    </div>
                </div>
            </section>

            {{-- Kontak --}}
            <section>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Kontak</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="no_ktp" value="No KTP" />
                        <x-text-input id="no_ktp" name="no_ktp" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('no_ktp')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="no_telepon" value="No Telepon" />
                        <x-text-input id="no_telepon" name="no_telepon" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('no_telepon')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="alamat" value="Alamat" />
                        <textarea id="alamat" name="alamat" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg"></textarea>
                        <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                    </div>
                </div>
            </section>

            {{-- Pendidikan --}}
            <section>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Pendidikan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="pendidikan_terakhir" value="Pendidikan Terakhir" />
                        <x-text-input id="pendidikan_terakhir" name="pendidikan_terakhir" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('pendidikan_terakhir')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ipk" value="IPK" />
                        <x-text-input id="ipk" name="ipk" type="number" step="0.01" max="4" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('ipk')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="tahun_lulus" value="Tahun Lulus" />
                        <x-text-input id="tahun_lulus" name="tahun_lulus" type="number" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('tahun_lulus')" class="mt-2" />
                    </div>
                </div>
            </section>

            {{-- Posisi --}}
            <section>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Posisi</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="posisi_dilamar" value="Posisi Dilamar" />
                        <x-text-input id="posisi_dilamar" name="posisi_dilamar" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('posisi_dilamar')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="gaji_diharapkan" value="Gaji Diharapkan" />
                        <x-text-input id="gaji_diharapkan" name="gaji_diharapkan" type="number" step="0.01" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('gaji_diharapkan')" class="mt-2" />
                    </div>
                </div>
            </section>

            {{-- Upload --}}
            <section>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Upload Berkas</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="cv_path" value="Upload CV" />
                        <input type="file" id="cv_path" name="cv_path" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg" required>
                        <x-input-error :messages="$errors->get('cv_path')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="foto_path" value="Upload Foto" />
                        <input type="file" id="foto_path" name="foto_path" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg">
                        <x-input-error :messages="$errors->get('foto_path')" class="mt-2" />
                    </div>
                </div>
            </section>

            {{-- Tombol --}}
            <div class="flex items-center justify-end gap-4 border-t border-gray-200 dark:border-gray-700 pt-6">
                <a href="{{ route('pelamar.index') }}" class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2 rounded-lg shadow">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

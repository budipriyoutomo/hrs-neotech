@extends('layouts.app')

@section('content') 
    <div class="bg-white rounded-xl shadow border ">
        <!-- Header -->
        <div class="flex justify-between items-center px-6 py-4 border-b">
            <h1 class="text-lg font-semibold text-gray-700">Daftar Pelamar</h1>
            <a href="{{ route('pelamar.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                + Tambah
            </a>
        </div>

        <!-- Flash Message -->
        @if(session('success'))
            <div class="px-6 py-3 bg-green-50 text-green-700 text-sm border-b">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-2 border">#</th>
                        <th class="px-4 py-2 border">Nama Lengkap</th>
                        <th class="px-4 py-2 border">Email</th>
                        <th class="px-4 py-2 border">Posisi</th>
                        <th class="px-4 py-2 border">Tanggal Lahir</th>
                        <th class="px-4 py-2 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pelamar as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border text-center">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2 border">{{ $p->nama_lengkap }}</td>
                            <td class="px-4 py-2 border">{{ $p->email }}</td>
                            <td class="px-4 py-2 border">{{ $p->posisi_dilamar }}</td>
                            <td class="px-4 py-2 border">
                                {{ $p->tanggal_lahir ? $p->tanggal_lahir->format('d-m-Y') : '-' }}
                            </td>
                            <td class="px-4 py-2 border text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('pelamar.show', $p->id) }}" class="text-blue-600 hover:underline">Detail</a>
                                    <a href="{{ route('pelamar.edit', $p->id) }}" class="text-green-600 hover:underline">Edit</a>
                                    <form action="{{ route('pelamar.destroy', $p->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin hapus pelamar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                Belum ada data pelamar
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t bg-gray-50">
            {{ $pelamar->links() }}
        </div>
    </div> 
@endsection

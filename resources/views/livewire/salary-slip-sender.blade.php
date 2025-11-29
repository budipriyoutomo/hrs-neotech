<div  >

    <!-- Filter Form -->
    <div class="relative">
        <!-- Glow hijau lembut -->
       
        <div class="relative bg-white dark:bg-gray-800/70 p-5 rounded-2xl shadow border border-gray-200/30">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" wire:model.defer="filter_nama" placeholder="Cari Nama"
                    class="px-3 py-2 border rounded-lg w-full focus:ring-2 focus:ring-emerald-400 focus:outline-none transition">

                <input type="text" wire:model.defer="filter_nik" placeholder="Cari NIK"
                    class="px-3 py-2 border rounded-lg w-full focus:ring-2 focus:ring-emerald-400 focus:outline-none transition">

                <input type="text" wire:model.defer="filter_cabang" placeholder="Cari Cabang"
                    class="px-3 py-2 border rounded-lg w-full focus:ring-2 focus:ring-emerald-400 focus:outline-none transition">

                <input type="month" wire:model.defer="filter_periode"
                    class="px-3 py-2 border rounded-lg w-full focus:ring-2 focus:ring-emerald-400 focus:outline-none transition">
            </div>
            <div class="mt-4 flex flex-wrap gap-3">
                <button wire:click="$refresh"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">🔍 Filter</button>
                <button wire:click="resetFilters"
                    class="px-4 py-2 bg-gray-500 text-white rounded-lg shadow hover:bg-gray-600 transition">❌ Reset</button>
            </div>
        </div>
    </div>

    <!-- Salary Slips Table -->
    <div class="relative mt-6">
            <div class="relative overflow-x-auto rounded-2xl shadow-lg border border-gray-200/30 bg-zinc-50 dark:bg-gray-800/70">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr class="text-xs uppercase text-gray-600 dark:text-gray-200">
                        <th class="px-4 py-3 text-center">
                            <input type="checkbox" wire:model="selectAll"
                                class="h-4 w-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                        </th>
                        <th class="px-4 py-3 text-left">NIK</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Jabatan</th>
                        <th class="px-4 py-3 text-left">Periode</th>
                        <th class="px-4 py-3 text-left">Cabang</th>
                        <th class="px-4 py-3 text-left">Perusahaan</th>
                        <th class="px-4 py-3 text-right">Take Home Pay</th>
                        <th class="px-4 py-3 text-left">Email</th>
                    </tr>
                </thead> 
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($salarySlips as $slip)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors">
                        <td class="px-4 py-2 text-center text-sm">
                            <input type="checkbox" wire:model="slip_ids" value="{{ $slip->id }}"
                                class="h-4 w-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                        </td>
                        <td class="px-4 py-2 text-sm">{{ $slip->nik }}</td>
                        <td class="px-4 py-2 font-medium text-gray-800 dark:text-gray-100 text-sm">{{ $slip->nama }}</td>
                        <td class="px-4 py-2 text-sm">{{ $slip->jabatan }}</td>
                        <td class="px-4 py-2 text-sm">{{ \Carbon\Carbon::parse($slip->periode)->format('Y-m') }}</td>
                        <td class="px-4 py-2 text-sm">{{ $slip->cabang }}</td>
                        <td class="px-4 py-2 text-sm">{{ $slip->nama_perusahaan }}</td>
                        <td class="px-4 py-2 text-right font-semibold text-green-600 dark:text-green-400 text-sm">
                            Rp {{ number_format($slip->take_home_pay) }}
                        </td>
                        <td class="px-4 py-2 text-sm">{{ $slip->email }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-6 text-gray-500 dark:text-gray-400 text-sm">
                            Tidak ada data slip gaji ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $salarySlips->links() }}
    </div>

    <!-- Submit Button -->
    <div class="mt-6 flex justify-end">
        <button wire:click="sendSelectedSlips"
            class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">📤 Kirim Slip Terpilih</button>
    </div>

    <!-- Jobs Table -->
    <div class="mt-6 relative">
        <h3 class="text-xl font-semibold mb-4 flex items-center gap-2">🛠️ Status Jobs Terbaru</h3>
        <div class="relative overflow-x-auto rounded-2xl shadow-lg border border-gray-200/30 bg-zinc-50 dark:bg-gray-800/70">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr class="text-xs uppercase text-gray-600 dark:text-gray-200">
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Queue</th>
                        <th class="px-4 py-2">Payload</th>
                        <th class="px-4 py-2">Attempts</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Created At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($jobs as $job)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors">
                        <td class="px-4 py-2">{{ $job->id }}</td>
                        <td class="px-4 py-2">{{ $job->queue }}</td>
                        <td class="px-4 py-2">{{ Str::limit($job->payload,50) }}</td>
                        <td class="px-4 py-2">{{ $job->attempts }}</td>
                        <td class="px-4 py-2">{{ $job->reserved_at ? 'In Progress' : 'Pending' }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($job->created_at)->format('d M Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Notifikasi -->
    <script>
       window.addEventListener('notify', event => {
        alert(event.detail.message);
    });
    </script>

</div>

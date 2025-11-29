<x-app-layout>
    <x-slot name="title">E-Slips</x-slot>
@section('content') 
     
    <!-- Action Buttons -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <a href="{{ route('salary-slips.export-template') }}"
            class="inline-flex items-center gap-2 px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg shadow hover:bg-indigo-700 transition">
            📥 Download Template Excel
        </a>

        <!-- Import XLSX Form -->
        <form method="POST" action="{{ route('salary-slips.import') }}" enctype="multipart/form-data"
            class="flex items-center gap-3 bg-white dark:bg-gray-800 p-3 rounded-lg shadow border border-gray-200 dark:border-gray-700">
            @csrf
            <input type="file" name="xlsx_file" accept=".xlsx" required
                class="block w-full text-sm text-gray-700 dark:text-gray-200
                       file:mr-4 file:py-2 file:px-4
                       file:rounded file:border-0 file:text-sm file:font-semibold
                       file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                🚀 Import
            </button>
        </form>
    </div>
 
    @livewire('salary-slip-sender')
 
@endsection
 
</x-app-layout>

<!-- Script Pilih Semua 
<script>
    document.getElementById('select-all').addEventListener('change', function(e) {
        const checkboxes = document.querySelectorAll('.slip-checkbox');
        checkboxes.forEach(cb => cb.checked = e.target.checked);
    });
</script> -->
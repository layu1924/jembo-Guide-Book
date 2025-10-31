<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-500 leading-tight">
            {{ __('Jembo Guide Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-100">

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-900 text-green-100 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- FORM SEARCH & FILTER -->
                    <form method="GET" action="{{ route('books.index') }}" id="filterForm" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            
                            <!-- Search Box -->
                            <div>
                                <label for="search" class="block text-sm font-medium text-gray-500 mb-1">Cari Judul Buku</label>
                                <input 
                                    type="text" 
                                    name="search" 
                                    id="search"
                                    value="{{ request('search') }}"
                                    placeholder="Masukkan judul buku..."
                                    class="w-full rounded-md bg-white-700 border-gray-600 text-gray-500 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <!-- Date Range Picker -->
                            <div>
                                <label for="dateRange" class="block text-sm font-medium text-gray-500 mb-1">Rentang Tanggal Upload</label>
                                <input 
                                    type="text" 
                                    id="dateRange" 
                                    placeholder="Pilih rentang tanggal..."
                                    value="@if(request('date_from') && request('date_to')){{ request('date_from') }} s/d {{ request('date_to') }}@endif"
                                    class="w-full rounded-md bg-white-700 border-gray-600 text-gray-500 placeholder-gray-400 focus:border-blue focus:ring-blue-500"
                                    readonly
                                >
                                <input type="hidden" name="date_from" id="date_from" value="{{ request('date_from') }}">
                                <input type="hidden" name="date_to" id="date_to" value="{{ request('date_to') }}">
                            </div>
                        </div>
                    </form>

                    <!-- INFO HASIL PENCARIAN -->
                    @if(request()->hasAny(['search', 'date_from', 'date_to']))
                        <div class="mb-4 p-3 bg-[#737CA1] border border-gray-200 rounded">
                            <p class="text-sm text-gray-200">
                                <strong>Filter aktif:</strong>
                                @if(request('search'))
                                    Judul: "{{ request('search') }}"
                                @endif
                                @if(request('date_from'))
                                    | Dari: {{ \Carbon\Carbon::parse(request('date_from'))->format('d M Y') }}
                                @endif
                                @if(request('date_to'))
                                    | Sampai: {{ \Carbon\Carbon::parse(request('date_to'))->format('d M Y') }}
                                @endif
                                | Ditemukan: <strong>{{ $books->total() }} buku</strong>
                            </p>
                        </div>
                    @endif

                    <!-- GRID BUKU (CARD PUTIH) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @forelse ($books as $book)
                            <div class="bg-white border border-gray-300 rounded-lg p-4 shadow-lg hover:shadow-xl transition-shadow">
                                <h3 class="text-lg font-bold mb-2 text-gray-900">{{ $book->title }}</h3>
                                <p class="text-sm text-gray-600 mb-4">Diupload: {{ $book->created_at->format('d M Y') }}</p>

                                <div class="flex space-x-2">
                                    <a href="{{ route('books.show', $book) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Baca
                                    </a>

                                    @can('access-admin-features')
                                        <a href="{{ route('books.edit', $book) }}" class="inline-flex items-center px-3 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Edit
                                        </a>
                                        <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 text-center py-8">
                                <p class="text-gray-400">Tidak ada buku yang ditemukan.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- PAGINATION -->
                    <div class="mt-6">
                        {{ $books->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('filterForm');
            const searchInput = document.getElementById('search');
            let searchTimeout;

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    form.submit();
                }, 500);
            });

            flatpickr("#dateRange", {
                mode: "range",
                dateFormat: "Y-m-d",
                locale: {
                    rangeSeparator: " s/d "
                },
                @if(request('date_from') && request('date_to'))
                defaultDate: ["{{ request('date_from') }}", "{{ request('date_to') }}"],
                @endif
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length === 2) {
                        document.getElementById('date_from').value = flatpickr.formatDate(selectedDates[0], "Y-m-d");
                        document.getElementById('date_to').value = flatpickr.formatDate(selectedDates[1], "Y-m-d");
                        form.submit();
                    } else if (selectedDates.length === 0) {
                        document.getElementById('date_from').value = '';
                        document.getElementById('date_to').value = '';
                        form.submit();
                    }
                }
            });
        });
    </script>
</x-app-layout>
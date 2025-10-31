<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-500 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Message -->
            <div class="bg-white dark:bg-white-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-black-100">
                    <h3 class="text-2xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-gray-600 dark:text-black-400">Anda berhasil login ke Jembo Guide Book</p>
                </div>
            </div>

            <!-- Buku Terbaru -->
            <div class="bg-white dark:bg-white-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-black-500">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold">📚 Buku Terbaru</h3>
                        <a href="{{ route('books.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Lihat Semua →
                        </a>
                    </div>

                    @if($books->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($books as $book)
                                <div class="border rounded-lg p-4 shadow-lg hover:shadow-xl transition-shadow">
                                    <h4 class="text-lg font-bold mb-2">{{ $book->title }}</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                        Diupload: {{ $book->created_at->format('d M Y') }}
                                    </p>

                                    <div class="flex space-x-2">
                                        <a href="{{ route('books.show', $book) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Baca
                                        </a>

                                        @can('access-admin-features')
                                            <a href="{{ route('books.edit', $book) }}" class="inline-flex items-center px-3 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                Edit
                                            </a>
                                        @endcan
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400 mb-4">Belum ada buku yang diupload.</p>
                            @can('access-admin-features')
                                <a href="{{ route('books.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    + Upload Buku Pertama
                                </a>
                            @endcan
                        </div>
                    @endif

                </div>
            </div>

            <!-- Statistik (Opsional) -->
            @can('access-admin-features')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                    <div class="bg-white dark:bg-white-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">Total Buku</h4>
                            <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Book::count() }}</p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-white-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">Buku Bulan Ini</h4>
                            <p class="text-3xl font-bold text-green-600">{{ \App\Models\Book::whereMonth('created_at', now()->month)->count() }}</p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-white-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">Total Users</h4>
                            <p class="text-3xl font-bold text-purple-600">{{ \App\Models\User::count() }}</p>
                        </div>
                    </div>
                </div>
            @endcan

        </div>
    </div>
</x-app-layout>
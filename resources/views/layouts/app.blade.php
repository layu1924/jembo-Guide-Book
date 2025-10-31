<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        
        <title>{{ config('app.name', 'Jembo Guide Book') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            .header-title {
                left: 50%;
                transform: translateX(-50%);
                transition: opacity 0.3s ease-in-out;
            }

            /* Hide title saat sidebar aktif di mobile */
            body.sidebar-open .header-title {
                opacity: 0;
                pointer-events: none;
            }
            
            @media (min-width: 1024px) {
                .header-title {
                    left: calc(50% + 128px);
                    opacity: 1 !important;
                }
            }

            /* CRITICAL: Pastikan sidebar dan menu bisa diklik */
            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 30;
                display: none;
            }

            .sidebar-overlay.active {
                display: block;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: 16rem;
                background-color: #D4D4D4;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                z-index: 40;
                display: flex;
                flex-direction: column;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .sidebar nav a {
                display: block;
                padding: 0.75rem 1.5rem;
                color: #374151;
                text-decoration: none;
                transition: all 0.15s ease-in-out;
                -webkit-tap-highlight-color: rgba(0, 0, 0, 0.1);
                cursor: pointer;
            }

            .sidebar nav a:hover,
            .sidebar nav a:active {
                background-color: rgba(0, 0, 0, 0.1);
            }

            .sidebar nav a.active {
                background-color: #737CA1;
                color: white;
                border-left: 4px solid #4F5875;
            }

            @media (min-width: 1024px) {
                .sidebar {
                    transform: translateX(0);
                }
                
                .sidebar-overlay {
                    display: none !important;
                }
            }
        </style>

        @stack('styles')
    </head>
    
    <body class="font-sans antialiased bg-gray-100">
        
        <div class="flex h-screen bg-gray-100">

            <!-- Backdrop Overlay -->
            <div id="sidebarOverlay" class="sidebar-overlay lg:hidden" onclick="closeSidebar()"></div>

            <!-- Sidebar -->
            <aside id="sidebar" class="sidebar lg:translate-x-0">
                
                <div class="flex items-center justify-center h-20">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('img/logojembo.png') }}" alt="Jembo Logo" class="h-20 w-auto">
                    </a>
                </div>

                <nav class="flex-1 overflow-y-auto py-4">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Beranda
                    </a>
                    
                    <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.index') || request()->routeIs('books.show') || request()->routeIs('books.edit') ? 'active' : '' }}">
                        Guide Book
                    </a>

                    @can('access-admin-features')
                        <a href="{{ route('books.create') }}" class="{{ request()->routeIs('books.create') ? 'active' : '' }}">
                            Create Book
                        </a>
                    @endcan
                </nav>
            </aside>

            <div class="flex flex-col flex-1 w-full overflow-y-auto lg:ml-64">

                <header class="fixed top-0 left-0 right-0 z-10 h-20 bg-[#737CA1] text-white shadow-md lg:left-64">
                    <div class="relative h-full flex items-center px-6">
                        
                        <button 
                            id="sidebarToggle"
                            class="p-2 rounded-md hover:bg-[#8891b5] focus:outline-none focus:bg-[#8891b5] lg:hidden">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        
                        <h1 class="text-2xl font-semibold absolute header-title">JEMBO GUIDE</h1>
                        
                        <div class="absolute right-0 top-0 h-full flex items-center pr-6">
                            <!-- Profile Dropdown Container -->
                            <div class="relative">
                                <!-- Profile Dropdown Button -->
                                <button id="profileDropdown" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white hover:text-gray-200 focus:outline-none transition ease-in-out duration-150">
                                    <div class="h-10 w-10 rounded-full bg-white text-[#737CA1] p-1 flex items-center justify-center mr-2">
                                        <svg class="h-8 w-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="hidden sm:block">{{ Auth::user()->name }}</div>
                                    <div class="ml-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>

                                <!-- Dropdown Menu -->
                                <div id="profileDropdownMenu" class="hidden absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-[50]">
                                    <div class="py-1">
                                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                            @csrf
                                            <a href="javascript:void(0)" onclick="confirmLogout()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                                                {{ __('Log Out') }}
                                            </a>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="flex-1 p-6 pt-28">
                    
                    @if (isset($header))
                        <header class="bg-white shadow rounded-lg mb-6">
                             <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endif

                    {{ $slot }}

                </main>
                
                <footer class="bg-white text-center py-4 shadow-inner mt-auto">
                    <p class="text-sm text-gray-600">
                        &copy; {{ date('Y') }} PT. Jembo Cable Company Tbk. All rights reserved.
                    </p>
                </footer>

            </div>
        </div>
        
        <script>
        // Sidebar Toggle dengan Vanilla JavaScript
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarToggle = document.getElementById('sidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
            // Toggle class di body untuk hide/show title
            document.body.classList.toggle('sidebar-open');
        }

        function closeSidebar() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            document.body.classList.remove('sidebar-open');
        }

        // Event Listeners untuk Sidebar
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', toggleSidebar);
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebar);
        }

        // Auto close sidebar saat link diklik (mobile)
        const sidebarLinks = sidebar.querySelectorAll('nav a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 1024) {
                    setTimeout(closeSidebar, 200);
                }
            });
        });

        // Profile Dropdown Toggle
        const profileDropdown = document.getElementById('profileDropdown');
        const profileDropdownMenu = document.getElementById('profileDropdownMenu');

        if (profileDropdown && profileDropdownMenu) {
            profileDropdown.addEventListener('click', function(e) {
                e.stopPropagation();
                profileDropdownMenu.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!profileDropdown.contains(e.target) && !profileDropdownMenu.contains(e.target)) {
                    profileDropdownMenu.classList.add('hidden');
                }
            });
        }

        // Logout confirmation
        function confirmLogout() {
            Swal.fire({
                title: 'Apakah Anda yakin ingin keluar dari akun Anda?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'IYA',
                cancelButtonText: 'TIDAK',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }

        console.log('Sidebar script loaded successfully');
        </script>

        @stack('scripts')
    </body>
</html>
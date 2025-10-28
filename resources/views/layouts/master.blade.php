<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'App Pegawai')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>

<body class="bg-gray-50 text-gray-800 font-[Inter] min-h-screen">

    <!-- Mobile Menu Button (Hamburger) -->
    <button id="mobileMenuBtn" 
        class="fixed top-4 left-4 z-50 lg:hidden bg-gray-800 text-white p-2 rounded-md shadow-lg">
        <i data-lucide="menu" class="w-6 h-6"></i>
    </button>

    <!-- Overlay untuk mobile -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 h-full bg-gray-800 text-gray-200 flex flex-col justify-between
               w-64 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-40">

        <div>
            <!-- Logo dan Judul -->
            <div class="flex items-center justify-between px-4 py-4 border-b border-gray-700">
                <div class="flex items-center">
                    <i data-lucide="user-cog" class="w-6 h-6 text-white"></i>
                    <h1 class="ml-3 text-xl font-semibold text-white">App Pegawai</h1>
                </div>
                <!-- Close button untuk mobile -->
                <button id="closeSidebarBtn" class="lg:hidden text-gray-400 hover:text-white">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Menu -->
            <nav class="flex flex-col space-y-1 mt-4">
                <a href="{{ url('/employees') }}" class="flex items-center py-3 px-4 hover:bg-gray-700 transition">
                    <i data-lucide="users" class="w-6 h-6"></i>
                    <span class="ml-3">Employees</span>
                </a>
                <a href="{{ url('/departments') }}" class="flex items-center py-3 px-4 hover:bg-gray-700 transition">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                    <span class="ml-3">Departments</span>
                </a>
                <a href="{{ url('/attendance') }}" class="flex items-center py-3 px-4 hover:bg-gray-700 transition">
                    <i data-lucide="calendar-check" class="w-6 h-6"></i>
                    <span class="ml-3">Attendance</span>
                </a>
                <a href="{{ url('/positions') }}" class="flex items-center py-3 px-4 hover:bg-gray-700 transition">
                    <i data-lucide="briefcase" class="w-6 h-6"></i>
                    <span class="ml-3">Positions</span>
                </a>
                <a href="{{ url('/salaries') }}" class="flex items-center py-3 px-4 hover:bg-gray-700 transition">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                    <span class="ml-3">Salaries</span>
                </a>
            </nav>
        </div>

        <!-- Logout -->
        <div class="p-4 border-t border-gray-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded transition">
                    <i data-lucide="log-out" class="w-6 h-6"></i>
                    <span class="ml-2">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="lg:ml-64 min-h-screen flex flex-col">
        <main class="flex-grow bg-gray-50 p-4 sm:p-6 md:p-8 pt-16 lg:pt-8">
            <div class="bg-white rounded-xl shadow border border-gray-200 p-4 sm:p-6 min-h-[calc(100vh-8rem)]">
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        // Mobile menu functionality
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        mobileMenuBtn.addEventListener('click', openSidebar);
        closeSidebarBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);

        // Close sidebar saat klik link (mobile)
        const sidebarLinks = sidebar.querySelectorAll('a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    closeSidebar();
                }
            });
        });
    </script>

</body>
</html>
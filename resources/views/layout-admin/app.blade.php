<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard') - Wiki Journal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-white text-black antialiased">
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden"></div>

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('layout-admin.sidebar')

        <!-- Main Content Area -->
        <div class="flex flex-col flex-1 overflow-hidden lg:ml-0">
            <!-- Header -->
            @include('layout-admin.header')

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto bg-white">
                <div class="p-4 sm:p-6 lg:p-8">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            @include('layout-admin.footer')
        </div>
    </div>

    @stack('scripts')

    <!-- Admin Layout Scripts -->
    <script>
        // Sidebar Toggle
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarClose = document.getElementById('sidebar-close');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', openSidebar);
        }

        if (sidebarClose) {
            sidebarClose.addEventListener('click', closeSidebar);
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebar);
        }

        // Close sidebar when clicking on a link (mobile only)
        const sidebarLinks = sidebar.querySelectorAll('a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    closeSidebar();
                }
            });
        });

        // User Menu Toggle
        const userMenuButton = document.getElementById('user-menu-button');
        const userMenu = document.getElementById('user-menu');

        if (userMenuButton && userMenu) {
            userMenuButton.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = userMenu.classList.contains('hidden');

                // Close other dropdowns
                document.getElementById('notification-dropdown')?.classList.add('hidden');
                document.getElementById('search-dropdown')?.classList.add('hidden');

                if (isHidden) {
                    userMenu.classList.remove('hidden');
                    userMenuButton.setAttribute('aria-expanded', 'true');
                } else {
                    userMenu.classList.add('hidden');
                    userMenuButton.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Notification Dropdown Toggle
        const notificationToggle = document.getElementById('notification-toggle');
        const notificationDropdown = document.getElementById('notification-dropdown');

        if (notificationToggle && notificationDropdown) {
            notificationToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = notificationDropdown.classList.contains('hidden');

                // Close other dropdowns
                userMenu?.classList.add('hidden');
                document.getElementById('search-dropdown')?.classList.add('hidden');
                userMenuButton?.setAttribute('aria-expanded', 'false');

                if (isHidden) {
                    notificationDropdown.classList.remove('hidden');
                } else {
                    notificationDropdown.classList.add('hidden');
                }
            });
        }

        // Search Dropdown Toggle
        const searchToggle = document.getElementById('search-toggle');
        const searchDropdown = document.getElementById('search-dropdown');
        const searchClose = document.getElementById('search-close');
        const searchInput = searchDropdown?.querySelector('input');

        if (searchToggle && searchDropdown) {
            searchToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = searchDropdown.classList.contains('hidden');

                // Close other dropdowns
                userMenu?.classList.add('hidden');
                notificationDropdown?.classList.add('hidden');
                userMenuButton?.setAttribute('aria-expanded', 'false');

                if (isHidden) {
                    searchDropdown.classList.remove('hidden');
                    setTimeout(() => searchInput?.focus(), 100);
                } else {
                    searchDropdown.classList.add('hidden');
                }
            });
        }

        if (searchClose) {
            searchClose.addEventListener('click', () => {
                searchDropdown.classList.add('hidden');
            });
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (userMenu && !userMenu.contains(e.target) && !userMenuButton.contains(e.target)) {
                userMenu.classList.add('hidden');
                userMenuButton?.setAttribute('aria-expanded', 'false');
            }

            if (notificationDropdown && !notificationDropdown.contains(e.target) && !notificationToggle.contains(e.target)) {
                notificationDropdown.classList.add('hidden');
            }

            if (searchDropdown && !searchDropdown.contains(e.target) && !searchToggle.contains(e.target)) {
                searchDropdown.classList.add('hidden');
            }
        });

        // Close dropdowns on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                userMenu?.classList.add('hidden');
                notificationDropdown?.classList.add('hidden');
                searchDropdown?.classList.add('hidden');
                userMenuButton?.setAttribute('aria-expanded', 'false');
            }
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeSidebar();
            }
        });
    </script>
</body>

</html>
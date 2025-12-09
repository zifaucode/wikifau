<header class="sticky top-0 z-40 bg-white border-b border-black/10 backdrop-blur-sm">
    <div class="flex items-center justify-between h-16 px-4 sm:px-6">
        <!-- Left Side: Hamburger + Page Title -->
        <div class="flex items-center gap-3">
            <!-- Hamburger Menu Button (Mobile) -->
            <button id="sidebar-toggle" class="lg:hidden p-2 text-black/70 hover:text-black hover:bg-black/5 rounded-lg transition-colors" aria-label="Toggle Sidebar">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <h1 class="text-lg sm:text-xl font-semibold text-black">
                @yield('page-title', 'Dashboard')
            </h1>
        </div>

        <!-- Right Side Actions -->
        <div class="flex items-center gap-2 sm:gap-4">
            <!-- Search -->
            <div class="relative">
                <button id="search-toggle" class="p-2 text-black/70 hover:text-black transition-colors rounded-lg hover:bg-black/5" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
                <!-- Search Form Dropdown -->
                <div id="search-dropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white border border-black/10 rounded-lg shadow-lg z-50">
                    <form class="p-4" method="GET" action="#">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-black/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" name="search" placeholder="Search articles, categories, users..."
                                class="w-full pl-10 pr-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"
                                autocomplete="off">
                        </div>
                        <div class="mt-3 flex items-center justify-between text-xs text-black/50">
                            <span>Press Enter to search</span>
                            <button type="button" id="search-close" class="text-black/70 hover:text-black">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Notifications -->
            <div class="relative">
                <button id="notification-toggle" class="relative p-2 text-black/70 hover:text-black transition-colors rounded-lg hover:bg-black/5" aria-label="Notifications">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>
                <!-- Notification Dropdown -->
                <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white border border-black/10 rounded-lg shadow-lg z-50 max-h-96 overflow-y-auto">
                    <div class="p-4 border-b border-black/10 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-black">Notifications</h3>
                        <button class="text-xs text-black/60 hover:text-black">Mark all as read</button>
                    </div>
                    <div class="divide-y divide-black/10">
                        <!-- Notification Item 1 -->
                        <a href="#" class="block p-4 hover:bg-black/5 transition-colors">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-full bg-black/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-black/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-black">New article published</p>
                                    <p class="text-xs text-black/60 mt-1">"Getting Started with Modern Web Development" was just published</p>
                                    <p class="text-xs text-black/40 mt-1">2 hours ago</p>
                                </div>
                                <span class="w-2 h-2 bg-black rounded-full flex-shrink-0 mt-2"></span>
                            </div>
                        </a>
                        <!-- Notification Item 2 -->
                        <a href="#" class="block p-4 hover:bg-black/5 transition-colors">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-full bg-black/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-black/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-black">New comment received</p>
                                    <p class="text-xs text-black/60 mt-1">John Doe commented on "Principles of Minimalist Design"</p>
                                    <p class="text-xs text-black/40 mt-1">5 hours ago</p>
                                </div>
                                <span class="w-2 h-2 bg-black rounded-full flex-shrink-0 mt-2"></span>
                            </div>
                        </a>
                        <!-- Notification Item 3 -->
                        <a href="#" class="block p-4 hover:bg-black/5 transition-colors">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-full bg-black/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-black/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-black">New user registered</p>
                                    <p class="text-xs text-black/60 mt-1">A new user "Jane Smith" has registered</p>
                                    <p class="text-xs text-black/40 mt-1">1 day ago</p>
                                </div>
                            </div>
                        </a>
                        <!-- Notification Item 4 -->
                        <a href="#" class="block p-4 hover:bg-black/5 transition-colors">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-full bg-black/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-black/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-black">System update available</p>
                                    <p class="text-xs text-black/60 mt-1">A new system update is available. Please update when convenient.</p>
                                    <p class="text-xs text-black/40 mt-1">2 days ago</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="p-4 border-t border-black/10 text-center">
                        <a href="#" class="text-sm text-black/70 hover:text-black font-medium">View all notifications</a>
                    </div>
                </div>
            </div>

            <!-- User Menu -->
            <div class="flex items-center gap-2 sm:gap-3 pl-2 sm:pl-4 border-l border-black/10">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-medium text-black">Admin User</p>
                    <p class="text-xs text-black/60">admin@wikijournal.com</p>
                </div>
                <div class="relative">
                    <button id="user-menu-button" class="flex items-center gap-2 p-2 rounded-lg hover:bg-black/5 transition-colors" aria-expanded="false" aria-haspopup="true">
                        <div class="w-8 h-8 rounded-full bg-black/10 flex items-center justify-center text-sm font-medium text-black">
                            AU
                        </div>
                        <svg class="w-4 h-4 text-black/70 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Dropdown Menu -->
                    <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-black/10 rounded-lg shadow-lg py-1 z-50">
                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-black/70 hover:bg-black/5 hover:text-black transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Profile
                        </a>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-black/70 hover:bg-black/5 hover:text-black transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Settings
                        </a>
                        <hr class="my-1 border-black/10">
                        <a href="/" target="_blank" class="flex items-center gap-2 px-4 py-2 text-sm text-black/70 hover:bg-black/5 hover:text-black transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                            View Site
                        </a>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
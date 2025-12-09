@extends('layout-admin.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-black mb-2">Welcome back, Admin!</h2>
    <p class="text-black/60">Here's what's happening with your Wiki Journal today.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Articles -->
    <div class="bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-black/5 rounded-lg">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="text-xs font-medium text-black/40 bg-black/5 px-2 py-1 rounded">+12%</span>
        </div>
        <h3 class="text-3xl font-bold text-black mb-1">1,234</h3>
        <p class="text-sm text-black/60">Total Articles</p>
    </div>

    <!-- Published Articles -->
    <div class="bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-black/5 rounded-lg">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="text-xs font-medium text-black/40 bg-black/5 px-2 py-1 rounded">+8%</span>
        </div>
        <h3 class="text-3xl font-bold text-black mb-1">987</h3>
        <p class="text-sm text-black/60">Published</p>
    </div>

    <!-- Draft Articles -->
    <div class="bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-black/5 rounded-lg">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <span class="text-xs font-medium text-black/40 bg-black/5 px-2 py-1 rounded">-3%</span>
        </div>
        <h3 class="text-3xl font-bold text-black mb-1">247</h3>
        <p class="text-sm text-black/60">Drafts</p>
    </div>

    <!-- Total Views -->
    <div class="bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-black/5 rounded-lg">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </div>
            <span class="text-xs font-medium text-black/40 bg-black/5 px-2 py-1 rounded">+24%</span>
        </div>
        <h3 class="text-3xl font-bold text-black mb-1">45.6K</h3>
        <p class="text-sm text-black/60">Total Views</p>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Recent Articles -->
    <div class="lg:col-span-2 bg-white border border-black/10 rounded-lg">
        <div class="p-6 border-b border-black/10">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-black">Recent Articles</h3>
                <a href="#" class="text-sm font-medium text-black/70 hover:text-black transition-colors">View all</a>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <!-- Article Item 1 -->
                <div class="flex items-start gap-4 pb-4 border-b border-black/10 last:border-0 last:pb-0">
                    <div class="w-16 h-16 bg-black/5 rounded-lg flex-shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-black mb-1 line-clamp-1">Getting Started with Modern Web Development</h4>
                        <p class="text-xs text-black/60 mb-2">Published on Jan 15, 2024</p>
                        <div class="flex items-center gap-3 text-xs text-black/50">
                            <span class="flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                1.2K views
                            </span>
                            <span>•</span>
                            <span>Technology</span>
                        </div>
                    </div>
                    <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                        </svg>
                    </button>
                </div>

                <!-- Article Item 2 -->
                <div class="flex items-start gap-4 pb-4 border-b border-black/10 last:border-0 last:pb-0">
                    <div class="w-16 h-16 bg-black/5 rounded-lg flex-shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-black mb-1 line-clamp-1">Principles of Minimalist Design</h4>
                        <p class="text-xs text-black/60 mb-2">Published on Jan 12, 2024</p>
                        <div class="flex items-center gap-3 text-xs text-black/50">
                            <span class="flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                856 views
                            </span>
                            <span>•</span>
                            <span>Design</span>
                        </div>
                    </div>
                    <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                        </svg>
                    </button>
                </div>

                <!-- Article Item 3 -->
                <div class="flex items-start gap-4 pb-4 border-b border-black/10 last:border-0 last:pb-0">
                    <div class="w-16 h-16 bg-black/5 rounded-lg flex-shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-black mb-1 line-clamp-1">Building Scalable Systems</h4>
                        <p class="text-xs text-black/60 mb-2">Published on Jan 10, 2024</p>
                        <div class="flex items-center gap-3 text-xs text-black/50">
                            <span class="flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                642 views
                            </span>
                            <span>•</span>
                            <span>Business</span>
                        </div>
                    </div>
                    <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                        </svg>
                    </button>
                </div>

                <!-- Article Item 4 -->
                <div class="flex items-start gap-4 pb-4 border-b border-black/10 last:border-0 last:pb-0">
                    <div class="w-16 h-16 bg-black/5 rounded-lg flex-shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-black mb-1 line-clamp-1">Advanced Database Optimization</h4>
                        <p class="text-xs text-black/60 mb-2">Published on Jan 8, 2024</p>
                        <div class="flex items-center gap-3 text-xs text-black/50">
                            <span class="flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                523 views
                            </span>
                            <span>•</span>
                            <span>Tutorial</span>
                        </div>
                    </div>
                    <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Activity -->
    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="bg-white border border-black/10 rounded-lg">
            <div class="p-6 border-b border-black/10">
                <h3 class="text-lg font-semibold text-black">Quick Actions</h3>
            </div>
            <div class="p-6 space-y-3">
                <a href="#" class="flex items-center gap-3 p-3 border border-black/10 rounded-lg hover:border-black/30 hover:bg-black/5 transition-all duration-300 group">
                    <div class="p-2 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-black">New Article</p>
                        <p class="text-xs text-black/60">Create a new article</p>
                    </div>
                    <svg class="w-4 h-4 text-black/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>

                <a href="#" class="flex items-center gap-3 p-3 border border-black/10 rounded-lg hover:border-black/30 hover:bg-black/5 transition-all duration-300 group">
                    <div class="p-2 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-black">New Category</p>
                        <p class="text-xs text-black/60">Add a category</p>
                    </div>
                    <svg class="w-4 h-4 text-black/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>

                <a href="#" class="flex items-center gap-3 p-3 border border-black/10 rounded-lg hover:border-black/30 hover:bg-black/5 transition-all duration-300 group">
                    <div class="p-2 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-black">Upload Media</p>
                        <p class="text-xs text-black/60">Add images or files</p>
                    </div>
                    <svg class="w-4 h-4 text-black/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white border border-black/10 rounded-lg">
            <div class="p-6 border-b border-black/10">
                <h3 class="text-lg font-semibold text-black">Recent Activity</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-black">
                            <span class="font-medium">New article</span> created
                        </p>
                        <p class="text-xs text-black/60 mt-0.5">2 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-black">
                            <span class="font-medium">Article published</span>
                        </p>
                        <p class="text-xs text-black/60 mt-0.5">5 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-black">
                            <span class="font-medium">New user</span> registered
                        </p>
                        <p class="text-xs text-black/60 mt-0.5">1 day ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
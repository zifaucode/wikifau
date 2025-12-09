@extends('layout-admin.app')

@section('title', 'Articles')
@section('page-title', 'Articles')

@section('content')
<!-- Header Section with Actions -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-black mb-1">Articles</h2>
        <p class="text-sm text-black/60">Manage all your articles from here</p>
    </div>
    <a href="/admin/articles/create" class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <span>New Article</span>
    </a>
</div>

<!-- Search and Filter Bar -->
<div class="mb-6 bg-white border border-black/10 rounded-lg p-4">
    <div class="flex flex-col lg:flex-row gap-4">
        <!-- Search -->
        <div class="flex-1">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-black/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" placeholder="Search articles..." class="w-full pl-10 pr-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
            </div>
        </div>

        <!-- Filter: Status -->
        <select class="px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
            <option value="">All Status</option>
            <option value="published">Published</option>
            <option value="draft">Draft</option>
            <option value="pending">Pending</option>
        </select>

        <!-- Filter: Category -->
        <select class="px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
            <option value="">All Categories</option>
            <option value="technology">Technology</option>
            <option value="design">Design</option>
            <option value="business">Business</option>
            <option value="tutorial">Tutorial</option>
        </select>

        <!-- Filter: Date -->
        <select class="px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
            <option value="">All Dates</option>
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
        </select>
    </div>
</div>

<!-- Bulk Actions Bar -->
<div class="mb-4 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <label class="flex items-center">
            <input type="checkbox" class="w-4 h-4 border-black/20 rounded text-black focus:ring-black/20">
            <span class="ml-2 text-sm text-black/70">Select All</span>
        </label>
        <span class="text-sm text-black/60">5 selected</span>
    </div>
    <div class="flex items-center gap-2">
        <button class="px-3 py-1.5 text-sm font-medium text-black/70 hover:text-black border border-black/10 rounded-lg hover:bg-black/5 transition-colors">
            Publish
        </button>
        <button class="px-3 py-1.5 text-sm font-medium text-black/70 hover:text-black border border-black/10 rounded-lg hover:bg-black/5 transition-colors">
            Move to Trash
        </button>
    </div>
</div>

<!-- Articles Table -->
<div class="bg-white border border-black/10 rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-black/5 border-b border-black/10">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-black uppercase tracking-wider w-12">
                        <input type="checkbox" class="w-4 h-4 border-black/20 rounded text-black focus:ring-black/20">
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-black uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-black uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-black uppercase tracking-wider">Author</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-black uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-black uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-black uppercase tracking-wider">Views</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-black uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/10">
                <!-- Article Row 1 -->
                <tr class="hover:bg-black/5 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" class="w-4 h-4 border-black/20 rounded text-black focus:ring-black/20">
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-black/5 rounded-lg flex-shrink-0"></div>
                            <div>
                                <div class="text-sm font-medium text-black mb-0.5">Getting Started with Modern Web Development</div>
                                <div class="text-xs text-black/50">Updated 2 hours ago</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/5 text-black">
                            Technology
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-black/10 flex items-center justify-center text-xs font-medium text-black">JD</div>
                            <span class="text-sm text-black/70">John Doe</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/10 text-black">
                            Published
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-black/70">
                        Jan 15, 2024
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-1 text-sm text-black/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            1,234
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="More options">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Article Row 2 -->
                <tr class="hover:bg-black/5 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" class="w-4 h-4 border-black/20 rounded text-black focus:ring-black/20">
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-black/5 rounded-lg flex-shrink-0"></div>
                            <div>
                                <div class="text-sm font-medium text-black mb-0.5">Principles of Minimalist Design</div>
                                <div class="text-xs text-black/50">Updated 5 hours ago</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/5 text-black">
                            Design
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-black/10 flex items-center justify-center text-xs font-medium text-black">JS</div>
                            <span class="text-sm text-black/70">Jane Smith</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/10 text-black">
                            Published
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-black/70">
                        Jan 12, 2024
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-1 text-sm text-black/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            856
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="More options">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Article Row 3 -->
                <tr class="hover:bg-black/5 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" class="w-4 h-4 border-black/20 rounded text-black focus:ring-black/20">
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-black/5 rounded-lg flex-shrink-0"></div>
                            <div>
                                <div class="text-sm font-medium text-black mb-0.5">Building Scalable Systems</div>
                                <div class="text-xs text-black/50">Updated 1 day ago</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/5 text-black">
                            Business
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-black/10 flex items-center justify-center text-xs font-medium text-black">JD</div>
                            <span class="text-sm text-black/70">John Doe</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/5 text-black/60 border border-black/10">
                            Draft
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-black/70">
                        Jan 10, 2024
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-1 text-sm text-black/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            0
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="More options">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Article Row 4 -->
                <tr class="hover:bg-black/5 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" class="w-4 h-4 border-black/20 rounded text-black focus:ring-black/20">
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-black/5 rounded-lg flex-shrink-0"></div>
                            <div>
                                <div class="text-sm font-medium text-black mb-0.5">Advanced Database Optimization</div>
                                <div class="text-xs text-black/50">Updated 2 days ago</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/5 text-black">
                            Tutorial
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-black/10 flex items-center justify-center text-xs font-medium text-black">MB</div>
                            <span class="text-sm text-black/70">Mike Brown</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/5 text-black/60 border border-black/10">
                            Draft
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-black/70">
                        Jan 8, 2024
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-1 text-sm text-black/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            0
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="More options">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Article Row 5 -->
                <tr class="hover:bg-black/5 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" class="w-4 h-4 border-black/20 rounded text-black focus:ring-black/20">
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-black/5 rounded-lg flex-shrink-0"></div>
                            <div>
                                <div class="text-sm font-medium text-black mb-0.5">Understanding API Architecture</div>
                                <div class="text-xs text-black/50">Updated 3 days ago</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/5 text-black">
                            Technology
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-black/10 flex items-center justify-center text-xs font-medium text-black">JD</div>
                            <span class="text-sm text-black/70">John Doe</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-black/10 text-black">
                            Published
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-black/70">
                        Jan 5, 2024
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-1 text-sm text-black/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            642
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="#" class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" title="More options">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-black/10 flex items-center justify-between">
        <div class="text-sm text-black/60">
            Showing <span class="font-medium text-black">1</span> to <span class="font-medium text-black">5</span> of <span class="font-medium text-black">1,234</span> articles
        </div>
        <div class="flex items-center gap-2">
            <button class="px-3 py-1.5 text-sm font-medium text-black/70 hover:text-black border border-black/10 rounded-lg hover:bg-black/5 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                Previous
            </button>
            <button class="px-3 py-1.5 text-sm font-medium bg-black text-white rounded-lg hover:bg-black/90 transition-colors">1</button>
            <button class="px-3 py-1.5 text-sm font-medium text-black/70 hover:text-black border border-black/10 rounded-lg hover:bg-black/5 transition-colors">2</button>
            <button class="px-3 py-1.5 text-sm font-medium text-black/70 hover:text-black border border-black/10 rounded-lg hover:bg-black/5 transition-colors">3</button>
            <span class="px-2 text-sm text-black/40">...</span>
            <button class="px-3 py-1.5 text-sm font-medium text-black/70 hover:text-black border border-black/10 rounded-lg hover:bg-black/5 transition-colors">247</button>
            <button class="px-3 py-1.5 text-sm font-medium text-black/70 hover:text-black border border-black/10 rounded-lg hover:bg-black/5 transition-colors">
                Next
            </button>
        </div>
    </div>
</div>
@endsection
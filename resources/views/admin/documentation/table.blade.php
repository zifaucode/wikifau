@extends('layout-admin.app')

@section('title', 'Tables Documentation')
@section('page-title', 'Tables')

@section('content')
<!-- Back Button -->
<div class="mb-6">
    <a href="/admin/documentation" class="inline-flex items-center gap-2 px-4 py-2.5 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        <span>Back to Documentation</span>
    </a>
</div>

<div class="mb-8">
    <h2 class="text-2xl font-bold text-black mb-2">Tables</h2>
    <p class="text-black/60">Data tables and list patterns for displaying structured information.</p>
</div>

<!-- Basic Table -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Basic Table</h3>
    <p class="text-sm text-black/60 mb-4">Simple table with headers and rows.</p>

    <div class="mb-4 overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-black/10">
                    <th class="text-left py-3 px-4 text-sm font-semibold text-black">Name</th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-black">Email</th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-black">Role</th>
                    <th class="text-right py-3 px-4 text-sm font-semibold text-black">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-black/10 hover:bg-black/5 transition-colors">
                    <td class="py-3 px-4 text-sm text-black">John Doe</td>
                    <td class="py-3 px-4 text-sm text-black/60">john@example.com</td>
                    <td class="py-3 px-4 text-sm text-black/60">Admin</td>
                    <td class="py-3 px-4 text-sm text-right">
                        <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" aria-label="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr class="border-b border-black/10 hover:bg-black/5 transition-colors">
                    <td class="py-3 px-4 text-sm text-black">Jane Smith</td>
                    <td class="py-3 px-4 text-sm text-black/60">jane@example.com</td>
                    <td class="py-3 px-4 text-sm text-black/60">Editor</td>
                    <td class="py-3 px-4 text-sm text-right">
                        <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" aria-label="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;table class="w-full"&gt;
    &lt;thead&gt;
        &lt;tr class="border-b border-black/10"&gt;
            &lt;th class="text-left py-3 px-4 text-sm font-semibold text-black"&gt;Name&lt;/th&gt;
            &lt;th class="text-left py-3 px-4 text-sm font-semibold text-black"&gt;Email&lt;/th&gt;
            &lt;th class="text-right py-3 px-4 text-sm font-semibold text-black"&gt;Actions&lt;/th&gt;
        &lt;/tr&gt;
    &lt;/thead&gt;
    &lt;tbody&gt;
        &lt;tr class="border-b border-black/10 hover:bg-black/5 transition-colors"&gt;
            &lt;td class="py-3 px-4 text-sm text-black"&gt;John Doe&lt;/td&gt;
            &lt;td class="py-3 px-4 text-sm text-black/60"&gt;john@example.com&lt;/td&gt;
            &lt;td class="py-3 px-4 text-sm text-right"&gt;
                &lt;button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors"&gt;
                    &lt;!-- Icon --&gt;
                &lt;/button&gt;
            &lt;/td&gt;
        &lt;/tr&gt;
    &lt;/tbody&gt;
&lt;/table&gt;</code></pre>
    </div>
</div>

<!-- Table with Status Badges -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Table with Status Badges</h3>
    <p class="text-sm text-black/60 mb-4">Table with status indicators using badges.</p>

    <div class="mb-4 overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-black/10">
                    <th class="text-left py-3 px-4 text-sm font-semibold text-black">Title</th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-black">Status</th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-black">Date</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-black/10 hover:bg-black/5 transition-colors">
                    <td class="py-3 px-4 text-sm text-black">Getting Started with Web Development</td>
                    <td class="py-3 px-4 text-sm">
                        <span class="inline-block px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Published</span>
                    </td>
                    <td class="py-3 px-4 text-sm text-black/60">Jan 15, 2024</td>
                </tr>
                <tr class="border-b border-black/10 hover:bg-black/5 transition-colors">
                    <td class="py-3 px-4 text-sm text-black">Design Principles</td>
                    <td class="py-3 px-4 text-sm">
                        <span class="inline-block px-2.5 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Draft</span>
                    </td>
                    <td class="py-3 px-4 text-sm text-black/60">Jan 12, 2024</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;td class="py-3 px-4 text-sm"&gt;
    &lt;span class="inline-block px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full"&gt;Published&lt;/span&gt;
&lt;/td&gt;</code></pre>
    </div>
</div>

<!-- Table with Checkbox -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Table with Checkbox</h3>
    <p class="text-sm text-black/60 mb-4">Table with selection checkboxes for bulk actions.</p>

    <div class="mb-4 overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-black/10">
                    <th class="text-left py-3 px-4 w-12">
                        <input type="checkbox" class="w-4 h-4 border border-black/20 rounded focus:ring-2 focus:ring-black/20 text-black">
                    </th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-black">Title</th>
                    <th class="text-left py-3 px-4 text-sm font-semibold text-black">Category</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-black/10 hover:bg-black/5 transition-colors">
                    <td class="py-3 px-4">
                        <input type="checkbox" class="w-4 h-4 border border-black/20 rounded focus:ring-2 focus:ring-black/20 text-black">
                    </td>
                    <td class="py-3 px-4 text-sm text-black">Article Title</td>
                    <td class="py-3 px-4 text-sm text-black/60">Technology</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;th class="text-left py-3 px-4 w-12"&gt;
    &lt;input type="checkbox" class="w-4 h-4 border border-black/20 rounded focus:ring-2 focus:ring-black/20 text-black"&gt;
&lt;/th&gt;</code></pre>
    </div>
</div>

<!-- List View -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">List View</h3>
    <p class="text-sm text-black/60 mb-4">Alternative list-style layout for data display.</p>

    <div class="mb-4">
        <div class="space-y-4">
            <div class="flex items-start gap-4 pb-4 border-b border-black/10 last:border-0 last:pb-0">
                <div class="w-16 h-16 bg-black/5 rounded-lg flex-shrink-0"></div>
                <div class="flex-1 min-w-0">
                    <h4 class="text-sm font-semibold text-black mb-1 line-clamp-1">Article Title</h4>
                    <p class="text-xs text-black/60 mb-2">Published on Jan 15, 2024</p>
                    <div class="flex items-center gap-3 text-xs text-black/50">
                        <span>1.2K views</span>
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
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="flex items-start gap-4 pb-4 border-b border-black/10 last:border-0 last:pb-0"&gt;
    &lt;div class="w-16 h-16 bg-black/5 rounded-lg flex-shrink-0"&gt;&lt;/div&gt;
    &lt;div class="flex-1 min-w-0"&gt;
        &lt;h4 class="text-sm font-semibold text-black mb-1 line-clamp-1"&gt;Article Title&lt;/h4&gt;
        &lt;p class="text-xs text-black/60 mb-2"&gt;Published on Jan 15, 2024&lt;/p&gt;
        &lt;div class="flex items-center gap-3 text-xs text-black/50"&gt;
            &lt;span&gt;1.2K views&lt;/span&gt;
            &lt;span&gt;•&lt;/span&gt;
            &lt;span&gt;Technology&lt;/span&gt;
        &lt;/div&gt;
    &lt;/div&gt;
    &lt;button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors"&gt;
        &lt;!-- Icon --&gt;
    &lt;/button&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Empty State -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Empty State</h3>
    <p class="text-sm text-black/60 mb-4">Display when table has no data.</p>

    <div class="mb-4">
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-black/20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <h3 class="text-lg font-semibold text-black mb-2">No data found</h3>
            <p class="text-sm text-black/60 mb-4">Get started by creating a new item.</p>
            <button class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Create New</span>
            </button>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="text-center py-12"&gt;
    &lt;svg class="w-16 h-16 text-black/20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;!-- Icon path --&gt;
    &lt;/svg&gt;
    &lt;h3 class="text-lg font-semibold text-black mb-2"&gt;No data found&lt;/h3&gt;
    &lt;p class="text-sm text-black/60 mb-4"&gt;Get started by creating a new item.&lt;/p&gt;
    &lt;button class="..."&gt;Create New&lt;/button&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>
@endsection
@extends('layout-admin.app')

@section('title', 'Documentation')
@section('page-title', 'Documentation')

@section('content')
<!-- Back Button -->
<div class="mb-6">
    <a href="/admin/dashboard" class="inline-flex items-center gap-2 px-4 py-2.5 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        <span>Back to Dashboard</span>
    </a>
</div>

<div class="mb-8">
    <h2 class="text-2xl font-bold text-black mb-2">Template Admin Documentation</h2>
    <p class="text-black/60">Comprehensive guide to all UI components and patterns used in the admin template.</p>
</div>

<!-- Documentation Navigation -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    <a href="/admin/documentation/layouts" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Layouts</h3>
                <p class="text-sm text-black/60">Page structure and layout patterns</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/buttons" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Buttons</h3>
                <p class="text-sm text-black/60">Button styles and variants</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/cards" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Cards</h3>
                <p class="text-sm text-black/60">Card components and containers</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/forms" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Forms</h3>
                <p class="text-sm text-black/60">Form inputs and controls</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/tables" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Tables</h3>
                <p class="text-sm text-black/60">Data tables and lists</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/alerts" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Alerts</h3>
                <p class="text-sm text-black/60">Alert and notification messages</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/toast" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Toast</h3>
                <p class="text-sm text-black/60">Toast notifications</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/icons" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Icons</h3>
                <p class="text-sm text-black/60">Icon usage and examples</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/timeline" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Timeline</h3>
                <p class="text-sm text-black/60">Timeline components</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/text-editor" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Text Editor</h3>
                <p class="text-sm text-black/60">WYSIWYG editor integration</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/form-advance" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Advanced Forms</h3>
                <p class="text-sm text-black/60">File uploads and form groups</p>
            </div>
        </div>
    </a>

    <a href="/admin/documentation/ribbon" class="group bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-black mb-1">Ribbon</h3>
                <p class="text-sm text-black/60">Badges, labels, and tags</p>
            </div>
        </div>
    </a>
</div>

<!-- Quick Start -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Quick Start</h3>
    <p class="text-sm text-black/60 mb-4">
        All components in this template use Tailwind CSS with a consistent design system. The color scheme is based on black and white with opacity variations for subtle effects.
    </p>
    <div class="bg-black/5 rounded-lg p-4">
        <code class="text-sm text-black">
            @@extends('layout-admin.app')<br>
            @@section('title', 'Page Title')<br>
            @@section('content')<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&lt;!-- Your content here --&gt;<br>
            @@endsection
        </code>
    </div>
</div>
@endsection
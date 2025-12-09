@extends('layout-admin.app')

@section('title', 'Toast Documentation')
@section('page-title', 'Toast')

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
    <h2 class="text-2xl font-bold text-black mb-2">Toast Notifications</h2>
    <p class="text-black/60">Toast notification patterns for temporary user feedback.</p>
</div>

<!-- Toast Container -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Toast Container</h3>
    <p class="text-sm text-black/60 mb-4">Toast notifications typically appear in the top-right corner of the screen.</p>

    <div class="mb-4">
        <div class="fixed top-4 right-4 z-50 space-y-3 max-w-sm">
            <div class="bg-white border border-black/10 rounded-lg shadow-lg p-4 flex items-start gap-3 animate-slide-in">
                <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="flex-1">
                    <p class="text-sm font-medium text-black">Success!</p>
                    <p class="text-xs text-black/60 mt-0.5">Your changes have been saved.</p>
                </div>
                <button class="text-black/40 hover:text-black transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="fixed top-4 right-4 z-50 space-y-3 max-w-sm"&gt;
    &lt;div class="bg-white border border-black/10 rounded-lg shadow-lg p-4 flex items-start gap-3"&gt;
        &lt;svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
            &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /&gt;
        &lt;/svg&gt;
        &lt;div class="flex-1"&gt;
            &lt;p class="text-sm font-medium text-black"&gt;Success!&lt;/p&gt;
            &lt;p class="text-xs text-black/60 mt-0.5"&gt;Your changes have been saved.&lt;/p&gt;
        &lt;/div&gt;
        &lt;button class="text-black/40 hover:text-black transition-colors"&gt;
            &lt;svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
                &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /&gt;
            &lt;/svg&gt;
        &lt;/button&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Toast Variants -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Toast Variants</h3>
    <p class="text-sm text-black/60 mb-4">Different toast styles for different message types.</p>

    <div class="mb-4 space-y-3">
        <!-- Success Toast -->
        <div class="bg-white border border-green-200 rounded-lg shadow-lg p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1">
                <p class="text-sm font-medium text-green-800">Success</p>
                <p class="text-xs text-green-700 mt-0.5">Operation completed successfully.</p>
            </div>
        </div>

        <!-- Error Toast -->
        <div class="bg-white border border-red-200 rounded-lg shadow-lg p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1">
                <p class="text-sm font-medium text-red-800">Error</p>
                <p class="text-xs text-red-700 mt-0.5">Something went wrong.</p>
            </div>
        </div>

        <!-- Warning Toast -->
        <div class="bg-white border border-yellow-200 rounded-lg shadow-lg p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div class="flex-1">
                <p class="text-sm font-medium text-yellow-800">Warning</p>
                <p class="text-xs text-yellow-700 mt-0.5">Please review your action.</p>
            </div>
        </div>

        <!-- Info Toast -->
        <div class="bg-white border border-blue-200 rounded-lg shadow-lg p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1">
                <p class="text-sm font-medium text-blue-800">Info</p>
                <p class="text-xs text-blue-700 mt-0.5">Here's some useful information.</p>
            </div>
        </div>
    </div>
</div>

<!-- Simple Toast -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Simple Toast</h3>
    <p class="text-sm text-black/60 mb-4">Minimal toast without icon.</p>

    <div class="mb-4">
        <div class="bg-white border border-black/10 rounded-lg shadow-lg p-4">
            <p class="text-sm text-black">Simple toast message</p>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-white border border-black/10 rounded-lg shadow-lg p-4"&gt;
    &lt;p class="text-sm text-black"&gt;Simple toast message&lt;/p&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>
@endsection
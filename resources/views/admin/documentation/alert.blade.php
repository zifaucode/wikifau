@extends('layout-admin.app')

@section('title', 'Alerts Documentation')
@section('page-title', 'Alerts')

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
    <h2 class="text-2xl font-bold text-black mb-2">Alerts</h2>
    <p class="text-black/60">Alert and notification messages for user feedback.</p>
</div>

<!-- Success Alert -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Success Alert</h3>
    <p class="text-sm text-black/60 mb-4">Alert for successful operations.</p>

    <div class="mb-4">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-green-800 mb-1">Success!</h4>
                <p class="text-sm text-green-700">Your changes have been saved successfully.</p>
            </div>
            <button class="text-green-600 hover:text-green-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-start gap-3"&gt;
    &lt;svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /&gt;
    &lt;/svg&gt;
    &lt;div class="flex-1"&gt;
        &lt;h4 class="text-sm font-semibold text-green-800 mb-1"&gt;Success!&lt;/h4&gt;
        &lt;p class="text-sm text-green-700"&gt;Your changes have been saved successfully.&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Error Alert -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Error Alert</h3>
    <p class="text-sm text-black/60 mb-4">Alert for errors and failures.</p>

    <div class="mb-4">
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-red-800 mb-1">Error</h4>
                <p class="text-sm text-red-700">Something went wrong. Please try again.</p>
            </div>
            <button class="text-red-600 hover:text-red-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-start gap-3"&gt;
    &lt;svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /&gt;
    &lt;/svg&gt;
    &lt;div class="flex-1"&gt;
        &lt;h4 class="text-sm font-semibold text-red-800 mb-1"&gt;Error&lt;/h4&gt;
        &lt;p class="text-sm text-red-700"&gt;Something went wrong.&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Warning Alert -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Warning Alert</h3>
    <p class="text-sm text-black/60 mb-4">Alert for warnings and cautions.</p>

    <div class="mb-4">
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-yellow-800 mb-1">Warning</h4>
                <p class="text-sm text-yellow-700">Please review your changes before proceeding.</p>
            </div>
            <button class="text-yellow-600 hover:text-yellow-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 flex items-start gap-3"&gt;
    &lt;svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /&gt;
    &lt;/svg&gt;
    &lt;div class="flex-1"&gt;
        &lt;h4 class="text-sm font-semibold text-yellow-800 mb-1"&gt;Warning&lt;/h4&gt;
        &lt;p class="text-sm text-yellow-700"&gt;Please review your changes.&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Info Alert -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Info Alert</h3>
    <p class="text-sm text-black/60 mb-4">Alert for informational messages.</p>

    <div class="mb-4">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-blue-800 mb-1">Information</h4>
                <p class="text-sm text-blue-700">This is an informational message for your reference.</p>
            </div>
            <button class="text-blue-600 hover:text-blue-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex items-start gap-3"&gt;
    &lt;svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /&gt;
    &lt;/svg&gt;
    &lt;div class="flex-1"&gt;
        &lt;h4 class="text-sm font-semibold text-blue-800 mb-1"&gt;Information&lt;/h4&gt;
        &lt;p class="text-sm text-blue-700"&gt;This is an informational message.&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Simple Alert -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Simple Alert</h3>
    <p class="text-sm text-black/60 mb-4">Simplified alert without icon or close button.</p>

    <div class="mb-4">
        <div class="bg-black/5 border border-black/10 rounded-lg p-4">
            <p class="text-sm text-black">This is a simple alert message without additional styling.</p>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-black/5 border border-black/10 rounded-lg p-4"&gt;
    &lt;p class="text-sm text-black"&gt;This is a simple alert message.&lt;/p&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>
@endsection
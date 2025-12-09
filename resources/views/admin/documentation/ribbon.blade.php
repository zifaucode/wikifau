@extends('layout-admin.app')

@section('title', 'Ribbon Documentation')
@section('page-title', 'Ribbon')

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
    <h2 class="text-2xl font-bold text-black mb-2">Ribbon</h2>
    <p class="text-black/60">Ribbon components for displaying badges, labels, and promotional elements.</p>
</div>

<!-- Basic Ribbon -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Basic Ribbon</h3>
    <p class="text-sm text-black/60 mb-4">Simple ribbon badge for labels and tags.</p>

    <div class="mb-4 flex flex-wrap gap-4">
        <span class="inline-block px-3 py-1.5 text-xs font-medium bg-black text-white rounded-full">New</span>
        <span class="inline-block px-3 py-1.5 text-xs font-medium bg-black/10 text-black rounded-full border border-black/10">Featured</span>
        <span class="inline-block px-3 py-1.5 text-xs font-medium bg-green-100 text-green-800 rounded-full">Published</span>
        <span class="inline-block px-3 py-1.5 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Draft</span>
        <span class="inline-block px-3 py-1.5 text-xs font-medium bg-red-100 text-red-800 rounded-full">Archived</span>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- Basic Ribbon --&gt;
&lt;span class="inline-block px-3 py-1.5 text-xs font-medium bg-black text-white rounded-full"&gt;New&lt;/span&gt;

&lt;!-- With Border --&gt;
&lt;span class="inline-block px-3 py-1.5 text-xs font-medium bg-black/10 text-black rounded-full border border-black/10"&gt;Featured&lt;/span&gt;

&lt;!-- Colored Ribbons --&gt;
&lt;span class="inline-block px-3 py-1.5 text-xs font-medium bg-green-100 text-green-800 rounded-full"&gt;Published&lt;/span&gt;
&lt;span class="inline-block px-3 py-1.5 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full"&gt;Draft&lt;/span&gt;
&lt;span class="inline-block px-3 py-1.5 text-xs font-medium bg-red-100 text-red-800 rounded-full"&gt;Archived&lt;/span&gt;</code></pre>
    </div>
</div>

<!-- Ribbon with Icon -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Ribbon with Icon</h3>
    <p class="text-sm text-black/60 mb-4">Ribbon badges with icons for better visual communication.</p>

    <div class="mb-4 flex flex-wrap gap-4">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium bg-black text-white rounded-full">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            New
        </span>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium bg-green-100 text-green-800 rounded-full">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Verified
        </span>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Pending
        </span>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium bg-black text-white rounded-full"&gt;
    &lt;svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /&gt;
    &lt;/svg&gt;
    New
&lt;/span&gt;</code></pre>
    </div>
</div>

<!-- Corner Ribbon -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Corner Ribbon</h3>
    <p class="text-sm text-black/60 mb-4">Ribbon positioned at the corner of a card or container.</p>

    <div class="mb-4">
        <div class="relative bg-white border border-black/10 rounded-lg p-6 max-w-sm">
            <div class="absolute -top-2 -right-2 bg-black text-white px-3 py-1 text-xs font-medium rounded">
                New
            </div>
            <h4 class="text-lg font-semibold text-black mb-2">Card Title</h4>
            <p class="text-sm text-black/60">Card content with corner ribbon badge.</p>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4 mb-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="relative bg-white border border-black/10 rounded-lg p-6"&gt;
    &lt;div class="absolute -top-2 -right-2 bg-black text-white px-3 py-1 text-xs font-medium rounded"&gt;
        New
    &lt;/div&gt;
    &lt;h4 class="text-lg font-semibold text-black mb-2"&gt;Card Title&lt;/h4&gt;
    &lt;p class="text-sm text-black/60"&gt;Card content&lt;/p&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Top Ribbon -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Top Ribbon</h3>
    <p class="text-sm text-black/60 mb-4">Ribbon positioned at the top edge of a container.</p>

    <div class="mb-4">
        <div class="relative bg-white border border-black/10 rounded-lg overflow-hidden max-w-sm">
            <div class="absolute top-0 left-0 right-0 bg-black text-white text-center py-1.5 text-xs font-medium">
                Featured
            </div>
            <div class="p-6 pt-8">
                <h4 class="text-lg font-semibold text-black mb-2">Card Title</h4>
                <p class="text-sm text-black/60">Card content with top ribbon banner.</p>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="relative bg-white border border-black/10 rounded-lg overflow-hidden"&gt;
    &lt;div class="absolute top-0 left-0 right-0 bg-black text-white text-center py-1.5 text-xs font-medium"&gt;
        Featured
    &lt;/div&gt;
    &lt;div class="p-6 pt-8"&gt;
        &lt;h4 class="text-lg font-semibold text-black mb-2"&gt;Card Title&lt;/h4&gt;
        &lt;p class="text-sm text-black/60"&gt;Card content&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Status Ribbons -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Status Ribbons</h3>
    <p class="text-sm text-black/60 mb-4">Ribbons for displaying status information.</p>

    <div class="mb-4 space-y-4">
        <div class="flex items-center gap-4">
            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Published</span>
            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Draft</span>
            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Archived</span>
            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">Pending</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">Inactive</span>
            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-purple-100 text-purple-800 rounded-full">Featured</span>
            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-indigo-100 text-indigo-800 rounded-full">Premium</span>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- Status Ribbons --&gt;
&lt;span class="inline-block px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full"&gt;Published&lt;/span&gt;
&lt;span class="inline-block px-2.5 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full"&gt;Draft&lt;/span&gt;
&lt;span class="inline-block px-2.5 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full"&gt;Archived&lt;/span&gt;
&lt;span class="inline-block px-2.5 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full"&gt;Pending&lt;/span&gt;</code></pre>
    </div>
</div>

<!-- Number Ribbon -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Number Ribbon</h3>
    <p class="text-sm text-black/60 mb-4">Ribbon displaying numbers or counts.</p>

    <div class="mb-4 flex flex-wrap gap-4">
        <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-medium bg-black text-white rounded-full">5</span>
        <span class="inline-flex items-center justify-center w-8 h-8 text-xs font-medium bg-red-500 text-white rounded-full">12</span>
        <span class="inline-flex items-center justify-center min-w-[24px] h-6 px-2 text-xs font-medium bg-black text-white rounded-full">99+</span>
        <span class="inline-flex items-center justify-center min-w-[24px] h-6 px-2 text-xs font-medium bg-red-500 text-white rounded-full">New</span>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- Circular Number Badge --&gt;
&lt;span class="inline-flex items-center justify-center w-6 h-6 text-xs font-medium bg-black text-white rounded-full"&gt;5&lt;/span&gt;

&lt;!-- Larger Badge --&gt;
&lt;span class="inline-flex items-center justify-center w-8 h-8 text-xs font-medium bg-red-500 text-white rounded-full"&gt;12&lt;/span&gt;

&lt;!-- Text Badge --&gt;
&lt;span class="inline-flex items-center justify-center min-w-[24px] h-6 px-2 text-xs font-medium bg-black text-white rounded-full"&gt;99+&lt;/span&gt;</code></pre>
    </div>
</div>

<!-- Ribbon on Card -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Ribbon on Card</h3>
    <p class="text-sm text-black/60 mb-4">Ribbon integrated with card components.</p>

    <div class="mb-4">
        <div class="relative bg-white border border-black/10 rounded-lg overflow-hidden max-w-sm">
            <div class="absolute top-4 right-4">
                <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm border border-black/10">Technology</span>
            </div>
            <div class="aspect-[4/3] bg-black/5"></div>
            <div class="p-5">
                <h4 class="text-lg font-semibold text-black mb-2">Article Title</h4>
                <p class="text-sm text-black/60 mb-4">Article description goes here.</p>
                <div class="flex items-center gap-3">
                    <span class="inline-block px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Published</span>
                    <span class="text-xs text-black/50">Jan 15, 2024</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="relative bg-white border border-black/10 rounded-lg overflow-hidden"&gt;
    &lt;div class="absolute top-4 right-4"&gt;
        &lt;span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm border border-black/10"&gt;Technology&lt;/span&gt;
    &lt;/div&gt;
    &lt;div class="aspect-[4/3] bg-black/5"&gt;&lt;/div&gt;
    &lt;div class="p-5"&gt;
        &lt;h4 class="text-lg font-semibold text-black mb-2"&gt;Article Title&lt;/h4&gt;
        &lt;p class="text-sm text-black/60 mb-4"&gt;Article description&lt;/p&gt;
        &lt;div class="flex items-center gap-3"&gt;
            &lt;span class="inline-block px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full"&gt;Published&lt;/span&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Dismissible Ribbon -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Dismissible Ribbon</h3>
    <p class="text-sm text-black/60 mb-4">Ribbon that can be closed or dismissed.</p>

    <div class="mb-4">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm text-blue-800">This is a dismissible ribbon message.</p>
            </div>
            <button class="text-blue-600 hover:text-blue-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex items-center justify-between"&gt;
    &lt;div class="flex items-center gap-3"&gt;
        &lt;svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
            &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /&gt;
        &lt;/svg&gt;
        &lt;p class="text-sm text-blue-800"&gt;This is a dismissible ribbon message.&lt;/p&gt;
    &lt;/div&gt;
    &lt;button class="text-blue-600 hover:text-blue-800 transition-colors"&gt;
        &lt;svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
            &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /&gt;
        &lt;/svg&gt;
    &lt;/button&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Ribbon Sizes -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Ribbon Sizes</h3>
    <p class="text-sm text-black/60 mb-4">Different sizes for various contexts.</p>

    <div class="mb-4 flex flex-wrap items-center gap-4">
        <span class="inline-block px-2 py-0.5 text-xs font-medium bg-black text-white rounded">Small</span>
        <span class="inline-block px-3 py-1.5 text-xs font-medium bg-black text-white rounded-full">Default</span>
        <span class="inline-block px-4 py-2 text-sm font-medium bg-black text-white rounded-full">Large</span>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- Small --&gt;
&lt;span class="inline-block px-2 py-0.5 text-xs font-medium bg-black text-white rounded"&gt;Small&lt;/span&gt;

&lt;!-- Default --&gt;
&lt;span class="inline-block px-3 py-1.5 text-xs font-medium bg-black text-white rounded-full"&gt;Default&lt;/span&gt;

&lt;!-- Large --&gt;
&lt;span class="inline-block px-4 py-2 text-sm font-medium bg-black text-white rounded-full"&gt;Large&lt;/span&gt;</code></pre>
    </div>
</div>

<!-- Usage Guidelines -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Usage Guidelines</h3>
    <div class="space-y-3">
        <div>
            <p class="text-sm font-medium text-black mb-1">1. Color Coding</p>
            <p class="text-sm text-black/60">Use consistent colors for status indicators (green for success, yellow for warning, red for error).</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">2. Size Consistency</p>
            <p class="text-sm text-black/60">Maintain consistent ribbon sizes throughout the application for better visual hierarchy.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">3. Positioning</p>
            <p class="text-sm text-black/60">Place ribbons where they don't obstruct important content but are still visible.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">4. Accessibility</p>
            <p class="text-sm text-black/60">Ensure sufficient color contrast and consider adding text labels for screen readers.</p>
        </div>
    </div>
</div>
@endsection
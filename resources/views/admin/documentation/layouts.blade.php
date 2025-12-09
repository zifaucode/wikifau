@extends('layout-admin.app')

@section('title', 'Layouts Documentation')
@section('page-title', 'Layouts')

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
    <h2 class="text-2xl font-bold text-black mb-2">Layouts</h2>
    <p class="text-black/60">Page structure and layout patterns used in the admin template.</p>
</div>

<!-- Basic Layout Structure -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Basic Layout Structure</h3>
    <p class="text-sm text-black/60 mb-4">
        All admin pages extend the <code class="bg-black/5 px-2 py-1 rounded text-sm">layout-admin.app</code> layout which includes sidebar, header, and footer.
    </p>
    <div class="bg-black/5 rounded-lg p-4 mb-4">
        <pre class="text-sm text-black overflow-x-auto"><code>@@extends('layout-admin.app')

@@section('title', 'Page Title')
@@section('page-title', 'Page Title')

@@section('content')
    &lt;!-- Your page content here --&gt;
@@endsection</code></pre>
    </div>
</div>

<!-- Page Header Pattern -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Page Header Pattern</h3>
    <p class="text-sm text-black/60 mb-4">Standard header section with title and description.</p>

    <div class="mb-4">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-black mb-2">Page Title</h2>
            <p class="text-black/60">Page description goes here</p>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="mb-8"&gt;
    &lt;h2 class="text-2xl font-bold text-black mb-2"&gt;Page Title&lt;/h2&gt;
    &lt;p class="text-black/60"&gt;Page description goes here&lt;/p&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Header with Actions -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Header with Actions</h3>
    <p class="text-sm text-black/60 mb-4">Header section with title and action button.</p>

    <div class="mb-4">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-black mb-1">Page Title</h2>
                <p class="text-sm text-black/60">Page description</p>
            </div>
            <a href="#" class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>New Item</span>
            </a>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"&gt;
    &lt;div&gt;
        &lt;h2 class="text-2xl font-bold text-black mb-1"&gt;Page Title&lt;/h2&gt;
        &lt;p class="text-sm text-black/60"&gt;Page description&lt;/p&gt;
    &lt;/div&gt;
    &lt;a href="#" class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors"&gt;
        &lt;svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
            &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /&gt;
        &lt;/svg&gt;
        &lt;span&gt;New Item&lt;/span&gt;
    &lt;/a&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Grid Layouts -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Grid Layouts</h3>
    <p class="text-sm text-black/60 mb-4">Responsive grid patterns for organizing content.</p>

    <div class="mb-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-4">
            <div class="bg-black/5 rounded-lg p-4 text-center text-sm text-black/60">1</div>
            <div class="bg-black/5 rounded-lg p-4 text-center text-sm text-black/60">2</div>
            <div class="bg-black/5 rounded-lg p-4 text-center text-sm text-black/60">3</div>
            <div class="bg-black/5 rounded-lg p-4 text-center text-sm text-black/60">4</div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- 4 Column Grid --&gt;
&lt;div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"&gt;
    &lt;div&gt;Content 1&lt;/div&gt;
    &lt;div&gt;Content 2&lt;/div&gt;
    &lt;div&gt;Content 3&lt;/div&gt;
    &lt;div&gt;Content 4&lt;/div&gt;
&lt;/div&gt;

&lt;!-- 3 Column Grid --&gt;
&lt;div class="grid grid-cols-1 lg:grid-cols-3 gap-6"&gt;
    &lt;div class="lg:col-span-2"&gt;Main Content&lt;/div&gt;
    &lt;div&gt;Sidebar&lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Spacing Guidelines -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Spacing Guidelines</h3>
    <div class="space-y-4">
        <div>
            <p class="text-sm font-medium text-black mb-2">Section Spacing:</p>
            <p class="text-sm text-black/60"><code class="bg-black/5 px-2 py-1 rounded">mb-8</code> - Standard spacing between major sections</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-2">Card Spacing:</p>
            <p class="text-sm text-black/60"><code class="bg-black/5 px-2 py-1 rounded">mb-6</code> - Spacing between cards or content blocks</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-2">Element Spacing:</p>
            <p class="text-sm text-black/60"><code class="bg-black/5 px-2 py-1 rounded">gap-4</code> or <code class="bg-black/5 px-2 py-1 rounded">gap-6</code> - Spacing between flex/grid items</p>
        </div>
    </div>
</div>
@endsection
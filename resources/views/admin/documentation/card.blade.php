@extends('layout-admin.app')

@section('title', 'Cards Documentation')
@section('page-title', 'Cards')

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
    <h2 class="text-2xl font-bold text-black mb-2">Cards</h2>
    <p class="text-black/60">Card components and container patterns used throughout the admin template.</p>
</div>

<!-- Basic Card -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Basic Card</h3>
    <p class="text-sm text-black/60 mb-4">Simple card with border and padding.</p>

    <div class="mb-4">
        <div class="bg-white border border-black/10 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-black mb-2">Card Title</h4>
            <p class="text-sm text-black/60">Card content goes here. This is a basic card structure.</p>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-white border border-black/10 rounded-lg p-6"&gt;
    &lt;h4 class="text-lg font-semibold text-black mb-2"&gt;Card Title&lt;/h4&gt;
    &lt;p class="text-sm text-black/60"&gt;Card content goes here.&lt;/p&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Card with Hover Effect -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Card with Hover Effect</h3>
    <p class="text-sm text-black/60 mb-4">Interactive card with hover state.</p>

    <div class="mb-4">
        <div class="bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg cursor-pointer">
            <h4 class="text-lg font-semibold text-black mb-2">Hoverable Card</h4>
            <p class="text-sm text-black/60">Hover over this card to see the effect.</p>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg"&gt;
    &lt;h4 class="text-lg font-semibold text-black mb-2"&gt;Hoverable Card&lt;/h4&gt;
    &lt;p class="text-sm text-black/60"&gt;Card content&lt;/p&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Card with Header -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Card with Header</h3>
    <p class="text-sm text-black/60 mb-4">Card with separated header section.</p>

    <div class="mb-4">
        <div class="bg-white border border-black/10 rounded-lg">
            <div class="p-6 border-b border-black/10">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-black">Card Header</h3>
                    <a href="#" class="text-sm font-medium text-black/70 hover:text-black transition-colors">View all</a>
                </div>
            </div>
            <div class="p-6">
                <p class="text-sm text-black/60">Card body content goes here.</p>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-white border border-black/10 rounded-lg"&gt;
    &lt;div class="p-6 border-b border-black/10"&gt;
        &lt;div class="flex items-center justify-between"&gt;
            &lt;h3 class="text-lg font-semibold text-black"&gt;Card Header&lt;/h3&gt;
            &lt;a href="#" class="text-sm font-medium text-black/70 hover:text-black transition-colors"&gt;View all&lt;/a&gt;
        &lt;/div&gt;
    &lt;/div&gt;
    &lt;div class="p-6"&gt;
        &lt;p class="text-sm text-black/60"&gt;Card body content&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Stats Card -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Stats Card</h3>
    <p class="text-sm text-black/60 mb-4">Card for displaying statistics or metrics.</p>

    <div class="mb-4">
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
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-white border border-black/10 rounded-lg p-6 hover:border-black/30 transition-all duration-300 hover:shadow-lg"&gt;
    &lt;div class="flex items-center justify-between mb-4"&gt;
        &lt;div class="p-3 bg-black/5 rounded-lg"&gt;
            &lt;svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
                &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /&gt;
            &lt;/svg&gt;
        &lt;/div&gt;
        &lt;span class="text-xs font-medium text-black/40 bg-black/5 px-2 py-1 rounded"&gt;+12%&lt;/span&gt;
    &lt;/div&gt;
    &lt;h3 class="text-3xl font-bold text-black mb-1"&gt;1,234&lt;/h3&gt;
    &lt;p class="text-sm text-black/60"&gt;Total Articles&lt;/p&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Action Card -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Action Card</h3>
    <p class="text-sm text-black/60 mb-4">Card with clickable action items.</p>

    <div class="mb-4">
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
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-white border border-black/10 rounded-lg"&gt;
    &lt;div class="p-6 border-b border-black/10"&gt;
        &lt;h3 class="text-lg font-semibold text-black"&gt;Quick Actions&lt;/h3&gt;
    &lt;/div&gt;
    &lt;div class="p-6 space-y-3"&gt;
        &lt;a href="#" class="flex items-center gap-3 p-3 border border-black/10 rounded-lg hover:border-black/30 hover:bg-black/5 transition-all duration-300 group"&gt;
            &lt;div class="p-2 bg-black/5 rounded-lg group-hover:bg-black group-hover:text-white transition-colors"&gt;
                &lt;svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
                    &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /&gt;
                &lt;/svg&gt;
            &lt;/div&gt;
            &lt;div class="flex-1"&gt;
                &lt;p class="text-sm font-medium text-black"&gt;New Article&lt;/p&gt;
                &lt;p class="text-xs text-black/60"&gt;Create a new article&lt;/p&gt;
            &lt;/div&gt;
            &lt;svg class="w-4 h-4 text-black/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
                &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /&gt;
            &lt;/svg&gt;
        &lt;/a&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>
@endsection
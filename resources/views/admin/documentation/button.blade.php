@extends('layout-admin.app')

@section('title', 'Buttons Documentation')
@section('page-title', 'Buttons')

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
    <h2 class="text-2xl font-bold text-black mb-2">Buttons</h2>
    <p class="text-black/60">Button styles and variants used throughout the admin template.</p>
</div>

<!-- Primary Button -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Primary Button</h3>
    <p class="text-sm text-black/60 mb-4">Main action button with black background.</p>

    <div class="mb-4 flex flex-wrap gap-4">
        <button class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
            Primary Button
        </button>
        <button class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>With Icon</span>
        </button>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;button class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors"&gt;
    Primary Button
&lt;/button&gt;

&lt;!-- With Icon --&gt;
&lt;button class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors"&gt;
    &lt;svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /&gt;
    &lt;/svg&gt;
    &lt;span&gt;With Icon&lt;/span&gt;
&lt;/button&gt;</code></pre>
    </div>
</div>

<!-- Secondary Button -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Secondary Button</h3>
    <p class="text-sm text-black/60 mb-4">Secondary action with border style.</p>

    <div class="mb-4 flex flex-wrap gap-4">
        <button class="inline-flex items-center gap-2 px-4 py-2.5 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
            Secondary Button
        </button>
        <button class="inline-flex items-center gap-2 px-4 py-2.5 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back</span>
        </button>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;button class="inline-flex items-center gap-2 px-4 py-2.5 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300"&gt;
    Secondary Button
&lt;/button&gt;</code></pre>
    </div>
</div>

<!-- Icon Only Button -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Icon Only Button</h3>
    <p class="text-sm text-black/60 mb-4">Buttons with only icons, commonly used for actions.</p>

    <div class="mb-4 flex flex-wrap gap-4">
        <button class="p-2 text-black/70 hover:text-black transition-colors" aria-label="Edit">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </button>
        <button class="p-1.5 text-black/50 hover:text-black hover:bg-black/5 rounded transition-colors" aria-label="More">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
            </svg>
        </button>
        <button class="p-2 border border-black/10 rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300" aria-label="Delete">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- Simple Icon Button --&gt;
&lt;button class="p-2 text-black/70 hover:text-black transition-colors" aria-label="Edit"&gt;
    &lt;svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /&gt;
    &lt;/svg&gt;
&lt;/button&gt;

&lt;!-- Icon Button with Border --&gt;
&lt;button class="p-2 border border-black/10 rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300" aria-label="Delete"&gt;
    &lt;svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /&gt;
    &lt;/svg&gt;
&lt;/button&gt;</code></pre>
    </div>
</div>

<!-- Button Sizes -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Button Sizes</h3>
    <p class="text-sm text-black/60 mb-4">Different button sizes for various contexts.</p>

    <div class="mb-4 flex flex-wrap items-center gap-4">
        <button class="px-3 py-1.5 text-sm bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
            Small
        </button>
        <button class="px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
            Default
        </button>
        <button class="px-6 py-3 text-lg bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
            Large
        </button>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- Small --&gt;
&lt;button class="px-3 py-1.5 text-sm bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors"&gt;
    Small
&lt;/button&gt;

&lt;!-- Default --&gt;
&lt;button class="px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors"&gt;
    Default
&lt;/button&gt;

&lt;!-- Large --&gt;
&lt;button class="px-6 py-3 text-lg bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors"&gt;
    Large
&lt;/button&gt;</code></pre>
    </div>
</div>

<!-- Disabled State -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Disabled State</h3>
    <p class="text-sm text-black/60 mb-4">Buttons in disabled state.</p>

    <div class="mb-4 flex flex-wrap gap-4">
        <button disabled class="px-4 py-2.5 bg-black/20 text-white font-medium rounded-lg cursor-not-allowed">
            Disabled Primary
        </button>
        <button disabled class="px-4 py-2.5 border border-black/10 bg-white text-black/40 font-medium rounded-lg cursor-not-allowed">
            Disabled Secondary
        </button>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;button disabled class="px-4 py-2.5 bg-black/20 text-white font-medium rounded-lg cursor-not-allowed"&gt;
    Disabled Primary
&lt;/button&gt;

&lt;button disabled class="px-4 py-2.5 border border-black/10 bg-white text-black/40 font-medium rounded-lg cursor-not-allowed"&gt;
    Disabled Secondary
&lt;/button&gt;</code></pre>
    </div>
</div>
@endsection
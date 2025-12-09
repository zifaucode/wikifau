@extends('layout-admin.app')

@section('title', 'Icons Documentation')
@section('page-title', 'Icons')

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
    <h2 class="text-2xl font-bold text-black mb-2">Icons</h2>
    <p class="text-black/60">Icon usage patterns and examples using Heroicons (SVG).</p>
</div>

<!-- Icon Sizes -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Icon Sizes</h3>
    <p class="text-sm text-black/60 mb-4">Different icon sizes for various contexts.</p>

    <div class="mb-4 flex items-center gap-6">
        <div class="flex items-center gap-2">
            <svg class="w-3 h-3 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span class="text-xs text-black/60">w-3 h-3</span>
        </div>
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span class="text-xs text-black/60">w-4 h-4</span>
        </div>
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span class="text-xs text-black/60">w-5 h-5</span>
        </div>
        <div class="flex items-center gap-2">
            <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span class="text-xs text-black/60">w-6 h-6</span>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;svg class="w-3 h-3 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
    &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /&gt;
&lt;/svg&gt;

&lt;svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
    &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /&gt;
&lt;/svg&gt;</code></pre>
    </div>
</div>

<!-- Common Icons -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Common Icons</h3>
    <p class="text-sm text-black/60 mb-4">Frequently used icons in the admin template.</p>

    <div class="mb-4 grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="text-center">
            <div class="p-3 bg-black/5 rounded-lg inline-block mb-2">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
            </div>
            <p class="text-xs text-black/60">Plus/Add</p>
        </div>
        <div class="text-center">
            <div class="p-3 bg-black/5 rounded-lg inline-block mb-2">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <p class="text-xs text-black/60">Edit</p>
        </div>
        <div class="text-center">
            <div class="p-3 bg-black/5 rounded-lg inline-block mb-2">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <p class="text-xs text-black/60">Delete</p>
        </div>
        <div class="text-center">
            <div class="p-3 bg-black/5 rounded-lg inline-block mb-2">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <p class="text-xs text-black/60">Search</p>
        </div>
        <div class="text-center">
            <div class="p-3 bg-black/5 rounded-lg inline-block mb-2">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </div>
            <p class="text-xs text-black/60">Menu</p>
        </div>
        <div class="text-center">
            <div class="p-3 bg-black/5 rounded-lg inline-block mb-2">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </div>
            <p class="text-xs text-black/60">View</p>
        </div>
        <div class="text-center">
            <div class="p-3 bg-black/5 rounded-lg inline-block mb-2">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-xs text-black/60">Check</p>
        </div>
        <div class="text-center">
            <div class="p-3 bg-black/5 rounded-lg inline-block mb-2">
                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
            <p class="text-xs text-black/60">Close</p>
        </div>
    </div>
</div>

<!-- Icon with Background -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Icon with Background</h3>
    <p class="text-sm text-black/60 mb-4">Icons with background containers for better visual hierarchy.</p>

    <div class="mb-4 flex flex-wrap gap-4">
        <div class="p-3 bg-black/5 rounded-lg">
            <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <div class="p-3 bg-black rounded-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- Light Background --&gt;
&lt;div class="p-3 bg-black/5 rounded-lg"&gt;
    &lt;svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;!-- Icon path --&gt;
    &lt;/svg&gt;
&lt;/div&gt;

&lt;!-- Dark Background --&gt;
&lt;div class="p-3 bg-black rounded-lg"&gt;
    &lt;svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
        &lt;!-- Icon path --&gt;
    &lt;/svg&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Icon Resources -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Icon Resources</h3>
    <div class="space-y-3">
        <div>
            <p class="text-sm font-medium text-black mb-1">Heroicons</p>
            <p class="text-sm text-black/60">This template uses Heroicons (outline style). Visit <a href="https://heroicons.com" target="_blank" class="text-black underline hover:text-black/70">heroicons.com</a> for the full icon library.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">Usage Pattern</p>
            <p class="text-sm text-black/60">Always use <code class="bg-black/5 px-2 py-1 rounded text-xs">fill="none"</code> and <code class="bg-black/5 px-2 py-1 rounded text-xs">stroke="currentColor"</code> for outline icons.</p>
        </div>
    </div>
</div>
@endsection
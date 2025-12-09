@extends('layout-admin.app')

@section('title', 'Forms Documentation')
@section('page-title', 'Forms')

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
    <h2 class="text-2xl font-bold text-black mb-2">Forms</h2>
    <p class="text-black/60">Form inputs, controls, and validation patterns used in the admin template.</p>
</div>

<!-- Text Input -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Text Input</h3>
    <p class="text-sm text-black/60 mb-4">Standard text input field.</p>

    <div class="mb-4 max-w-md">
        <label class="block text-sm font-medium text-black mb-2">Label</label>
        <input type="text" placeholder="Enter text..." class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;label class="block text-sm font-medium text-black mb-2"&gt;Label&lt;/label&gt;
&lt;input type="text" placeholder="Enter text..." class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"&gt;</code></pre>
    </div>
</div>

<!-- Input with Icon -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Input with Icon</h3>
    <p class="text-sm text-black/60 mb-4">Text input with leading icon (commonly used for search).</p>

    <div class="mb-4 max-w-md">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-black/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text" placeholder="Search..." class="w-full pl-10 pr-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="relative"&gt;
    &lt;div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"&gt;
        &lt;svg class="w-5 h-5 text-black/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
            &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /&gt;
        &lt;/svg&gt;
    &lt;/div&gt;
    &lt;input type="text" placeholder="Search..." class="w-full pl-10 pr-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Select Dropdown -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Select Dropdown</h3>
    <p class="text-sm text-black/60 mb-4">Dropdown select input.</p>

    <div class="mb-4 max-w-md">
        <label class="block text-sm font-medium text-black mb-2">Category</label>
        <select class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
            <option value="">Select category</option>
            <option value="technology">Technology</option>
            <option value="design">Design</option>
            <option value="business">Business</option>
        </select>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;label class="block text-sm font-medium text-black mb-2"&gt;Category&lt;/label&gt;
&lt;select class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white"&gt;
    &lt;option value=""&gt;Select category&lt;/option&gt;
    &lt;option value="technology"&gt;Technology&lt;/option&gt;
&lt;/select&gt;</code></pre>
    </div>
</div>

<!-- Textarea -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Textarea</h3>
    <p class="text-sm text-black/60 mb-4">Multi-line text input.</p>

    <div class="mb-4 max-w-md">
        <label class="block text-sm font-medium text-black mb-2">Description</label>
        <textarea rows="4" placeholder="Enter description..." class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm resize-none"></textarea>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;label class="block text-sm font-medium text-black mb-2"&gt;Description&lt;/label&gt;
&lt;textarea rows="4" placeholder="Enter description..." class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm resize-none"&gt;&lt;/textarea&gt;</code></pre>
    </div>
</div>

<!-- Checkbox -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Checkbox</h3>
    <p class="text-sm text-black/60 mb-4">Checkbox input for multiple selections.</p>

    <div class="mb-4 max-w-md space-y-3">
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" class="w-4 h-4 border border-black/20 rounded focus:ring-2 focus:ring-black/20 text-black">
            <span class="text-sm text-black">Option 1</span>
        </label>
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" checked class="w-4 h-4 border border-black/20 rounded focus:ring-2 focus:ring-black/20 text-black">
            <span class="text-sm text-black">Option 2 (checked)</span>
        </label>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;label class="flex items-center gap-3 cursor-pointer"&gt;
    &lt;input type="checkbox" class="w-4 h-4 border border-black/20 rounded focus:ring-2 focus:ring-black/20 text-black"&gt;
    &lt;span class="text-sm text-black"&gt;Option 1&lt;/span&gt;
&lt;/label&gt;</code></pre>
    </div>
</div>

<!-- Radio Buttons -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Radio Buttons</h3>
    <p class="text-sm text-black/60 mb-4">Radio input for single selection.</p>

    <div class="mb-4 max-w-md space-y-3">
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="radio" name="status" class="w-4 h-4 border border-black/20 focus:ring-2 focus:ring-black/20 text-black">
            <span class="text-sm text-black">Published</span>
        </label>
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="radio" name="status" checked class="w-4 h-4 border border-black/20 focus:ring-2 focus:ring-black/20 text-black">
            <span class="text-sm text-black">Draft</span>
        </label>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;label class="flex items-center gap-3 cursor-pointer"&gt;
    &lt;input type="radio" name="status" class="w-4 h-4 border border-black/20 focus:ring-2 focus:ring-black/20 text-black"&gt;
    &lt;span class="text-sm text-black"&gt;Published&lt;/span&gt;
&lt;/label&gt;</code></pre>
    </div>
</div>

<!-- Form Group -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Form Group</h3>
    <p class="text-sm text-black/60 mb-4">Complete form with multiple fields.</p>

    <div class="mb-4 max-w-2xl">
        <form class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-black mb-2">Title</label>
                <input type="text" placeholder="Enter title..." class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-black mb-2">Category</label>
                <select class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
                    <option value="">Select category</option>
                    <option value="technology">Technology</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-black mb-2">Content</label>
                <textarea rows="6" placeholder="Enter content..." class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm resize-none"></textarea>
            </div>
            <div class="flex items-center gap-4">
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
                    Save
                </button>
                <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
                    Cancel
                </button>
            </div>
        </form>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;form class="space-y-6"&gt;
    &lt;div&gt;
        &lt;label class="block text-sm font-medium text-black mb-2"&gt;Title&lt;/label&gt;
        &lt;input type="text" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"&gt;
    &lt;/div&gt;
    &lt;!-- More fields... --&gt;
    &lt;div class="flex items-center gap-4"&gt;
        &lt;button type="submit" class="..."&gt;Save&lt;/button&gt;
        &lt;button type="button" class="..."&gt;Cancel&lt;/button&gt;
    &lt;/div&gt;
&lt;/form&gt;</code></pre>
    </div>
</div>

<!-- Input States -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Input States</h3>
    <div class="mb-4 max-w-md space-y-4">
        <div>
            <label class="block text-sm font-medium text-black mb-2">Normal</label>
            <input type="text" placeholder="Normal state" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-black mb-2">Disabled</label>
            <input type="text" placeholder="Disabled" disabled class="w-full px-4 py-2.5 border border-black/10 rounded-lg bg-black/5 text-black/40 cursor-not-allowed text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-black mb-2">Error</label>
            <input type="text" placeholder="Error state" class="w-full px-4 py-2.5 border border-red-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-400 text-sm">
            <p class="mt-1 text-xs text-red-600">This field is required</p>
        </div>
    </div>
</div>
@endsection
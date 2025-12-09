@extends('layout-admin.app')

@section('title', 'Text Editor Documentation')
@section('page-title', 'Text Editor')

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
    <h2 class="text-2xl font-bold text-black mb-2">Text Editor</h2>
    <p class="text-black/60">WYSIWYG text editor integration patterns for rich text editing (TinyMCE, CKEditor, etc.).</p>
</div>

<!-- TinyMCE Integration -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">TinyMCE Integration</h3>
    <p class="text-sm text-black/60 mb-4">TinyMCE is a popular WYSIWYG editor. Here's how to integrate it.</p>

    <div class="mb-4">
        <label class="block text-sm font-medium text-black mb-2">Article Content</label>
        <textarea id="tinymce-editor" rows="10" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm resize-none">
            <p>This is a sample content for TinyMCE editor. You can format text, add links, images, and more.</p>
        </textarea>
    </div>

    <div class="bg-black/5 rounded-lg p-4 mb-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- Include TinyMCE from CDN --&gt;
&lt;script src="https://cdn.tiny.cloud/1/YOUR_API_KEY/tinymce/6/tinymce.min.js"&gt;&lt;/script&gt;

&lt;textarea id="tinymce-editor" rows="10" class="w-full px-4 py-2.5 border border-black/10 rounded-lg"&gt;
    &lt;p&gt;Your content here&lt;/p&gt;
&lt;/textarea&gt;

&lt;script&gt;
    tinymce.init({
        selector: '#tinymce-editor',
        height: 400,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | ' +
            'bold italic forecolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'removeformat | help',
        content_style: 'body { font-family: Inter, sans-serif; font-size: 14px; }'
    });
&lt;/script&gt;</code></pre>
    </div>
</div>

<!-- CKEditor Integration -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">CKEditor Integration</h3>
    <p class="text-sm text-black/60 mb-4">CKEditor is another popular WYSIWYG editor option.</p>

    <div class="mb-4">
        <label class="block text-sm font-medium text-black mb-2">Article Content</label>
        <div id="ckeditor-container" class="border border-black/10 rounded-lg min-h-[300px]">
            <p>This is a sample content for CKEditor. You can format text, add links, images, and more.</p>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4 mb-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- Include CKEditor from CDN --&gt;
&lt;script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"&gt;&lt;/script&gt;

&lt;div id="ckeditor-container" class="border border-black/10 rounded-lg min-h-[300px]&lt;/div&gt;

&lt;script&gt;
    ClassicEditor
        .create(document.querySelector('#ckeditor-container'), {
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'link', '|',
                    'bulletedList', 'numberedList', '|',
                    'outdent', 'indent', '|',
                    'blockQuote', 'insertTable', '|',
                    'undo', 'redo'
                ]
            },
            language: 'en'
        })
        .catch(error => {
            console.error(error);
        });
&lt;/script&gt;</code></pre>
    </div>
</div>

<!-- Simple WYSIWYG with ContentEditable -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Simple ContentEditable Editor</h3>
    <p class="text-sm text-black/60 mb-4">A lightweight option using HTML5 contentEditable.</p>

    <div class="mb-4">
        <label class="block text-sm font-medium text-black mb-2">Article Content</label>
        <div class="border border-black/10 rounded-lg">
            <div class="border-b border-black/10 p-2 flex gap-2 bg-black/5">
                <button type="button" class="p-1.5 hover:bg-black/10 rounded transition-colors" title="Bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 4h8a4 4 0 014 4 4 4 0 01-4 4H6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12h9a4 4 0 014 4 4 4 0 01-4 4H6z" />
                    </svg>
                </button>
                <button type="button" class="p-1.5 hover:bg-black/10 rounded transition-colors" title="Italic">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                </button>
                <button type="button" class="p-1.5 hover:bg-black/10 rounded transition-colors" title="Underline">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                    </svg>
                </button>
            </div>
            <div contenteditable="true" class="p-4 min-h-[200px] focus:outline-none text-sm" style="font-family: Inter, sans-serif;">
                <p>This is a simple contentEditable editor. You can type and format text directly.</p>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4 mb-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="border border-black/10 rounded-lg"&gt;
    &lt;div class="border-b border-black/10 p-2 flex gap-2 bg-black/5"&gt;
        &lt;button type="button" class="p-1.5 hover:bg-black/10 rounded" onclick="document.execCommand('bold', false, null)"&gt;
            &lt;!-- Bold icon --&gt;
        &lt;/button&gt;
        &lt;button type="button" class="p-1.5 hover:bg-black/10 rounded" onclick="document.execCommand('italic', false, null)"&gt;
            &lt;!-- Italic icon --&gt;
        &lt;/button&gt;
    &lt;/div&gt;
    &lt;div contenteditable="true" class="p-4 min-h-[200px] focus:outline-none"&gt;
        &lt;p&gt;Your content here&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Laravel Integration Example -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Laravel Form Integration</h3>
    <p class="text-sm text-black/60 mb-4">How to integrate text editor with Laravel forms.</p>

    <div class="bg-black/5 rounded-lg p-4 mb-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;form action="@{{ route('articles.store') }}" method="POST"&gt;
    @@csrf
    
    &lt;div class="mb-6"&gt;
        &lt;label for="title" class="block text-sm font-medium text-black mb-2"&gt;Title&lt;/label&gt;
        &lt;input type="text" id="title" name="title" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"&gt;
    &lt;/div&gt;
    
    &lt;div class="mb-6"&gt;
        &lt;label for="content" class="block text-sm font-medium text-black mb-2"&gt;Content&lt;/label&gt;
        &lt;textarea id="tinymce-editor" name="content" rows="10" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"&gt;
            @{{ old('content') }}
        &lt;/textarea&gt;
    &lt;/div&gt;
    
    &lt;div class="flex items-center gap-4"&gt;
        &lt;button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors"&gt;
            Save Article
        &lt;/button&gt;
        &lt;a href="@{{ route('articles.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300"&gt;
            Cancel
        &lt;/a&gt;
    &lt;/div&gt;
&lt;/form&gt;

@@push('scripts')
&lt;script src="https://cdn.tiny.cloud/1/YOUR_API_KEY/tinymce/6/tinymce.min.js"&gt;&lt;/script&gt;
&lt;script&gt;
    tinymce.init({
        selector: '#tinymce-editor',
        height: 400,
        // ... configuration
    });
&lt;/script&gt;
@@endpush</code></pre>
    </div>
</div>

<!-- Editor Features -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Common Editor Features</h3>
    <div class="space-y-4">
        <div>
            <p class="text-sm font-medium text-black mb-2">Text Formatting:</p>
            <ul class="text-sm text-black/60 space-y-1 ml-4 list-disc">
                <li>Bold, Italic, Underline</li>
                <li>Headings (H1-H6)</li>
                <li>Text alignment (left, center, right, justify)</li>
                <li>Text color and background color</li>
            </ul>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-2">Content Elements:</p>
            <ul class="text-sm text-black/60 space-y-1 ml-4 list-disc">
                <li>Lists (ordered and unordered)</li>
                <li>Links and anchors</li>
                <li>Images and media</li>
                <li>Tables</li>
                <li>Code blocks</li>
            </ul>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-2">Advanced Features:</p>
            <ul class="text-sm text-black/60 space-y-1 ml-4 list-disc">
                <li>Undo/Redo</li>
                <li>Find and replace</li>
                <li>Word count</li>
                <li>Fullscreen mode</li>
                <li>Source code editing</li>
            </ul>
        </div>
    </div>
</div>

<!-- Best Practices -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Best Practices</h3>
    <div class="space-y-3">
        <div>
            <p class="text-sm font-medium text-black mb-1">1. Sanitize Content</p>
            <p class="text-sm text-black/60">Always sanitize HTML content from editors before saving to database to prevent XSS attacks.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">2. Validate Content</p>
            <p class="text-sm text-black/60">Validate editor content on the server side, not just client side.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">3. Configure Toolbar</p>
            <p class="text-sm text-black/60">Only enable features that users actually need to avoid clutter.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">4. Image Upload</p>
            <p class="text-sm text-black/60">Configure proper image upload handling with size limits and validation.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">5. Mobile Responsive</p>
            <p class="text-sm text-black/60">Ensure editor works well on mobile devices with touch-friendly controls.</p>
        </div>
    </div>
</div>
@endsection
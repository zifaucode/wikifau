@extends('layout-admin.app')

@section('title', 'Advanced Forms Documentation')
@section('page-title', 'Advanced Forms')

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
    <h2 class="text-2xl font-bold text-black mb-2">Advanced Forms</h2>
    <p class="text-black/60">Advanced form components including file uploads, image uploads, and complex form groups.</p>
</div>

<!-- File Upload -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">File Upload</h3>
    <p class="text-sm text-black/60 mb-4">File upload input with preview and validation.</p>

    <div class="mb-4 max-w-md">
        <label class="block text-sm font-medium text-black mb-2">Upload Document</label>
        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-black/10 border-dashed rounded-lg hover:border-black/30 transition-colors">
            <div class="space-y-1 text-center">
                <svg class="mx-auto h-12 w-12 text-black/40" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="flex text-sm text-black/60">
                    <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-black hover:text-black/80 focus-within:outline-none focus-within:ring-2 focus-within:ring-black/20 focus-within:ring-offset-2">
                        <span>Upload a file</span>
                        <input id="file-upload" name="file-upload" type="file" class="sr-only">
                    </label>
                    <p class="pl-1">or drag and drop</p>
                </div>
                <p class="text-xs text-black/40">PDF, DOC, DOCX up to 10MB</p>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;label class="block text-sm font-medium text-black mb-2"&gt;Upload Document&lt;/label&gt;
&lt;div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-black/10 border-dashed rounded-lg hover:border-black/30 transition-colors"&gt;
    &lt;div class="space-y-1 text-center"&gt;
        &lt;svg class="mx-auto h-12 w-12 text-black/40" stroke="currentColor" fill="none" viewBox="0 0 48 48"&gt;
            &lt;path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /&gt;
        &lt;/svg&gt;
        &lt;div class="flex text-sm text-black/60"&gt;
            &lt;label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-black hover:text-black/80"&gt;
                &lt;span&gt;Upload a file&lt;/span&gt;
                &lt;input id="file-upload" name="file-upload" type="file" class="sr-only"&gt;
            &lt;/label&gt;
            &lt;p class="pl-1"&gt;or drag and drop&lt;/p&gt;
        &lt;/div&gt;
        &lt;p class="text-xs text-black/40"&gt;PDF, DOC, DOCX up to 10MB&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Image Upload with Preview -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Image Upload with Preview</h3>
    <p class="text-sm text-black/60 mb-4">Image upload with live preview functionality.</p>

    <div class="mb-4 max-w-md">
        <label class="block text-sm font-medium text-black mb-2">Article Image</label>
        <div class="mt-1 flex items-center gap-4">
            <div class="flex-shrink-0">
                <img id="image-preview" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Crect width='120' height='120' fill='%23f3f4f6'/%3E%3Ctext x='50%25' y='50%25' text-anchor='middle' dy='.3em' fill='%239ca3af' font-family='sans-serif' font-size='14'%3ENo Image%3C/text%3E%3C/svg%3E" alt="Preview" class="h-24 w-24 object-cover rounded-lg border border-black/10">
            </div>
            <div class="flex-1">
                <label for="image-upload" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 border border-black/10 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Choose Image</span>
                </label>
                <input id="image-upload" name="image" type="file" accept="image/*" class="hidden">
                <p class="mt-1 text-xs text-black/60">JPG, PNG, GIF up to 5MB</p>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4 mb-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;label class="block text-sm font-medium text-black mb-2"&gt;Article Image&lt;/label&gt;
&lt;div class="mt-1 flex items-center gap-4"&gt;
    &lt;div class="flex-shrink-0"&gt;
        &lt;img id="image-preview" src="#" alt="Preview" class="h-24 w-24 object-cover rounded-lg border border-black/10"&gt;
    &lt;/div&gt;
    &lt;div class="flex-1"&gt;
        &lt;label for="image-upload" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 border border-black/10 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300"&gt;
            &lt;svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
                &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /&gt;
            &lt;/svg&gt;
            &lt;span&gt;Choose Image&lt;/span&gt;
        &lt;/label&gt;
        &lt;input id="image-upload" name="image" type="file" accept="image/*" class="hidden"&gt;
        &lt;p class="mt-1 text-xs text-black/60"&gt;JPG, PNG, GIF up to 5MB&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;

&lt;script&gt;
    document.getElementById('image-upload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
&lt;/script&gt;</code></pre>
    </div>
</div>

<!-- Multiple File Upload -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Multiple File Upload</h3>
    <p class="text-sm text-black/60 mb-4">Upload multiple files with list display.</p>

    <div class="mb-4 max-w-md">
        <label class="block text-sm font-medium text-black mb-2">Upload Multiple Files</label>
        <div class="border border-black/10 rounded-lg p-4">
            <label for="multiple-files" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 border border-black/10 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Select Files</span>
            </label>
            <input id="multiple-files" name="files[]" type="file" multiple class="hidden">
            <div id="file-list" class="mt-4 space-y-2">
                <p class="text-sm text-black/60">No files selected</p>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;label for="multiple-files" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 border border-black/10 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300"&gt;
    &lt;span&gt;Select Files&lt;/span&gt;
&lt;/label&gt;
&lt;input id="multiple-files" name="files[]" type="file" multiple class="hidden"&gt;
&lt;div id="file-list" class="mt-4 space-y-2"&gt;&lt;/div&gt;

&lt;script&gt;
    document.getElementById('multiple-files').addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        const fileList = document.getElementById('file-list');
        fileList.innerHTML = files.map(file => `
            &lt;div class="flex items-center justify-between p-2 bg-black/5 rounded"&gt;
                &lt;span class="text-sm text-black"&gt;${file.name}&lt;/span&gt;
                &lt;span class="text-xs text-black/60"&gt;${(file.size / 1024).toFixed(2)} KB&lt;/span&gt;
            &lt;/div&gt;
        `).join('');
    });
&lt;/script&gt;</code></pre>
    </div>
</div>

<!-- Form Group -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Form Group</h3>
    <p class="text-sm text-black/60 mb-4">Grouped form fields with consistent spacing and layout.</p>

    <div class="mb-4 max-w-2xl">
        <form class="space-y-6">
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h4 class="text-base font-semibold text-black mb-4">Basic Information</h4>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-2">Title</label>
                        <input type="text" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-2">Slug</label>
                        <input type="text" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
                    </div>
                </div>
            </div>

            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h4 class="text-base font-semibold text-black mb-4">Content</h4>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-2">Description</label>
                        <textarea rows="4" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-2">Category</label>
                        <select class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
                            <option value="">Select category</option>
                            <option value="technology">Technology</option>
                            <option value="design">Design</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h4 class="text-base font-semibold text-black mb-4">Media</h4>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-2">Featured Image</label>
                        <input type="file" accept="image/*" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;form class="space-y-6"&gt;
    &lt;div class="bg-white border border-black/10 rounded-lg p-6"&gt;
        &lt;h4 class="text-base font-semibold text-black mb-4"&gt;Section Title&lt;/h4&gt;
        &lt;div class="space-y-4"&gt;
            &lt;div&gt;
                &lt;label class="block text-sm font-medium text-black mb-2"&gt;Field Label&lt;/label&gt;
                &lt;input type="text" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/form&gt;</code></pre>
    </div>
</div>

<!-- Inline Form Group -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Inline Form Group</h3>
    <p class="text-sm text-black/60 mb-4">Form fields arranged horizontally.</p>

    <div class="mb-4 max-w-2xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-black mb-2">First Name</label>
                <input type="text" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-black mb-2">Last Name</label>
                <input type="text" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="grid grid-cols-1 md:grid-cols-2 gap-4"&gt;
    &lt;div&gt;
        &lt;label class="block text-sm font-medium text-black mb-2"&gt;First Name&lt;/label&gt;
        &lt;input type="text" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"&gt;
    &lt;/div&gt;
    &lt;div&gt;
        &lt;label class="block text-sm font-medium text-black mb-2"&gt;Last Name&lt;/label&gt;
        &lt;input type="text" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Laravel File Upload Example -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Laravel File Upload Handling</h3>
    <p class="text-sm text-black/60 mb-4">Server-side file upload handling in Laravel.</p>

    <div class="bg-black/5 rounded-lg p-4 mb-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;!-- In Blade Template --&gt;
&lt;form action="@{{ route('articles.store') }}" method="POST" enctype="multipart/form-data"&gt;
    @@csrf
    
    &lt;div class="mb-6"&gt;
        &lt;label for="image" class="block text-sm font-medium text-black mb-2"&gt;Article Image&lt;/label&gt;
        &lt;input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"&gt;
        @@error('image')
            &lt;p class="mt-1 text-xs text-red-600"&gt;@{{ $message }}&lt;/p&gt;
        @@enderror
    &lt;/div&gt;
    
    &lt;button type="submit" class="..."&gt;Submit&lt;/button&gt;
&lt;/form&gt;

&lt;!-- In Controller --&gt;
public function store(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        'title' => 'required|string|max:255',
    ]);
    
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');
        // Save $imagePath to database
    }
    
    // ... rest of the logic
}</code></pre>
    </div>
</div>

<!-- File Upload Best Practices -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Best Practices</h3>
    <div class="space-y-3">
        <div>
            <p class="text-sm font-medium text-black mb-1">1. File Validation</p>
            <p class="text-sm text-black/60">Always validate file type, size, and MIME type on both client and server side.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">2. File Size Limits</p>
            <p class="text-sm text-black/60">Set appropriate file size limits and inform users about the limits.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">3. Secure Storage</p>
            <p class="text-sm text-black/60">Store uploaded files outside the public directory or use proper access controls.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">4. Image Optimization</p>
            <p class="text-sm text-black/60">Resize and optimize images before storing to save storage space.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">5. Progress Indicators</p>
            <p class="text-sm text-black/60">Show upload progress for large files to improve user experience.</p>
        </div>
        <div>
            <p class="text-sm font-medium text-black mb-1">6. Error Handling</p>
            <p class="text-sm text-black/60">Provide clear error messages when uploads fail.</p>
        </div>
    </div>
</div>
@endsection
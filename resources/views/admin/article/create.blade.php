@extends('layout-admin.app')

@section('title', 'Create Article')
@section('page-title', 'Create Article')

@section('content')
<!-- Header Section -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-black mb-1">Create New Article</h2>
        <p class="text-sm text-black/60">Fill in the details below to create a new article</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="/admin/articles" class="inline-flex items-center gap-2 px-4 py-2.5 border border-black/10 text-black font-medium rounded-lg hover:bg-black/5 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>Cancel</span>
        </a>
        <button type="submit" form="article-form" class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>Publish</span>
        </button>
    </div>
</div>

<form id="article-form" method="POST" action="#" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Title -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <label for="title" class="block text-sm font-medium text-black mb-2">
                    Title <span class="text-red-500">*</span>
                </label>
                <input type="text" id="title" name="title" required
                    class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"
                    placeholder="Enter article title">
            </div>

            <!-- Slug -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <label for="slug" class="block text-sm font-medium text-black mb-2">
                    Slug
                </label>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-black/60">/article/</span>
                    <input type="text" id="slug" name="slug"
                        class="flex-1 px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm font-mono"
                        placeholder="article-slug">
                </div>
                <p class="mt-2 text-xs text-black/50">Leave empty to auto-generate from title</p>
            </div>

            <!-- Content -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <label for="content" class="block text-sm font-medium text-black mb-2">
                    Content <span class="text-red-500">*</span>
                </label>
                <textarea id="content" name="content" rows="20" required
                    class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm font-mono"
                    placeholder="Write your article content here..."></textarea>
                <p class="mt-2 text-xs text-black/50">Use Markdown or HTML for formatting</p>
            </div>

            <!-- Excerpt -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <label for="excerpt" class="block text-sm font-medium text-black mb-2">
                    Excerpt
                </label>
                <textarea id="excerpt" name="excerpt" rows="4"
                    class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"
                    placeholder="A brief summary of the article (optional)"></textarea>
                <p class="mt-2 text-xs text-black/50">This will be used as a preview in article listings</p>
            </div>

            <!-- Meta Description -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <label for="meta_description" class="block text-sm font-medium text-black mb-2">
                    Meta Description
                </label>
                <textarea id="meta_description" name="meta_description" rows="3"
                    class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"
                    placeholder="SEO meta description (recommended: 150-160 characters)"></textarea>
                <p class="mt-2 text-xs text-black/50">Used for search engine optimization</p>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Publish -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Publish</h3>
                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-black mb-2">
                            Status
                        </label>
                        <select id="status" name="status"
                            class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="pending">Pending Review</option>
                        </select>
                    </div>
                    <div>
                        <label for="published_at" class="block text-sm font-medium text-black mb-2">
                            Publish Date
                        </label>
                        <input type="datetime-local" id="published_at" name="published_at"
                            class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm">
                    </div>
                    <div class="pt-4 border-t border-black/10">
                        <button type="submit" class="w-full px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
                            Publish Article
                        </button>
                    </div>
                </div>
            </div>

            <!-- Category -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Category</h3>
                <select id="category_id" name="category_id"
                    class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
                    <option value="">Select a category</option>
                    <option value="1">Technology</option>
                    <option value="2">Design</option>
                    <option value="3">Business</option>
                    <option value="4">Tutorial</option>
                    <option value="5">Science</option>
                </select>
            </div>

            <!-- Featured Image -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Featured Image</h3>
                <div class="space-y-4">
                    <div class="border-2 border-dashed border-black/20 rounded-lg p-8 text-center hover:border-black/40 transition-colors">
                        <svg class="w-12 h-12 text-black/40 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-sm text-black/60 mb-2">Click to upload or drag and drop</p>
                        <p class="text-xs text-black/40">PNG, JPG, GIF up to 10MB</p>
                        <input type="file" id="featured_image" name="featured_image" accept="image/*" class="hidden">
                        <label for="featured_image" class="mt-3 inline-block px-4 py-2 text-sm font-medium text-black border border-black/10 rounded-lg hover:bg-black/5 transition-colors cursor-pointer">
                            Choose File
                        </label>
                    </div>
                </div>
            </div>

            <!-- Tags -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Tags</h3>
                <input type="text" id="tags" name="tags"
                    class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"
                    placeholder="Separate tags with commas">
                <p class="mt-2 text-xs text-black/50">e.g., web development, javascript, tutorial</p>
            </div>

            <!-- Author -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Author</h3>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-black/10 flex items-center justify-center text-sm font-medium text-black">
                        AU
                    </div>
                    <div>
                        <p class="text-sm font-medium text-black">Admin User</p>
                        <p class="text-xs text-black/60">admin@wikijournal.com</p>
                    </div>
                </div>
            </div>

            <!-- Article Stats -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Article Stats</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-black/60">Word Count</span>
                        <span class="font-medium text-black" id="word-count">0</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-black/60">Reading Time</span>
                        <span class="font-medium text-black" id="reading-time">0 min</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-black/60">Characters</span>
                        <span class="font-medium text-black" id="char-count">0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    // Auto-generate slug from title
    document.getElementById('title').addEventListener('input', function(e) {
        const slugInput = document.getElementById('slug');
        if (!slugInput.value || slugInput.dataset.autoGenerated === 'true') {
            const slug = e.target.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = slug;
            slugInput.dataset.autoGenerated = 'true';
        }
    });

    // Reset auto-generation flag when user manually edits slug
    document.getElementById('slug').addEventListener('input', function() {
        this.dataset.autoGenerated = 'false';
    });

    // Word count and reading time calculator
    const contentTextarea = document.getElementById('content');
    const wordCountEl = document.getElementById('word-count');
    const charCountEl = document.getElementById('char-count');
    const readingTimeEl = document.getElementById('reading-time');

    function updateStats() {
        const text = contentTextarea.value;
        const words = text.trim().split(/\s+/).filter(word => word.length > 0);
        const wordCount = words.length;
        const charCount = text.length;
        const readingTime = Math.ceil(wordCount / 200); // Average reading speed: 200 words per minute

        wordCountEl.textContent = wordCount.toLocaleString();
        charCountEl.textContent = charCount.toLocaleString();
        readingTimeEl.textContent = readingTime + ' min';
    }

    contentTextarea.addEventListener('input', updateStats);
    updateStats(); // Initial calculation
</script>
@endpush
@endsection
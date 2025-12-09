@extends('layout-admin.app')

@section('title', 'Create Category')
@section('page-title', 'Create Category')

@section('content')
<!-- Header Section -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-black mb-1">Create New Category</h2>
        <p class="text-sm text-black/60">Fill in the details below to create a new category</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="/admin/categories" class="inline-flex items-center gap-2 px-4 py-2.5 border border-black/10 text-black font-medium rounded-lg hover:bg-black/5 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>Cancel</span>
        </a>
        <button type="submit" form="category-form" class="inline-flex items-center gap-2 px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>Create Category</span>
        </button>
    </div>
</div>

<form id="category-form" method="POST" action="#">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Name -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <label for="name" class="block text-sm font-medium text-black mb-2">
                    Category Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" required
                    class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"
                    placeholder="e.g., Technology, Design, Business">
                <p class="mt-2 text-xs text-black/50">The name is how it appears on your site</p>
            </div>

            <!-- Slug -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <label for="slug" class="block text-sm font-medium text-black mb-2">
                    Slug
                </label>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-black/60">/category/</span>
                    <input type="text" id="slug" name="slug"
                        class="flex-1 px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm font-mono"
                        placeholder="category-slug">
                </div>
                <p class="mt-2 text-xs text-black/50">Leave empty to auto-generate from name. The slug is used in the URL</p>
            </div>

            <!-- Description -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <label for="description" class="block text-sm font-medium text-black mb-2">
                    Description
                </label>
                <textarea id="description" name="description" rows="6"
                    class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm"
                    placeholder="A brief description of this category (optional)"></textarea>
                <p class="mt-2 text-xs text-black/50">The description is not prominent by default; however, some themes may show it</p>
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
            <!-- Status -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Status</h3>
                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-black mb-2">
                            Category Status
                        </label>
                        <select id="status" name="status"
                            class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="pt-4 border-t border-black/10">
                        <button type="submit" class="w-full px-4 py-2.5 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-colors">
                            Create Category
                        </button>
                    </div>
                </div>
            </div>

            <!-- Parent Category -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Parent Category</h3>
                <select id="parent_id" name="parent_id"
                    class="w-full px-4 py-2.5 border border-black/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-black/20 focus:border-black/30 text-sm bg-white">
                    <option value="">None (Top Level)</option>
                    <option value="1">Technology</option>
                    <option value="2">Design</option>
                    <option value="3">Business</option>
                    <option value="4">Tutorial</option>
                </select>
                <p class="mt-2 text-xs text-black/50">Categories can have a hierarchy. You might have a Jazz category, and under that have children categories for Bebop and Big Band</p>
            </div>

            <!-- Icon -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Category Icon</h3>
                <div class="space-y-4">
                    <div class="border-2 border-dashed border-black/20 rounded-lg p-6 text-center hover:border-black/40 transition-colors">
                        <svg class="w-10 h-10 text-black/40 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <p class="text-xs text-black/60 mb-2">Click to upload or drag and drop</p>
                        <p class="text-xs text-black/40">SVG, PNG, JPG up to 2MB</p>
                        <input type="file" id="icon" name="icon" accept="image/*" class="hidden">
                        <label for="icon" class="mt-2 inline-block px-3 py-1.5 text-xs font-medium text-black border border-black/10 rounded-lg hover:bg-black/5 transition-colors cursor-pointer">
                            Choose File
                        </label>
                    </div>
                </div>
            </div>

            <!-- Category Info -->
            <div class="bg-white border border-black/10 rounded-lg p-6">
                <h3 class="text-sm font-semibold text-black mb-4">Category Info</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-black/60">Articles</span>
                        <span class="font-medium text-black">0</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-black/60">Created</span>
                        <span class="font-medium text-black">Just now</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-black/60">Last Updated</span>
                        <span class="font-medium text-black">Never</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    // Auto-generate slug from name
    document.getElementById('name').addEventListener('input', function(e) {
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

    // Character count for meta description
    const metaDescriptionTextarea = document.getElementById('meta_description');
    const metaDescriptionLabel = document.querySelector('label[for="meta_description"]');

    function updateMetaDescriptionCount() {
        const length = metaDescriptionTextarea.value.length;
        const countSpan = document.getElementById('meta-desc-count') || document.createElement('span');
        countSpan.id = 'meta-desc-count';
        countSpan.className = 'text-xs font-normal text-black/50 ml-1';
        countSpan.textContent = `(${length}/160)`;

        if (!document.getElementById('meta-desc-count')) {
            metaDescriptionLabel.appendChild(countSpan);
        } else {
            countSpan.textContent = `(${length}/160)`;
        }

        // Change color based on length
        if (length > 160) {
            countSpan.classList.remove('text-black/50');
            countSpan.classList.add('text-red-500');
        } else if (length > 150) {
            countSpan.classList.remove('text-black/50', 'text-red-500');
            countSpan.classList.add('text-yellow-600');
        } else {
            countSpan.classList.remove('text-red-500', 'text-yellow-600');
            countSpan.classList.add('text-black/50');
        }
    }

    metaDescriptionTextarea.addEventListener('input', updateMetaDescriptionCount);
    updateMetaDescriptionCount(); // Initial count
</script>
@endpush
@endsection
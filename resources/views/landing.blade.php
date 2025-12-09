@extends('layouts.app')

@section('title', 'Wiki Journal - Knowledge Repository')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center justify-center bg-gradient-to-br from-white via-white to-black/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32 text-center">
        <div class="mb-8">
            <span class="inline-block px-4 py-2 text-sm font-medium bg-black/5 text-black rounded-full border border-black/10 mb-6">
                Welcome to Wiki Journal
            </span>
        </div>
        <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-black mb-6 tracking-tight leading-tight">
            Your Knowledge
            <span class="block">Repository</span>
        </h1>
        <p class="text-xl md:text-2xl text-black/60 mb-10 max-w-3xl mx-auto leading-relaxed">
            Discover, learn, and share knowledge through our curated collection of articles, insights, and documentation.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/" class="inline-flex items-center gap-2 px-8 py-4 bg-black text-white font-medium rounded-lg hover:bg-black/90 transition-all duration-300 text-lg">
                <span>Explore Articles</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
            <a href="#features" class="inline-flex items-center gap-2 px-8 py-4 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300 text-lg">
                <span>Learn More</span>
            </a>
        </div>
    </div>
    <!-- Decorative Elements -->
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-white to-transparent"></div>
</section>

<!-- Features Section -->
<section id="features" class="py-20 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-black mb-4 tracking-tight">
                Why Choose Wiki Journal
            </h2>
            <p class="text-lg text-black/60 max-w-2xl mx-auto">
                A comprehensive platform designed to help you discover and share knowledge effectively.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
            <!-- Feature 1 -->
            <div class="text-center group">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-black/5 rounded-2xl mb-6 group-hover:bg-black group-hover:text-white transition-all duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-black mb-3">Curated Content</h3>
                <p class="text-black/60 leading-relaxed">
                    Carefully selected articles and documentation to ensure quality and relevance.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="text-center group">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-black/5 rounded-2xl mb-6 group-hover:bg-black group-hover:text-white transition-all duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-black mb-3">Easy Discovery</h3>
                <p class="text-black/60 leading-relaxed">
                    Powerful search and categorization to help you find exactly what you need.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="text-center group">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-black/5 rounded-2xl mb-6 group-hover:bg-black group-hover:text-white transition-all duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-black mb-3">Fast & Reliable</h3>
                <p class="text-black/60 leading-relaxed">
                    Optimized performance for quick access to information whenever you need it.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 bg-black/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-black mb-2">1,234+</div>
                <div class="text-sm text-black/60">Articles</div>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-black mb-2">50+</div>
                <div class="text-sm text-black/60">Categories</div>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-black mb-2">10K+</div>
                <div class="text-sm text-black/60">Readers</div>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-black mb-2">24/7</div>
                <div class="text-sm text-black/60">Available</div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Preview -->
<section class="py-20 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-black mb-4 tracking-tight">
                Explore by Category
            </h2>
            <p class="text-lg text-black/60 max-w-2xl mx-auto">
                Browse our content organized by topics and interests.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <a href="#" class="group bg-white border border-black/10 rounded-lg p-6 text-center hover:border-black/30 hover:shadow-lg transition-all duration-300">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-black/5 rounded-lg mb-4 group-hover:bg-black group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors">Technology</h3>
                <p class="text-sm text-black/60">234 articles</p>
            </a>

            <a href="#" class="group bg-white border border-black/10 rounded-lg p-6 text-center hover:border-black/30 hover:shadow-lg transition-all duration-300">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-black/5 rounded-lg mb-4 group-hover:bg-black group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors">Design</h3>
                <p class="text-sm text-black/60">189 articles</p>
            </a>

            <a href="#" class="group bg-white border border-black/10 rounded-lg p-6 text-center hover:border-black/30 hover:shadow-lg transition-all duration-300">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-black/5 rounded-lg mb-4 group-hover:bg-black group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors">Business</h3>
                <p class="text-sm text-black/60">156 articles</p>
            </a>

            <a href="#" class="group bg-white border border-black/10 rounded-lg p-6 text-center hover:border-black/30 hover:shadow-lg transition-all duration-300">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-black/5 rounded-lg mb-4 group-hover:bg-black group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors">Tutorial</h3>
                <p class="text-sm text-black/60">298 articles</p>
            </a>
        </div>
    </div>
</section>

<!-- Featured Articles -->
<section class="py-20 lg:py-32 bg-black/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-black mb-4 tracking-tight">
                Featured Articles
            </h2>
            <p class="text-lg text-black/60 max-w-2xl mx-auto">
                Discover our most popular and recently published content.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Article 1 -->
            <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
                <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="block">
                    <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                        <div class="absolute top-4 left-4">
                            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                                Technology
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                            Getting Started with Modern Web Development
                        </h3>
                        <p class="text-sm text-black/60 mb-4 line-clamp-3">
                            Learn the fundamentals of building modern web applications with the latest tools and frameworks.
                        </p>
                        <div class="flex items-center justify-between text-xs text-black/50">
                            <span>Jan 15, 2024</span>
                            <span class="font-medium text-black group-hover:text-black/70 transition-colors flex items-center gap-1">
                                Read more
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
            </article>

            <!-- Article 2 -->
            <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
                <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="block">
                    <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                        <div class="absolute top-4 left-4">
                            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                                Design
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                            Principles of Minimalist Design
                        </h3>
                        <p class="text-sm text-black/60 mb-4 line-clamp-3">
                            Discover how less can be more in design, focusing on essential elements and clean aesthetics.
                        </p>
                        <div class="flex items-center justify-between text-xs text-black/50">
                            <span>Jan 12, 2024</span>
                            <span class="font-medium text-black group-hover:text-black/70 transition-colors flex items-center gap-1">
                                Read more
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
            </article>

            <!-- Article 3 -->
            <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
                <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="block">
                    <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                        <div class="absolute top-4 left-4">
                            <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                                Business
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                            Building Scalable Systems
                        </h3>
                        <p class="text-sm text-black/60 mb-4 line-clamp-3">
                            Strategies for creating systems that grow with your business needs and user demands.
                        </p>
                        <div class="flex items-center justify-between text-xs text-black/50">
                            <span>Jan 10, 2024</span>
                            <span class="font-medium text-black group-hover:text-black/70 transition-colors flex items-center gap-1">
                                Read more
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
            </article>
        </div>

        <div class="text-center mt-12">
            <a href="/" class="inline-flex items-center gap-2 px-6 py-3 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
                <span>View All Articles</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 lg:py-32 bg-black text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-6 tracking-tight">
            Start Exploring Today
        </h2>
        <p class="text-xl text-white/80 mb-10 leading-relaxed">
            Join thousands of readers discovering new knowledge every day. Explore our collection of articles and expand your understanding.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-black font-medium rounded-lg hover:bg-white/90 transition-all duration-300 text-lg">
                <span>Browse Articles</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
            <a href="#features" class="inline-flex items-center gap-2 px-8 py-4 border border-white/20 bg-transparent text-white font-medium rounded-lg hover:bg-white/10 transition-all duration-300 text-lg">
                <span>Learn More</span>
            </a>
        </div>
    </div>
</section>
@endsection
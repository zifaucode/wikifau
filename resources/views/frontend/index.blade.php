@extends('layouts.app')

@section('title', 'Wiki Journal - ' . config('app.name', 'Laravel'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Page Header -->
    <div class="mb-12 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-black mb-4 tracking-tight">
            Knowledge Repository
        </h1>
        <p class="text-lg text-black/60 max-w-2xl mx-auto">
            Explore our collection of articles, insights, and documentation
        </p>
    </div>

    <!-- Mini Grid - 4 Columns -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Article Card 1 -->
        <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
            <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="block">
                <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                            Technology
                        </span>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                        Getting Started with Modern Web Development
                    </h3>
                    <p class="text-sm text-black/60 mb-4 line-clamp-3">
                        Learn the fundamentals of building modern web applications with the latest tools and frameworks.
                    </p>
                    <div class="flex items-center justify-between text-xs text-black/50">
                        <span>Jan 15, 2024</span>
                        <span class="font-medium text-black group-hover:text-black/70 transition-colors flex items-center gap-1">
                            Read
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </div>
                </div>
            </a>
        </article>

        <!-- Article Card 2 -->
        <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
            <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                        Design
                    </span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                    Principles of Minimalist Design
                </h3>
                <p class="text-sm text-black/60 mb-4 line-clamp-3">
                    Discover how less can be more in design, focusing on essential elements and clean aesthetics.
                </p>
                <div class="flex items-center justify-between text-xs text-black/50">
                    <span>Jan 12, 2024</span>
                    <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="font-medium text-black hover:text-black/70 transition-colors flex items-center gap-1">
                        Read
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </article>

        <!-- Article Card 3 -->
        <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
            <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                        Business
                    </span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                    Building Scalable Systems
                </h3>
                <p class="text-sm text-black/60 mb-4 line-clamp-3">
                    Strategies for creating systems that grow with your business needs and user demands.
                </p>
                <div class="flex items-center justify-between text-xs text-black/50">
                    <span>Jan 10, 2024</span>
                    <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="font-medium text-black hover:text-black/70 transition-colors flex items-center gap-1">
                        Read
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </article>

        <!-- Article Card 4 -->
        <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
            <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                        Tutorial
                    </span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                    Advanced Database Optimization
                </h3>
                <p class="text-sm text-black/60 mb-4 line-clamp-3">
                    Deep dive into techniques for optimizing database performance and query efficiency.
                </p>
                <div class="flex items-center justify-between text-xs text-black/50">
                    <span>Jan 8, 2024</span>
                    <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="font-medium text-black hover:text-black/70 transition-colors flex items-center gap-1">
                        Read
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </article>

        <!-- Article Card 5 -->
        <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
            <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                        Technology
                    </span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                    Understanding API Architecture
                </h3>
                <p class="text-sm text-black/60 mb-4 line-clamp-3">
                    A comprehensive guide to designing and implementing robust API architectures.
                </p>
                <div class="flex items-center justify-between text-xs text-black/50">
                    <span>Jan 5, 2024</span>
                    <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="font-medium text-black hover:text-black/70 transition-colors flex items-center gap-1">
                        Read
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </article>

        <!-- Article Card 6 -->
        <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
            <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                        Design
                    </span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                    Typography in Digital Media
                </h3>
                <p class="text-sm text-black/60 mb-4 line-clamp-3">
                    Exploring the art and science of typography in modern digital interfaces.
                </p>
                <div class="flex items-center justify-between text-xs text-black/50">
                    <span>Jan 3, 2024</span>
                    <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="font-medium text-black hover:text-black/70 transition-colors flex items-center gap-1">
                        Read
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </article>

        <!-- Article Card 7 -->
        <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
            <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                        Business
                    </span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                    Product Management Essentials
                </h3>
                <p class="text-sm text-black/60 mb-4 line-clamp-3">
                    Key principles and practices for effective product management in tech companies.
                </p>
                <div class="flex items-center justify-between text-xs text-black/50">
                    <span>Jan 1, 2024</span>
                    <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="font-medium text-black hover:text-black/70 transition-colors flex items-center gap-1">
                        Read
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </article>

        <!-- Article Card 8 -->
        <article class="group bg-white border border-black/10 rounded-lg overflow-hidden hover:border-black/30 transition-all duration-300 hover:shadow-lg">
            <div class="aspect-[4/3] bg-black/5 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <span class="inline-block px-2.5 py-1 text-xs font-medium bg-white/90 text-black rounded backdrop-blur-sm">
                        Tutorial
                    </span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                    Security Best Practices
                </h3>
                <p class="text-sm text-black/60 mb-4 line-clamp-3">
                    Essential security practices every developer should know and implement.
                </p>
                <div class="flex items-center justify-between text-xs text-black/50">
                    <span>Dec 28, 2023</span>
                    <a href="{{ route('article.detail', 'getting-started-modern-web-development') }}" class="font-medium text-black hover:text-black/70 transition-colors flex items-center gap-1">
                        Read
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </article>
    </div>

    <!-- Load More Section -->
    <div class="mt-16 text-center">
        <button class="inline-flex items-center px-6 py-3 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
            Load More Articles
            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
    </div>
</div>
@endsection
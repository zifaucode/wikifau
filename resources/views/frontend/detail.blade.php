@extends('layouts.app')

@section('title', 'Getting Started with Modern Web Development - Wiki Journal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <!-- Breadcrumb -->
    <nav class="mb-8" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm text-black/60">
            <li>
                <a href="/" class="hover:text-black transition-colors">Home</a>
            </li>
            <li>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </li>
            <li>
                <a href="#" class="hover:text-black transition-colors">Technology</a>
            </li>
            <li>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </li>
            <li class="text-black" aria-current="page">
                Article
            </li>
        </ol>
    </nav>

    <!-- Article Header -->
    <header class="mb-8">
        <!-- Category Badge -->
        <div class="mb-4">
            <span class="inline-block px-3 py-1.5 text-xs font-medium bg-black/5 text-black rounded-full border border-black/10">
                Technology
            </span>
        </div>

        <!-- Title -->
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-black mb-6 tracking-tight leading-tight">
            Getting Started with Modern Web Development
        </h1>

        <!-- Meta Information -->
        <div class="flex flex-wrap items-center gap-4 text-sm text-black/60 mb-6 pb-6 border-b border-black/10">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>John Doe</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>January 15, 2024</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>8 min read</span>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    <div class="mb-12 rounded-lg overflow-hidden border border-black/10">
        <div class="aspect-video bg-black/5 relative">
            <div class="absolute inset-0 bg-gradient-to-br from-black/5 to-black/10"></div>
        </div>
    </div>

    <!-- Article Content -->
    <article class="prose prose-lg max-w-none">
        <div class="text-lg leading-relaxed text-black/80 space-y-6">
            <p class="text-xl font-medium text-black leading-relaxed">
                Modern web development has evolved significantly over the past decade. Today's developers have access to powerful tools, frameworks, and best practices that make building web applications more efficient and enjoyable than ever before.
            </p>

            <p>
                In this comprehensive guide, we'll explore the fundamental concepts and technologies that form the foundation of modern web development. Whether you're a beginner just starting your journey or an experienced developer looking to stay current, this article will provide valuable insights into the current state of web development.
            </p>

            <h2 class="text-3xl font-bold text-black mt-12 mb-6">Understanding the Modern Stack</h2>

            <p>
                The modern web development stack consists of several key components working together to create dynamic, interactive web applications. At its core, we have HTML for structure, CSS for styling, and JavaScript for interactivity. However, the ecosystem has expanded far beyond these basics.
            </p>

            <p>
                Modern frameworks like React, Vue, and Angular have revolutionized how we build user interfaces. These component-based architectures allow developers to create reusable, maintainable code that scales with application complexity. On the backend, Node.js has enabled JavaScript to run on the server, creating a unified language across the entire stack.
            </p>

            <h3 class="text-2xl font-semibold text-black mt-8 mb-4">Frontend Development</h3>

            <p>
                Frontend development focuses on everything users see and interact with in their browsers. Modern frontend development emphasizes:
            </p>

            <ul class="list-disc pl-6 space-y-2 my-6">
                <li>Component-based architecture for reusable UI elements</li>
                <li>Responsive design that works across all devices</li>
                <li>Performance optimization for fast loading times</li>
                <li>Accessibility to ensure all users can access content</li>
                <li>Modern CSS with features like Grid and Flexbox</li>
            </ul>

            <h3 class="text-2xl font-semibold text-black mt-8 mb-4">Backend Development</h3>

            <p>
                Backend development handles server-side logic, database interactions, and API creation. Key aspects include:
            </p>

            <ul class="list-disc pl-6 space-y-2 my-6">
                <li>RESTful API design for clean, predictable endpoints</li>
                <li>Database management and optimization</li>
                <li>Authentication and authorization systems</li>
                <li>Server deployment and scaling strategies</li>
                <li>Security best practices and data protection</li>
            </ul>

            <h2 class="text-3xl font-bold text-black mt-12 mb-6">Essential Tools and Technologies</h2>

            <p>
                The modern developer's toolkit includes a variety of essential tools that streamline the development process. Version control with Git has become standard practice, allowing teams to collaborate effectively and track changes over time.
            </p>

            <p>
                Package managers like npm and yarn simplify dependency management, while build tools such as Webpack, Vite, and Parcel automate the bundling and optimization of code. These tools have made it possible to write modern JavaScript and CSS while ensuring compatibility across different browsers.
            </p>

            <blockquote class="border-l-4 border-black/20 pl-6 py-4 my-8 italic text-black/70">
                "The best code is not just code that works, but code that is maintainable, readable, and scalable. Modern web development practices emphasize these qualities above all else."
            </blockquote>

            <h2 class="text-3xl font-bold text-black mt-12 mb-6">Best Practices for Modern Development</h2>

            <p>
                Adopting best practices is crucial for building successful web applications. These include writing clean, semantic HTML; using CSS methodologies like BEM or utility-first approaches; implementing proper error handling; and following accessibility guidelines.
            </p>

            <p>
                Testing has also become an integral part of modern development workflows. Unit tests, integration tests, and end-to-end tests help ensure code quality and prevent regressions. Continuous integration and deployment (CI/CD) pipelines automate testing and deployment processes.
            </p>

            <h2 class="text-3xl font-bold text-black mt-12 mb-6">Conclusion</h2>

            <p>
                Modern web development is an exciting and rapidly evolving field. By understanding the fundamental concepts, tools, and best practices outlined in this article, you'll be well-equipped to build modern, efficient, and user-friendly web applications.
            </p>

            <p>
                Remember that learning web development is a continuous journey. Stay curious, keep practicing, and don't hesitate to explore new technologies and methodologies as they emerge. The web development community is welcoming and full of resources to help you grow.
            </p>
        </div>
    </article>

    <!-- Share Section -->
    <div class="mt-12 pt-8 border-t border-black/10">
        <div class="flex flex-wrap items-center gap-4">
            <span class="text-sm font-medium text-black">Share this article:</span>
            <div class="flex items-center gap-3">
                <a href="#" class="p-2 border border-black/10 rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300" aria-label="Share on Twitter">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                    </svg>
                </a>
                <a href="#" class="p-2 border border-black/10 rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300" aria-label="Share on Facebook">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#" class="p-2 border border-black/10 rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300" aria-label="Share on LinkedIn">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                    </svg>
                </a>
                <a href="#" class="p-2 border border-black/10 rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300" aria-label="Copy link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Related Articles -->
    <section class="mt-16 pt-12 border-t border-black/10">
        <h2 class="text-2xl font-bold text-black mb-8">Related Articles</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Related Article 1 -->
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
                    <h3 class="text-base font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                        Understanding API Architecture
                    </h3>
                    <p class="text-xs text-black/60 mb-4 line-clamp-2">
                        A comprehensive guide to designing and implementing robust API architectures.
                    </p>
                    <div class="text-xs text-black/50">
                        <span>Jan 5, 2024</span>
                    </div>
                </div>
            </article>

            <!-- Related Article 2 -->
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
                    <h3 class="text-base font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                        Principles of Minimalist Design
                    </h3>
                    <p class="text-xs text-black/60 mb-4 line-clamp-2">
                        Discover how less can be more in design, focusing on essential elements.
                    </p>
                    <div class="text-xs text-black/50">
                        <span>Jan 12, 2024</span>
                    </div>
                </div>
            </article>

            <!-- Related Article 3 -->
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
                    <h3 class="text-base font-semibold text-black mb-2 group-hover:text-black/80 transition-colors line-clamp-2">
                        Advanced Database Optimization
                    </h3>
                    <p class="text-xs text-black/60 mb-4 line-clamp-2">
                        Deep dive into techniques for optimizing database performance.
                    </p>
                    <div class="text-xs text-black/50">
                        <span>Jan 8, 2024</span>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- Back to Articles -->
    <div class="mt-12 text-center">
        <a href="/" class="inline-flex items-center gap-2 px-6 py-3 border border-black/20 bg-white text-black font-medium rounded-lg hover:bg-black hover:text-white hover:border-black transition-all duration-300">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Articles
        </a>
    </div>
</div>
@endsection
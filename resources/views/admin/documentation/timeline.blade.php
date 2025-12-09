@extends('layout-admin.app')

@section('title', 'Timeline Documentation')
@section('page-title', 'Timeline')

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
    <h2 class="text-2xl font-bold text-black mb-2">Timeline</h2>
    <p class="text-black/60">Timeline components for displaying chronological events and activities.</p>
</div>

<!-- Basic Timeline -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Basic Timeline</h3>
    <p class="text-sm text-black/60 mb-4">Simple vertical timeline with events.</p>

    <div class="mb-4">
        <div class="space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0 pt-0.5">
                    <p class="text-sm text-black">
                        <span class="font-medium">New article</span> created
                    </p>
                    <p class="text-xs text-black/60 mt-0.5">2 hours ago</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0 pt-0.5">
                    <p class="text-sm text-black">
                        <span class="font-medium">Article published</span>
                    </p>
                    <p class="text-xs text-black/60 mt-0.5">5 hours ago</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0 pt-0.5">
                    <p class="text-sm text-black">
                        <span class="font-medium">New user</span> registered
                    </p>
                    <p class="text-xs text-black/60 mt-0.5">1 day ago</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="space-y-4"&gt;
    &lt;div class="flex items-start gap-3"&gt;
        &lt;div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0"&gt;
            &lt;svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"&gt;
                &lt;path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /&gt;
            &lt;/svg&gt;
        &lt;/div&gt;
        &lt;div class="flex-1 min-w-0 pt-0.5"&gt;
            &lt;p class="text-sm text-black"&gt;
                &lt;span class="font-medium"&gt;Event title&lt;/span&gt; description
            &lt;/p&gt;
            &lt;p class="text-xs text-black/60 mt-0.5"&gt;Time ago&lt;/p&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Timeline with Connector Line -->
<div class="bg-white border border-black/10 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-black mb-4">Timeline with Connector</h3>
    <p class="text-sm text-black/60 mb-4">Timeline with connecting lines between events.</p>

    <div class="mb-4">
        <div class="relative">
            <div class="absolute left-4 top-8 bottom-0 w-0.5 bg-black/10"></div>
            <div class="space-y-6">
                <div class="flex items-start gap-3 relative">
                    <div class="w-8 h-8 rounded-full bg-black flex items-center justify-center flex-shrink-0 relative z-10">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0 pt-0.5">
                        <p class="text-sm font-medium text-black">Event 1</p>
                        <p class="text-xs text-black/60 mt-0.5">Description of event 1</p>
                        <p class="text-xs text-black/40 mt-1">2 hours ago</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 relative">
                    <div class="w-8 h-8 rounded-full bg-black/10 flex items-center justify-center flex-shrink-0 relative z-10">
                        <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0 pt-0.5">
                        <p class="text-sm font-medium text-black">Event 2</p>
                        <p class="text-xs text-black/60 mt-0.5">Description of event 2</p>
                        <p class="text-xs text-black/40 mt-1">5 hours ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="relative"&gt;
    &lt;div class="absolute left-4 top-8 bottom-0 w-0.5 bg-black/10"&gt;&lt;/div&gt;
    &lt;div class="space-y-6"&gt;
        &lt;div class="flex items-start gap-3 relative"&gt;
            &lt;div class="w-8 h-8 rounded-full bg-black flex items-center justify-center flex-shrink-0 relative z-10"&gt;
                &lt;!-- Icon --&gt;
            &lt;/div&gt;
            &lt;div class="flex-1 min-w-0 pt-0.5"&gt;
                &lt;p class="text-sm font-medium text-black"&gt;Event&lt;/p&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- Activity Timeline -->
<div class="bg-white border border-black/10 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-black mb-4">Activity Timeline</h3>
    <p class="text-sm text-black/60 mb-4">Timeline for displaying user activities or system events.</p>

    <div class="mb-4">
        <div class="bg-white border border-black/10 rounded-lg">
            <div class="p-6 border-b border-black/10">
                <h3 class="text-lg font-semibold text-black">Recent Activity</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-black">
                            <span class="font-medium">New article</span> created
                        </p>
                        <p class="text-xs text-black/60 mt-0.5">2 hours ago</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-black">
                            <span class="font-medium">Article published</span>
                        </p>
                        <p class="text-xs text-black/60 mt-0.5">5 hours ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-black/5 rounded-lg p-4">
        <pre class="text-sm text-black overflow-x-auto"><code>&lt;div class="bg-white border border-black/10 rounded-lg"&gt;
    &lt;div class="p-6 border-b border-black/10"&gt;
        &lt;h3 class="text-lg font-semibold text-black"&gt;Recent Activity&lt;/h3&gt;
    &lt;/div&gt;
    &lt;div class="p-6 space-y-4"&gt;
        &lt;div class="flex items-start gap-3"&gt;
            &lt;div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center flex-shrink-0"&gt;
                &lt;!-- Icon --&gt;
            &lt;/div&gt;
            &lt;div class="flex-1 min-w-0"&gt;
                &lt;p class="text-sm text-black"&gt;
                    &lt;span class="font-medium"&gt;Event&lt;/span&gt; description
                &lt;/p&gt;
                &lt;p class="text-xs text-black/60 mt-0.5"&gt;Time ago&lt;/p&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>
@endsection
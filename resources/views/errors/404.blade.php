<x-layouts.synapse title="404 — Page Not Found">
<div class="min-h-[70vh] flex flex-col items-center justify-center text-center px-4">
    <p class="text-8xl font-bold text-ink-200 dark:text-ink-800 mb-2 select-none">404</p>
    <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100 mb-2">Page not found</h1>
    <p class="text-ink-500 dark:text-ink-400 mb-8 max-w-sm">The page you're looking for doesn't exist or was moved.</p>
    <div class="flex items-center gap-3">
        <a href="{{ route('home') }}" class="btn-primary px-5 py-2.5 text-sm">Go Home</a>
        <a href="{{ route('search') }}" class="btn btn-outline px-5 py-2.5 text-sm">Search</a>
    </div>
</div>
</x-layouts.synapse>

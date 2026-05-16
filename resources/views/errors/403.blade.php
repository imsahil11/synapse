<x-layouts.synapse title="403 — Access Denied">
<div class="min-h-[70vh] flex flex-col items-center justify-center text-center px-4">
    <p class="text-8xl font-bold text-ink-200 dark:text-ink-800 mb-2 select-none">403</p>
    <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100 mb-2">Access denied</h1>
    <p class="text-ink-500 dark:text-ink-400 mb-8 max-w-sm">You don't have permission to view this page.</p>
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn-primary px-5 py-2.5 text-sm">Go Back</a>
</div>
</x-layouts.synapse>

<x-layouts.synapse title="419 — Session Expired">
<div class="min-h-[70vh] flex flex-col items-center justify-center text-center px-4">
    <p class="text-8xl font-bold text-ink-200 dark:text-ink-800 mb-2 select-none">419</p>
    <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100 mb-2">Session expired</h1>
    <p class="text-ink-500 dark:text-ink-400 mb-8 max-w-sm">Your page session expired. Please refresh and try again.</p>
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}"
       class="btn-primary px-5 py-2.5 text-sm">Refresh</a>
</div>
</x-layouts.synapse>

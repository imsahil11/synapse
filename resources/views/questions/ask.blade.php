<x-layouts.synapse title="Ask a Question — Synapse">

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Ask a Question</h1>
        <p class="text-sm text-ink-500 mt-1">Be specific and clear — a well-asked question gets better answers.</p>
    </div>

    @if($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-rust/10 border border-rust/20 text-sm text-rust space-y-1">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('questions.store') }}" class="space-y-5">
        @csrf

        {{-- Title --}}
        <div class="card p-5">
            <label class="block text-sm font-semibold text-ink-800 dark:text-ink-200 mb-1">
                Question title <span class="text-rust">*</span>
            </label>
            <p class="text-xs text-ink-400 mb-3">Be specific — imagine you're asking a knowledgeable friend.</p>
            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
                placeholder="e.g. What is the difference between process and thread in Linux?"
                required
                class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-4 py-3 text-sm text-ink-800 dark:text-ink-200 focus:outline-none focus:ring-2 focus:ring-navy/50"
            >
        </div>

        {{-- Body --}}
        <div class="card p-5">
            <label class="block text-sm font-semibold text-ink-800 dark:text-ink-200 mb-1">
                Details <span class="text-rust">*</span>
            </label>
            <p class="text-xs text-ink-400 mb-3">Explain your question with context, what you've already tried, and what exactly you need help with.</p>
            <textarea
                name="body"
                rows="10"
                required
                placeholder="Describe your question in detail. Include code snippets if relevant (use ``` for code blocks)."
                class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-4 py-3 text-sm text-ink-800 dark:text-ink-200 font-mono focus:outline-none focus:ring-2 focus:ring-navy/50 resize-y"
            >{{ old('body') }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
            {{-- Subject --}}
            <div class="card p-5">
                <label class="block text-sm font-semibold text-ink-800 dark:text-ink-200 mb-3">Subject</label>
                <select name="subject_id"
                        class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-800 text-sm px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-navy/50">
                    <option value="">— Select —</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                        {{ $subject->icon }} {{ $subject->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Tags --}}
            <div class="card p-5">
                <label class="block text-sm font-semibold text-ink-800 dark:text-ink-200 mb-1">Tags</label>
                <p class="text-xs text-ink-400 mb-3">Comma-separated, e.g. <em>heaps, complexity, algorithms</em></p>
                <input
                    type="text"
                    name="tags"
                    value="{{ old('tags') }}"
                    placeholder="heaps, complexity, algorithms…"
                    class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-800 text-sm px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-navy/50"
                >
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="/questions" class="text-sm text-ink-500 hover:text-ink-700 transition-colors">← Back to Questions</a>
            <button type="submit" class="btn-primary px-8 py-2.5">Post Question</button>
        </div>
    </form>

</div>

</x-layouts.synapse>

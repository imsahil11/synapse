<x-layouts.synapse title="Documents — Synapse">

<div class="max-w-[1200px] mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-12 gap-6">

    {{-- Filter sidebar --}}
    <aside class="hidden lg:block lg:col-span-3 space-y-4">
        <div class="card p-4">
            <h3 class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Filter</h3>
            <div class="space-y-1 text-sm mb-4">
                <a href="/documents" class="block px-2 py-1.5 rounded-md {{ !request('subject') && !request('type') ? 'bg-navy/5 text-navy font-medium' : 'text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800' }}">All Docs</a>
                @foreach(['pdf','pptx','docx','xlsx'] as $type)
                <a href="/documents?type={{ $type }}"
                   class="flex items-center gap-2 px-2 py-1.5 rounded-md {{ request('type') === $type ? 'bg-navy/5 text-navy font-medium' : 'text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800' }}">
                    @php
                        $icons = ['pdf'=>'📄','pptx'=>'📊','docx'=>'📝','xlsx'=>'📈'];
                    @endphp
                    <span>{{ $icons[$type] ?? '📁' }}</span>
                    <span class="uppercase">{{ $type }}</span>
                </a>
                @endforeach
            </div>
            <p class="text-xs text-ink-400 mb-2">By Subject</p>
            <div class="space-y-1">
                @foreach($subjects as $subject)
                <a href="/documents?subject={{ $subject->slug }}"
                   class="flex items-center gap-2 px-2 py-1.5 rounded-md text-sm {{ request('subject') === $subject->slug ? 'bg-navy/5 text-navy font-medium' : 'text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800' }}">
                    <span>{{ $subject->icon }}</span><span class="truncate">{{ $subject->name }}</span>
                </a>
                @endforeach
            </div>
        </div>
        @auth
        <a href="/documents/upload" class="btn-primary block text-center w-full py-2.5 text-sm">+ Upload Document</a>
        @endauth
    </aside>

    {{-- Documents grid --}}
    <section class="lg:col-span-9 space-y-4">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Documents</h1>
                <p class="text-sm text-ink-500 mt-0.5">{{ $documents->total() }} file{{ $documents->total() !== 1 ? 's' : '' }}</p>
            </div>
            <form method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search documents…"
                       class="h-9 w-52 rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy/50">
                <button class="btn btn-ghost text-sm">Go</button>
            </form>
        </div>

        @if($documents->isEmpty())
        <div class="card py-20 text-center">
            <div class="text-5xl mb-4">📁</div>
            <h3 class="font-semibold text-ink-900 dark:text-ink-100 mb-1">No documents yet</h3>
            <p class="text-sm text-ink-500 mb-5">Share your notes, slides, or study materials.</p>
            @auth<a href="/documents/upload" class="btn-primary px-6 py-2">Upload First Document</a>@endauth
        </div>
        @else
        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($documents as $doc)
            <a href="{{ route('documents.show', $doc->id) }}" class="card group block p-5 hover:shadow-md transition-all hover:-translate-y-0.5">

                {{-- File type icon --}}
                <div class="flex items-start justify-between mb-3">
                    @php
                        $fileIcons = ['pdf'=>['📄','bg-red-50 dark:bg-red-900/20'],'pptx'=>['📊','bg-orange-50 dark:bg-orange-900/20'],'docx'=>['📝','bg-blue-50 dark:bg-blue-900/20'],'xlsx'=>['📈','bg-green-50 dark:bg-green-900/20']];
                        [$fi, $fb] = $fileIcons[$doc->file_type] ?? ['📁','bg-ink-50 dark:bg-ink-800'];
                    @endphp
                    <div class="w-10 h-10 rounded-lg {{ $fb }} flex items-center justify-center text-xl">{{ $fi }}</div>
                    <span class="text-[10px] uppercase font-bold text-ink-400 bg-ink-100 dark:bg-ink-800 px-2 py-0.5 rounded-md">{{ $doc->file_type }}</span>
                </div>

                @if($doc->subject)
                <span class="chip text-[10px] mb-2 inline-flex">{{ $doc->subject->icon }} {{ $doc->subject->code }}</span>
                @endif

                <h2 class="font-semibold text-ink-900 dark:text-ink-100 text-[14px] leading-snug group-hover:text-navy dark:group-hover:text-sky-400 transition-colors mb-2 line-clamp-2">
                    {{ $doc->title }}
                </h2>

                @if($doc->description)
                <p class="text-xs text-ink-500 dark:text-ink-400 line-clamp-2 mb-3">{{ $doc->description }}</p>
                @endif

                <div class="flex items-center justify-between text-xs text-ink-400 mt-auto pt-2 border-t border-ink-100 dark:border-ink-800">
                    <span>{{ $doc->file_size_human }}</span>
                    <span class="flex items-center gap-1">
                        <svg viewBox="0 0 16 16" width="11" fill="currentColor"><path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/><path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/></svg>
                        {{ $doc->downloads }}
                    </span>
                    <span>{{ $doc->vote_count }} ↑</span>
                </div>
            </a>
            @endforeach
        </div>

        @if($documents->hasPages())
        <div class="mt-4">{{ $documents->links() }}</div>
        @endif
        @endif
    </section>

</div>

</x-layouts.synapse>

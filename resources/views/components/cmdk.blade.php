{{-- Cmd+K global search palette — opens on ⌘K or Ctrl+K or clicking the search bar --}}
<div x-data="{
        query: '',
        results: [],
        selected: 0,
        loading: false,
        debounceTimer: null,

        async search() {
            if (this.query.length < 1) { this.results = []; return; }
            this.loading = true;
            try {
                const r = await fetch('{{ route('search.api') }}?q=' + encodeURIComponent(this.query), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const d = await r.json();
                this.results = d.results;
                this.selected = 0;
            } catch(e) {}
            this.loading = false;
        },

        debounceSearch() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => this.search(), 250);
        },

        navigate(dir) {
            if (!this.results.length) return;
            this.selected = (this.selected + dir + this.results.length) % this.results.length;
            this.$refs.list?.children[this.selected]?.scrollIntoView({ block: 'nearest' });
        },

        go() {
            if (this.results[this.selected]) {
                window.location.href = this.results[this.selected].url;
            } else if (this.query.length > 1) {
                window.location.href = '{{ route('search') }}?q=' + encodeURIComponent(this.query);
            }
        },

        close() {
            $dispatch('cmdk-closed');
            this.query = '';
            this.results = [];
        }
    }"
     x-show="cmdkOpen"
     x-cloak
     @cmdk-closed.window="cmdkOpen = false"
     @keydown.escape.window="cmdkOpen && (cmdkOpen = false)"
     @keydown.arrow-down.window="cmdkOpen && navigate(1)"
     @keydown.arrow-up.window="cmdkOpen && navigate(-1)"
     @keydown.enter.window="cmdkOpen && go()"
     class="fixed inset-0 z-[60] flex items-start justify-center pt-[15vh] px-4">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-ink-950/50 backdrop-blur-sm" @click="cmdkOpen = false"></div>

    {{-- Palette panel --}}
    <div class="relative w-full max-w-xl bg-white dark:bg-ink-900 rounded-2xl shadow-2xl border border-ink-200 dark:border-ink-700 overflow-hidden"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100">

        {{-- Search input --}}
        <div class="flex items-center gap-3 px-4 py-3 border-b border-ink-100 dark:border-ink-800">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-ink-400"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input
                type="text"
                placeholder="Search articles, questions, docs, people…"
                class="flex-1 bg-transparent text-sm text-ink-900 dark:text-ink-100 placeholder-ink-400 outline-none"
                x-model="query"
                @input="debounceSearch()"
                x-init="$nextTick(() => $el.focus())"
                x-effect="cmdkOpen && $nextTick(() => $el.focus())"
            />
            <span x-show="loading" class="text-xs text-ink-400">...</span>
            <button @click="cmdkOpen = false" class="text-xs text-ink-400 hover:text-ink-700 dark:hover:text-ink-200 px-1.5 py-0.5 rounded border border-ink-200 dark:border-ink-700">esc</button>
        </div>

        {{-- Results list --}}
        <div x-ref="list" class="max-h-80 overflow-y-auto py-1">

            <template x-if="results.length > 0">
                <div>
                    <template x-for="(item, idx) in results" :key="idx">
                        <a :href="item.url"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm transition-colors cursor-pointer"
                           :class="selected === idx ? 'bg-navy/5 dark:bg-navy/15 text-navy dark:text-sky-400' : 'text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800'"
                           @mouseenter="selected = idx">
                            <span class="text-base leading-none w-5 text-center" x-text="item.icon"></span>
                            <span class="flex-1 truncate" x-text="item.label"></span>
                            <span class="text-[10px] uppercase tracking-wider text-ink-400 shrink-0" x-text="item.type"></span>
                        </a>
                    </template>
                </div>
            </template>

            {{-- Empty state after typing something --}}
            <template x-if="query.length > 1 && results.length === 0 && !loading">
                <div class="px-4 py-8 text-center">
                    <p class="text-sm text-ink-500">No results for "<span class="font-medium text-ink-700 dark:text-ink-300" x-text="query"></span>"</p>
                    <a :href="'{{ route('search') }}?q=' + encodeURIComponent(query)"
                       class="mt-2 inline-block text-xs text-navy hover:underline">
                        Search all content →
                    </a>
                </div>
            </template>

            {{-- Idle state — show quick nav links --}}
            <template x-if="query.length === 0">
                <div class="px-4 py-3">
                    <p class="text-[10px] uppercase tracking-widest text-ink-400 mb-2">Quick links</p>
                    <div class="space-y-0.5">
                        @foreach([
                            ['📝', 'Articles',  route('articles.index')],
                            ['❓', 'Q&A',        route('questions.index')],
                            ['📄', 'Documents',  route('documents.index')],
                            ['👥', 'People',     route('people.index')],
                        ] as [$icon, $label, $href])
                        <a href="{{ $href }}" class="flex items-center gap-3 px-2 py-2 rounded-lg text-sm text-ink-600 dark:text-ink-400 hover:bg-ink-50 dark:hover:bg-ink-800 transition-colors">
                            <span class="text-base w-5 text-center">{{ $icon }}</span>
                            {{ $label }}
                        </a>
                        @endforeach
                    </div>
                </div>
            </template>
        </div>

        {{-- Footer hint --}}
        <div class="px-4 py-2 border-t border-ink-100 dark:border-ink-800 flex items-center gap-4 text-[10px] text-ink-400">
            <span><span class="kbd">↑↓</span> navigate</span>
            <span><span class="kbd">↵</span> open</span>
            <span><span class="kbd">esc</span> close</span>
            <a :href="'{{ route('search') }}?q=' + encodeURIComponent(query)" x-show="query.length > 1"
               class="ml-auto text-navy hover:underline">Full results →</a>
        </div>
    </div>
</div>

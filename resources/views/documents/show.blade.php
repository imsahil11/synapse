<x-layouts.synapse :title="$document->title . ' — Synapse'">

<div class="max-w-[1000px] mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-12 gap-8">

    {{-- Main content --}}
    <div class="lg:col-span-8 space-y-6">

        {{-- Document header card --}}
        <div class="card p-6">
            <div class="flex items-start gap-4">
                @php
                    $fileIcons = ['pdf'=>['📄','bg-red-100 dark:bg-red-900/30'],'pptx'=>['📊','bg-orange-100 dark:bg-orange-900/30'],'ppt'=>['📊','bg-orange-100 dark:bg-orange-900/30'],'docx'=>['📝','bg-blue-100 dark:bg-blue-900/30'],'doc'=>['📝','bg-blue-100 dark:bg-blue-900/30'],'xlsx'=>['📈','bg-green-100 dark:bg-green-900/30'],'xls'=>['📈','bg-green-100 dark:bg-green-900/30']];
                    [$fi, $fb] = $fileIcons[$document->file_type] ?? ['📁','bg-ink-100 dark:bg-ink-800'];
                @endphp
                <div class="w-14 h-14 rounded-xl {{ $fb }} flex items-center justify-center text-3xl shrink-0">{{ $fi }}</div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        @if($document->subject)
                        <span class="chip text-[10px]">{{ $document->subject->icon }} {{ $document->subject->code }}</span>
                        @endif
                        <span class="text-[10px] uppercase font-bold text-ink-400 bg-ink-100 dark:bg-ink-800 px-2 py-0.5 rounded">{{ $document->file_type }}</span>
                    </div>
                    <h1 class="text-xl font-bold text-ink-900 dark:text-ink-100 leading-tight mb-2">
                        {{ $document->title }}
                    </h1>
                    @if($document->description)
                    <p class="text-sm text-ink-600 dark:text-ink-400">{{ $document->description }}</p>
                    @endif
                </div>
            </div>

            {{-- Tags --}}
            @if($document->tags->isNotEmpty())
            <div class="flex flex-wrap gap-1.5 mt-4">
                @foreach($document->tags as $tag)
                <span class="chip text-xs">{{ $tag->name }}</span>
                @endforeach
            </div>
            @endif

            {{-- Stats row --}}
            <div class="flex items-center gap-4 mt-5 pt-4 border-t border-ink-100 dark:border-ink-800 text-xs text-ink-500">
                <span>{{ $document->file_size_human }}</span>
                <span>·</span>
                <span>{{ $document->downloads }} downloads</span>
                <span>·</span>
                <span>{{ $document->vote_count }} votes</span>
                <span>·</span>
                <span>{{ $document->created_at->format('d M Y') }}</span>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 mt-4">
                <a href="{{ route('documents.download', $document->id) }}"
                   class="btn-primary flex items-center gap-2 px-5 py-2.5 text-sm">
                    <svg viewBox="0 0 16 16" width="14" fill="currentColor"><path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/><path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/></svg>
                    Download
                </a>

                {{-- Vote --}}
                <div x-data="{
                         vote: {{ $userVote ?? 'null' }},
                         count: {{ $document->vote_count }},
                         async cast(val) {
                             if (!{{ Auth::check() ? 'true' : 'false' }}) { $dispatch('open-auth','login'); return; }
                             const prev = this.vote;
                             this.vote  = (prev === val) ? null : val;
                             this.count += (this.vote===1?1:this.vote===-1?-1:0) - (prev===1?1:prev===-1?-1:0);
                             await fetch('/votes', { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'}, body: JSON.stringify({votable_type:'document', votable_id:{{ $document->id }}, value:1}) });
                         }
                     }" class="flex items-center">
                    <button @click="cast(1)"
                            :class="vote===1 ? 'bg-teal text-white' : 'bg-teal/10 text-teal hover:bg-teal/20'"
                            class="flex items-center gap-1.5 px-4 py-2.5 rounded-lg text-sm font-medium transition-colors">
                        <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path d="M7.247 4.86l-4.796 5.481c-.566.647-.106 1.659.753 1.659h9.592a1 1 0 0 0 .753-1.659l-4.796-5.48a1 1 0 0 0-1.506 0z"/></svg>
                        <span x-text="count"></span> Helpful
                    </button>
                </div>

                {{-- Bookmark toggle --}}
                <div x-data="{ saved: {{ $isBookmarked ? 'true' : 'false' }}, busy: false }">
                    <button @click="
                        @auth
                            if (busy) return;
                            busy = true;
                            fetch('{{ route('bookmarks.toggle') }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ bookmarkable_type: 'document', bookmarkable_id: {{ $document->id }} })
                            }).then(r => r.json()).then(d => { saved = d.bookmarked; }).finally(() => busy = false);
                        @else
                            $dispatch('open-auth', 'login')
                        @endauth
                        "
                        :class="saved ? 'border-navy text-navy' : ''"
                        :disabled="busy"
                        class="btn btn-outline text-sm px-4 py-2.5 flex items-center gap-1.5 disabled:opacity-60">
                        <svg viewBox="0 0 16 16" width="13" :fill="saved ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1"><path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5V2z"/></svg>
                        <span x-text="saved ? 'Saved' : 'Save'"></span>
                    </button>
                </div>

                @auth
                @if(Auth::id() === $document->user_id)
                <form method="POST" action="{{ route('documents.destroy', $document->id) }}"
                      onsubmit="return confirm('Delete this document? The file will be removed from Cloudinary.')">
                    @csrf @method('DELETE')
                    <button class="btn text-sm px-4 py-2.5 text-rust border-rust/30 hover:bg-rust/5">Delete</button>
                </form>
                @endif
                @endauth
            </div>
        </div>

        {{-- Document preview via Google Docs Viewer (supports pdf, doc, docx, ppt, pptx, xls, xlsx) --}}
        @php
            $previewableTypes = ['pdf','doc','docx','ppt','pptx','xls','xlsx'];
            $canPreview = in_array(strtolower($document->file_type), $previewableTypes);
            $previewUrl  = 'https://docs.google.com/viewer?url=' . urlencode($document->file_url) . '&embedded=true';
        @endphp
        @if($canPreview)
        <div class="card overflow-hidden">
            <div class="px-4 py-3 border-b border-ink-100 dark:border-ink-800 flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-widest text-ink-400">Preview</p>
                <a href="{{ route('documents.download', $document->id) }}"
                   class="text-xs text-navy hover:underline">Download instead →</a>
            </div>
            <div style="height: 650px;">
                <iframe
                    src="{{ $previewUrl }}"
                    class="w-full h-full"
                    style="border: none;"
                    title="{{ $document->title }}"
                    loading="lazy"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
        @endif

        {{-- Similar documents --}}
        @if($similarDocuments->isNotEmpty())
        <div class="card p-5">
            <h3 class="text-sm font-semibold text-ink-800 dark:text-ink-200 mb-4">You might also like</h3>
            <div class="space-y-3">
                @foreach($similarDocuments as $sim)
                @php
                    $simIcons = ['pdf'=>['📄','bg-red-100 dark:bg-red-900/30'],'pptx'=>['📊','bg-orange-100 dark:bg-orange-900/30'],'ppt'=>['📊','bg-orange-100 dark:bg-orange-900/30'],'docx'=>['📝','bg-blue-100 dark:bg-blue-900/30'],'doc'=>['📝','bg-blue-100 dark:bg-blue-900/30'],'xlsx'=>['📈','bg-green-100 dark:bg-green-900/30'],'xls'=>['📈','bg-green-100 dark:bg-green-900/30']];
                    [$si, $sb] = $simIcons[$sim->file_type] ?? ['📁','bg-ink-100 dark:bg-ink-800'];
                @endphp
                <a href="{{ route('documents.show', $sim->id) }}"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-ink-50 dark:hover:bg-ink-800/50 transition-colors group">
                    <div class="w-9 h-9 rounded-lg {{ $sb }} flex items-center justify-center text-xl shrink-0">{{ $si }}</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-ink-800 dark:text-ink-200 truncate group-hover:text-navy">{{ $sim->title }}</p>
                        <p class="text-xs text-ink-400">{{ $sim->file_size_human }} · {{ $sim->downloads }} downloads</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar --}}
    <aside class="hidden lg:block lg:col-span-4 space-y-4">

        {{-- Uploader card --}}
        <div class="card p-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Uploaded by</p>
            <div class="flex items-center gap-3">
                @if($document->user->avatar)
                    <img src="{{ $document->user->avatar }}" class="w-10 h-10 rounded-full object-cover" alt="">
                @else
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-navy to-teal flex items-center justify-center text-white font-semibold">
                        {{ strtoupper(substr($document->user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <a href="/u/{{ $document->user->username ?? $document->user->id }}"
                       class="font-semibold text-sm text-ink-900 dark:text-ink-100 hover:text-navy">
                        {{ $document->user->name }}
                    </a>
                    <p class="text-xs text-ink-500">{{ number_format($document->user->reputation ?? 0) }} rep</p>
                </div>
            </div>
        </div>

        {{-- Document details --}}
        <div class="card p-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-ink-400 mb-3">Details</p>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-ink-500">File type</dt>
                    <dd class="font-medium uppercase text-ink-800 dark:text-ink-200">{{ $document->file_type }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-ink-500">File size</dt>
                    <dd class="font-medium text-ink-800 dark:text-ink-200">{{ $document->file_size_human }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-ink-500">Downloads</dt>
                    <dd class="font-medium text-ink-800 dark:text-ink-200">{{ number_format($document->downloads) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-ink-500">Uploaded</dt>
                    <dd class="font-medium text-ink-800 dark:text-ink-200">{{ $document->created_at->format('d M Y') }}</dd>
                </div>
                @if($document->subject)
                <div class="flex justify-between">
                    <dt class="text-ink-500">Subject</dt>
                    <dd class="font-medium text-ink-800 dark:text-ink-200">{{ $document->subject->name }}</dd>
                </div>
                @endif
            </dl>
        </div>

    </aside>

</div>

</x-layouts.synapse>

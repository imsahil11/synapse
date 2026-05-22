<x-layouts.synapse title="Write Article — Synapse">

<div class="max-w-4xl mx-auto px-4 py-8"
     x-data="articleEditor({{ Js::from(old('content', '')) }})">

    <form method="POST" action="{{ route('articles.store') }}" id="article-form">
        @csrf

        {{-- ── Header bar ──────────────────────────────────────────── --}}
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Write Article</h1>
                <p class="text-xs text-ink-400 mt-0.5" x-text="wordCount + ' words · ' + readTime + ' min read'"></p>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" name="action" value="draft" class="btn btn-outline text-sm px-4">
                    Save Draft
                </button>
                <button type="submit" name="action" value="publish" class="btn-primary text-sm px-5">
                    Publish →
                </button>
            </div>
        </div>

        {{-- Validation errors --}}
        @if($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-rust/10 border border-rust/20 text-sm text-rust space-y-1">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ── Editor column ─────────────────────────────────────── --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Title --}}
                <input
                    type="text"
                    name="title"
                    placeholder="Article title…"
                    value="{{ old('title') }}"
                    class="w-full text-2xl font-bold bg-transparent border-none outline-none ring-0 placeholder-ink-300 dark:placeholder-ink-600 text-ink-900 dark:text-ink-100 focus:ring-0 p-0"
                    required
                >

                {{-- Excerpt --}}
                <textarea
                    name="excerpt"
                    placeholder="Short description (shown in feed previews)…"
                    rows="2"
                    maxlength="400"
                    class="w-full text-sm bg-transparent border-none outline-none ring-0 placeholder-ink-300 dark:placeholder-ink-600 text-ink-600 dark:text-ink-400 focus:ring-0 p-0 resize-none"
                >{{ old('excerpt') }}</textarea>

                <div class="border-t border-ink-200 dark:border-ink-700 pt-4">

                    {{-- Toolbar --}}
                    <div class="flex flex-wrap items-center gap-0.5 mb-3 p-1.5 bg-ink-50 dark:bg-ink-900 rounded-lg border border-ink-200 dark:border-ink-700">

                        {{-- Headings --}}
                        @foreach([1,2,3] as $h)
                        <button type="button" @click="setHeading({{ $h }})"
                                :class="isActive('heading', {level: {{ $h }} }) ? 'bg-ink-200 dark:bg-ink-700 text-ink-900 dark:text-ink-100' : ''"
                                class="px-2 py-1 rounded text-xs font-bold text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors">
                            H{{ $h }}
                        </button>
                        @endforeach

                        <div class="w-px h-5 bg-ink-200 dark:bg-ink-700 mx-1"></div>

                        {{-- Inline marks --}}
                        <button type="button" @click="toggleBold()"
                                :class="isActive('bold') ? 'bg-ink-200 dark:bg-ink-700' : ''"
                                class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-600 dark:text-ink-400">
                            <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path d="M8.21 13c2.106 0 3.412-1.087 3.412-2.823 0-1.306-.984-2.283-2.324-2.386v-.055a2.176 2.176 0 0 0 1.852-2.14c0-1.51-1.162-2.46-3.014-2.46H3.843V13H8.21zM5.908 4.674h1.696c.963 0 1.517.451 1.517 1.244 0 .834-.629 1.32-1.73 1.32H5.908V4.673zm0 6.788V8.598h1.73c1.217 0 1.88.492 1.88 1.415 0 .943-.643 1.449-1.832 1.449H5.907z"/></svg>
                        </button>
                        <button type="button" @click="toggleItalic()"
                                :class="isActive('italic') ? 'bg-ink-200 dark:bg-ink-700' : ''"
                                class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-600 dark:text-ink-400">
                            <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path d="M7.991 11.674 9.53 4.455c.123-.595.246-.71 1.347-.807l.11-.52H7.211l-.11.52c1.06.096 1.128.212 1.005.807L6.57 11.674c-.123.595-.246.71-1.346.806l-.11.52h3.774l.11-.52c-1.06-.095-1.129-.211-1.006-.806z"/></svg>
                        </button>
                        <button type="button" @click="toggleStrike()"
                                :class="isActive('strike') ? 'bg-ink-200 dark:bg-ink-700' : ''"
                                class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-600 dark:text-ink-400">
                            <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path d="M6.333 5.686c0 .31.083.581.27.814H5.166a2.776 2.776 0 0 1-.099-.76c0-1.627 1.436-2.768 3.48-2.768 1.969 0 3.39 1.175 3.39 2.895 0 .983-.578 1.688-1.268 2.003v.048c.563.14.858.705.858 1.35 0 1.55-1.302 2.738-3.49 2.738-1.82 0-3.516-1.049-3.516-2.862h1.307c0 1.066.972 1.729 2.143 1.729 1.3 0 2.064-.631 2.064-1.566 0-.979-.72-1.529-2.064-1.529H8.261V8.07H9.5c1.06 0 1.607-.551 1.607-1.369 0-.871-.654-1.358-1.91-1.358-1.099 0-1.864.5-1.864 1.343zM7.5 8.5h1.037M4 8.5h9"/></svg>
                        </button>
                        <button type="button" @click="toggleCode()"
                                :class="isActive('code') ? 'bg-ink-200 dark:bg-ink-700' : ''"
                                class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-600 dark:text-ink-400">
                            <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path d="M5.854 4.854a.5.5 0 1 0-.708-.708l-3.5 3.5a.5.5 0 0 0 0 .708l3.5 3.5a.5.5 0 0 0 .708-.708L2.707 8l3.147-3.146zm4.292 0a.5.5 0 0 1 .708-.708l3.5 3.5a.5.5 0 0 1 0 .708l-3.5 3.5a.5.5 0 0 1-.708-.708L13.293 8l-3.147-3.146z"/></svg>
                        </button>

                        <div class="w-px h-5 bg-ink-200 dark:bg-ink-700 mx-1"></div>

                        {{-- Lists + blockquote --}}
                        <button type="button" @click="toggleBulletList()"
                                :class="isActive('bulletList') ? 'bg-ink-200 dark:bg-ink-700' : ''"
                                class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-600 dark:text-ink-400">
                            <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path fill-rule="evenodd" d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/></svg>
                        </button>
                        <button type="button" @click="toggleOrderedList()"
                                :class="isActive('orderedList') ? 'bg-ink-200 dark:bg-ink-700' : ''"
                                class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-600 dark:text-ink-400">
                            <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path fill-rule="evenodd" d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zM1 12.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5zM1 8a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1A.5.5 0 0 1 1 8zm0-4a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1A.5.5 0 0 1 1 4z"/></svg>
                        </button>
                        <button type="button" @click="toggleBlockquote()"
                                :class="isActive('blockquote') ? 'bg-ink-200 dark:bg-ink-700' : ''"
                                class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-600 dark:text-ink-400">
                            <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path d="M12 12a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1h-1.388c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 9 7.558V11a1 1 0 0 0 1 1h2Zm-6 0a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1H4.612c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 3 7.558V11a1 1 0 0 0 1 1h2Z"/></svg>
                        </button>
                        <button type="button" @click="toggleCodeBlock()"
                                :class="isActive('codeBlock') ? 'bg-ink-200 dark:bg-ink-700' : ''"
                                class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-600 dark:text-ink-400">
                            <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z"/><path d="M6.854 4.646a.5.5 0 0 1 0 .708L4.207 8l2.647 2.646a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 0 1 .708 0zm2.292 0a.5.5 0 0 0 0 .708L11.793 8l-2.647 2.646a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708 0z"/></svg>
                        </button>
                        <button type="button" @click="setLink()"
                                :class="isActive('link') ? 'bg-ink-200 dark:bg-ink-700' : ''"
                                class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-600 dark:text-ink-400">
                            <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z"/><path d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z"/></svg>
                        </button>

                        <div class="ml-auto flex items-center gap-0.5">
                            <button type="button" @click="undo()" class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-400">
                                <svg viewBox="0 0 16 16" width="13" fill="currentColor"><path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2v1z"/><path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466z"/></svg>
                            </button>
                            <button type="button" @click="redo()" class="p-1.5 rounded hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors text-ink-400">
                                <svg viewBox="0 0 16 16" width="13" fill="currentColor" style="transform:scaleX(-1)"><path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2v1z"/><path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466z"/></svg>
                            </button>
                        </div>
                    </div>

                    {{-- TipTap editor mount point --}}
                    <div x-ref="editorEl"
                         class="min-h-[400px] prose prose-ink dark:prose-invert max-w-none focus:outline-none
                                [&_.ProseMirror]:outline-none [&_.ProseMirror]:min-h-[400px] [&_.ProseMirror]:p-0">
                    </div>

                    {{-- Hidden content input — value kept in sync by editor.js onUpdate --}}
                    <textarea id="content-input" name="content" class="hidden">{{ old('content') }}</textarea>
                </div>

            </div>

            {{-- ── Settings sidebar ───────────────────────────────────── --}}
            <aside class="space-y-4">

                {{-- Subject --}}
                <div class="card p-4">
                    <label class="block text-xs font-semibold uppercase tracking-widest text-ink-400 mb-2">Subject</label>
                    <select name="subject_id"
                            class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-800 text-sm text-ink-800 dark:text-ink-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-navy/50">
                        <option value="">— Select subject —</option>
                        @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->icon }} {{ $subject->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tags --}}
                <div class="card p-4">
                    <label class="block text-xs font-semibold uppercase tracking-widest text-ink-400 mb-2">Tags</label>
                    <input
                        type="text"
                        name="tags"
                        value="{{ old('tags') }}"
                        placeholder="React, Hooks, Performance…"
                        class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-800 text-sm text-ink-800 dark:text-ink-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-navy/50"
                    >
                    <p class="text-[10px] text-ink-400 mt-1.5">Comma-separated, max 5</p>
                </div>

                {{-- Publish actions --}}
                <div class="card p-4 space-y-2">
                    <button type="submit" name="action" value="publish" class="btn-primary w-full py-2.5 text-sm">
                        Publish Article
                    </button>
                    <button type="submit" name="action" value="draft" class="btn btn-outline w-full py-2.5 text-sm">
                        Save as Draft
                    </button>
                    <a href="/articles" class="block text-center text-xs text-ink-400 hover:text-ink-600 mt-1">
                        Cancel
                    </a>
                </div>

            </aside>

        </div>
    </form>

</div>

{{-- TipTap styles --}}
<style>
/* Placeholder — TipTap v3 uses .is-empty on the node and data-placeholder attribute */
.ProseMirror p.is-empty::before,
.ProseMirror h1.is-empty::before,
.ProseMirror h2.is-empty::before,
.ProseMirror h3.is-empty::before {
    content: attr(data-placeholder);
    float: left;
    color: #9ca3af;
    pointer-events: none;
    height: 0;
}
/* Hide placeholder when editor has more than one node (showOnlyCurrent = true handles JS side) */
.ProseMirror:not(.is-editor-empty) p.is-empty:not(:focus)::before { display: none; }

.ProseMirror:focus { outline: none; }
.ProseMirror { min-height: 400px; }
.ProseMirror p { margin: 0.5rem 0; }
.ProseMirror h1 { font-size: 1.75rem; font-weight: 700; margin: 1rem 0 0.5rem; }
.ProseMirror h2 { font-size: 1.4rem;  font-weight: 700; margin: 1rem 0 0.5rem; }
.ProseMirror h3 { font-size: 1.15rem; font-weight: 600; margin: 0.75rem 0 0.5rem; }
.ProseMirror strong { font-weight: 700; }
.ProseMirror em { font-style: italic; }
.ProseMirror s  { text-decoration: line-through; }
.ProseMirror code { background: #f1f3f5; padding: 0.1em 0.35em; border-radius: 4px; font-size: 0.875em; font-family: monospace; }
.dark .ProseMirror code { background: #2d3748; color: #e2e8f0; }
.ProseMirror pre { background: #1e1e2e; color: #cdd6f4; padding: 1rem; border-radius: 8px; overflow-x: auto; margin: 0.75rem 0; }
.ProseMirror pre code { background: transparent; padding: 0; }
.ProseMirror blockquote { border-left: 3px solid #d1d5db; padding-left: 1rem; color: #6b7280; font-style: italic; margin: 0.75rem 0; }
.ProseMirror ul { list-style: disc; padding-left: 1.5rem; margin: 0.5rem 0; }
.ProseMirror ol { list-style: decimal; padding-left: 1.5rem; margin: 0.5rem 0; }
.ProseMirror li { margin: 0.25rem 0; }
.ProseMirror a { color: #1e3a5f; text-decoration: underline; }
.dark .ProseMirror { color: #e2e8f0; }
.dark .ProseMirror a { color: #93c5fd; }
.dark .ProseMirror blockquote { border-color: #4b5563; color: #9ca3af; }
</style>

</x-layouts.synapse>

<x-layouts.synapse :title="'Edit: ' . $article->title . ' — Synapse'">

<div class="max-w-4xl mx-auto px-4 py-8"
     x-data="articleEditor({{ Js::from($article->content) }})">

    <form method="POST" action="{{ route('articles.update', $article->slug) }}" id="article-form">
        @csrf
        @method('PUT')

        {{-- Header bar --}}
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Edit Article</h1>
                <p class="text-xs text-ink-400 mt-0.5">
                    <span x-text="wordCount + ' words · ' + readTime + ' min read'"></span>
                    @if($article->status === 'draft')
                        · <span class="text-amber-500 font-medium">Draft</span>
                    @else
                        · <span class="text-teal font-medium">Published {{ $article->published_at?->diffForHumans() }}</span>
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-ghost text-sm">
                    Preview
                </a>
                <button type="submit" name="action" value="draft" class="btn btn-outline text-sm px-4">
                    Save Draft
                </button>
                <button type="submit" name="action" value="publish" class="btn-primary text-sm px-5">
                    {{ $article->status === 'published' ? 'Update' : 'Publish' }} →
                </button>
            </div>
        </div>

        @if($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-rust/10 border border-rust/20 text-sm text-rust space-y-1">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-4">

                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $article->title) }}"
                    placeholder="Article title…"
                    class="w-full text-2xl font-bold bg-transparent border-none outline-none ring-0 placeholder-ink-300 dark:placeholder-ink-600 text-ink-900 dark:text-ink-100 focus:ring-0 p-0"
                    required
                >

                <textarea
                    name="excerpt"
                    rows="2"
                    maxlength="400"
                    placeholder="Short description…"
                    class="w-full text-sm bg-transparent border-none outline-none ring-0 placeholder-ink-300 dark:placeholder-ink-600 text-ink-600 dark:text-ink-400 focus:ring-0 p-0 resize-none"
                >{{ old('excerpt', $article->excerpt) }}</textarea>

                <div class="border-t border-ink-200 dark:border-ink-700 pt-4">
                    {{-- Toolbar identical to create --}}
                    <div class="flex flex-wrap items-center gap-0.5 mb-3 p-1.5 bg-ink-50 dark:bg-ink-900 rounded-lg border border-ink-200 dark:border-ink-700">
                        @foreach([1,2,3] as $h)
                        <button type="button" @click="setHeading({{ $h }})" :class="isActive('heading',{level:{{ $h }}}) ? 'bg-ink-200 dark:bg-ink-700' : ''" class="px-2 py-1 rounded text-xs font-bold text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-800">H{{ $h }}</button>
                        @endforeach
                        <div class="w-px h-5 bg-ink-200 dark:bg-ink-700 mx-1"></div>
                        <button type="button" @click="toggleBold()"        :class="isActive('bold')        ? 'bg-ink-200 dark:bg-ink-700':''">B</button>
                        <button type="button" @click="toggleItalic()"      :class="isActive('italic')      ? 'bg-ink-200 dark:bg-ink-700':''"><em>I</em></button>
                        <button type="button" @click="toggleCode()"        :class="isActive('code')        ? 'bg-ink-200 dark:bg-ink-700':''"><code>&lt;/&gt;</code></button>
                        <div class="w-px h-5 bg-ink-200 dark:bg-ink-700 mx-1"></div>
                        <button type="button" @click="toggleBulletList()"  :class="isActive('bulletList')  ? 'bg-ink-200 dark:bg-ink-700':''">•</button>
                        <button type="button" @click="toggleCodeBlock()"   :class="isActive('codeBlock')   ? 'bg-ink-200 dark:bg-ink-700':''">```</button>
                        <button type="button" @click="toggleBlockquote()"  :class="isActive('blockquote')  ? 'bg-ink-200 dark:bg-ink-700':''">❝</button>
                        <button type="button" @click="setLink()">🔗</button>
                        <div class="ml-auto flex gap-0.5">
                            <button type="button" @click="undo()">↩</button>
                            <button type="button" @click="redo()">↪</button>
                        </div>
                    </div>

                    <div x-ref="editorEl" class="min-h-[400px] prose prose-ink dark:prose-invert max-w-none [&_.ProseMirror]:outline-none [&_.ProseMirror]:min-h-[400px] [&_.ProseMirror]:p-0"></div>
                    <textarea id="content-input" name="content" class="hidden">{{ old('content', $article->content) }}</textarea>
                </div>
            </div>

            <aside class="space-y-4">
                <div class="card p-4">
                    <label class="block text-xs font-semibold uppercase tracking-widest text-ink-400 mb-2">Subject</label>
                    <select name="subject_id" class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-800 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-navy/50">
                        <option value="">— None —</option>
                        @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ (old('subject_id', $article->subject_id)) == $subject->id ? 'selected' : '' }}>
                            {{ $subject->icon }} {{ $subject->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="card p-4">
                    <label class="block text-xs font-semibold uppercase tracking-widest text-ink-400 mb-2">Tags</label>
                    <input type="text" name="tags"
                           value="{{ old('tags', $article->tags->pluck('name')->join(', ')) }}"
                           placeholder="React, Hooks…"
                           class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-800 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-navy/50">
                </div>

                <div class="card p-4 space-y-2">
                    <button type="submit" name="action" value="publish" class="btn-primary w-full py-2.5 text-sm">
                        {{ $article->status === 'published' ? 'Update Article' : 'Publish Article' }}
                    </button>
                    <button type="submit" name="action" value="draft" class="btn btn-outline w-full py-2.5 text-sm">Save Draft</button>
                    <form method="POST" action="{{ route('articles.destroy', $article->slug) }}"
                          onsubmit="return confirm('Delete this article? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full text-center text-xs text-rust hover:underline py-1">Delete Article</button>
                    </form>
                </div>
            </aside>
        </div>
    </form>
</div>

<style>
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

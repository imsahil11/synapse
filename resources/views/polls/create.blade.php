<x-layouts.synapse title="Create Poll — Synapse">
<div class="max-w-2xl mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-[22px] font-semibold tracking-tight text-ink-950 dark:text-ink-50">Create a poll</h1>
        <p class="text-[13px] text-ink-500 mt-0.5">Ask the community a question and collect votes.</p>
    </div>

    @if($errors->any())
    <div class="mb-5 p-4 rounded-xl bg-rust/10 border border-rust/20 text-sm text-rust space-y-1">
        @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('polls.store') }}"
          x-data="{
              options: ['', ''],
              addOption() { if (this.options.length < 6) this.options.push(''); },
              removeOption(i) { if (this.options.length > 2) this.options.splice(i, 1); }
          }">
        @csrf

        <div class="card p-6 space-y-5">

            {{-- Question --}}
            <div>
                <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Question *</label>
                <input type="text" name="question" value="{{ old('question') }}" required maxlength="300"
                       placeholder="What do you want to ask the community?"
                       class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 transition-colors">
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Description <span class="normal-case text-ink-400">(optional)</span></label>
                <textarea name="description" rows="2" maxlength="1000"
                          placeholder="Add more context…"
                          class="w-full rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 resize-none transition-colors">{{ old('description') }}</textarea>
            </div>

            {{-- Options --}}
            <div>
                <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-2">Options * <span class="normal-case text-ink-400">(2–6)</span></label>
                <div class="space-y-2">
                    <template x-for="(opt, i) in options" :key="i">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full border border-ink-200 dark:border-ink-700 flex items-center justify-center text-[11px] text-ink-400 shrink-0 select-none" x-text="i + 1"></span>
                            <input type="text" :name="'options[' + i + ']'" x-model="options[i]"
                                   :placeholder="'Option ' + (i + 1)"
                                   maxlength="150"
                                   class="flex-1 h-9 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 transition-colors">
                            <button type="button" @click="removeOption(i)"
                                    x-show="options.length > 2"
                                    class="w-7 h-7 inline-flex items-center justify-center rounded text-ink-400 hover:text-rust hover:bg-rust/5 transition-colors shrink-0">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                </div>
                <button type="button" @click="addOption()" x-show="options.length < 6"
                        class="mt-2.5 flex items-center gap-1.5 text-[12.5px] text-ink-500 hover:text-ink-800 dark:hover:text-ink-200 transition-colors">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    Add option
                </button>
            </div>

            {{-- Subject + closing date --}}
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Subject <span class="normal-case text-ink-400">(optional)</span></label>
                    <select name="subject_id"
                            class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 transition-colors">
                        <option value="">— None —</option>
                        @foreach($subjects as $s)
                        <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Closes at <span class="normal-case text-ink-400">(optional)</span></label>
                    <input type="datetime-local" name="closes_at" value="{{ old('closes_at') }}"
                           class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 transition-colors">
                </div>
            </div>

        </div>

        <div class="flex items-center justify-between mt-5">
            <a href="{{ url()->previous() }}" class="text-[13px] text-ink-500 hover:text-ink-700 dark:hover:text-ink-300 transition-colors">← Back</a>
            <button type="submit" class="btn btn-primary h-9 px-6">Create poll</button>
        </div>

    </form>
</div>
</x-layouts.synapse>

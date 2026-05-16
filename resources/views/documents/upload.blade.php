<x-layouts.synapse title="Upload Document — Synapse">

<div class="max-w-2xl mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-ink-900 dark:text-ink-100">Upload Document</h1>
        <p class="text-sm text-ink-500 mt-1">Share notes, slides, assignments, or any study material.</p>
    </div>

    @if($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-rust/10 border border-rust/20 text-sm text-rust space-y-1">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data"
          class="space-y-5"
          x-data="{
              file: null,
              preview: null,
              dragOver: false,
              handleFile(f) {
                  this.file = f;
                  if (f && f.type.startsWith('image/')) {
                      const r = new FileReader();
                      r.onload = e => this.preview = e.target.result;
                      r.readAsDataURL(f);
                  } else { this.preview = null; }
              }
          }">
        @csrf

        {{-- Drag-and-drop upload zone --}}
        <div class="card p-5">
            <label class="block text-sm font-semibold text-ink-800 dark:text-ink-200 mb-3">
                File <span class="text-rust">*</span>
            </label>
            <div
                @dragover.prevent="dragOver = true"
                @dragleave="dragOver = false"
                @drop.prevent="dragOver = false; handleFile($event.dataTransfer.files[0])"
                :class="dragOver ? 'border-navy bg-navy/5' : 'border-ink-200 dark:border-ink-700 bg-ink-50 dark:bg-ink-900'"
                class="border-2 border-dashed rounded-xl p-8 text-center transition-colors cursor-pointer"
                @click="$refs.fileInput.click()"
            >
                <input
                    type="file"
                    name="file"
                    x-ref="fileInput"
                    @change="handleFile($event.target.files[0])"
                    accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.mp4,.zip"
                    class="sr-only"
                    required
                >

                <div x-show="!file">
                    <svg class="w-12 h-12 mx-auto text-ink-300 dark:text-ink-600 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 16v-8m0 0-3 3m3-3 3 3"/><path d="M20 16.7A5 5 0 0 0 18 7h-1.26A8 8 0 1 0 4 15.25" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <p class="text-sm font-medium text-ink-600 dark:text-ink-400">Drop file here or <span class="text-navy">browse</span></p>
                    <p class="text-xs text-ink-400 mt-1">PDF, DOCX, PPTX, XLSX, images — max 50 MB</p>
                </div>

                <div x-show="file" x-cloak class="flex items-center gap-3 justify-center">
                    <div class="text-3xl" x-text="
                        file?.name.endsWith('.pdf') ? '📄' :
                        file?.name.match(/\.pptx?$/) ? '📊' :
                        file?.name.match(/\.docx?$/) ? '📝' :
                        file?.name.match(/\.xlsx?$/) ? '📈' :
                        file?.type.startsWith('image/') ? '🖼️' : '📁'
                    "></div>
                    <div class="text-left">
                        <p class="text-sm font-medium text-ink-800 dark:text-ink-200" x-text="file?.name"></p>
                        <p class="text-xs text-ink-400" x-text="file ? (file.size / 1024 / 1024).toFixed(2) + ' MB' : ''"></p>
                    </div>
                    <button type="button" @click.stop="file = null; $refs.fileInput.value = ''"
                            class="ml-2 text-rust text-xs hover:underline">Remove</button>
                </div>
            </div>
        </div>

        {{-- Title --}}
        <div class="card p-5">
            <label class="block text-sm font-semibold text-ink-800 dark:text-ink-200 mb-1">
                Title <span class="text-rust">*</span>
            </label>
            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
                required
                placeholder="e.g. DBMS Unit 3 — Normalization Notes"
                class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-4 py-3 text-sm text-ink-800 dark:text-ink-200 focus:outline-none focus:ring-2 focus:ring-navy/50"
            >
        </div>

        {{-- Description --}}
        <div class="card p-5">
            <label class="block text-sm font-semibold text-ink-800 dark:text-ink-200 mb-1">Description</label>
            <textarea
                name="description"
                rows="3"
                maxlength="1000"
                placeholder="Briefly describe what's in this document…"
                class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-4 py-3 text-sm text-ink-800 dark:text-ink-200 focus:outline-none focus:ring-2 focus:ring-navy/50 resize-y"
            >{{ old('description') }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
            {{-- Subject --}}
            <div class="card p-5">
                <label class="block text-sm font-semibold text-ink-800 dark:text-ink-200 mb-2">Subject</label>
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
                <input
                    type="text"
                    name="tags"
                    value="{{ old('tags') }}"
                    placeholder="normalization, sql, unit3…"
                    class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-800 text-sm px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-navy/50"
                >
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="/documents" class="text-sm text-ink-500 hover:text-ink-700 transition-colors">← Cancel</a>
            <button type="submit" class="btn-primary px-8 py-2.5">
                Upload Document
            </button>
        </div>
    </form>

</div>

</x-layouts.synapse>

<x-layouts.synapse title="Profile Settings — Synapse">

<div class="max-w-2xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold tracking-tight text-ink-950 dark:text-ink-50 mb-1">Profile settings</h1>
    <p class="text-sm text-ink-500 dark:text-ink-400 mb-6">Update your profile information and avatar.</p>

    @if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-teal/10 border border-teal/20 text-sm text-teal font-medium flex items-center gap-2">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-rust/10 border border-rust/20 text-sm text-rust space-y-1">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('profile.update.settings') }}" enctype="multipart/form-data" class="space-y-5"
          x-data="profileSettings('{{ $user->username }}', '{{ $user->avatar }}')">
        @csrf @method('PATCH')

        {{-- ── Profile picture section ────────────────────────────────────── --}}
        <div class="card p-6">
            <h2 class="text-sm font-semibold text-ink-700 dark:text-ink-300 border-b border-ink-100 dark:border-ink-800 pb-3 mb-5">
                Profile picture
            </h2>

            <div class="flex items-center gap-6">
                {{-- Live preview --}}
                <div class="shrink-0">
                    <template x-if="previewUrl">
                        <img :src="previewUrl"
                             style="width: 96px; height: 96px;"
                             class="rounded-full object-cover ring-2 ring-white dark:ring-ink-900 shadow-md outline outline-1 outline-ink-200 dark:outline-ink-800">
                    </template>
                    <template x-if="!previewUrl">
                        <div style="width: 96px; height: 96px;"
                             class="rounded-full bg-gradient-to-br from-navy via-teal to-navy/80 flex items-center justify-center ring-2 ring-white dark:ring-ink-900 shadow-md outline outline-1 outline-ink-200 dark:outline-ink-800">
                            <span class="text-white text-[36px] font-semibold leading-none tracking-tight select-none">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        </div>
                    </template>
                </div>

                {{-- Upload / remove controls --}}
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-ink-800 dark:text-ink-200 mb-1">
                        <span x-show="previewUrl">Your profile picture</span>
                        <span x-show="!previewUrl">No profile picture set</span>
                    </p>
                    <p class="text-xs text-ink-500 dark:text-ink-400 mb-3">
                        JPG, PNG, GIF, or WebP. Max 4 MB. Square images work best.
                    </p>

                    <div class="flex items-center gap-2 flex-wrap">
                        <label class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-md text-xs font-medium border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 hover:border-ink-300 dark:hover:border-ink-700 cursor-pointer transition-colors">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            <span x-text="previewUrl ? 'Change photo' : 'Upload photo'"></span>
                            <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp"
                                   @change="onFileChange($event)" class="sr-only">
                        </label>

                        <template x-if="previewUrl && hasUploadedAvatar">
                            <button type="button" @click="confirmRemove()"
                                    class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-md text-xs font-medium border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 text-rust hover:border-rust/40 hover:bg-rust/5 transition-colors">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                Remove
                            </button>
                        </template>
                    </div>
                    <p x-show="newFileName" class="text-[11px] text-ink-500 dark:text-ink-400 mt-2">
                        Selected: <span class="font-mono" x-text="newFileName"></span>
                    </p>
                </div>
            </div>
        </div>

        {{-- ── Basic info section ─────────────────────────────────────────── --}}
        <div class="card p-6 space-y-5">
            <h2 class="text-sm font-semibold text-ink-700 dark:text-ink-300 border-b border-ink-100 dark:border-ink-800 pb-3">
                Basic info
            </h2>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-ink-700 dark:text-ink-300 mb-1.5">Full name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="100"
                           class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-navy/50">
                </div>

                {{-- Username with live check --}}
                <div x-data="usernameChecker('{{ old('username', $user->username) }}')">
                    <label class="block text-sm font-medium text-ink-700 dark:text-ink-300 mb-1.5">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-sm text-ink-400 pointer-events-none">@</span>
                        <input type="text" name="username" required minlength="3" maxlength="30"
                               x-model="username"
                               @input="check"
                               class="w-full rounded-lg border bg-white dark:bg-ink-900 pl-7 pr-9 py-2.5 text-sm focus:outline-none focus:ring-2 transition-colors"
                               :class="state === 'available' ? 'border-teal/60 focus:ring-teal/30' : (['taken','invalid','reserved','too_short','too_long'].includes(state) ? 'border-rust/60 focus:ring-rust/30' : 'border-ink-200 dark:border-ink-700 focus:ring-navy/50')">
                        <div class="absolute inset-y-0 right-3 flex items-center">
                            <template x-if="state === 'checking'">
                                <svg class="animate-spin text-ink-400" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                            </template>
                            <template x-if="state === 'available'">
                                <svg class="text-teal" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                            </template>
                            <template x-if="['taken','invalid','reserved'].includes(state)">
                                <svg class="text-rust" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                            </template>
                        </div>
                    </div>
                    <p class="text-[11px] mt-1 min-h-[14px]"
                       :class="state === 'available' ? 'text-teal' : (['idle','checking'].includes(state) ? 'text-ink-400' : 'text-rust')"
                       x-text="message"></p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-ink-700 dark:text-ink-300 mb-1.5">Bio</label>
                <textarea name="bio" rows="3" maxlength="500"
                          placeholder="Tell people about yourself…"
                          class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-navy/50 resize-none">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-ink-700 dark:text-ink-300 mb-1.5">Year</label>
                    <select name="year" class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-navy/50">
                        <option value="">— Select —</option>
                        @foreach(['1st','2nd','3rd','4th','Faculty','Alumni'] as $y)
                        <option value="{{ $y }}" {{ old('year', $user->year) === $y ? 'selected' : '' }}>
                            {{ in_array($y, ['Faculty','Alumni']) ? $y : $y.' Year' }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-ink-700 dark:text-ink-300 mb-1.5">Department</label>
                    <select name="department" class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-navy/50">
                        <option value="">— Select —</option>
                        @foreach(['Computer Science & Engineering','Information Technology','Electronics & Communication','Electrical Engineering','Mechanical Engineering','Civil Engineering','Mathematics & Computing','Other'] as $dept)
                        <option value="{{ $dept }}" {{ old('department', $user->department) === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Save bar --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('profile.show', $user->username ?? $user->id) }}"
               class="text-sm text-ink-500 hover:text-ink-700 dark:hover:text-ink-300 transition-colors">
                ← Back to profile
            </a>
            <button type="submit" class="btn-primary px-8 py-2.5">Save changes</button>
        </div>
    </form>

    {{-- Account / danger zone --}}
    <div class="card p-6 mt-5 space-y-3">
        <h2 class="text-sm font-semibold text-ink-700 dark:text-ink-300 border-b border-ink-100 dark:border-ink-800 pb-3">Account</h2>
        <a href="{{ route('profile.edit') }}" class="block text-sm text-navy hover:underline">Change email / password →</a>
        <div class="pt-2 border-t border-ink-100 dark:border-ink-800">
            <form method="POST" action="{{ route('profile.destroy') }}"
                  onsubmit="return confirm('This will permanently delete your account and all your content. Are you sure?')">
                @csrf @method('DELETE')
                <button class="text-sm text-rust hover:underline">Delete account</button>
            </form>
        </div>
    </div>
</div>

{{-- Hidden form used by the Remove button (kept outside the main form to avoid nested submission) --}}
<form id="remove-avatar-form" method="POST" action="{{ route('profile.avatar.remove') }}" class="hidden">
    @csrf @method('DELETE')
</form>

<script>
window.profileSettings = (username, currentAvatar) => ({
    username,
    previewUrl: currentAvatar || null,
    newFileName: '',
    hasUploadedAvatar: !!currentAvatar,

    onFileChange(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (file.size > 4 * 1024 * 1024) {
            alert('File too large. Max 4 MB.');
            event.target.value = '';
            return;
        }
        this.newFileName = file.name;
        this.previewUrl = URL.createObjectURL(file);
        this.hasUploadedAvatar = true;
    },

    confirmRemove() {
        if (!confirm('Remove your profile picture?')) return;
        document.getElementById('remove-avatar-form').submit();
    },
});

// reuse the same username checker defined in the auth modal — define here too so this page works standalone
window.usernameChecker = window.usernameChecker || ((initial = '') => ({
    username: initial,
    state: 'idle',
    message: '',
    timer: null,
    check() {
        this.username = this.username.toLowerCase().replace(/\s+/g, '');
        this.message = '';
        clearTimeout(this.timer);
        if (this.username.length === 0) { this.state = 'idle'; return; }
        if (this.username.length < 3)    { this.state = 'too_short'; this.message = 'At least 3 characters'; return; }
        if (!/^[a-z0-9_\.]+$/.test(this.username)) { this.state = 'invalid'; this.message = 'Only letters, numbers, underscore, and dot allowed'; return; }
        this.state = 'checking';
        this.timer = setTimeout(async () => {
            try {
                const res = await fetch(`/api/username/check?username=${encodeURIComponent(this.username)}`, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                this.state = data.reason;
                this.message = { available: '✓ Username available', taken: 'Username already taken', reserved: 'This username is reserved', invalid: 'Only letters, numbers, underscore, and dot allowed', too_short: 'At least 3 characters', too_long: 'Max 30 characters' }[data.reason] || '';
            } catch (e) { this.state = 'idle'; this.message = ''; }
        }, 350);
    },
}));
</script>

</x-layouts.synapse>

<x-layouts.synapse title="Welcome to Synapse">

{{-- ── Onboarding shell ──────────────────────────────────────────────── --}}
<div
    class="min-h-screen bg-ink-50 dark:bg-ink-950 flex items-center justify-center px-4 py-8"
    x-data="{
        step: 1,

        // ── username state ──
        username: @js(Auth::user()->username ?? ''),
        usernameState: 'idle',
        usernameMessage: 'We pre-filled one based on your name — feel free to change it.',
        usernameTimer: null,

        // ── about-you state ──
        year: '',
        dept: '',

        // ── subjects state ──
        selected: [],

        // ── methods ──
        async checkUsername() {
            this.username = this.username.toLowerCase().replace(/\s+/g, '');
            this.usernameMessage = '';
            clearTimeout(this.usernameTimer);

            if (this.username.length === 0) { this.usernameState = 'idle'; return; }
            if (this.username.length < 3)    { this.usernameState = 'too_short'; this.usernameMessage = 'At least 3 characters'; return; }
            if (!/^[a-z0-9_\.]+$/.test(this.username)) {
                this.usernameState = 'invalid';
                this.usernameMessage = 'Only letters, numbers, underscore, and dot allowed';
                return;
            }

            this.usernameState = 'checking';
            this.usernameTimer = setTimeout(async () => {
                try {
                    const res = await fetch(`/api/username/check?username=${encodeURIComponent(this.username)}`, { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    this.usernameState = data.reason;
                    this.usernameMessage = {
                        available: '✓ Username available',
                        taken: 'Username already taken',
                        reserved: 'This username is reserved',
                        invalid: 'Only letters, numbers, underscore, and dot allowed',
                        too_short: 'At least 3 characters',
                        too_long: 'Max 30 characters',
                    }[data.reason] || '';
                } catch (e) {
                    this.usernameState = 'idle';
                    this.usernameMessage = '';
                }
            }, 350);
        },

        usernameOk() {
            return (this.usernameState === 'available' || this.usernameState === 'idle')
                && this.username.length >= 3;
        },

        toggleSubject(id) {
            if (this.selected.includes(id)) {
                this.selected = this.selected.filter(s => s !== id);
            } else if (this.selected.length < 8) {
                this.selected.push(id);
            }
        },

        nextStep() {
            if (this.step === 1 && this.usernameOk()) this.step = 2;
            else if (this.step === 2 && this.year && this.dept) this.step = 3;
        },
    }"
>

    {{-- Card --}}
    <div class="w-full max-w-2xl bg-white dark:bg-ink-900 rounded-2xl shadow-xl ring-1 ring-ink-200 dark:ring-ink-700 overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-navy to-teal px-8 py-7 text-white">
            <div class="flex items-center gap-3 mb-1">
                <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none">
                    <circle cx="16" cy="16" r="16" fill="white" fill-opacity=".15"/>
                    <circle cx="16" cy="16" r="6" fill="white"/>
                </svg>
                <span class="text-xl font-bold tracking-tight">Synapse</span>
            </div>
            <h1 class="text-2xl font-bold mt-3">Welcome, {{ Auth::user()->name }}! 👋</h1>
            <p class="text-white/80 mt-1 text-sm">
                Quick setup so we can personalise your feed.
            </p>

            {{-- Step indicator --}}
            <div class="flex items-center gap-2 mt-5">
                <div class="flex items-center gap-1.5">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold transition"
                         :class="step >= 1 ? 'bg-white text-navy' : 'bg-white/30 text-white'">1</div>
                    <span class="text-xs text-white/70 hidden sm:inline">Username</span>
                </div>
                <div class="flex-1 h-px bg-white/30 mx-1"></div>
                <div class="flex items-center gap-1.5">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold transition"
                         :class="step >= 2 ? 'bg-white text-navy' : 'bg-white/30 text-white'">2</div>
                    <span class="text-xs text-white/70 hidden sm:inline">About you</span>
                </div>
                <div class="flex-1 h-px bg-white/30 mx-1"></div>
                <div class="flex items-center gap-1.5">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold transition"
                         :class="step >= 3 ? 'bg-white text-navy' : 'bg-white/30 text-white'">3</div>
                    <span class="text-xs text-white/70 hidden sm:inline">Subjects</span>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="px-8 py-8">

            {{-- ── Step 1: Pick a username ───────────────────────────── --}}
            <div x-show="step === 1">
                <h2 class="text-lg font-semibold text-ink-900 dark:text-ink-100 mb-1">Choose your username</h2>
                <p class="text-sm text-ink-500 dark:text-ink-400 mb-5">
                    This is how people will find and tag you. You can change it later in settings.
                </p>

                <label class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium">Username</label>
                <div class="relative mt-1.5">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-base text-ink-400 pointer-events-none">@</span>
                    <input type="text" minlength="3" maxlength="30"
                           x-model="username"
                           @input="checkUsername()"
                           placeholder="yourname"
                           class="w-full h-12 pl-9 pr-11 rounded-lg border bg-white dark:bg-ink-900 text-base focus:outline-none focus:ring-2 transition-colors"
                           :class="usernameState === 'available' ? 'border-teal/60 focus:ring-teal/30' : (['taken','invalid','reserved','too_short','too_long'].includes(usernameState) ? 'border-rust/60 focus:ring-rust/30' : 'border-ink-200 dark:border-ink-700 focus:ring-navy/30')" />
                    <div class="absolute inset-y-0 right-3.5 flex items-center">
                        <template x-if="usernameState === 'checking'">
                            <svg class="animate-spin text-ink-400" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                        </template>
                        <template x-if="usernameState === 'available'">
                            <svg class="text-teal" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                        </template>
                        <template x-if="['taken','invalid','reserved','too_short','too_long'].includes(usernameState)">
                            <svg class="text-rust" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </template>
                    </div>
                </div>
                <p class="text-xs mt-2 min-h-[18px]"
                   :class="usernameState === 'available' ? 'text-teal' : (['idle','checking'].includes(usernameState) ? 'text-ink-400' : 'text-rust')"
                   x-text="usernameMessage"></p>

                <div class="mt-8 flex justify-end">
                    <button type="button"
                            @click="nextStep()"
                            :disabled="!usernameOk()"
                            class="btn-primary px-6 py-2.5 disabled:opacity-40 disabled:cursor-not-allowed">
                        Next →
                    </button>
                </div>
            </div>

            {{-- ── Step 2: Year & Department ─────────────────────────── --}}
            <div x-show="step === 2" x-cloak>
                <h2 class="text-lg font-semibold text-ink-900 dark:text-ink-100 mb-5">Tell us about yourself</h2>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-ink-700 dark:text-ink-300 mb-2">Current Year</label>
                        <div class="flex gap-2 flex-wrap">
                            @foreach(['1st','2nd','3rd','4th'] as $y)
                            <button type="button"
                                    @click="year = '{{ $y }}'"
                                    :class="year === '{{ $y }}'
                                        ? 'bg-navy text-white ring-2 ring-navy ring-offset-1'
                                        : 'bg-ink-100 dark:bg-ink-800 text-ink-700 dark:text-ink-300 hover:bg-ink-200 dark:hover:bg-ink-700'"
                                    class="px-4 py-2 rounded-lg text-sm font-medium transition">
                                {{ $y }}
                            </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink-700 dark:text-ink-300 mb-2">Department</label>
                        <select x-model="dept"
                                class="w-full rounded-lg border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-800 text-ink-900 dark:text-ink-100 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-navy">
                            <option value="">Select department…</option>
                            <option>Computer Science & Engineering</option>
                            <option>Information Technology</option>
                            <option>Electronics & Communication</option>
                            <option>Electrical Engineering</option>
                            <option>Mechanical Engineering</option>
                            <option>Civil Engineering</option>
                            <option>Chemical Engineering</option>
                            <option>Biotechnology</option>
                            <option>Mathematics & Computing</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between">
                    <button type="button" @click="step = 1"
                            class="text-sm text-ink-500 hover:text-ink-700 dark:hover:text-ink-300 transition">
                        ← Back
                    </button>
                    <button type="button"
                            @click="nextStep()"
                            :disabled="!year || !dept"
                            class="btn-primary px-6 py-2.5 disabled:opacity-40 disabled:cursor-not-allowed">
                        Next →
                    </button>
                </div>
            </div>

            {{-- ── Step 3: Subjects ──────────────────────────────────── --}}
            <div x-show="step === 3" x-cloak>
                <h2 class="text-lg font-semibold text-ink-900 dark:text-ink-100 mb-1">Pick your subjects</h2>
                <p class="text-sm text-ink-500 dark:text-ink-400 mb-5">
                    Choose 1–8 subjects to follow. Your feed will be personalised around them.
                </p>

                <form method="POST" action="{{ route('onboarding.store') }}" id="onboarding-form">
                    @csrf
                    <input type="hidden" name="username"   :value="username">
                    <input type="hidden" name="year"       :value="year">
                    <input type="hidden" name="department" :value="dept">

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach(\App\Models\Subject::cached() as $subject)
                        <button type="button"
                                @click="toggleSubject({{ $subject->id }})"
                                :class="selected.includes({{ $subject->id }})
                                    ? 'ring-2 ring-navy bg-navy/5 dark:bg-navy/20 text-navy dark:text-sky-300'
                                    : 'ring-1 ring-ink-200 dark:ring-ink-700 bg-white dark:bg-ink-800 text-ink-700 dark:text-ink-300 hover:ring-navy/50'"
                                class="relative rounded-xl p-3.5 text-left transition cursor-pointer">
                            <div class="text-2xl mb-2">{{ $subject->icon ?? '📚' }}</div>
                            <div class="text-xs font-semibold leading-tight">{{ $subject->name }}</div>
                            <div class="text-[10px] text-ink-400 dark:text-ink-500 mt-1 line-clamp-2">{{ $subject->description }}</div>

                            <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" class="sr-only"
                                   :checked="selected.includes({{ $subject->id }})">

                            <div x-show="selected.includes({{ $subject->id }})"
                                 class="absolute top-2 right-2 w-5 h-5 bg-navy rounded-full flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 12 12">
                                    <path d="M2 6l3 3 5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </button>
                        @endforeach
                    </div>

                    <p class="text-xs text-ink-500 dark:text-ink-400 mt-3">
                        <span x-text="selected.length"></span> selected
                        <span x-show="selected.length === 0" class="text-rust"> — pick at least one</span>
                        <span x-show="selected.length === 8" class="text-amber-600"> — maximum reached</span>
                    </p>

                    <div class="mt-8 flex items-center justify-between">
                        <button type="button" @click="step = 2"
                                class="text-sm text-ink-500 hover:text-ink-700 dark:hover:text-ink-300 transition">
                            ← Back
                        </button>
                        <button type="submit"
                                :disabled="selected.length === 0"
                                class="btn-primary px-8 py-2.5 disabled:opacity-40 disabled:cursor-not-allowed">
                            Enter Synapse 🚀
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

</div>

</x-layouts.synapse>

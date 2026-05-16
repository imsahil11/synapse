{{-- Auth modal: login + register tabs, Google SSO. Controlled by parent x-data `authModal` ('login' | 'register' | null) --}}
<div x-show="authModal !== null"
     x-cloak
     @keydown.escape.window="authModal = null"
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     x-transition.opacity>
    {{-- backdrop --}}
    <div class="absolute inset-0 bg-ink-950/60 dark:bg-black/70 backdrop-blur-sm"
         @click="authModal = null"></div>

    {{-- panel --}}
    <div class="relative w-full max-w-[420px] card shadow-2xl p-7"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-[0.98]"
         x-transition:enter-end="opacity-100 scale-100">

        {{-- close --}}
        <button type="button" @click="authModal = null"
                class="absolute top-3 right-3 w-7 h-7 inline-flex items-center justify-center rounded text-ink-500 hover:bg-ink-100 dark:hover:bg-ink-900">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>

        {{-- Header --}}
        <div class="mb-5">
            <div class="inline-flex items-center gap-2 mb-3">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-md bg-ink-950 text-ink-50 dark:bg-ink-50 dark:text-ink-950 text-[12px] font-semibold">S</span>
                <span class="font-semibold tracking-tight">Synapse</span>
            </div>
            <h2 class="text-xl font-semibold tracking-tight" x-text="authModal === 'login' ? 'Welcome back' : 'Create your account'"></h2>
            <p class="text-sm text-ink-500 mt-1" x-text="authModal === 'login' ? 'Sign in to upvote, comment, and contribute.' : 'Join your team\'s knowledge base in seconds.'"></p>
        </div>

        {{-- Google SSO --}}
        <button type="button"
                onclick="window.location.href='{{ url('/auth/google/redirect') }}'"
                class="w-full h-10 inline-flex items-center justify-center gap-2.5 rounded-md border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 hover:bg-ink-50 dark:hover:bg-ink-800 text-sm font-medium transition-colors">
            <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.1c-.22-.66-.35-1.36-.35-2.1s.13-1.44.35-2.1V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.83z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84C6.71 7.31 9.14 5.38 12 5.38z"/></svg>
            <span>Continue with Google</span>
        </button>

        {{-- Divider --}}
        <div class="flex items-center gap-3 my-4">
            <div class="flex-1 h-px bg-ink-200 dark:bg-ink-800"></div>
            <span class="text-[11px] uppercase tracking-[0.08em] text-ink-400">or</span>
            <div class="flex-1 h-px bg-ink-200 dark:bg-ink-800"></div>
        </div>

        {{-- ───────── Login form ───────── --}}
        <form x-show="authModal === 'login'" method="POST" action="{{ route('login') }}" class="space-y-3">
            @csrf
            <div>
                <label class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium">Email</label>
                <input type="email" name="email" required autocomplete="email"
                       class="mt-1 w-full h-10 px-3 rounded-md border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 text-sm focus-ring" />
            </div>
            <div>
                <div class="flex items-center justify-between">
                    <label class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium">Password</label>
                    <a href="{{ route('password.request') }}" class="text-[11px] text-ink-500 hover:text-ink-900 dark:hover:text-ink-200">Forgot?</a>
                </div>
                <input type="password" name="password" required autocomplete="current-password"
                       class="mt-1 w-full h-10 px-3 rounded-md border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 text-sm focus-ring" />
            </div>
            <label class="flex items-center gap-2 text-xs text-ink-600 dark:text-ink-400 pt-1">
                <input type="checkbox" name="remember" class="rounded border-ink-300 dark:border-ink-700 text-ink-950 dark:text-ink-50 focus:ring-accent/30" />
                Keep me signed in
            </label>
            <button type="submit" class="btn btn-primary w-full h-10 mt-2">Sign in</button>
            <p class="text-center text-xs text-ink-500 pt-1">
                New here?
                <button type="button" @click="authModal = 'register'" class="text-ink-900 dark:text-ink-100 font-medium hover:underline">Create an account</button>
            </p>
        </form>

        {{-- ───────── Register form ───────── --}}
        <form x-show="authModal === 'register'" x-cloak method="POST" action="{{ route('register') }}" class="space-y-3"
              x-data="usernameChecker()">
            @csrf
            <div>
                <label class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium">Full name</label>
                <input type="text" name="name" required autocomplete="name"
                       class="mt-1 w-full h-10 px-3 rounded-md border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 text-sm focus-ring" />
            </div>
            <div>
                <label class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium">Username</label>
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-3 flex items-center text-sm text-ink-400 pointer-events-none">@</span>
                    <input type="text" name="username" required minlength="3" maxlength="30" autocomplete="username"
                           x-model="username"
                           @input="check"
                           placeholder="yourname"
                           class="w-full h-10 pl-7 pr-10 rounded-md border bg-white dark:bg-ink-900 text-sm focus-ring transition-colors"
                           :class="state === 'available' ? 'border-teal/60 focus:ring-teal/30' : (state === 'taken' || state === 'invalid' || state === 'reserved' ? 'border-rust/60 focus:ring-rust/30' : 'border-ink-200 dark:border-ink-800')" />
                    {{-- Right-side status icon --}}
                    <div class="absolute inset-y-0 right-3 flex items-center">
                        <template x-if="state === 'checking'">
                            <svg class="animate-spin text-ink-400" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                        </template>
                        <template x-if="state === 'available'">
                            <svg class="text-teal" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                        </template>
                        <template x-if="state === 'taken' || state === 'invalid' || state === 'reserved'">
                            <svg class="text-rust" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </template>
                    </div>
                </div>
                <p class="text-[11px] mt-1 min-h-[14px]" x-show="message"
                   :class="state === 'available' ? 'text-teal' : (state === 'idle' || state === 'checking' ? 'text-ink-400' : 'text-rust')"
                   x-text="message"></p>
            </div>
            <div>
                <label class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium">Email</label>
                <input type="email" name="email" required autocomplete="email"
                       class="mt-1 w-full h-10 px-3 rounded-md border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 text-sm focus-ring" />
            </div>
            <div>
                <label class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium">Password</label>
                <input type="password" name="password" required autocomplete="new-password"
                       class="mt-1 w-full h-10 px-3 rounded-md border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 text-sm focus-ring" />
            </div>
            <div>
                <label class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium">Confirm password</label>
                <input type="password" name="password_confirmation" required autocomplete="new-password"
                       class="mt-1 w-full h-10 px-3 rounded-md border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 text-sm focus-ring" />
            </div>
            <button type="submit"
                    :disabled="state !== 'available' && state !== 'idle'"
                    class="btn btn-primary w-full h-10 mt-2 disabled:opacity-50 disabled:cursor-not-allowed">Create account</button>
            <p class="text-center text-xs text-ink-500 pt-1">
                Already have an account?
                <button type="button" @click="authModal = 'login'" class="text-ink-900 dark:text-ink-100 font-medium hover:underline">Sign in</button>
            </p>
            <p class="text-center text-[11px] text-ink-400 leading-relaxed">
                By signing up you agree to our <a href="#" class="underline hover:text-ink-600">Terms</a> &amp; <a href="#" class="underline hover:text-ink-600">Privacy</a>.
            </p>
        </form>
    </div>
</div>

{{-- ──────────────────────────────────────────────────────────────────────────
     Reusable Alpine component for live username availability checking.
     Used on register modal, onboarding, and profile settings.
     Debounces input by 350ms, hits /api/username/check, sets a state flag.
   ────────────────────────────────────────────────────────────────────────── --}}
<script>
window.usernameChecker = (initial = '') => ({
    username: initial,
    state: 'idle',      // idle | checking | available | taken | invalid | reserved | too_short | too_long
    message: '',
    timer: null,

    check() {
        // strip whitespace, force lowercase as the user types
        this.username = this.username.toLowerCase().replace(/\s+/g, '');
        this.state = 'checking';
        this.message = '';
        clearTimeout(this.timer);

        if (this.username.length === 0) {
            this.state = 'idle';
            return;
        }
        if (this.username.length < 3) {
            this.state = 'too_short';
            this.message = 'At least 3 characters';
            return;
        }
        if (!/^[a-z0-9_\.]+$/.test(this.username)) {
            this.state = 'invalid';
            this.message = 'Only letters, numbers, underscore, and dot allowed';
            return;
        }

        this.timer = setTimeout(async () => {
            try {
                const res = await fetch(`/api/username/check?username=${encodeURIComponent(this.username)}`, {
                    headers: { 'Accept': 'application/json' },
                });
                const data = await res.json();
                this.state = data.reason;
                this.message = {
                    available: '✓ Username available',
                    taken:     'Username already taken',
                    reserved:  'This username is reserved',
                    invalid:   'Only letters, numbers, underscore, and dot allowed',
                    too_short: 'At least 3 characters',
                    too_long:  'Max 30 characters',
                }[data.reason] || '';
            } catch (e) {
                this.state = 'idle';
                this.message = '';
            }
        }, 350);
    },
});
</script>

@php
    $title = $title ?? 'Synapse — Knowledge that compounds';
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-thin"
      x-data="{ theme: localStorage.getItem('theme') || 'light' }"
      x-init="$watch('theme', v => { localStorage.setItem('theme', v); document.documentElement.classList.toggle('dark', v === 'dark') }); document.documentElement.classList.toggle('dark', theme === 'dark')"
      :class="{ 'dark': theme === 'dark' }">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink-50 text-ink-900 dark:bg-ink-950 dark:text-ink-50 font-sans antialiased min-h-screen"
      x-data="{
          authModal: null,
          cmdkOpen: false,
          openAuth(mode){ this.authModal = mode }
      }"
      @open-auth.window="openAuth($event.detail || 'login')"
      @open-cmdk.window="cmdkOpen = true"
      @keydown.meta.k.window.prevent="cmdkOpen = true"
      @keydown.ctrl.k.window.prevent="cmdkOpen = true">

    <header class="sticky top-0 z-40 h-12 border-b border-ink-200 dark:border-ink-800 bg-ink-50/85 dark:bg-ink-950/85 backdrop-blur">
        <div class="h-full max-w-[1400px] mx-auto px-4 flex items-center gap-4">

            <a href="/" class="flex items-center gap-2 shrink-0">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-ink-950 text-ink-50 dark:bg-ink-50 dark:text-ink-950 text-[11px] font-semibold tracking-tight">S</span>
                <span class="font-semibold text-[15px] tracking-tight">Synapse</span>
            </a>

            {{-- Cmd+K search trigger --}}
            <button type="button"
                    @click="cmdkOpen = true"
                    class="hidden md:flex flex-1 max-w-[520px] mx-auto items-center gap-2 h-8 px-3 rounded-md border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 text-ink-500 dark:text-ink-400 text-sm hover:border-ink-300 dark:hover:border-ink-700 transition-colors">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <span>Search articles, questions, docs…</span>
                <span class="ml-auto flex items-center gap-1">
                    <span class="kbd">⌘</span><span class="kbd">K</span>
                </span>
            </button>

            <div class="flex items-center gap-2 ml-auto">
                <button type="button" @click="theme = (theme === 'dark' ? 'light' : 'dark')"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900 transition-colors"
                        :title="theme === 'dark' ? 'Switch to light' : 'Switch to dark'">
                    <svg x-show="theme === 'light'" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg x-show="theme === 'dark'" x-cloak viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
                </button>

                @auth
                    {{-- Bell icon → notification panel --}}
                    <div class="relative"
                         x-data="{
                             open: false,
                             count: 0,
                             items: [],
                             loaded: false,
                             loading: false,
                             async fetchCount() {
                                 try {
                                     const d = await (await fetch('{{ route('notifications.unread') }}')).json();
                                     this.count = d.count;
                                 } catch(e) {}
                             },
                             async load() {
                                 if (this.loaded) return;
                                 this.loading = true;
                                 try {
                                     const d = await (await fetch('{{ route('notifications.index') }}', {
                                         headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
                                     })).json();
                                     this.items   = d.notifications;
                                     this.count   = 0;
                                     this.loaded  = true;
                                 } catch(e) {}
                                 this.loading = false;
                             },
                             toggle() { this.open = !this.open; if (this.open) this.load(); }
                         }"
                         x-init="fetchCount(); setInterval(() => fetchCount(), 60000)"
                         @click.outside="open = false">

                        <button @click="toggle()"
                                class="relative inline-flex items-center justify-center w-8 h-8 rounded-md text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900 transition-colors">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                            <span x-show="count > 0" x-cloak x-text="count > 9 ? '9+' : count"
                                  class="absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-0.5 rounded-full bg-rust text-white text-[9px] font-bold flex items-center justify-center leading-none"></span>
                        </button>

                        {{-- Notification panel --}}
                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute right-0 top-full mt-2 rounded-2xl border border-ink-200/80 dark:border-ink-700/80 bg-white dark:bg-ink-900 z-50 flex flex-col"
                             style="width:380px; max-height:520px; box-shadow:0 8px 32px rgba(0,0,0,0.12), 0 2px 8px rgba(0,0,0,0.06);">

                            {{-- Header --}}
                            <div class="flex items-center justify-between px-5 pt-5 pb-4 shrink-0">
                                <div>
                                    <p class="text-[15px] font-semibold text-ink-900 dark:text-ink-100 leading-none">Notifications</p>
                                    <p x-show="!loading && items.length > 0"
                                       x-text="items.filter(n => n.unread).length > 0 ? items.filter(n => n.unread).length + ' new' : 'All caught up'"
                                       class="text-[11.5px] text-ink-400 dark:text-ink-500 mt-1"></p>
                                </div>
                                <button @click="open = false"
                                        class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-ink-400 hover:text-ink-700 dark:hover:text-ink-200 hover:bg-ink-100 dark:hover:bg-ink-800 transition-colors">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                </button>
                            </div>

                            {{-- Divider --}}
                            <div class="mx-5 border-t border-ink-100 dark:border-ink-800 shrink-0"></div>

                            {{-- Loading --}}
                            <div x-show="loading" class="flex flex-col items-center justify-center py-14 gap-3">
                                <svg class="animate-spin text-ink-300 dark:text-ink-600" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                                <p class="text-[12px] text-ink-400">Loading…</p>
                            </div>

                            {{-- Empty state --}}
                            <div x-show="!loading && items.length === 0"
                                 class="flex flex-col items-center justify-center py-14 px-6 text-center">
                                <div class="w-12 h-12 rounded-2xl bg-ink-100 dark:bg-ink-800 flex items-center justify-center mb-4">
                                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-ink-400"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                </div>
                                <p class="text-[14px] font-semibold text-ink-800 dark:text-ink-200 mb-1">You're all caught up</p>
                                <p class="text-[12.5px] text-ink-400 leading-relaxed">Notifications appear when someone replies, votes, or follows you.</p>
                            </div>

                            {{-- List --}}
                            <div x-show="!loading && items.length > 0"
                                 class="overflow-y-auto flex-1 scroll-thin py-2">
                                <template x-for="n in items" :key="n.id">
                                    <a :href="n.link"
                                       class="flex items-start gap-3.5 px-5 py-3.5 hover:bg-ink-50 dark:hover:bg-ink-800/50 transition-colors relative group"
                                       :class="n.unread ? 'bg-navy/[0.03] dark:bg-navy/[0.08]' : ''">
                                        {{-- Unread accent bar --}}
                                        <div x-show="n.unread"
                                             class="absolute left-0 top-3 bottom-3 w-[3px] rounded-r-full bg-navy"></div>

                                        {{-- Icon bubble --}}
                                        <div class="w-9 h-9 rounded-xl bg-ink-100 dark:bg-ink-800 flex items-center justify-center text-[16px] shrink-0 mt-0.5 leading-none group-hover:bg-ink-200 dark:group-hover:bg-ink-700 transition-colors"
                                             x-text="n.icon"></div>

                                        {{-- Content --}}
                                        <div class="flex-1 min-w-0 pt-0.5">
                                            <p class="text-[13px] leading-snug"
                                               :class="n.unread ? 'text-ink-900 dark:text-ink-100 font-medium' : 'text-ink-700 dark:text-ink-300'"
                                               x-text="n.message"></p>
                                            <p class="text-[11.5px] text-ink-400 dark:text-ink-500 mt-1" x-text="n.time"></p>
                                        </div>

                                        {{-- Unread dot --}}
                                        <div x-show="n.unread"
                                             class="w-2 h-2 rounded-full bg-navy shrink-0 mt-2"></div>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- User avatar dropdown --}}
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="flex items-center gap-2 rounded-lg px-2 py-1 hover:bg-ink-100 dark:hover:bg-ink-900 transition-colors">
                            @if(Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar }}" class="w-7 h-7 rounded-full object-cover" alt="{{ Auth::user()->name }}">
                            @else
                                <div class="w-7 h-7 rounded-full bg-navy text-white flex items-center justify-center text-xs font-semibold select-none">
                                    {{ Auth::user()->avatar_initials }}
                                </div>
                            @endif
                            <span class="text-sm font-medium text-ink-800 dark:text-ink-200 hidden sm:block">{{ Auth::user()->name }}</span>
                            <svg viewBox="0 0 12 12" width="10" class="text-ink-400" fill="currentColor"><path d="M6 8L1 3h10z"/></svg>
                        </button>

                        <div x-show="open" x-cloak x-transition
                             class="absolute right-0 top-full mt-1.5 w-52 rounded-xl border border-ink-200 dark:border-ink-700 bg-white dark:bg-ink-900 shadow-xl py-1.5 z-50">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800">
                                <svg viewBox="0 0 20 20" width="15" fill="currentColor"><path d="M10.707 2.293a1 1 0 0 0-1.414 0l-7 7A1 1 0 0 0 3 11h1v7a1 1 0 0 0 1 1h4v-4h2v4h4a1 1 0 0 0 1-1v-7h1a1 1 0 0 0 .707-1.707l-7-7z"/></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('profile.show', Auth::user()->username ?? Auth::user()->id) }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800">
                                <svg viewBox="0 0 20 20" width="15" fill="currentColor"><path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm-7 9a7 7 0 1 1 14 0H3z"/></svg>
                                My Profile
                            </a>
                            <a href="{{ route('bookmarks.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-ink-700 dark:text-ink-300 hover:bg-ink-50 dark:hover:bg-ink-800">
                                <svg viewBox="0 0 20 20" width="15" fill="currentColor"><path d="M5 4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v14l-5-2.5L5 18V4z"/></svg>
                                Bookmarks
                            </a>
                            @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-navy dark:text-sky-400 hover:bg-ink-50 dark:hover:bg-ink-800">
                                <svg viewBox="0 0 20 20" width="15" fill="currentColor"><path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 0 1-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 0 1 .947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 0 1 2.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 0 1 2.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 0 1 .947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 0 1-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 0 1-2.287-.947zM10 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" clip-rule="evenodd"/></svg>
                                Admin Panel
                            </a>
                            @endif
                            <div class="my-1 border-t border-ink-100 dark:border-ink-800"></div>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="flex w-full items-center gap-2.5 px-4 py-2 text-sm text-rust hover:bg-ink-50 dark:hover:bg-ink-800">
                                    <svg viewBox="0 0 20 20" width="15" fill="currentColor"><path fill-rule="evenodd" d="M3 3a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h6a1 1 0 1 0 0-2H4V5h5a1 1 0 1 0 0-2H3zm10.293 4.293a1 1 0 0 1 1.414 0l3 3a1 1 0 0 1 0 1.414l-3 3a1 1 0 0 1-1.414-1.414L14.586 11H7a1 1 0 1 1 0-2h7.586l-1.293-1.293a1 1 0 0 1 0-1.414z" clip-rule="evenodd"/></svg>
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <button type="button" @click="openAuth('login')" class="btn btn-ghost">Sign in</button>
                    <button type="button" @click="openAuth('register')" class="btn btn-primary">Sign up</button>
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    {{-- ── Global toast notifications ──────────────────────────────── --}}
    {{-- Reads Laravel session flash messages (success / error) and    --}}
    {{-- also listens for the 'toast' Alpine event for JS-triggered    --}}
    {{-- notifications. Auto-dismisses after 4 s.                      --}}
    <div
        x-data="{
            toasts: [],
            add(msg, type = 'success') {
                const id = Date.now();
                this.toasts.push({ id, msg, type });
                setTimeout(() => this.remove(id), 4000);
            },
            remove(id) { this.toasts = this.toasts.filter(t => t.id !== id); }
        }"
        @toast.window="add($event.detail.msg ?? $event.detail, $event.detail.type ?? 'success')"
        @init-toasts.window="$event.detail.forEach(t => add(t.msg, t.type))"
        class="fixed bottom-5 right-5 z-[9999] flex flex-col gap-2 pointer-events-none"
        aria-live="polite">

        {{-- PHP-seeded flash messages fire once on page load --}}
        @if(session('success') || session('error'))
        <script>
            document.addEventListener('alpine:init', () => {}, { once: true });
            window.addEventListener('load', function () {
                @if(session('success'))
                    window.dispatchEvent(new CustomEvent('toast', { detail: { msg: @js(session('success')), type: 'success' } }));
                @endif
                @if(session('error'))
                    window.dispatchEvent(new CustomEvent('toast', { detail: { msg: @js(session('error')), type: 'error' } }));
                @endif
            }, { once: true });
        </script>
        @endif

        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-show="true"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                :class="toast.type === 'error'
                    ? 'bg-rust text-white'
                    : 'bg-ink-900 dark:bg-ink-100 text-ink-50 dark:text-ink-900'"
                class="pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-sm font-medium max-w-sm">
                <span x-show="toast.type === 'success'">✓</span>
                <span x-show="toast.type === 'error'">✕</span>
                <span x-text="toast.msg" class="flex-1"></span>
                <button @click="remove(toast.id)" class="opacity-60 hover:opacity-100 transition-opacity ml-1">
                    <svg viewBox="0 0 16 16" width="12" fill="currentColor"><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/></svg>
                </button>
            </div>
        </template>
    </div>

    @guest
        <x-modal.auth />
    @endguest

    {{-- Cmd+K search palette --}}
    <x-cmdk />

    {{-- Global vote helper used by feed cards on the homepage, articles index, etc.
         Auth-guarded — non-authenticated users see the login modal. --}}
    @auth
    @if(!Auth::user()->onboarded)
    {{-- ── Non-dismissable onboarding modal ─────────────────────────────────── --}}
    <div class="fixed inset-0 z-[200] overflow-y-auto bg-ink-950/60 dark:bg-black/70 backdrop-blur-sm"
         @keydown.escape.window.prevent
         x-data="{
             step: {{ Auth::user()->username ? 2 : 1 }},
             hasUsername: {{ Auth::user()->username ? 'true' : 'false' }},
             username: @js(Auth::user()->username ?? ''),
             usernameState: 'idle',
             usernameMessage: '',
             usernameTimer: null,
             year: '',
             dept: '',
             selected: [],

             async checkUsername() {
                 this.username = this.username.toLowerCase().replace(/\s+/g, '');
                 this.usernameMessage = '';
                 clearTimeout(this.usernameTimer);
                 if (!this.username) { this.usernameState = 'idle'; return; }
                 if (this.username.length < 3)  { this.usernameState = 'too_short'; this.usernameMessage = 'At least 3 characters'; return; }
                 if (!/^[a-z0-9_\.]+$/.test(this.username)) { this.usernameState = 'invalid'; this.usernameMessage = 'Letters, numbers, _ and . only'; return; }
                 this.usernameState = 'checking';
                 this.usernameTimer = setTimeout(async () => {
                     try {
                         const d = await (await fetch(`/api/username/check?username=${encodeURIComponent(this.username)}`, { headers: { 'Accept': 'application/json' } })).json();
                         this.usernameState = d.reason;
                         this.usernameMessage = { available: '✓ Available', taken: 'Already taken', reserved: 'That username is reserved', invalid: 'Letters, numbers, _ and . only', too_short: 'At least 3 characters', too_long: 'Max 30 characters' }[d.reason] || '';
                     } catch(e) { this.usernameState = 'idle'; }
                 }, 350);
             },

             usernameOk() {
                 return ['available', 'idle'].includes(this.usernameState) && this.username.length >= 3;
             },

             toggleSubject(id) {
                 this.selected.includes(id)
                     ? this.selected = this.selected.filter(s => s !== id)
                     : (this.selected.length < 8 && this.selected.push(id));
             },

             nextStep() {
                 if (this.step === 1 && this.usernameOk()) this.step = 2;
                 else if (this.step === 2 && this.year && this.dept) this.step = 3;
             },
         }">

        {{-- Centering wrapper --}}
        <div class="flex min-h-full items-center justify-center p-4 sm:p-6">

            {{-- Card --}}
            <div class="w-full max-w-lg bg-white dark:bg-ink-900 rounded-2xl shadow-2xl ring-1 ring-ink-200 dark:ring-ink-700 overflow-hidden flex flex-col"
                 style="max-height: calc(100dvh - 2rem);">

                {{-- ── Clean flat header ──────────────────────────────────────── --}}
                <div class="px-6 pt-7 pb-5 border-b border-ink-100 dark:border-ink-800 shrink-0">

                    {{-- Logo + brand --}}
                    <div class="flex items-center gap-2 mb-5">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-md bg-ink-950 text-ink-50 dark:bg-ink-50 dark:text-ink-950 text-[12px] font-semibold tracking-tight">S</span>
                        <span class="text-sm font-semibold tracking-tight text-ink-950 dark:text-ink-50">Synapse</span>
                    </div>

                    {{-- Welcome text --}}
                    <p class="text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-0.5">Getting started</p>
                    <h1 class="text-[20px] font-semibold tracking-tight text-ink-950 dark:text-ink-50 leading-tight">Welcome, {{ Auth::user()->name }}!</h1>
                    <p class="text-[13px] text-ink-500 dark:text-ink-400 mt-1">Quick setup to personalise your experience.</p>

                    {{-- ── Step indicator ──────────────────────────────────────── --}}
                    <div class="flex items-center mt-5">
                        @if(Auth::user()->username)
                            {{-- 2-step variant --}}
                            @foreach([2 => 'About you', 3 => 'Subjects'] as $n => $label)
                            @if(!$loop->first)
                            <div class="flex-1 h-px mx-3 transition-colors"
                                 :class="step >= {{ $n }} ? 'bg-ink-300 dark:bg-ink-600' : 'bg-ink-200 dark:bg-ink-800'"></div>
                            @endif
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-semibold shrink-0 transition-all border"
                                     :class="step >= {{ $n }}
                                         ? 'bg-ink-950 text-ink-50 border-ink-950 dark:bg-ink-50 dark:text-ink-950 dark:border-ink-50'
                                         : 'bg-transparent text-ink-400 border-ink-200 dark:text-ink-600 dark:border-ink-700'">
                                    {{ $loop->iteration }}
                                </div>
                                <span class="text-[11px] font-medium hidden sm:block transition-colors"
                                      :class="step >= {{ $n }} ? 'text-ink-900 dark:text-ink-100' : 'text-ink-400 dark:text-ink-600'">{{ $label }}</span>
                            </div>
                            @endforeach
                        @else
                            {{-- 3-step variant --}}
                            @foreach([1 => 'Username', 2 => 'About you', 3 => 'Subjects'] as $n => $label)
                            @if(!$loop->first)
                            <div class="flex-1 h-px mx-3 transition-colors"
                                 :class="step >= {{ $n }} ? 'bg-ink-300 dark:bg-ink-600' : 'bg-ink-200 dark:bg-ink-800'"></div>
                            @endif
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-semibold shrink-0 transition-all border"
                                     :class="step >= {{ $n }}
                                         ? 'bg-ink-950 text-ink-50 border-ink-950 dark:bg-ink-50 dark:text-ink-950 dark:border-ink-50'
                                         : 'bg-transparent text-ink-400 border-ink-200 dark:text-ink-600 dark:border-ink-700'">
                                    {{ $loop->iteration }}
                                </div>
                                <span class="text-[11px] font-medium hidden sm:block transition-colors"
                                      :class="step >= {{ $n }} ? 'text-ink-900 dark:text-ink-100' : 'text-ink-400 dark:text-ink-600'">{{ $label }}</span>
                            </div>
                            @endforeach
                        @endif
                    </div>

                </div>

                {{-- ── Scrollable body — min-h-0 is critical for flex+overflow ── --}}
                <div class="min-h-0 flex-1 overflow-y-auto">
                    <div class="px-6 py-6">

                        {{-- ── Step 1: Username ─────────────────────────────────── --}}
                        <div x-show="step === 1" x-cloak>
                            <h2 class="text-[15px] font-semibold text-ink-900 dark:text-ink-100 mb-1">Choose your username</h2>
                            <p class="text-[13px] text-ink-500 dark:text-ink-400 mb-5">
                                This is how people find and tag you. You can change it later.
                            </p>

                            <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-1.5">Username</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-sm text-ink-400 select-none pointer-events-none">@</span>
                                <input type="text" minlength="3" maxlength="30"
                                       x-model="username" @input="checkUsername()" placeholder="yourname"
                                       class="w-full h-10 pl-8 pr-10 rounded-lg border bg-white dark:bg-ink-900 text-sm focus:outline-none focus:ring-2 transition-colors"
                                       :class="usernameState === 'available'
                                           ? 'border-teal/60 focus:ring-teal/30'
                                           : (['taken','invalid','reserved','too_short','too_long'].includes(usernameState)
                                               ? 'border-rust/60 focus:ring-rust/30'
                                               : 'border-ink-200 dark:border-ink-800 focus:ring-ink-900/20')" />
                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                    <template x-if="usernameState === 'checking'">
                                        <svg class="animate-spin text-ink-400" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                                    </template>
                                    <template x-if="usernameState === 'available'">
                                        <svg class="text-teal" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                                    </template>
                                    <template x-if="['taken','invalid','reserved','too_short','too_long'].includes(usernameState)">
                                        <svg class="text-rust" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                    </template>
                                </div>
                            </div>
                            <p class="text-[11px] mt-1.5 min-h-[16px]"
                               :class="usernameState === 'available' ? 'text-teal' : (['idle','checking'].includes(usernameState) ? 'text-ink-400' : 'text-rust')"
                               x-text="usernameMessage"></p>

                            <div class="mt-6 flex justify-end pt-4 border-t border-ink-100 dark:border-ink-800">
                                <button type="button" @click="nextStep()" :disabled="!usernameOk()"
                                        class="btn btn-primary h-9 px-5 disabled:opacity-40 disabled:cursor-not-allowed">
                                    Continue →
                                </button>
                            </div>
                        </div>

                        {{-- ── Step 2: Year & Department ─────────────────────────── --}}
                        <div x-show="step === 2" x-cloak>
                            <h2 class="text-[15px] font-semibold text-ink-900 dark:text-ink-100 mb-1">Tell us about yourself</h2>
                            <p class="text-[13px] text-ink-500 dark:text-ink-400 mb-5">This helps us match you with relevant content.</p>

                            {{-- Year selector --}}
                            <div class="mb-5">
                                <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-2.5">Year</label>
                                <div class="grid grid-cols-3 gap-2">
                                    @foreach(['1st','2nd','3rd','4th','Faculty','Alumni'] as $yr)
                                    <button type="button" @click="year = '{{ $yr }}'"
                                            :class="year === '{{ $yr }}'
                                                ? 'bg-ink-950 text-ink-50 border-ink-950 dark:bg-ink-50 dark:text-ink-950 dark:border-ink-50'
                                                : 'bg-white dark:bg-ink-900 text-ink-700 dark:text-ink-300 border-ink-200 dark:border-ink-800 hover:border-ink-400 dark:hover:border-ink-600'"
                                            class="h-10 rounded-lg border text-sm font-medium transition-all text-center">
                                        {{ $yr }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Department dropdown --}}
                            <div>
                                <label class="block text-[11px] uppercase tracking-[0.08em] text-ink-500 font-medium mb-2.5">Department</label>
                                <select x-model="dept"
                                        class="w-full h-10 rounded-lg border border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 text-ink-900 dark:text-ink-100 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/20 dark:focus:ring-ink-50/20 transition-colors">
                                    <option value="">Select your department…</option>
                                    @foreach(['Computer Science & Engineering','Information Technology','Electronics & Communication','Electrical Engineering','Mechanical Engineering','Civil Engineering','Chemical Engineering','Biotechnology','Mathematics & Computing','Other'] as $deptOpt)
                                    <option>{{ $deptOpt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mt-6 pt-4 border-t border-ink-100 dark:border-ink-800"
                                 :class="hasUsername ? 'flex justify-end' : 'flex items-center justify-between'">
                                <button type="button" x-show="!hasUsername" @click="step = 1"
                                        class="text-[13px] text-ink-500 hover:text-ink-700 dark:hover:text-ink-300 transition-colors">
                                    ← Back
                                </button>
                                <button type="button" @click="nextStep()" :disabled="!year || !dept"
                                        class="btn btn-primary h-9 px-5 disabled:opacity-40 disabled:cursor-not-allowed">
                                    Continue →
                                </button>
                            </div>
                        </div>

                        {{-- ── Step 3: Subjects ──────────────────────────────────── --}}
                        <div x-show="step === 3" x-cloak>
                            <h2 class="text-[15px] font-semibold text-ink-900 dark:text-ink-100 mb-1">Pick your subjects</h2>
                            <p class="text-[13px] text-ink-500 dark:text-ink-400 mb-4">Choose 1–8 subjects. Your feed will be built around them.</p>

                            <form method="POST" action="{{ route('onboarding.store') }}">
                                @csrf
                                <input type="hidden" name="username"   :value="username">
                                <input type="hidden" name="year"       :value="year">
                                <input type="hidden" name="department" :value="dept">

                                {{-- Subject tiles --}}
                                <div class="grid grid-cols-3 gap-2">
                                    @foreach(\App\Models\Subject::cached() as $subject)
                                    <button type="button"
                                            @click="toggleSubject({{ $subject->id }})"
                                            :class="selected.includes({{ $subject->id }})
                                                ? 'border-ink-900 dark:border-ink-100 bg-ink-950/5 dark:bg-ink-50/5 ring-1 ring-ink-900/20 dark:ring-ink-50/20'
                                                : 'border-ink-200 dark:border-ink-800 bg-white dark:bg-ink-900 hover:border-ink-400 dark:hover:border-ink-600'"
                                            class="relative rounded-xl border p-3 text-left transition-all cursor-pointer">
                                        <div class="text-[22px] leading-none mb-2">{{ $subject->icon ?? '📚' }}</div>
                                        <div class="text-[11px] font-semibold leading-tight text-ink-800 dark:text-ink-200">{{ $subject->name }}</div>
                                        <input type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                                               class="sr-only" :checked="selected.includes({{ $subject->id }})">
                                        {{-- Selected checkmark --}}
                                        <div x-show="selected.includes({{ $subject->id }})"
                                             class="absolute top-2 right-2 w-4 h-4 bg-ink-950 dark:bg-ink-50 rounded-full flex items-center justify-center">
                                            <svg class="w-2.5 h-2.5 text-ink-50 dark:text-ink-950" fill="none" viewBox="0 0 10 10">
                                                <path d="M1.5 5l2.5 2.5 4.5-4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                    </button>
                                    @endforeach
                                </div>

                                {{-- Selection count --}}
                                <div class="flex items-center gap-2 mt-3">
                                    <span class="text-[11.5px] text-ink-500">
                                        <span x-text="selected.length" class="font-semibold text-ink-700 dark:text-ink-300"></span>
                                        <span> of 8 selected</span>
                                    </span>
                                    <span x-show="selected.length === 0" class="text-[11.5px] text-rust font-medium">— pick at least one</span>
                                    <span x-show="selected.length >= 8" class="text-[11.5px] text-amber-600 font-medium">— max reached</span>
                                </div>

                                <div class="mt-5 pt-4 border-t border-ink-100 dark:border-ink-800 flex items-center justify-between">
                                    <button type="button" @click="step = 2"
                                            class="text-[13px] text-ink-500 hover:text-ink-700 dark:hover:text-ink-300 transition-colors">
                                        ← Back
                                    </button>
                                    <button type="submit" :disabled="selected.length === 0"
                                            class="btn btn-primary h-9 px-5 disabled:opacity-40 disabled:cursor-not-allowed">
                                        Enter Synapse →
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
                {{-- end scrollable body --}}

            </div>
            {{-- end card --}}

        </div>
        {{-- end centering wrapper --}}

    </div>
    @endif
    @endauth

    {{-- Page-level modals (edit profile, etc.) rendered last so they sit above all content --}}
    @stack('modals')

    <script>
        window.synapse = window.synapse || {};
        window.synapse.isAuthed = {{ Auth::check() ? 'true' : 'false' }};
        window.synapse.csrf     = document.querySelector('meta[name="csrf-token"]')?.content;

        // Cast a vote. type ∈ 'article'|'question'|'answer'|'document'. value ∈ 1 | -1.
        // Returns the server response so callers can update vote counts.
        window.synapse.castVote = async (type, id, value) => {
            if (!window.synapse.isAuthed) {
                window.dispatchEvent(new CustomEvent('open-auth', { detail: 'login' }));
                return null;
            }
            try {
                const res = await fetch('/votes', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': window.synapse.csrf,
                    },
                    body: JSON.stringify({ votable_type: type, votable_id: id, value }),
                });
                if (!res.ok) return null;
                return await res.json();
            } catch (e) {
                return null;
            }
        };
    </script>
</body>
</html>

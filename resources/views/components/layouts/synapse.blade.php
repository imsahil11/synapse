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
                    {{-- Bell icon with live unread count fetched from the API --}}
                    <div x-data="{
                            count: 0,
                            async fetchCount() {
                                try {
                                    const r = await fetch('{{ route('notifications.unread') }}');
                                    const d = await r.json();
                                    this.count = d.count;
                                } catch(e) {}
                            }
                        }"
                        x-init="fetchCount(); setInterval(() => fetchCount(), 60000)">
                        <a href="{{ route('notifications.index') }}"
                           class="relative inline-flex items-center justify-center w-8 h-8 rounded-md text-ink-600 dark:text-ink-400 hover:bg-ink-100 dark:hover:bg-ink-900 transition-colors">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                            <span x-show="count > 0" x-cloak x-text="count > 9 ? '9+' : count"
                                  class="absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-0.5 rounded-full bg-rust text-white text-[9px] font-bold flex items-center justify-center leading-none"></span>
                        </a>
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

    @guest
        <x-modal.auth />
    @endguest

    {{-- Cmd+K search palette --}}
    <x-cmdk />

    @stack('modals')

    {{-- Global vote helper used by feed cards on the homepage, articles index, etc.
         Auth-guarded — non-authenticated users see the login modal. --}}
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

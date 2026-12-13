<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-surface-base text-primary antialiased">
    <div class="flex min-h-screen flex-col md:flex-row">
        <aside class="border-b border-hairline bg-surface-card md:flex md:w-52 md:shrink-0 md:flex-col md:border-b-0 md:border-r">
            <div class="px-4 py-4 text-sm font-semibold text-primary">{{ config('app.name') }}</div>
            <nav class="flex gap-1 px-2 pb-3 md:flex-col" aria-label="Main navigation">
                <a href="{{ route('board') }}"
                   class="min-h-11 sm:min-h-9 rounded-lg px-3 py-2 text-sm {{ request()->routeIs('board') ? 'bg-accent/15 text-accent' : 'text-secondary hover:bg-surface-raised hover:text-primary' }} focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                    Board
                </a>
                <a href="{{ route('tasks.index') }}"
                   class="min-h-11 sm:min-h-9 rounded-lg px-3 py-2 text-sm {{ request()->routeIs('tasks.*') ? 'bg-accent/15 text-accent' : 'text-secondary hover:bg-surface-raised hover:text-primary' }} focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                    List
                </a>
                <a href="{{ route('sessions') }}"
                   class="min-h-11 sm:min-h-9 rounded-lg px-3 py-2 text-sm {{ request()->routeIs('sessions*') ? 'bg-accent/15 text-accent' : 'text-secondary hover:bg-surface-raised hover:text-primary' }} focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                    Sessions
                </a>
                <a href="{{ route('workload') }}"
                   class="min-h-11 sm:min-h-9 rounded-lg px-3 py-2 text-sm {{ request()->routeIs('workload') ? 'bg-accent/15 text-accent' : 'text-secondary hover:bg-surface-raised hover:text-primary' }} focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                    Workload
                </a>
                <a href="{{ route('health') }}"
                   class="min-h-11 sm:min-h-9 rounded-lg px-3 py-2 text-sm {{ request()->routeIs('health') ? 'bg-accent/15 text-accent' : 'text-secondary hover:bg-surface-raised hover:text-primary' }} focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                    Kesehatan
                </a>
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex flex-wrap items-center gap-3 border-b border-hairline bg-surface-card/95 px-4 py-3 backdrop-blur">
                <div class="min-w-0 flex-1">
                    <h1 class="truncate text-lg font-semibold text-primary">{{ $pageTitle ?? config('app.name') }}</h1>
                    @stack('page-title-meta')
                </div>
                <a href="{{ route('tasks.create') }}"
                   aria-label="New task"
                   class="inline-flex shrink-0 items-center justify-center gap-2 min-h-11 sm:min-h-9 rounded-card bg-accent/90 px-4 text-sm font-medium text-on-accent shadow-sm transition-colors hover:bg-accent active:bg-accent/85 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                    <svg class="h-4 w-4 shrink-0" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M8 3v10M3 8h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span class="sm:hidden">New</span>
                    <span class="hidden sm:inline">New task</span>
                </a>
                <form method="GET" action="{{ request()->url() }}" class="order-last flex min-w-0 flex-1 basis-full sm:order-none sm:ml-auto sm:max-w-xs sm:basis-auto sm:flex-initial">
                    @foreach(request()->except('q', 'page') as $key => $value)
                        @if(is_array($value))
                            @foreach($value as $v)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                    <label for="header-q" class="sr-only">Cari</label>
                    <input id="header-q" name="q" type="search" value="{{ request('q') }}"
                           placeholder="Search tasks"
                           class="min-h-11 w-full rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary placeholder:text-secondary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
                </form>
                <div class="flex shrink-0 items-center gap-2 text-sm">
                    <span class="hidden text-secondary sm:inline">{{ auth()->user()->name }}</span>
                    <a href="{{ route('profile') }}"
                       class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-sm font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-sm font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                            Sign out
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4">
                @if(session('info'))
                    <div class="mb-4 rounded-lg border border-hairline bg-surface-card px-4 py-3 text-sm text-secondary" role="status">
                        {{ session('info') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>

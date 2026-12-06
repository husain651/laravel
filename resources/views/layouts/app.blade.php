<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="{{ $siteSettings->primary_color }}">
    <title>@yield('title', $siteSettings->site_name)</title>
    @if($siteSettings->favicon_path)
        <link rel="icon" href="{{ asset('storage/'.$siteSettings->favicon_path) }}">
    @else
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="coffee-page font-sans antialiased" style="--site-primary: {{ $siteSettings->primary_color }}">
    <header class="glass-nav sticky top-0 z-50 border-b border-white/10 text-white">
        <div class="coffee-shell flex h-20 items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="{{ $siteSettings->site_name }} home">
                @if($siteSettings->logo_path)
                    <img src="{{ asset('storage/'.$siteSettings->logo_path) }}" alt="" class="size-11 rounded-full object-contain">
                @else
                    <span class="grid size-11 place-items-center rounded-full border border-white/30 text-xl text-white shadow-[0_8px_24px_rgba(0,0,0,.16)]" style="background-color: var(--site-primary)">{{ mb_substr($siteSettings->site_name, 0, 1) }}</span>
                @endif
                <span>
                    <span class="block font-serif text-xl leading-none">{{ $siteSettings->site_name }}</span>
                </span>
            </a>

            <nav aria-label="Primary" class="hidden items-center gap-1 lg:flex">
                @foreach([
                    'home' => ['Home', route('home')],
                    'products.index' => ['Menu', route('products.index')],
                    'about' => ['Our Story', route('about')],
                    'branches' => ['Locations', route('branches')],
                    'contact' => ['Contact', route('contact')],
                ] as $routeName => $link)
                    <a href="{{ $link[1] }}" @if(request()->routeIs($routeName)) aria-current="page" @endif
                        class="rounded-full px-4 py-2 text-sm font-semibold transition hover:bg-white/10 hover:text-yellow-300 {{ request()->routeIs($routeName) ? 'bg-white/10 text-yellow-300' : 'text-white/75' }}">
                        {{ $link[0] }}
                    </a>
                @endforeach
            </nav>

            <a href="{{ route('products.index') }}" class="hidden rounded-full px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-black/10 transition hover:-translate-y-0.5 md:inline-flex" style="background-color: var(--site-primary)">
                Order now
            </a>

            <details class="relative lg:hidden">
                <summary class="grid size-11 cursor-pointer list-none place-items-center rounded-full border border-white/15 text-xl" aria-label="Open menu">☰</summary>
                <nav aria-label="Mobile" class="absolute right-0 top-14 w-[min(18rem,calc(100vw-2rem))] rounded-2xl border border-coffee-700/30 bg-coffee-950 p-3 shadow-2xl">
                    @foreach([
                        'home' => ['Home', route('home')],
                        'products.index' => ['Menu', route('products.index')],
                        'about' => ['Our Story', route('about')],
                        'branches' => ['Locations', route('branches')],
                        'contact' => ['Contact', route('contact')],
                    ] as $routeName => $link)
                        <a href="{{ $link[1] }}" class="block rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs($routeName) ? 'bg-yellow-300 text-coffee-950' : 'text-white/80 hover:bg-white/10' }}">{{ $link[0] }}</a>
                    @endforeach
                </nav>
            </details>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-white/10 bg-coffee-950 text-white">
        <div class="coffee-shell py-12">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
                <div>
                    <div class="mb-5 flex items-center gap-3">
                        @if($siteSettings->logo_path)
                            <img src="{{ asset('storage/'.$siteSettings->logo_path) }}" alt="" class="size-10 rounded-full object-contain">
                        @else
                            <span class="grid size-10 place-items-center rounded-full text-white" style="background-color: var(--site-primary)">{{ mb_substr($siteSettings->site_name, 0, 1) }}</span>
                        @endif
                        <span class="font-serif text-xl">{{ $siteSettings->site_name }}</span>
                    </div>
                    <p class="max-w-xs text-sm leading-7 text-white/60">{{ $siteSettings->site_description }}</p>
                </div>
                <div>
                    <h3 class="mb-5 text-sm font-bold uppercase tracking-[0.2em] text-yellow-300">Explore</h3>
                    <ul class="grid gap-3 text-sm text-white/70">
                        <li><a href="{{ route('products.index') }}" class="hover:text-yellow-300">Our menu</a></li>
                        <li><a href="{{ route('branches') }}" class="hover:text-yellow-300">Find a location</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-yellow-300">Our story</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="mb-5 text-sm font-bold uppercase tracking-[0.2em] text-yellow-300">Visit</h3>
                    @if($siteSettings->business_address)
                        <p class="mb-3 text-sm leading-7 text-white/70">{{ $siteSettings->business_address }}</p>
                    @endif
                    <p class="text-sm leading-7 text-white/70">
                        @foreach($siteSettings->formattedOpeningHours() as $hours)
                            {{ $hours }}<br>
                        @endforeach
                    </p>
                    @if($siteSettings->business_phone)
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $siteSettings->business_phone) }}" class="mt-4 inline-block text-sm font-semibold text-white hover:text-yellow-300">{{ $siteSettings->business_phone }}</a>
                    @endif
                </div>
            </div>
            @php($socialLinks = array_filter($siteSettings->social_links ?? []))
            @if($socialLinks !== [])
                <nav aria-label="Social media" class="mt-8 flex flex-wrap gap-4 text-sm">
                    @foreach($socialLinks as $network => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-white/70 hover:text-yellow-300">
                            {{ ucfirst($network) }}
                        </a>
                    @endforeach
                </nav>
            @endif
            <div class="mt-10 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-white/45 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ now($siteSettings->timezone)->year }} {{ $siteSettings->site_name }}</p>
                <p>Roasted with patience. Served with heart.</p>
            </div>
        </div>
    </footer>

    @if(session('success'))
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded shadow-lg">
            {{ session('success') }}
        </div>
    @endif
</body>
</html>

@extends('layouts.app')

@section('title', 'Home - '.$siteSettings->site_name)

@section('content')
<section class="relative isolate overflow-hidden bg-coffee-950 text-white">
    <div class="absolute inset-0 -z-10 opacity-30">
        <div class="absolute -left-24 top-16 size-72 rounded-full bg-yellow-300/30 blur-3xl"></div>
        <div class="absolute -right-20 bottom-0 size-96 rounded-full bg-caramel-500/20 blur-3xl"></div>
    </div>
    <div class="coffee-shell grid min-h-[620px] items-center gap-12 py-16 lg:grid-cols-[1.05fr_.95fr]">
        <div class="max-w-2xl">
            <p class="mb-5 flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-300">
                <span class="h-px w-10 bg-yellow-300"></span>
                Your daily ritual
            </p>
            <h1 class="max-w-xl font-serif text-5xl leading-[0.98] sm:text-6xl lg:text-7xl">Coffee with a slower kind of story.</h1>
            <p class="mt-6 max-w-lg text-lg leading-8 text-white/65">Small-batch beans, balanced roasts, and drinks made for the moments worth remembering.</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-3 rounded-full bg-yellow-300 px-6 py-3.5 font-bold text-coffee-950 transition hover:-translate-y-1 hover:bg-yellow-200">
                    Explore the menu
                    <span aria-hidden="true">→</span>
                </a>
                <a href="{{ route('branches') }}" class="inline-flex items-center rounded-full border border-white/20 px-6 py-3.5 font-semibold text-white transition hover:border-yellow-300/60 hover:text-yellow-300">Find a table</a>
            </div>
            <dl class="mt-12 grid max-w-md grid-cols-3 gap-6 border-t border-white/10 pt-6">
                <div><dt class="font-serif text-2xl text-yellow-300">Fresh</dt><dd class="mt-1 text-xs uppercase tracking-wider text-white/45">Daily roast</dd></div>
                <div><dt class="font-serif text-2xl text-yellow-300">Crafted</dt><dd class="mt-1 text-xs uppercase tracking-wider text-white/45">By hand</dd></div>
                <div><dt class="font-serif text-2xl text-yellow-300">Local</dt><dd class="mt-1 text-xs uppercase tracking-wider text-white/45">Our community</dd></div>
            </dl>
        </div>
        <div class="relative mx-auto w-full max-w-md">
            <div class="absolute -inset-8 rounded-full border border-yellow-300/10"></div>
            <div class="relative aspect-[4/5] overflow-hidden rounded-[3rem_3rem_1.5rem_1.5rem] border border-white/10 bg-gradient-to-b from-caramel-400 to-coffee-800 shadow-2xl">
                <div class="absolute inset-x-10 bottom-10 top-16 rounded-full bg-[#f1c27d]/25 blur-2xl"></div>
                <div class="absolute inset-0 grid place-items-center">
                    <div class="relative">
                        <div class="size-44 rounded-full border-[18px] border-coffee-950/70 bg-[#d8a15b] shadow-[0_25px_40px_rgba(47,36,26,.45)] sm:size-52">
                            <div class="absolute inset-1/2 size-24 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#7a4a25]"></div>
                        </div>
                        <div class="absolute -bottom-12 left-1/2 h-24 w-64 -translate-x-1/2 rounded-b-[70%] border-b-[28px] border-coffee-950/80"></div>
                    </div>
                </div>
            </div>
            <div class="absolute -bottom-5 -left-4 rounded-2xl border border-white/10 bg-white px-5 py-4 text-coffee-950 shadow-xl sm:-left-10">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-coffee-700">House favorite</p>
                <p class="mt-1 font-serif text-lg">Golden Moka</p>
            </div>
        </div>
    </div>
</section>

<section class="coffee-shell py-20">
    <div class="mb-10 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-caramel-500">Curated for you</p>
            <h2 class="mt-3 font-serif text-4xl text-coffee-950 sm:text-5xl">The house selection</h2>
        </div>
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-coffee-800 hover:text-caramel-500">View full menu <span aria-hidden="true">→</span></a>
    </div>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse($featuredProducts as $product)
            <article class="group overflow-hidden rounded-[1.75rem] border border-coffee-800/10 bg-white shadow-[0_16px_50px_rgba(74,50,30,.08)] transition duration-300 hover:-translate-y-2 hover:shadow-[0_24px_60px_rgba(74,50,30,.14)]">
                <a href="{{ route('products.show', $product) }}" class="block">
                    <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-cream-100 to-yellow-100">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="size-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="grid size-full place-items-center">
                                <div class="grid size-28 place-items-center rounded-full border-[12px] border-coffee-800/15 bg-yellow-300 text-4xl text-coffee-800 shadow-lg">☕</div>
                            </div>
                        @endif
                        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-coffee-800 shadow-sm">{{ $product->category }}</span>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="font-serif text-xl text-coffee-950">{{ $product->name }}</h3>
                            <span class="whitespace-nowrap text-lg font-bold text-caramel-500">{{ \Illuminate\Support\Number::currency((float) $product->price, in: $siteSettings->currency) }}</span>
                        </div>
                        <p class="mt-3 line-clamp-2 text-sm leading-6 text-coffee-700/65">{{ $product->description }}</p>
                    </div>
                </a>
            </article>
        @empty
            <p class="col-span-3 rounded-3xl border border-dashed border-coffee-700/20 py-16 text-center text-coffee-700/60">Our next selection is brewing.</p>
        @endforelse
    </div>
</section>

<section class="border-y border-coffee-800/10 bg-cream-100 py-20">
    <div class="coffee-shell">
        <div class="mb-10 text-center">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-caramel-500">Come as you are</p>
            <h2 class="mt-3 font-serif text-4xl text-coffee-950 sm:text-5xl">Meet us around the corner</h2>
        </div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse($branches->take(3) as $branch)
                <article class="rounded-[1.5rem] bg-white p-6 shadow-[0_12px_40px_rgba(74,50,30,.06)]">
                    <div class="mb-5 flex items-center justify-between">
                        <span class="grid size-11 place-items-center rounded-full bg-yellow-100 text-coffee-800">●</span>
                        @if($branch->is_active)<span class="text-[10px] font-bold uppercase tracking-widest text-green-700">Open today</span>@endif
                    </div>
                    <h3 class="font-serif text-xl text-coffee-950">{{ $branch->name }}</h3>
                    <p class="mt-3 text-sm leading-6 text-coffee-700/65">{{ $branch->address }}</p>
                    <a href="tel:{{ $branch->phone }}" class="mt-5 inline-block text-sm font-bold text-coffee-800 hover:text-caramel-500">{{ $branch->phone }}</a>
                </div>
            @empty
                <p class="col-span-3 text-center text-coffee-700/60">New locations coming soon.</p>
            @endforelse
        </div>
        <div class="mt-8 text-center"><a href="{{ route('branches') }}" class="inline-flex rounded-full border border-coffee-800/15 px-6 py-3 text-sm font-bold text-coffee-800 transition hover:border-coffee-800 hover:bg-coffee-800 hover:text-white">View all locations</a></div>
    </div>
</section>
@endsection

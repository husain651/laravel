@extends('layouts.app')

@section('title', 'Our Story - '.$siteSettings->site_name)

@section('content')
<section class="overflow-hidden">
    <div class="bg-coffee-950 text-white">
        <div class="coffee-shell grid min-h-[420px] items-center gap-10 py-16 lg:grid-cols-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-yellow-300">Our story</p>
                <h1 class="mt-4 max-w-xl font-serif text-5xl leading-[1.05] sm:text-7xl">A neighborhood ritual, poured fresh.</h1>
            </div>
            <div class="relative mx-auto aspect-square w-full max-w-sm">
                <div class="absolute inset-6 rotate-6 rounded-[3rem] border border-yellow-300/20"></div>
                <div class="absolute inset-12 -rotate-3 rounded-[3rem] bg-gradient-to-br from-caramel-400 to-coffee-700 shadow-2xl">
                    <div class="grid size-full place-items-center text-8xl">☕</div>
                </div>
            </div>
        </div>
    </div>
    <div class="coffee-shell grid gap-10 py-20 lg:grid-cols-[.75fr_1.25fr]">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-caramel-500">Since day one</p>
            <h2 class="mt-4 font-serif text-4xl text-coffee-950">Built around one simple idea.</h2>
        </div>
        <div class="grid gap-6 text-lg leading-8 text-coffee-700/75">
            <p>Great coffee should feel personal. We started Moka with a simple purpose: make exceptional drinks in a place that feels warm, unhurried, and genuinely welcoming.</p>
            <p>From carefully sourced beans to the final pour, every detail matters. Our baristas bring skill and care to each cup, while our team makes every visit feel familiar.</p>
        </div>
    </div>
    <div class="border-y border-coffee-800/10 bg-cream-100 py-16">
        <div class="coffee-shell grid gap-5 md:grid-cols-3">
            @foreach([
                ['01', 'Thoughtful sourcing', 'Coffee selected for character, consistency, and a memorable finish.'],
                ['02', 'Human craft', 'Every drink is prepared with focus, balance, and a little heart.'],
                ['03', 'Welcoming spaces', 'A comfortable place to meet, work, pause, or simply be.'],
            ] as $value)
                <article class="rounded-[1.5rem] bg-white p-7">
                    <span class="text-xs font-bold text-caramel-500">{{ $value[0] }}</span>
                    <h3 class="mt-5 font-serif text-2xl text-coffee-950">{{ $value[1] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-coffee-700/65">{{ $value[2] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection

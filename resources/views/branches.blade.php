@extends('layouts.app')

@section('title', 'Our Branches - '.$siteSettings->site_name)

@section('content')
<section class="coffee-shell py-14 sm:py-20">
    <div class="max-w-2xl">
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-caramel-500">Our locations</p>
        <h1 class="mt-3 font-serif text-5xl leading-tight text-coffee-950 sm:text-6xl">Good coffee, close to you.</h1>
    </div>

    @if($siteSettings->upcomingHolidayClosures())
        <aside class="mt-8 rounded-2xl border border-caramel-400/30 bg-yellow-50 p-5" aria-labelledby="holiday-closures-heading">
            <h2 id="holiday-closures-heading" class="font-bold text-coffee-950">Upcoming holiday closures</h2>
            <ul class="mt-2 grid gap-1 text-sm text-coffee-700">
                @foreach($siteSettings->upcomingHolidayClosures() as $closure)
                    <li>{{ \Illuminate\Support\Carbon::parse($closure['date'], $siteSettings->timezone)->format($siteSettings->date_format) }} — {{ $closure['name'] }}</li>
                @endforeach
            </ul>
        </aside>
    @endif

    <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse($branches as $branch)
            <article class="overflow-hidden rounded-[1.75rem] border border-coffee-800/10 bg-white shadow-[0_12px_40px_rgba(74,50,30,.07)]">
                <div class="relative h-36 overflow-hidden bg-gradient-to-br from-caramel-400 to-coffee-800 p-6">
                    <div class="absolute -right-8 -top-12 size-32 rounded-full border-[16px] border-white/10"></div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-yellow-200">Moka location</p>
                    <h2 class="mt-3 font-serif text-3xl text-white">{{ $branch->name }}</h2>
                </div>
                <div class="grid gap-5 p-6">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-caramel-500">Address</p>
                        <p class="mt-2 text-sm leading-6 text-coffee-700/70">{{ $branch->address }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-caramel-500">Call</p>
                        <a href="tel:{{ $branch->phone }}" class="mt-2 inline-block text-sm font-bold text-coffee-950">{{ $branch->phone }}</a>
                    </div>
                        @if($branch->email)
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-caramel-500">Email</p>
                            <a href="mailto:{{ $branch->email }}" class="mt-2 block break-all text-sm font-bold text-coffee-950">{{ $branch->email }}</a>
                        </div>
                        @endif
                        @if($branch->opening_hours)
                        <div class="border-t border-coffee-800/10 pt-5">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-caramel-500">Opening hours</p>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-coffee-700/70">{{ $branch->opening_hours }}</p>
                        </div>
                        @else
                        <div class="border-t border-coffee-800/10 pt-5">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-caramel-500">Opening hours</p>
                            <p class="mt-2 text-sm leading-6 text-coffee-700/70">{{ implode("\n", $siteSettings->formattedOpeningHours()) }}</p>
                        </div>
                        @endif
                </div>
            </article>
        @empty
            <p class="col-span-3 rounded-3xl border border-dashed border-coffee-700/20 py-16 text-center text-coffee-700/60">New locations are on the way.</p>
        @endforelse
    </div>
</section>
@endsection

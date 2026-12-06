@extends('layouts.app')

@section('title', $product->name.' - '.$siteSettings->site_name)

@section('content')
<section class="coffee-shell py-10 sm:py-16">
    <nav aria-label="Breadcrumb" class="mb-8 text-sm text-coffee-700/60">
        <ol class="flex items-center gap-2">
            <li><a href="{{ route('products.index') }}" class="hover:text-coffee-950">Menu</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-semibold text-coffee-950">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="grid items-start gap-10 lg:grid-cols-2">
        <div class="relative aspect-square overflow-hidden rounded-[2.25rem] bg-cream-100">
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="size-full object-cover">
            @else
                <div class="grid size-full place-items-center">
                    <div class="grid size-52 place-items-center rounded-full border-[20px] border-coffee-800/10 bg-yellow-300 text-7xl shadow-[0_30px_60px_rgba(74,50,30,.16)]">☕</div>
                </div>
            @endif
            <span class="absolute left-5 top-5 rounded-full bg-white/95 px-4 py-2 text-xs font-bold uppercase tracking-wider text-coffee-800">{{ $product->category }}</span>
        </div>

        <div class="lg:sticky lg:top-28 lg:py-6">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-caramel-500">Made fresh to order</p>
            <h1 class="mt-4 font-serif text-5xl leading-tight text-coffee-950 sm:text-6xl">{{ $product->name }}</h1>
            <p class="mt-5 text-3xl font-bold text-caramel-500">{{ \Illuminate\Support\Number::currency((float) $product->price, in: $siteSettings->currency) }}</p>
            <p class="mt-7 max-w-xl text-lg leading-8 text-coffee-700/70">{{ $product->description ?: 'A carefully prepared Moka favorite, made with quality ingredients and served fresh.' }}</p>
            <div class="mt-8 flex flex-wrap gap-3 border-t border-coffee-800/10 pt-8">
                <a href="{{ route('branches') }}" class="inline-flex items-center gap-3 rounded-full bg-coffee-950 px-7 py-4 font-bold text-white transition hover:-translate-y-1 hover:bg-coffee-800">
                    Visit a location
                    <span aria-hidden="true">→</span>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center rounded-full border border-coffee-800/15 px-7 py-4 font-bold text-coffee-800 transition hover:border-coffee-800">Ask a question</a>
            </div>
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <div class="mt-20">
            <h2 class="mb-8 font-serif text-3xl text-coffee-950">You may also like</h2>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($relatedProducts as $related)
                    <article class="rounded-[1.5rem] border border-coffee-800/10 bg-white p-5 transition hover:-translate-y-1 hover:shadow-xl">
                        <a href="{{ route('products.show', $related) }}">
                            <h3 class="font-serif text-xl text-coffee-950">{{ $related->name }}</h3>
                            <p class="mt-2 text-sm text-caramel-500">{{ \Illuminate\Support\Number::currency((float) $related->price, in: $siteSettings->currency) }}</p>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection

@extends('layouts.app')

@section('title', 'Products - '.$siteSettings->site_name)

@section('content')
<section class="coffee-shell py-14 sm:py-20">
    <div class="max-w-2xl">
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-caramel-500">The Moka menu</p>
        <h1 class="mt-3 font-serif text-5xl leading-tight text-coffee-950 sm:text-6xl">Find your perfect cup.</h1>
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="mt-10 flex flex-col gap-3 rounded-[1.5rem] border border-coffee-800/10 bg-white p-3 shadow-[0_12px_40px_rgba(74,50,30,.07)] sm:flex-row">
        <label class="relative flex-1">
            <span class="sr-only">Search menu</span>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search coffee, tea, pastries…" class="h-12 w-full rounded-xl border-0 bg-cream-50 px-4 text-sm text-coffee-950 outline-none ring-caramel-400 placeholder:text-coffee-700/40 focus:ring-2">
        </label>
        <label>
            <span class="sr-only">Category</span>
            <select name="category" class="h-12 w-full rounded-xl border-0 bg-cream-50 px-4 text-sm font-semibold text-coffee-800 outline-none ring-caramel-400 focus:ring-2 sm:w-44">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="h-12 rounded-xl bg-coffee-950 px-6 text-sm font-bold text-white transition hover:bg-coffee-800">Search</button>
    </form>

    <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($products as $product)
            <article class="group overflow-hidden rounded-[1.5rem] border border-coffee-800/10 bg-white transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_20px_50px_rgba(74,50,30,.12)]">
                <a href="{{ route('products.show', $product) }}">
                    <div class="relative aspect-square overflow-hidden bg-cream-100">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="size-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="grid size-full place-items-center">
                                <div class="grid size-32 place-items-center rounded-full border-[14px] border-coffee-800/10 bg-yellow-300 text-5xl shadow-lg">☕</div>
                            </div>
                        @endif
                        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-coffee-800">{{ $product->category }}</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="font-serif text-lg text-coffee-950">{{ $product->name }}</h2>
                            <span class="whitespace-nowrap text-base font-bold text-caramel-500">{{ \Illuminate\Support\Number::currency((float) $product->price, in: $siteSettings->currency) }}</span>
                        </div>
                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-coffee-700/60">{{ $product->description }}</p>
                    </div>
                </a>
            </article>
        @empty
            <div class="col-span-full rounded-[2rem] border border-dashed border-coffee-700/20 py-16 text-center">
                <p class="font-serif text-2xl text-coffee-950">Nothing brewed for that search.</p>
                <a href="{{ route('products.index') }}" class="mt-4 inline-block text-sm font-bold text-caramel-500">Clear filters</a>
            </div>
        @endforelse
    </div>

    <div class="mt-10">{{ $products->links() }}</div>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Contact Us - '.$siteSettings->site_name)

@section('content')
<section class="coffee-shell py-14 sm:py-20">
    <div class="grid overflow-hidden rounded-[2rem] border border-coffee-800/10 bg-white shadow-[0_20px_60px_rgba(74,50,30,.09)] lg:grid-cols-[.85fr_1.15fr]">
        <aside class="relative overflow-hidden bg-coffee-950 p-8 text-white sm:p-10">
            <div class="absolute -bottom-20 -left-20 size-72 rounded-full border-[28px] border-yellow-300/10"></div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-yellow-300">Talk to Moka</p>
            <h1 class="mt-4 font-serif text-4xl leading-tight sm:text-5xl">Let's start a conversation.</h1>
            <p class="mt-5 max-w-sm leading-7 text-white/60">Questions, catering, or just want to say hello—we’d love to hear from you.</p>
            <div class="mt-10 grid gap-5">
                @if($siteSettings->business_phone)
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $siteSettings->business_phone) }}" class="flex items-center gap-4 text-sm"><span class="grid size-10 place-items-center rounded-full bg-white/10 text-yellow-300">☎</span><span><span class="block text-xs text-white/45">Phone</span><strong>{{ $siteSettings->business_phone }}</strong></span></a>
                @endif
                @if($siteSettings->support_email)
                    <a href="mailto:{{ $siteSettings->support_email }}" class="flex items-center gap-4 text-sm"><span class="grid size-10 place-items-center rounded-full bg-white/10 text-yellow-300">@</span><span class="min-w-0"><span class="block text-xs text-white/45">Email</span><strong class="break-all">{{ $siteSettings->support_email }}</strong></span></a>
                @endif
            </div>
        </aside>
        <div class="p-8 sm:p-10">
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800" role="status">{{ session('success') }}</div>
            @endif
            <form method="POST" action="{{ route('contact.store') }}" class="grid gap-5">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="grid gap-2 text-sm font-bold text-coffee-950">Name
                        <input type="text" name="name" value="{{ old('name') }}" required maxlength="80" class="h-12 rounded-xl border border-coffee-800/15 bg-cream-50 px-4 outline-none focus:border-caramel-400 focus:ring-2 focus:ring-caramel-400/20">
                        @error('name')<span class="text-xs font-normal text-red-600">{{ $message }}</span>@enderror
                    </label>
                    <label class="grid gap-2 text-sm font-bold text-coffee-950">Email
                        <input type="email" name="email" value="{{ old('email') }}" required maxlength="255" class="h-12 rounded-xl border border-coffee-800/15 bg-cream-50 px-4 outline-none focus:border-caramel-400 focus:ring-2 focus:ring-caramel-400/20">
                        @error('email')<span class="text-xs font-normal text-red-600">{{ $message }}</span>@enderror
                    </label>
                </div>
                <label class="grid gap-2 text-sm font-bold text-coffee-950">Subject
                    <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="120" class="h-12 rounded-xl border border-coffee-800/15 bg-cream-50 px-4 outline-none focus:border-caramel-400 focus:ring-2 focus:ring-caramel-400/20">
                    @error('subject')<span class="text-xs font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-bold text-coffee-950">Message
                    <textarea name="message" required maxlength="2000" rows="6" class="resize-y rounded-xl border border-coffee-800/15 bg-cream-50 px-4 py-3 outline-none focus:border-caramel-400 focus:ring-2 focus:ring-caramel-400/20">{{ old('message') }}</textarea>
                    @error('message')<span class="text-xs font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <button type="submit" class="h-12 rounded-xl bg-coffee-950 px-6 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-coffee-800">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
